<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BlogComment;
use App\Models\BlogPost;
use App\Models\CmsInquiry;
use App\Models\CmsProperty;
use App\Models\CmsService;
use App\Services\UniversalCmsSeedService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class UniversalCmsController extends Controller
{
    public function properties()
    {
        UniversalCmsSeedService::ensureSeeded();
        $properties = CmsProperty::latest()->get();

        return view('admin.universal.properties', compact('properties'));
    }

    public function storeProperty(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'type' => 'required|string|max:100',
            'beds' => 'required|integer|min:0',
            'baths' => 'required|integer|min:0',
            'sqft' => 'required|integer|min:0',
            'image' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'status' => 'required|in:Available,Under Offer,Sold',
        ]);

        $slug = Str::slug($data['title']);
        if (CmsProperty::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        $data['slug'] = $slug;
        $data['specs'] = "{$data['beds']} Beds • {$data['baths']} Baths • " . number_format($data['sqft']) . " sq ft";
        $data['image'] = $data['image'] ?: 'https://images.unsplash.com/photo-1600596542815-ffad4c1539a9?auto=format&fit=crop&w=800&q=80';

        CmsProperty::create($data);

        return redirect()->route('admin.properties.index')->with('success', 'Property added to database successfully.');
    }

    public function updateProperty(Request $request, CmsProperty $property)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'location' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'type' => 'required|string|max:100',
            'beds' => 'required|integer|min:0',
            'baths' => 'required|integer|min:0',
            'sqft' => 'required|integer|min:0',
            'image' => 'nullable|string|max:500',
            'description' => 'nullable|string',
            'status' => 'required|in:Available,Under Offer,Sold',
        ]);

        $data['specs'] = "{$data['beds']} Beds • {$data['baths']} Baths • " . number_format($data['sqft']) . " sq ft";
        if (empty($data['image'])) {
            unset($data['image']);
        }

        $property->update($data);

        return redirect()->route('admin.properties.index')->with('success', 'Property updated successfully.');
    }

    public function destroyProperty(CmsProperty $property)
    {
        $property->delete();

        return redirect()->route('admin.properties.index')->with('success', 'Property deleted from database.');
    }

    public function inquiries(Request $request)
    {
        UniversalCmsSeedService::ensureSeeded();
        $activeArchetype = $request->query('archetype', 'all');

        $query = CmsInquiry::latest();
        if ($activeArchetype !== 'all') {
            $query->where('archetype', $activeArchetype);
        }
        $inquiries = $query->get();

        return view('admin.universal.inquiries', compact('inquiries', 'activeArchetype'));
    }

    public function updateInquiryStatus(Request $request, CmsInquiry $inquiry)
    {
        $request->validate([
            'status' => 'required|in:New,In Progress,Contacted,Resolved',
        ]);

        $inquiry->update(['status' => $request->status]);

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json(['success' => true, 'status' => $inquiry->status]);
        }

        return redirect()->back()->with('success', "Inquiry #{$inquiry->id} updated to {$inquiry->status}.");
    }

    public function destroyInquiry(CmsInquiry $inquiry)
    {
        $inquiry->delete();

        return redirect()->back()->with('success', 'Inquiry deleted successfully.');
    }

    public function blogs()
    {
        UniversalCmsSeedService::ensureSeeded();
        $posts = BlogPost::withCount('comments')->orderByDesc('is_featured')->latest()->get();

        return view('admin.universal.blogs', compact('posts'));
    }

    public function storeBlog(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'author' => 'required|string|max:120',
            'read_minutes' => 'required|integer|min:1|max:120',
            'image' => 'nullable|string|max:500',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'status' => 'required|in:Published,Draft',
            'is_featured' => 'nullable|boolean',
        ]);

        $slug = Str::slug($data['title']);
        if (BlogPost::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        $isFeatured = $request->boolean('is_featured');
        if ($isFeatured) {
            BlogPost::where('is_featured', true)->update(['is_featured' => false]);
        }

        BlogPost::create([
            'title' => $data['title'],
            'slug' => $slug,
            'category' => $data['category'],
            'author' => $data['author'],
            'read_minutes' => $data['read_minutes'],
            'read_time' => $data['read_minutes'] . ' min read',
            'image' => $data['image'] ?: 'https://images.unsplash.com/photo-1499750310107-5fef28a66643?auto=format&fit=crop&w=1000&q=80',
            'excerpt' => $data['excerpt'] ?: Str::limit(strip_tags($data['content']), 160),
            'content' => $data['content'],
            'status' => $data['status'],
            'is_featured' => $isFeatured,
            'published_at' => $data['status'] === 'Published' ? now() : null,
        ]);

        return redirect()->route('admin.blog-posts.index')->with('success', 'Blog article published to database.');
    }

    public function updateBlog(Request $request, BlogPost $blogPost)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'category' => 'required|string|max:100',
            'author' => 'required|string|max:120',
            'read_minutes' => 'required|integer|min:1|max:120',
            'image' => 'nullable|string|max:500',
            'excerpt' => 'nullable|string|max:500',
            'content' => 'required|string',
            'status' => 'required|in:Published,Draft',
            'is_featured' => 'nullable|boolean',
        ]);

        $isFeatured = $request->boolean('is_featured');
        if ($isFeatured) {
            BlogPost::where('id', '!=', $blogPost->id)->where('is_featured', true)->update(['is_featured' => false]);
        }

        $blogPost->update([
            'title' => $data['title'],
            'category' => $data['category'],
            'author' => $data['author'],
            'read_minutes' => $data['read_minutes'],
            'read_time' => $data['read_minutes'] . ' min read',
            'image' => $data['image'] ?: $blogPost->image,
            'excerpt' => $data['excerpt'] ?: Str::limit(strip_tags($data['content']), 160),
            'content' => $data['content'],
            'status' => $data['status'],
            'is_featured' => $isFeatured,
            'published_at' => $blogPost->published_at ?? ($data['status'] === 'Published' ? now() : null),
        ]);

        return redirect()->route('admin.blog-posts.index')->with('success', 'Article updated successfully.');
    }

    public function destroyBlog(BlogPost $blogPost)
    {
        $blogPost->delete();

        return redirect()->route('admin.blog-posts.index')->with('success', 'Article deleted from database.');
    }

    public function comments()
    {
        UniversalCmsSeedService::ensureSeeded();
        $comments = BlogComment::with('post')->latest()->get();

        return view('admin.universal.comments', compact('comments'));
    }

    public function toggleComment(BlogComment $comment)
    {
        $comment->update([
            'status' => $comment->status === 'Approved' ? 'Pending' : 'Approved',
        ]);

        return redirect()->back()->with('success', "Comment status updated to {$comment->status}.");
    }

    public function destroyComment(BlogComment $comment)
    {
        $comment->delete();

        return redirect()->back()->with('success', 'Comment deleted.');
    }

    public function services()
    {
        UniversalCmsSeedService::ensureSeeded();
        $services = CmsService::orderBy('sort_order')->latest()->get();

        return view('admin.universal.services', compact('services'));
    }

    public function storeService(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
            'badge' => 'nullable|string|max:80',
            'summary' => 'required|string|max:500',
            'description' => 'nullable|string',
            'status' => 'required|in:Active,Draft',
        ]);

        $slug = Str::slug($data['title']);
        if (CmsService::where('slug', $slug)->exists()) {
            $slug .= '-' . time();
        }

        CmsService::create([
            'title' => $data['title'],
            'slug' => $slug,
            'icon' => $data['icon'] ?: 'fas fa-layer-group',
            'badge' => $data['badge'] ?: 'Solution',
            'summary' => $data['summary'],
            'description' => $data['description'] ?? $data['summary'],
            'status' => $data['status'],
            'sort_order' => CmsService::max('sort_order') + 1,
        ]);

        return redirect()->route('admin.services.index')->with('success', 'Service added successfully.');
    }

    public function updateService(Request $request, CmsService $service)
    {
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'icon' => 'nullable|string|max:100',
            'badge' => 'nullable|string|max:80',
            'summary' => 'required|string|max:500',
            'description' => 'nullable|string',
            'status' => 'required|in:Active,Draft',
        ]);

        $service->update([
            'title' => $data['title'],
            'icon' => $data['icon'] ?: $service->icon,
            'badge' => $data['badge'] ?? $service->badge,
            'summary' => $data['summary'],
            'description' => $data['description'] ?? $data['summary'],
            'status' => $data['status'],
        ]);

        return redirect()->route('admin.services.index')->with('success', 'Service updated successfully.');
    }

    public function destroyService(CmsService $service)
    {
        $service->delete();

        return redirect()->route('admin.services.index')->with('success', 'Service deleted successfully.');
    }
}
