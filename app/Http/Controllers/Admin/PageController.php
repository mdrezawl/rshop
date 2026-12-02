<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index()
    {
        $this->ensureCorePagesExist();
        $pages = Page::orderByRaw("CASE WHEN type = 'core' THEN 0 WHEN type = 'cms' THEN 1 ELSE 2 END")->latest()->get();
        return view('admin.pages.index', compact('pages'));
    }

    private function ensureCorePagesExist()
    {
        $corePages = [
            ['title' => 'Home Page', 'slug' => 'home', 'content' => 'Home page content'],
            ['title' => 'Products Page', 'slug' => 'products', 'content' => 'Products listing content'],
            ['title' => 'Product Details Page', 'slug' => 'product-details', 'content' => 'Product details content'],
            ['title' => 'Cart Page', 'slug' => 'cart', 'content' => 'Cart page content'],
            ['title' => 'Checkout Page', 'slug' => 'checkout', 'content' => 'Checkout page content'],
            ['title' => 'Checkout Success Page', 'slug' => 'checkout-success', 'content' => 'Order success page content'],
            ['title' => 'About Us', 'slug' => 'about', 'content' => 'About us page content'],
            ['title' => 'Contact Us', 'slug' => 'contact', 'content' => 'Contact us page content'],
            ['title' => 'Privacy Policy', 'slug' => 'privacy-policy', 'content' => 'Privacy policy content'],
            ['title' => 'Terms of Service', 'slug' => 'terms-of-service', 'content' => 'Terms of service content'],
        ];

        foreach ($corePages as $pageData) {
            $exists = Page::where('slug', $pageData['slug'])->exists();
            if (!$exists) {
                Page::create([
                    'title' => $pageData['title'],
                    'slug' => $pageData['slug'],
                    'type' => 'core',
                    'content' => $pageData['content'],
                    'is_active' => true
                ]);
            } else {
                // Ensure type is core for these slugs
                Page::where('slug', $pageData['slug'])->update(['type' => 'core']);
            }
        }
    }

    public function create()
    {
        return view('admin.pages.form-create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug',
            'content' => 'required',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);

        $slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->title);
        // Ensure unique slug
        $count = Page::where('slug', $slug)->count();
        if ($count > 0) {
            $slug = $slug . '-' . time();
        }

        Page::create([
            'title' => $request->title,
            'slug' => $slug,
            'type' => 'cms',
            'content' => $request->input('content'),
            'is_active' => $request->has('is_active'),
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords,
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Page created successfully.');
    }

    public function edit(Page $page)
    {
        return view('admin.pages.form-edit', compact('page'));
    }

    public function update(Request $request, Page $page)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'nullable|string|max:255|unique:pages,slug,' . $page->id,
            'content' => 'required',
            'meta_title' => 'nullable|string|max:255',
            'meta_description' => 'nullable|string',
            'meta_keywords' => 'nullable|string',
        ]);

        $slug = $request->slug ? Str::slug($request->slug) : Str::slug($request->title);
        // Ensure unique slug
        $count = Page::where('slug', $slug)->where('id', '!=', $page->id)->count();
        if ($count > 0) {
            $slug = $slug . '-' . time();
        }

        $page->update([
            'title' => $request->title,
            'slug' => $slug,
            'content' => $request->input('content'),
            'is_active' => $request->has('is_active'),
            'meta_title' => $request->meta_title,
            'meta_description' => $request->meta_description,
            'meta_keywords' => $request->meta_keywords,
        ]);

        return redirect()->route('admin.pages.index')->with('success', 'Page updated successfully.');
    }

    public function destroy(Page $page)
    {
        if ($page->type === 'core') {
            return redirect()->route('admin.pages.index')->with('error', 'Core pages cannot be deleted.');
        }
        $page->delete();
        return redirect()->route('admin.pages.index')->with('success', 'Page deleted successfully.');
    }

    public function aiGenerate(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string',
            'current_content' => 'nullable|string',
        ]);

        $settings = \App\Models\Setting::getInstance();
        $provider = $settings->default_ai_provider ?: 'openai';
        $apiKey = $provider === 'openrouter' ? $settings->openrouter_api_key : $settings->openai_api_key;
        
        // Fallback if the selected provider key is missing but the other one exists
        if (!$apiKey) {
            if ($provider === 'openai' && $settings->openrouter_api_key) {
                $provider = 'openrouter';
                $apiKey = $settings->openrouter_api_key;
            } elseif ($provider === 'openrouter' && $settings->openai_api_key) {
                $provider = 'openai';
                $apiKey = $settings->openai_api_key;
            }
        }

        if (!$apiKey) {
            return response()->json(['error' => 'Please set API Key for the selected provider in AI Settings.'], 400);
        }

        $isOpenRouter = ($provider === 'openrouter');
        $url = $isOpenRouter ? 'https://openrouter.ai/api/v1/chat/completions' : 'https://api.openai.com/v1/chat/completions';
        $model = $settings->ai_model ?: ($isOpenRouter ? 'openai/gpt-4o-mini' : 'gpt-4o-mini');

        $systemPrompt = $settings->ai_instruction ?: "You are a professional web content writer. Write high-quality, SEO-friendly HTML content based on the user's requirements.";
        
        $userPrompt = $request->prompt;
        if ($request->current_content) {
            $userPrompt .= "\n\nCurrent content to improve:\n\n" . $request->current_content;
        }

        try {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
                'HTTP-Referer' => config('app.url'), // Optional for OpenRouter
                'X-Title' => config('app.name'), // Optional for OpenRouter
            ])->post($url, [
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userPrompt],
                ],
            ]);

            if ($response->failed()) {
                \Log::error('AI Error: ' . $response->body());
                return response()->json(['error' => 'AI API Error: ' . ($response->json('error.message') ?? 'Unknown error')], 500);
            }

            $content = $response->json('choices.0.message.content');
            
            // Basic cleanup if AI returns markdown wrapper
            $content = preg_replace('/^```html\n?/', '', $content);
            $content = preg_replace('/\n?```$/', '', $content);

            return response()->json(['content' => trim($content)]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Exception: ' . $e->getMessage()], 500);
        }
    }

    public function aiUpdateDirectly(Request $request)
    {
        $request->validate([
            'id' => 'required|exists:pages,id',
            'prompt' => 'required|string',
        ]);

        $page = Page::findOrFail($request->id);
        
        $settings = \App\Models\Setting::getInstance();
        $provider = $settings->default_ai_provider ?: 'openai';
        $apiKey = $provider === 'openrouter' ? $settings->openrouter_api_key : $settings->openai_api_key;
        
        // Fallback
        if (!$apiKey) {
            if ($provider === 'openai' && $settings->openrouter_api_key) {
                $provider = 'openrouter';
                $apiKey = $settings->openrouter_api_key;
            } elseif ($provider === 'openrouter' && $settings->openai_api_key) {
                $provider = 'openai';
                $apiKey = $settings->openai_api_key;
            }
        }

        if (!$apiKey) {
            return response()->json(['error' => 'Please set API Key in AI Settings.'], 400);
        }

        $isOpenRouter = ($provider === 'openrouter');
        $url = $isOpenRouter ? 'https://openrouter.ai/api/v1/chat/completions' : 'https://api.openai.com/v1/chat/completions';
        $model = $settings->ai_model ?: ($isOpenRouter ? 'openai/gpt-4o-mini' : 'gpt-4o-mini');

        $systemPrompt = $settings->ai_instruction ?: "You are a professional web content writer. Write high-quality, SEO-friendly HTML content based on the user's requirements.";
        
        $userPrompt = "Please update/rewrite the following page content based on this instruction: " . $request->prompt;
        $userPrompt .= "\n\nCurrent Page Title: " . $page->title;
        $userPrompt .= "\n\nCurrent Page Content:\n\n" . $page->content;

        try {
            $response = \Illuminate\Support\Facades\Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post($url, [
                'model' => $model,
                'messages' => [
                    ['role' => 'system', 'content' => $systemPrompt],
                    ['role' => 'user', 'content' => $userPrompt],
                ],
            ]);

            if ($response->failed()) {
                return response()->json(['error' => 'AI API Error: ' . ($response->json('error.message') ?? 'Unknown error')], 500);
            }

            $content = $response->json('choices.0.message.content');
            
            // Cleanup
            $content = preg_replace('/^```html\n?/', '', $content);
            $content = preg_replace('/\n?```$/', '', $content);

            // Save old content as last_content for rollback
            $oldContent = $page->content;

            $page->update([
                'content' => trim($content),
                'last_content' => $oldContent
            ]);

            return response()->json(['success' => true, 'message' => "Page '{$page->title}' updated successfully! You can revert this change if needed."]);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Exception: ' . $e->getMessage()], 500);
        }
    }

    public function rollback(Page $page)
    {
        if (!$page->last_content) {
            return back()->with('error', 'No previous content available to rollback.');
        }

        $currentContent = $page->content;
        $page->update([
            'content' => $page->last_content,
            'last_content' => $currentContent // Swap so we can "undo undo"
        ]);

        return back()->with('success', "Page '{$page->title}' content rolled back successfully.");
    }
}
