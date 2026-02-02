<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\Conversation;
use App\Models\Seller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function index()
    {
        // Lists conversations initiated by or assigned to this admin OR are general support chats (user_id is null)
        // Show all Support Chats (where user_id is null) for shared inbox
        $conversations = Conversation::whereNull('user_id')
            ->with(['seller', 'latestMessage'])
            ->orderBy('last_message_at', 'desc')
            ->get();

        // Also get list of sellers to start new chat
        $sellers = Seller::all();

        return view('admin.chat.index', compact('conversations', 'sellers'));
    }

    public function show($id)
    {
        $conversation = Conversation::whereNull('user_id')
            ->with(['seller', 'messages'])
            ->findOrFail($id);

        // Mark messages as read
        ChatMessage::where('conversation_id', $id)
            ->where('sender_role', 'seller')
            ->update(['is_read' => true]);

        return view('admin.chat.show', compact('conversation'));
    }

    public function start(Request $request)
    {
        $request->validate([
            'seller_id' => 'required|exists:sellers,id',
        ]);

        $conversation = Conversation::firstOrCreate([
            'admin_id' => Auth::guard('admin')->id(),
            'seller_id' => $request->seller_id,
            'user_id' => null,
        ]);

        return redirect()->route('admin.chat.show', $conversation->id);
    }

    public function sendMessage(Request $request, $id)
    {
        $request->validate([
            'message' => 'required_without:attachment|string|nullable',
            'attachment' => 'nullable|file|max:10240|mimes:jpeg,png,jpg,gif,pdf,doc,docx,zip',
        ]);

        $conversation = Conversation::whereNull('user_id')->findOrFail($id);

        $attachmentPath = null;
        $attachmentType = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('chat_attachments', 'public');
            $attachmentType = $file->getClientMimeType();
            // Simple check for image type for easier display logic later
            if (str_starts_with($attachmentType, 'image/')) {
                $attachmentType = 'image';
            } else {
                $attachmentType = 'file';
            }
        }

        ChatMessage::create([
            'conversation_id' => $conversation->id,
            'sender_role' => 'admin',
            'sender_id' => Auth::guard('admin')->id(),
            'message' => $request->message,
            'attachment' => $attachmentPath,
            'attachment_type' => $attachmentType,
        ]);

        $conversation->update(['last_message_at' => now()]);

        return back();
    }
}
