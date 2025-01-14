<?php

namespace App\Http\Controllers;

use App\Models\Assistant;
use App\Models\Threads;
use App\Models\Messages;
use App\Models\UserCredit;
use Illuminate\Http\Request;
use OpenAI\Client;
use OpenAI;
use Laravel\Sanctum\PersonalAccessToken;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;

class AIController extends Controller
{
    protected Client $client;
    public function __construct()
    {
        $this->client = OpenAI::client(env('OPENAI_API_KEY'));
    }

    public function test()
    {
        $idThread = "thread_935F71Trm2h6ktUzrCDO1vzu";
        // $response = $this->client->threads()->messages()->list("thread_935F71Trm2h6ktUzrCDO1vzu", [
        //     'order' => 'asc',
        // ]);
        // dd($response);
        // $response = $this->client->files()->list();
        // return $this->client->files()->download("file-5mxAqLW13K4c6P37FmnAth");
        $response = $this->client->files()->retrieve('file-WByLyQ7gXyGNhhC6QbTYSB');
        dd($response);
    }

    public function downloadFile($fileId)
    {
        try {
            // 1. Lấy thông tin file từ API GPT
            $fileInfo = $this->client->files()->retrieve($fileId);

            // Kiểm tra trạng thái file
            if ($fileInfo->status !== 'processed') {
                return response()->json([
                    'error' => 'File is not ready for download. Status: ' . $fileInfo->status,
                ], 400);
            }

            // 2. Tải nội dung file từ API GPT
            // Nếu purpose là "assistants", trả về JSON file info
            if ($fileInfo->purpose === 'assistants') {
                return response()->json([
                    'id' => $fileInfo->id,
                    'filename' => $fileInfo->filename,
                    'purpose' => $fileInfo->purpose,
                    'status' => $fileInfo->status,
                    'created_at' => $fileInfo->createdAt,
                    'size' => $fileInfo->bytes,
                ], 200);
            }

            $fileContent = $this->client->files()->download($fileId);

            // 3. Xác định loại file và Content-Type
            $filePath = $fileInfo->filename ?? 'downloaded_file';
            $fileName = basename($filePath);
            $extension = pathinfo($fileName, PATHINFO_EXTENSION);

            $contentType = match ($extension) {
                'jpeg', 'jpg' => 'image/jpeg',
                'png'          => 'image/png',
                'docx'         => 'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
                'xlsx'         => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
                'txt'          => 'text/plain',
                default        => 'application/octet-stream', // Định dạng mặc định cho file không xác định
            };

            // 4. Trả về hình ảnh nếu là ảnh (hiển thị trực tiếp)
            if (in_array($extension, ['jpeg', 'jpg', 'png'])) {
                return response($fileContent, 200, [
                    'Content-Type' => $contentType,
                    'Content-Disposition' => 'inline', // Hiển thị ảnh trực tiếp trên trình duyệt
                ]);
            }

            // 5. Trả file khác (Word, Excel, TXT, ...) để tải xuống
            return response()->streamDownload(function () use ($fileContent) {
                echo $fileContent; // Gửi nội dung file về client
            }, $fileName, [
                'Content-Type' => $contentType,
                'Content-Disposition' => 'attachment; filename="' . $fileName . '"',
            ]);
        } catch (\Exception $e) {
            // Xử lý lỗi
            return response()->json([
                'error' => 'Error downloading file: ' . $e->getMessage(),
            ], 500);
        }
    }


    public function index(Request $request)
    {
        // Lấy token từ cookie hoặc header
        $token = $request->cookie('api_token') ?? $request->bearerToken();

        if ($token) {
            // Kiểm tra token trong cơ sở dữ liệu
            $accessToken = PersonalAccessToken::findToken($token);

            if ($accessToken) {
                $user = $accessToken->tokenable;
                return view('ai.index', [
                    'token' => $token,
                    'user' => $user,
                    'credit' => $user->credit()->first() ?? [],
                ]);
            }
        }
        return redirect()->route('home');
    }

