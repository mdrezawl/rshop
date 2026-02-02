<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\ChatMessage;
use App\Models\Conversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ChatController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:seller');
    }

    public function index()
    {
        $conversations = Conversation::where('seller_id', Auth::guard('seller')->id())
            ->with(['user', 'admin', 'latestMessage', 'product'])
            ->orderBy('last_message_at', 'desc')
            ->get();

        return view('seller.chat.index', compact('conversations'));
    }

    public function show($id)
    {
        $conversation = Conversation::where('seller_id', Auth::guard('seller')->id())
            ->with(['user', 'admin', 'messages', 'product'])
            ->findOrFail($id);

        // Mark messages as read
        ChatMessage::where('conversation_id', $id)
            ->where('sender_role', 'user')
            ->update(['is_read' => true]);

        return view('seller.chat.show', compact('conversation'));
    }

    public function sendMessage(Request $request, $id)
    {
        $request->validate([
            'message' => 'required_without:attachment|string|nullable',
            'attachment' => 'nullable|file|max:10240|mimes:jpeg,png,jpg,gif,pdf,doc,docx,zip',
        ]);

        $conversation = Conversation::where('seller_id', Auth::guard('seller')->id())->findOrFail($id);

        $attachmentPath = null;
        $attachmentType = null;

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $attachmentPath = $file->store('chat_attachments', 'public');
            $attachmentType = $file->getClientMimeType();

            if (str_starts_with($attachmentType, 'image/')) {
                $attachmentType = 'image';
            } else {
                $attachmentType = 'file';
            }
        }

        ChatMessage::create([
            'conversation_id' => $conversation->id,
            'sender_role' => 'seller',
            'sender_id' => Auth::guard('seller')->id(),
            'message' => $request->message,
            'attachment' => $attachmentPath,
            'attachment_type' => $attachmentType,
        ]);

        $conversation->update(['last_message_at' => now()]);

        return back();
    }

    public function contactSupport()
    {
        // Check if there is an existing conversation with an admin (support)
        // We look for where user_id is null (Admin-Seller chat)
        $conversation = Conversation::where('seller_id', Auth::guard('seller')->id())
            ->whereNull('user_id')
            ->first();

        if (! $conversation) {
            // Create a new support conversation.
            // Note: We leave admin_id null initially if we want any admin to pick it up,
            // OR we assign to the first admin.
            // For now, let's assign to admin_id = 1 (Main Admin) to ensure visibility if the Admin Controller filters by specific ID.
            // Alternatively, we update Admin Controller to see unassigned chats.

            // Let's try to assign to ID 1 for simplicity and robustness with current Admin implementation
            $adminId = 1;

            $conversation = Conversation::create([
                'seller_id' => Auth::guard('seller')->id(),
                'user_id' => null,
                'admin_id' => $adminId,
                'last_message_at' => now(),
            ]);

            // Add an initial system message or leave empty?
            // Let's just create it and redirect.
        }

        return redirect()->route('seller.chat.show', $conversation->id);
    }
}
