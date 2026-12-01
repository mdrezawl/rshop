<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;

class HomePageSettingsController extends Controller
{
    public function index()
    {
        $settings = Setting::getInstance();
        $content = $settings->home_page_content ?? [];
        $sections = \App\Models\HomePageSection::orderBy('sort_order')->get();

        return view('admin.home_page_settings', compact('content', 'sections', 'settings'));
    }

    public function update(Request $request)
    {
        $settings = Setting::getInstance();

        // Handle Announcement/Top Bar
        if ($request->has('top_left_text_1')) {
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
                \App\Models\HomePageSection::where('id', $id)->update([
                    'title' => $data['title'],
                    'subtitle' => $data['subtitle'],
                    'is_active' => isset($data['is_active']),
                    'sort_order' => $data['sort_order'],
                ]);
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

        \App\Models\HomePageSection::create([
            'title' => $request->title,
            'identifier' => $request->identifier,
            'type' => $request->type,
            'sort_order' => \App\Models\HomePageSection::count() + 1,
            'is_active' => true,
        ]);

        return back()->with('success', 'New section added successfully!');
    }

    public function destroy($id)
    {
        \App\Models\HomePageSection::destroy($id);
        return back()->with('success', 'Section removed successfully!');
    }

    public function runMigrations()
    {
        try {
            \Illuminate\Support\Facades\Artisan::call('migrate', ['--force' => true]);
            \Log::info('Migrations run successfully from Admin Panel.');
            return back()->with('success', 'Database schema updated successfully!');
        } catch (\Exception $e) {
            \Log::error('Migration Error: ' . $e->getMessage());
            return back()->with('error', 'Error running migrations: ' . $e->getMessage());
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

        $sections = \App\Models\HomePageSection::orderBy('sort_order')->get()->toArray();
        $topBar = $settings->home_page_content ?? [];

        $systemPrompt = "You are an expert E-commerce UI/UX designer. You help the user manage their homepage sections.
        Return ONLY a JSON object with two keys: 'topBar' (updated top bar settings) and 'sections' (array of updated section objects).
        Each section object MUST include: 'id', 'title', 'subtitle', 'is_active' (boolean), and 'sort_order' (integer).
        The user will describe changes (e.g. 'Hide flash deals', 'Make Top Deals come first', 'Set subtitle of Just for You to Recommended for you').
        Do NOT add any markdown, explanations, or code blocks. Just valid JSON.";

        $userPrompt = "Instruction: " . $request->prompt . "\n\nCurrent State:\n" . json_encode(['topBar' => $topBar, 'sections' => $sections]);

        $isOpenRouter = ($provider === 'openrouter');
        $url = $isOpenRouter ? 'https://openrouter.ai/api/v1/chat/completions' : 'https://api.openai.com/v1/chat/completions';
        $model = $settings->ai_model ?: ($isOpenRouter ? 'openai/gpt-4o-mini' : 'gpt-4o-mini');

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
                return response()->json(['error' => 'AI API Error: ' . $response->body()], 500);
            }

            $content = $response->json('choices.0.message.content');
            $content = preg_replace('/^```json\n?/', '', $content);
            $content = preg_replace('/^```\n?/', '', $content);
            $content = preg_replace('/\n?```$/', '', $content);
            
            $data = json_decode($content, true);

            if (!$data || !isset($data['sections'])) {
                return response()->json(['error' => 'Invalid AI response format.'], 500);
            }

            // Apply Changes
            $settings->update(['home_page_content' => $data['topBar']]);
            foreach ($data['sections'] as $s) {
                \App\Models\HomePageSection::where('id', $s['id'])->update([
                    'title' => $s['title'],
                    'subtitle' => $s['subtitle'],
                    'is_active' => $s['is_active'],
                    'sort_order' => $s['sort_order'],
                ]);
            }

            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}