    public function createAsssistant(Request $request)
    {
        $instructions = $request->input('instructions');
        $name = $request->input('name');
        $description = $request->input('description');

        $temperature = (int)($request->input('temperature')) / 10;
        $userAgent = $request->header('User-Agent');
        $user = $request->user();
        // Check exits credit
        $credit = UserCredit::where('user_id', $user->id)->first()->credit;
        if ($credit > 0) {
            $response = $this->client->assistants()->create([
                'description' => $description ?? "",
                'instructions' => $instructions,
                'temperature' => $temperature ?? 0.2,
                'name' => $name,
                'tools' => [
                    [
                        'type' => 'code_interpreter',
                    ],
                    [
                        'type' => 'file_search',
                    ],
                ],
                'model' => 'gpt-4o-mini',
            ]);
            if ($response) {
                $assistant = Assistant::create([
                    'assistant_id' => $response['id'],
                    'user_agent' => $userAgent,
                    'user_id' => $user->id,
                ]);

                UserCredit::where('user_id', $user->id)->decrement('credit', 1);
            } else {
                return response()->json(['status' => 'error', 'message' => 'Failed to create assistant'], 500);
            }
        } else {
            return response()->json(['status' => 'error', 'message' => 'Credit not enough'], 500);
        }

        return response()->json(['assistantId' => $assistant->assistant_id], 201);
    }

    public function getListAssistants(Request $request)
    {
        $user = $request->user();
        $assistants = Assistant::where('user_id', $user->id)->get();
        $listAssistant = [];
        $credit = UserCredit::where('user_id', $user->id)->first();
        foreach ($assistants as $item) {
            $response = $this->client->assistants()->retrieve($item->assistant_id);
            if ($response) {
                $listAssistant[] = $response ?? [];
            }
        }

        return response()->json([
            'assistants' => $listAssistant,
            'credit' => $credit ?? 1,
        ]);
    }

    public function getAssistant(Request $request, $assistant_id)
    {
        if ($assistant_id) {
            $user = $request->user();
            $response = $this->client->assistants()->retrieve($assistant_id);
            $credit = UserCredit::where('user_id', $user->id)->first();
            if ($response) {
                return response()->json([
                    'status' => 'success',
                    'assistant' => $response,
                    'credit' => $credit,
                    'message' => 'Assistant updated successfully'
                ], 200);
            } else {
                return response()->json(['status' => 'error', 'message' => 'Failed to update assistant'], 500);
            }
        }

        return response()->json(['status' => 'error', 'message' => 'Assistant not found'], 404);
    }

    public function modifyAssistant(Request $request, $assistant_id)
    {
        $instructions = $request->input('instructions');
        $name = $request->input('name');
        $description = $request->input('description');

        $temperature = (int)($request->input('temperature')) / 10;
        $user = $request->user();

        // Check exits assistant 
        $assistant = Assistant::where('user_id', $user->id)->first();
        if ($assistant) {
            $response = $this->client->assistants()->modify($assistant_id, [
                'description' => $description ?? "",
                'instructions' => $instructions,
                'temperature' => $temperature ?? 0.2,
                'name' => $name,
            ]);
            if ($response) {
                return response()->json(['status' => 'success', 'message' => 'Assistant updated successfully'], 200);
            } else {
                return response()->json(['status' => 'error', 'message' => 'Failed to update assistant'], 500);
            }
        }

        return response()->json(['status' => 'error', 'message' => 'Assistant not found'], 404);
    }

    public function deleteAssistant(Request $request, $assistant_id)
    {
        $response = $this->client->assistants()->delete($assistant_id);
        if ($response) {
            $user = $request->user();
            Assistant::where('assistant_id', $assistant_id)->delete();
            Threads::where('assistant_id', $assistant_id)->delete();
            $credit = UserCredit::where('user_id', $user->id)->increment('credit', 1);
            return response()->json([
                'status' => 'success',
                'credit' => $credit ?? 1,
                'message' => 'Assistant deleted successfully'
            ], 200);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Failed to delete assistant'], 500);
        }
    }

