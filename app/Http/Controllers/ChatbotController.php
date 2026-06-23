<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ChatMessage;
use App\Services\AI\AIChatbotService;

class ChatbotController extends Controller
{
    protected AIChatbotService $chatbot;

    public function __construct()
    {
        $this->chatbot = new AIChatbotService();
    }

    /**
     * Display chatbot messages log.
     */
    public function index(Request $request)
    {
        $user = $request->user();
        
        $messages = $user->chatMessages()
            ->orderBy('created_at', 'asc')
            ->get();

        return view('chatbot.index', compact('messages'));
    }

    /**
     * Post a new message and retrieve the AI's tutor response.
     */
    public function storeMessage(Request $request)
    {
        $request->validate([
            'message' => ['required', 'string', 'max:1000'],
        ]);

        $user = $request->user();
        $userMessage = $request->input('message');

        // 1. Fetch previous 6 messages for context memory
        $history = $user->chatMessages()
            ->orderBy('created_at', 'desc')
            ->take(6)
            ->get()
            ->reverse()
            ->map(function ($msg) {
                return [
                    'role' => $msg->role,
                    'message' => $msg->message
                ];
            })->toArray();

        // 2. Save User Message to DB
        $userChat = ChatMessage::create([
            'user_id' => $user->id,
            'role' => 'user',
            'message' => $userMessage,
        ]);

        // 3. Query Chatbot Service
        $assistantResponse = $this->chatbot->chat($user, $userMessage, $history);

        // 4. Save Assistant Message to DB
        $assistantChat = ChatMessage::create([
            'user_id' => $user->id,
            'role' => 'assistant',
            'message' => $assistantResponse,
        ]);

        return response()->json([
            'success' => 'Message processed.',
            'user_message' => $userChat->message,
            'assistant_response' => $assistantChat->message,
        ]);
    }

    /**
     * Clear all chatbot history.
     */
    public function clear(Request $request)
    {
        $user = $request->user();
        $user->chatMessages()->delete();

        return redirect()->route('chatbot.index')->with('success', 'Conversational history cleared successfully.');
    }
}
