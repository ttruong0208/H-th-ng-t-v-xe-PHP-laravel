<?php

namespace App\Http\Controllers;

use App\Models\Threads;
use App\Models\Messages;
use GuzzleHttp\Psr7\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
// use App\Services\OpenAIService;
use OpenAI\Client;
use OpenAI;


class AIController extends Controller
{
    protected Client $client;

    public function __construct()
    {
        $this->client = OpenAI::client(env('OPENAI_API_KEY'));
    }

    public function startChat(Request $request)
    {
        $userAgent = $request->header('User-Agent');

        // Xóa session threadId nếu tồn tại
        if (session()->has('threadId')) {
            session()->forget('threadId');
        }

        // Tạo thread mới thông qua OpenAI Service
        $thread = $this->client->threads()->create([]);

        // Lưu thread mới vào DB
        $threadModal = Threads::create([
            'user_agent' => $userAgent,
            'thread_id' => $thread['id'],
        ]);

        // Trả về threadId trong JSON response
        return response()->json([
            'threadId' => $threadModal->thread_id ?? $thread['id']
        ]);
    }

    public function getListMessage(Request $request, $threadId = null)
    {
        $userAgent = $request->header('User-Agent');

        // Kiểm tra threadId trước
        if (!$threadId) {
            // Nếu không có threadId, kiểm tra session
            if (session()->has('threadId')) {
                $threadId = session()->get('threadId');
            } else {
                // Nếu không có trong session, kiểm tra trong cơ sở dữ liệu
                $thread = Threads::where('user_agent', $userAgent)->last()->first();
                $threadId = $thread ? $thread->thread_id : null;
            }
        }
        // Nếu không tìm thấy threadId, trả về phản hồi rỗng
        if (!$threadId) {
            return response()->json(['status' => 'error', 'message' => 'Thread ID not found'], 404);
        }
        session()->put('threadId', $threadId);
        // Lấy danh sách tin nhắn và chạy từ OpenAI
        $messages = $this->client->threads()->messages()->list($threadId, [
            'limit' => 10,
        ]);

        // Trả về danh sách tin nhắn và lần chạy
        return response()->json([
            'threadId' => $threadId,
            'messages' => array_reverse($messages['data']),
        ]);
    }

    public function getHistory(Request $request)
    {
        $userAgent = $request->header('User-Agent');
        $listThread = Threads::where('user_agent', $userAgent)
            ->with('firstMessage') // Chỉ lấy tin nhắn đầu tiên
            ->get();
        return response()->json(['threads' => $listThread ?? []]);
    }

    public function index(Request $request)
    {
        $userAgent = $request->header('User-Agent');

        // Tìm thread theo User-Agent
        $thread = Threads::where('user_agent', $userAgent)->latest()->first();

        // Kiểm tra nếu thread đã tồn tại hoặc có trong session
        if (session()->has('threadId')) {
            $threadId = session()->get('threadId');
        } elseif ($thread) {
            $threadId = $thread->thread_id; // Lấy thread_id từ đối tượng thread
        } else {
            // Tạo thread mới thông qua OpenAI Service
            $thread = $this->client->threads()->create([]);
            $threadId = $thread['id'];

            // Lưu thread mới vào DB
            Threads::create([
                'user_agent' => $userAgent,
                'thread_id' => $threadId,
            ]);

            // Lưu vào session
            session()->put('threadId', $threadId);
        }

        return view('ai.financy', compact('threadId'));
    }


    public function sendMessage(Request $request)
    {
        $userMessage = $request->input('message');
        $threadId = $request->input('threadId');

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
                'assistant_id' => 'asst_VTDTf2x1428ayNnHHzuxcavV',
            ],
        );

        $runStatus = $this->waitForRunCompletion($threadId, $run['id']);

        if ($runStatus === 'completed') {
            $messages = $this->client->threads()->messages()->list($threadId, [
                'limit' => 10,
            ]);

            Messages::create([
                'assistant_id' => $messages['data'][0]['assistant_id'],
                'run_id' => $messages['data'][0]['run_id'],
                'role' => $messages['data'][0]['role'],
                'message_id' => $messages['data'][0]['id'],
                'type' => $messages['data'][0]['content'][0]['type'],
                'attachments' => json_encode($messages['data'][0]['attachments']),
                'content' => $messages['data'][0]['content'][0]['text']['value'],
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
