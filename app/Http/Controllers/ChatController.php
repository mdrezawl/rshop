<?php

namespace App\Http\Controllers;

use App\Models\ChatMessage;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $conversations = Conversation::where('user_id', Auth::id())
            ->with(['seller', 'latestMessage', 'product'])
            ->orderBy('last_message_at', 'desc')
            ->get();

        return view('user.chat.index', compact('conversations'));
    }

    public function show($id)
    {
        $conversation = Conversation::where('user_id', Auth::id())
            ->with(['seller', 'messages', 'product'])
            ->findOrFail($id);

        // Mark messages as read
        ChatMessage::where('conversation_id', $id)
            ->where('sender_role', 'seller')
            ->update(['is_read' => true]);

        return view('user.chat.show', compact('conversation'));
    }

    public function start(Request $request)
    {
        $request->validate([
            'seller_id' => 'required|exists:sellers,id',
            'product_id' => 'nullable|exists:products,id',
            'message' => 'required|string',
        ]);

        $conversation = Conversation::firstOrCreate([
            'user_id' => Auth::id(),
            'seller_id' => $request->seller_id,
        ]);

        if ($request->product_id) {
            $conversation->update(['product_id' => $request->product_id]);
        }

        $message = ChatMessage::create([
            'conversation_id' => $conversation->id,
            'sender_role' => 'user',
            'sender_id' => Auth::id(),
            'message' => $request->message,
        ]);

        $conversation->update(['last_message_at' => now()]);

        return redirect()->route('user.chat.show', $conversation->id)->with('success', 'Message sent to seller.');
    }

    public function sendMessage(Request $request, $id)
    {
        $request->validate([
            'message' => 'required|string',
        ]);

        $conversation = Conversation::where('user_id', Auth::id())->findOrFail($id);

        ChatMessage::create([
            'conversation_id' => $conversation->id,
            'sender_role' => 'user',
            'sender_id' => Auth::id(),
            'message' => $request->message,
        ]);

        $conversation->update(['last_message_at' => now()]);

        return back();
    }
}
