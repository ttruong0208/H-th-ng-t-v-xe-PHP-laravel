<?php

namespace App\Http\Controllers;

use App\Models\Assistant;
use App\Models\Threads;
use App\Models\Messages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use OpenAI\Client;
use OpenAI;


class AIController extends Controller
{
    protected Client $client;

    public function __construct()
    {
        $this->client = OpenAI::client(env('OPENAI_API_KEY'));
    }

    public function index() {
        return view('ai.index');
    }

    public function createAsssistant(Request $request)
    {
        $instructions = $request->input('instructions');
        $name = $request->input('name');
        $description = $request->input('description');

        $temperature = (int)($request->input('temperature')) / 10;
        $userAgent = $request->header('User-Agent');
        // Check exits assistant 
        $assistant = Assistant::where('user_agent', $userAgent)->first();
        if (!$assistant) {
            $response = $this->client->assistants()->create([
                'description' => $description ?? "",
                'instructions' => $instructions,
                'temperature' => $temperature ?? 0.2,
                'name' => $name,
                'tools' => [
                    [
                        'type' => 'code_interpreter',
                    ],
                ],
                'model' => 'gpt-4o-mini',
            ]);
            if ($response) {
                $assistant = Assistant::create([
                    'assistant_id' => $response['id'],
                    'user_agent' => $userAgent,
                ]);
            } else {
                return response()->json(['status' => 'error', 'message' => 'Failed to create assistant'], 500);
            }
        }

        return response()->json(['assistantId' => $assistant->assistant_id], 201);
    }

    public function getListAssistants(Request $request)
    {
        $userAgent = $request->header('User-Agent');
        $assistants = Assistant::where('user_agent', $userAgent)->get();
        $listAssistant = [];

        foreach ($assistants as $item) {
            $response = $this->client->assistants()->retrieve($item->assistant_id);
            if ($response) {
                $listAssistant[] = $response ?? [];
            }
        }

        return response()->json(['assistants' => $listAssistant]);
    }

    public function getAssistant($assistant_id)
    {
        if ($assistant_id) {
            $response = $this->client->assistants()->retrieve($assistant_id);

            if ($response) {
                return response()->json([
                    'status' => 'success',
                    'assistant' => $response,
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
        $userAgent = $request->header('User-Agent');

        // Check exits assistant 
        $assistant = Assistant::where('user_agent', $userAgent)->first();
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

    public function deleteAssistant($assistant_id)
    {
        $response = $this->client->assistants()->delete($assistant_id);
        if ($response) {
            Assistant::where('assistant_id', $assistant_id)->delete();
            Threads::where('assistant_id', $assistant_id)->delete();
            return response()->json(['status' => 'success', 'message' => 'Assistant deleted successfully'], 200);
        } else {
            return response()->json(['status' => 'error', 'message' => 'Failed to delete assistant'], 500);
        }
    }

    public function getListMessage(Request $request, $threadId = null)
    {
        $userAgent = $request->header('User-Agent');

        // Kiểm tra threadId trước
        if (!$threadId) {
            // Nếu không có trong session, kiểm tra trong cơ sở dữ liệu
            $thread = Threads::where('user_agent', $userAgent)->last()->first();
            $threadId = $thread ? $thread->thread_id : null;
        }
        // Nếu không tìm thấy threadId, trả về phản hồi rỗng
        if (!$threadId) {
            return response()->json(['status' => 'error', 'message' => 'Thread ID not found'], 404);
        }
        // Lấy danh sách tin nhắn và chạy từ OpenAI
        $messages = $this->client->threads()->messages()->list($threadId, [
            'limit' => 10,
            'order' => 'asc',
        ]);

        // Trả về danh sách tin nhắn và lần chạy
        return response()->json([
            'threadId' => $threadId,
            'messages' => ($messages['data']),
        ]);
    }

    public function getHistory(Request $request)
    {
        $userAgent = $request->header('User-Agent');
        $listThread = Threads::where('user_agent', $userAgent)
            ->with('firstMessage') // Chỉ lấy tin nhắn đầu tiên
            ->get();
        $response = [];
        if(count($listThread) > 0) {
            $response = $this->client->assistants()->retrieve($listThread->first()->assistant_id);
        }
        $threadId = $listThread->isNotEmpty() ? $listThread->first()->thread_id : null;
        return response()->json([
            'thread_id' => $threadId,
            'assistant' => $response ?? [],
            'threads' => $listThread ?? []
        ]);
    }

    public function createThread(Request $request)
    {
        $userAgent = $request->header('User-Agent');
        $assistant_id = $request->input('assistantId');

        if (!$assistant_id) {
            return response()->json(['status' => 'error', 'message' => 'Assistant ID is required'], 400);
        }
        // Tạo thread mới thông qua OpenAI Service
        $response = $this->client->threads()->create([]);

        if ($response) {
            Threads::create([
                'user_agent' => $userAgent,
                'thread_id' => $response->id,
                'assistant_id' => $assistant_id,
            ]);

            $listThread = Threads::where('user_agent', $userAgent)
                ->with('firstMessage') // Chỉ lấy tin nhắn đầu tiên
                ->get();

            return response()->json([
                'thread_id' => $response->id,
                'threads' => $listThread ?? []
            ], 200);
        }
        return response()->json(['status' => 'error', 'message' => 'Failed to create thread'], 500);
    }


    public function sendMessage(Request $request)
    {
        $userMessage = $request->input('message');
        $threadId = $request->input('threadId');
        $userAgent = $request->header('User-Agent');
        $assistantId = $request->input('assistantId') ?? Assistant::where('user_agent', $userAgent)->latest()->first()->assistant_id;

        $message = $this->client->threads()->messages()->create($threadId, [
            'role' => 'user',
            'content' => $userMessage,
        ]);

        Messages::create([
            'assistant_id' => $message->assistantId,
            'run_id' => $message->runId,
            'role' => $message->role,
            'message_id' => $message->id,
            'type' => $message->content[0]->type,
            'attachments' => json_encode($message->attachments),
            'content' => $userMessage,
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
                'content' => $messages['data'][0]['content'][0]['text']['value'] ?? "",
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
}