    public function getListMessage(Request $request, $threadId = null)
    {
        $user = $request->user();
        $before = $request->input('before');
        $after = $request->input('after');
        // Kiểm tra threadId trước
        if (!$threadId) {
            // Nếu không có trong session, kiểm tra trong cơ sở dữ liệu
            $thread = Threads::where('user_id', $user->id)->last()->first();
            $threadId = $thread ? $thread->thread_id : null;
        }
        // Nếu không tìm thấy threadId, trả về phản hồi rỗng
        if (!$threadId) {
            return response()->json(['status' => 'error', 'message' => 'Thread ID not found'], 404);
        }

        $filters = [
            'limit' => 10,
        ];
        if ($before) {
            $filters['before'] = $before;
        }
        if ($after) {
            $filters['after'] = $after;
        }
        // Lấy danh sách tin nhắn và chạy từ OpenAI
        $messages = $this->client->threads()->messages()->list($threadId, $filters);
        // $messageAll = $this->client->threads()->messages()->list($threadId, [
        //     'limit' => 100,
        // ]);
        // Trả về danh sách tin nhắn và lần chạy
        return response()->json([
            'threadId' => $threadId,
            'messages' => ($messages['data']),
        ]);
    }

    public function getThreads(Request $request)
    {
        $assistant_id = $request->input('assistant_id');
        $user = $request->user();
        $query = Threads::where('user_id', $user->id)
            ->with('firstMessage');

        if ($assistant_id !== null) {
            $query->where('assistant_id', $assistant_id);
        }

        $threads = $query->get();

        $assistant = !empty($threads) ?
            $this->client->assistants()->retrieve($assistant_id ?? $threads->first()->assistant_id) :
            [];

        return response()->json([
            'assistant' => $assistant,
            'threads' => $threads
        ]);
    }

    public function getHistory(Request $request)
    {
        $user = $request->user();
        $listThread = Threads::where('user_id', $user->id)
            ->with('firstMessage') // Chỉ lấy tin nhắn đầu tiên
            ->get();
        $response = [];
        if (count($listThread) > 0) {
            $response = $this->client->assistants()->retrieve($listThread->first()->assistant_id);
        }
        $threadId = $listThread->isNotEmpty() ? $listThread->first()->thread_id : null;
        return response()->json([
            'thread_id' => $threadId,
            'assistant' => $response ?? [],
            'threads' => $listThread ?? [],
        ]);
    }

    public function createThread(Request $request)
    {
        $userAgent = $request->header('User-Agent');
        $user = $request->user();
        $assistant_id = $request->input('assistantId');
        if (!$assistant_id) {
            return response()->json(['status' => 'error', 'message' => 'Assistant ID is required'], 400);
        }
        // Tạo thread mới thông qua OpenAI Service
        $response = $this->client->threads()->create([]);

        if ($response) {
            $thread = Threads::create([
                'user_id' => $user->id,
                'user_agent' => $userAgent,
                'thread_id' => $response->id,
                'assistant_id' => $assistant_id,
            ]);

            return $thread;

            $listThread = Threads::where('user_id', $user->id)
                ->with('firstMessage') // Chỉ lấy tin nhắn đầu tiên
                ->get();

            return response()->json([
                'thread_id' => $response->id,
                'threads' => $listThread ?? []
            ], 200);
        }
        return response()->json(['status' => 'error', 'message' => 'Failed to create thread'], 500);
    }

    public function deleteThread(Request $request, $thread_id) {
        $user = $request->user();
        $response = $this->client->threads()->delete($thread_id);
        if ($response) {
            Threads::where('thread_id', $thread_id)->where('user_id', $user->id)->delete();
            return response()->json(['status' => 'success', 'message' => 'Thread deleted successfully'], 200);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Failed to delete thread'], 500);
        }
    }

