<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\FlashSale;
use App\Models\HomePageSection;
use App\Models\Product;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class HomePageController extends Controller
{
    public function index()
    {
        $settings = Setting::getInstance();
        $sections = HomePageSection::with('products')->orderBy('sort_order')->get();
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();
        $flashSale = FlashSale::latest()->first();
        $content = $settings->home_page_content ?? [];

        // Seed default sections if empty
        if ($sections->isEmpty()) {
            $defaults = [
                ['identifier' => 'flash_deals', 'title' => 'Flash Deals ⚡', 'subtitle' => 'Limited time offers - Hurry up!', 'sort_order' => 1, 'type' => 'flash_deals'],
                ['identifier' => 'top_deals', 'title' => 'Top Deals 💎', 'subtitle' => 'Best value products handpicked for you', 'sort_order' => 2, 'type' => 'products_grid'],
                ['identifier' => 'trending_now', 'title' => 'Trending Now 🔥', 'subtitle' => 'Most popular products this week', 'sort_order' => 3, 'type' => 'trending'],
                ['identifier' => 'just_for_you', 'title' => 'Just For You ✨', 'subtitle' => 'Personalized recommendations for you', 'sort_order' => 4, 'type' => 'products_grid'],
            ];

            foreach ($defaults as $default) {
                HomePageSection::create($default);
            }
            $sections = HomePageSection::orderBy('sort_order')->get();
        }

        return view('admin.home-page.index', compact('sections', 'products', 'flashSale', 'settings', 'content'));
    }

    public function update(Request $request)
    {
        $settings = Setting::getInstance();

        // Handle Announcement/Top Bar
        if ($request->has('top_left_text_1') || $request->has('announcement_text')) {
            $currentContent = $settings->home_page_content ?? [];
            $newContent = array_merge($currentContent, $request->only([
                'top_left_text_1',
                'top_left_text_2',
                'top_link_1_text',
                'top_link_1_url',
                'top_link_2_text',
                'top_link_2_url',
                'top_link_3_text',
                'top_link_3_url',
                'announcement_text',
                'announcement_url'
            ]));
            $settings->update(['home_page_content' => $newContent]);
        }

        // Handle Sections
        if ($request->has('sections')) {
            foreach ($request->sections as $id => $data) {
                $section = HomePageSection::find($id);
                if ($section) {
                    $section->update([
                        'title' => $data['title'] ?? $section->title,
                        'subtitle' => $data['subtitle'] ?? $section->subtitle,
                        'is_active' => isset($data['is_active']),
                        'sort_order' => $data['sort_order'] ?? $section->sort_order,
                        'type' => $data['type'] ?? $section->type,
                        'settings' => isset($data['settings']) ? array_merge($section->settings ?? [], $data['settings']) : $section->settings,
                    ]);
                    if (isset($data['product_ids']) && is_array($data['product_ids'])) {
                        $section->products()->sync($data['product_ids']);
                    } elseif (isset($data['product_ids']) && empty($data['product_ids'])) {
                        $section->products()->detach();
                    }
                }
            }
        }

        return back()->with('success', 'Home page settings updated successfully!');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'identifier' => 'required|string|max:255|unique:home_page_sections',
            'type' => 'required|string',
        ]);

        HomePageSection::create([
            'title' => $request->title,
            'identifier' => $request->identifier,
            'type' => $request->type,
            'sort_order' => HomePageSection::count() + 1,
            'is_active' => true,
        ]);

        return back()->with('success', 'New section added successfully!');
    }

    public function destroy($id)
    {
        HomePageSection::destroy($id);
        return back()->with('success', 'Section removed successfully!');
    }

    public function runMigrations()
    {
        try {
            Artisan::call('migrate', ['--force' => true]);
            return back()->with('success', 'Database schema updated successfully!');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    public function aiUpdate(Request $request)
    {
        $request->validate(['prompt' => 'required|string']);

        $settings = Setting::getInstance();
        $provider = $settings->default_ai_provider ?: 'openai';
        $apiKey = $provider === 'openrouter' ? $settings->openrouter_api_key : $settings->openai_api_key;

        if (!$apiKey) {
            return response()->json(['error' => 'Please set AI API Key in Settings.'], 400);
        }

        $sections = HomePageSection::orderBy('sort_order')->get()->toArray();
        $topBar = $settings->home_page_content ?? [];

        $systemPrompt = "You are an AI Homepage Architect. You return ONLY JSON.
        Keys: 'topBar' and 'sections'. 
        Sections must have: id, title, subtitle, is_active, sort_order.
        No conversational text. Just JSON.";

        $userPrompt = "Instruction: " . $request->prompt . "\n\nCurrent State: " . json_encode(['topBar' => $topBar, 'sections' => $sections]);

        $url = ($provider === 'openrouter') ? 'https://openrouter.ai/api/v1/chat/completions' : 'https://api.openai.com/v1/chat/completions';

        try {
            $response = Http::withHeaders([
                'Authorization' => 'Bearer ' . $apiKey,
                'Content-Type' => 'application/json',
            ])->post($url, [
                'model' => $settings->ai_model ?: 'gpt-4o-mini',
                'messages' => [['role' => 'system', 'content' => $systemPrompt], ['role' => 'user', 'content' => $userPrompt]],
            ]);

            $content = $response->json('choices.0.message.content');
            $content = preg_replace('/^```json\n?|```\n?|\n?```$/', '', $content);
            $data = json_decode($content, true);

            if ($data) {
                $settings->update(['home_page_content' => $data['topBar']]);
                foreach ($data['sections'] as $s) {
                    HomePageSection::where('id', $s['id'])->update([
                        'title' => $s['title'],
                        'subtitle' => $s['subtitle'],
                        'is_active' => $s['is_active'],
                        'sort_order' => $s['sort_order'],
                    ]);
                }
                return response()->json(['success' => true]);
            }
            return response()->json(['error' => 'Failed to parse AI response.'], 500);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function edit($id)
    {
        $section = HomePageSection::with('products')->findOrFail($id);
        $products = Product::where('stock', '>', 0)->orderBy('name')->get();
        return view('admin.home-page.edit', compact('section', 'products'));
    }

    public function updateProducts(Request $request, $id)
    {
        $section = HomePageSection::findOrFail($id);
        if ($request->has('product_ids')) {
            $section->products()->sync($request->product_ids);
        }
        return redirect()->route('admin.home-page.index')->with('success', 'Products updated!');
    }
}
