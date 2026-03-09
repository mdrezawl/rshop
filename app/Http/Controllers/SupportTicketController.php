<?php

namespace App\Http\Controllers;

use App\Models\SupportTicket;
use Illuminate\Http\Request;

class SupportTicketController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'subject' => 'required|string|max:255',
            'message' => 'required|string',
            'attachment' => 'nullable|file|mimes:jpg,jpeg,png,pdf,doc,docx,zip|max:10240', // 10MB
        ]);

        $data = $request->only(['name', 'email', 'subject', 'message']);

        if ($request->hasFile('attachment')) {
            $file = $request->file('attachment');
            $fileName = time() . '_' . $file->getClientOriginalName();
            $file->move(public_path('uploads/tickets'), $fileName);
            $data['attachment'] = 'uploads/tickets/' . $fileName;
        }

        SupportTicket::create($data);

        return back()->with('success', 'Your support ticket has been submitted successfully. We will get back to you soon!');
    }
}