    public function sendMessage(Request $request)
    {
        $userMessage = $request->input('message');
        $threadId = $request->input('threadId');
        $files = $request->input('files') ?? [];
        $user = $request->user();
        $assistantId = $request->input('assistantId') ?? Assistant::where('user_id', $user->id)->latest()->first()->assistant_id;
        $contentMessage = [];
        $attachments = [];

        $contentMessage = [
            [
                'type' => 'text',
                'text' => $userMessage,
            ],
        ];

        foreach ($files as $file) {
            if ($file) {
                $fileType = $file['type'] ?? '';
                if (strpos($fileType, 'image/') === 0) {
                    $contentMessage[] = [
                        'type' => 'image_file',
                        'image_file' => [
                            'file_id' => $file['id'],
                            'detail' => 'low',
                        ],
                    ];
                } else {
                    $attachments[] = [
                        "file_id" => $file['id'],
                        "tools" => [
                            [
                                "type" => "file_search"
                            ]
                        ]
                    ];
                }
            }
        }

        $messageData = [
            'role' => 'user',
            'content' => $contentMessage,
            'attachments' => $attachments,
        ];

        // dd($messageData);
        $message = $this->client->threads()->messages()->create($threadId, $messageData);

        Messages::create([
            'assistant_id' => $message->assistantId,
            'run_id' => $message->runId,
            'role' => $message->role,
            'message_id' => $message->id,
            'type' => $message->content[0]->type,
            'attachments' => json_encode($message->attachments),
            'content' => json_encode($messageData),
            'thread_id' => $threadId,
            'role' => 'user',
        ]);

        $run = $this->client->threads()->runs()->create(
            threadId: $threadId,
            parameters: [
                'assistant_id' => $assistantId,
            ],
        );

        $runStatus = $this->waitForRunCompletion($threadId, $run['id']);

        if ($runStatus === 'completed') {
            $messages = $this->client->threads()->messages()->list($threadId, [
                'limit' => 1,
            ]);

            Messages::create([
                'assistant_id' => $messages['data'][0]['assistant_id'],
                'run_id' => $messages['data'][0]['run_id'],
                'role' => $messages['data'][0]['role'],
                'message_id' => $messages['data'][0]['id'],
                'type' => $messages['data'][0]['content'][0]['type'],
                'attachments' => json_encode($messages['data'][0]['attachments']),
                'content' => json_encode($messages['data'][0]['content'] ?? []),
                'thread_id' => $threadId,
                'role' => 'assistant',
            ]);

            return response()->json(['threadId' => $threadId, 'runId' => $run['id'], 'messages' => $messages['data'][0]]);
        }

        return response()->json(['status' => $runStatus]);
    }

    private function waitForRunCompletion($threadId, $runId, $maxAttempts = 30, $sleepSeconds = 1)
    {
        $attempts = 0;
        while ($attempts < $maxAttempts) {
            $run = $this->client->threads()->runs()->retrieve(
                threadId: $threadId,
                runId: $runId,
            );

            if ($run['status'] === 'completed') {
                return 'completed';
            }
            if ($run['status'] === 'failed' || $run['status'] === 'cancelled' || $run['status'] === 'expired') {
                return $run['status'];
            }

            $attempts++;
            sleep($sleepSeconds);
        }
        return 'timeout';
    }

    public function uploadFile(Request $request)
    {
        $file = $request->file('file');
        if (!$file) {
            return response()->json(['status' => 'error', 'message' => 'File not found'], 404);
        }

        $isImage = strpos($file->getMimeType(), 'image/') === 0;
        $type = $isImage ? 'vision' : 'assistants';

        try {
            // Store file temporarily
            $fileName = $file->getClientOriginalName();
            $tempPath = storage_path('app/temp/' . $fileName);

            // Ensure temp directory exists
            if (!file_exists(storage_path('app/temp'))) {
                mkdir(storage_path('app/temp'), 0777, true);
            }

            // Move uploaded file to temp location
            move_uploaded_file($file->getRealPath(), $tempPath);

            // Upload to OpenAI API
            $response = $this->client->files()->upload([
                'purpose' => $type,
                'file' => fopen($tempPath, 'r')
            ]);

            // Cleanup temp file
            if (file_exists($tempPath)) {
                unlink($tempPath);
            }

            return response()->json([
                'status' => 'success',
                'data' => $response,
                'type' => $type
            ]);
        } catch (\Exception $e) {
            // Cleanup on error
            if (isset($tempPath) && file_exists($tempPath)) {
                unlink($tempPath);
            }

            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }

    public function deleteFile(Request $request, $file_id)
    {
        if (!$file_id) {
            return response()->json(['status' => 'error', 'message' => 'File ID is required'], 400);
        }
        $response = $this->client->files()->delete($file_id);
        return response()->json(['status' => 'success', 'data' => $response]);
    }
}
