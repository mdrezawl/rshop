<?php

namespace App\Http\Controllers;

use App\Models\BlogComment;
use App\Models\BlogPost;
use App\Models\CmsInquiry;
use App\Models\CmsProperty;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class CmsPublicController extends Controller
{
    public function submitInquiry(Request $request)
    {
        $data = $request->validate([
            'archetype' => 'nullable|string|max:50',
            'name' => 'required|string|max:120',
            'email' => 'required|email|max:160',
            'phone' => 'nullable|string|max:60',
            'subject' => 'required|string|max:200',
            'reference_title' => 'nullable|string|max:200',
            'message' => 'nullable|string|max:2000',
        ]);

        $inquiry = CmsInquiry::create([
            'archetype' => $data['archetype'] ?? 'general',
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'] ?? null,
            'subject' => $data['subject'],
            'reference_title' => $data['reference_title'] ?? null,
            'message' => $data['message'] ?? null,
            'status' => 'New',
        ]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Your inquiry has been submitted successfully.',
                'inquiry_id' => $inquiry->id,
            ]);
        }

        return redirect()->back()->with('success', 'Your inquiry has been submitted successfully.');
    }

    public function subscribeNewsletter(Request $request)
    {
        $data = $request->validate([
            'email' => 'required|email|max:160',
            'archetype' => 'nullable|string|max:50',
        ]);

        NewsletterSubscriber::updateOrCreate(
            ['email' => $data['email']],
            [
                'archetype' => $data['archetype'] ?? 'general',
                'status' => 'Subscribed',
            ]
        );

        return response()->json([
            'success' => true,
            'message' => 'Thank you for subscribing to our updates!',
        ]);
    }

    public function recordBlogView(BlogPost $blogPost)
    {
        $blogPost->increment('views');

        return response()->json([
            'success' => true,
            'views' => $blogPost->views,
        ]);
    }

    public function storeBlogComment(Request $request, BlogPost $blogPost)
    {
        $data = $request->validate([
            'author_name' => 'required|string|max:100',
            'author_email' => 'nullable|email|max:150',
            'comment' => 'required|string|max:1500',
        ]);

        $comment = BlogComment::create([
            'blog_post_id' => $blogPost->id,
            'author_name' => $data['author_name'],
            'author_email' => $data['author_email'] ?? null,
            'comment' => $data['comment'],
            'status' => 'Approved',
        ]);

        return response()->json([
            'success' => true,
            'comment' => [
                'id' => $comment->id,
                'author_name' => $comment->author_name,
                'comment' => $comment->comment,
                'created_at' => $comment->created_at->diffForHumans(),
            ],
        ]);
    }

    public function recordPropertyView(CmsProperty $property)
    {
        $property->increment('views');

        return response()->json([
            'success' => true,
            'views' => $property->views,
        ]);
    }
}
