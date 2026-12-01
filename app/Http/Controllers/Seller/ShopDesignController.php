<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Models\SellerShopSetting;
use App\Models\SellerStyleHistory;

class ShopDesignController extends Controller
{
    public function index()
    {
        $seller = auth('seller')->user();
        $settings = $seller->shopSetting ?? new SellerShopSetting();
        $histories = $seller->styleHistories()->latest()->get();
        return view('seller.shop_design.index', compact('settings', 'histories'));
    }

    public function updateSettings(Request $request)
    {
        $request->validate([
            'ai_provider' => 'nullable|in:gemini,openai,openrouter',
            'ai_api_key' => 'nullable|string',
        ]);

        $seller = auth('seller')->user();
        $settings = $seller->shopSetting ?? new SellerShopSetting(['seller_id' => $seller->id]);

        $settings->ai_provider = $request->ai_provider;
        if ($request->filled('ai_api_key')) {
            $settings->ai_api_key = $request->ai_api_key;
        }

        $settings->save();

        return back()->with('success', 'AI Settings updated successfully.');
    }

    public function manualUpdate(Request $request)
    {
        $request->validate([
            'primary_color' => 'nullable|string',
            'secondary_color' => 'nullable|string',
            'font_family' => 'nullable|string',
            'font_size' => 'nullable|string',
            'custom_css' => 'nullable|string',
        ]);

        $seller = auth('seller')->user();
        $settings = $seller->shopSetting ?? new SellerShopSetting(['seller_id' => $seller->id]);

        $settings->primary_color = $request->primary_color;
        $settings->secondary_color = $request->secondary_color;
        $settings->font_family = $request->font_family;
        $settings->font_size = $request->font_size;
        $settings->custom_css = $request->custom_css;

        $settings->save();

        return back()->with('success', 'Shop design updated manually.');
    }

    public function aiGenerate(Request $request)
    {
        $request->validate([
            'prompt' => 'required|string',
        ]);

        $seller = auth('seller')->user();
        $settings = $seller->shopSetting;

        if (!$settings || !$settings->ai_api_key) {
            return back()->withErrors(['error' => 'API Key not configured. Please configure it in the settings tab.']);
        }

        $provider = $settings->ai_provider;
        $apiKey = $settings->ai_api_key;
        $prompt = $request->input('prompt');

        $systemPrompt = "You are an expert CSS generator. Generate ONLY valid CSS code to style the shop. Do NOT include markdown blocks like ```css or ```, just the raw CSS. \n\nAvailable HTML structure:\n- .vendor-shop-header : The top header card showing shop name/logo.\n- .shop-container : The main flex wrapper (.row) containing sidebar and products.\n- .shop-sidebar : The left sidebar column containing categories (Bootstrap .col-lg-3).\n- .shop-products : The right column containing product cards (Bootstrap .col-lg-9).\n- .product-card-large : The individual product cards.\n- .product-title : Product name text.\n- .price-current, .price-original : Product pricing.\n- .btn-primary : Primary buttons.\n\nTo move the sidebar to the top, apply `flex-direction: column !important` to .shop-container and `width: 100% !important; max-width: 100% !important; flex: none !important;` on BOTH .shop-sidebar and .shop-products to override Bootstrap grid classes. If moving sidebar to top, consider making its list items horizontal. Use creative CSS variables, hover effects, and modern styles based on the user request. DO NOT output any explanations, ONLY raw CSS text.";

        $css = '';
        try {
            $response = null;
            if ($provider == 'openai') {
                $response = Http::withToken($apiKey)->post('https://api.openai.com/v1/chat/completions', [
                    'model' => 'gpt-3.5-turbo',
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $prompt]
                    ]
                ]);
                $css = $response->json('choices.0.message.content');
            } elseif ($provider == 'gemini') {
                $response = Http::post("https://generativelanguage.googleapis.com/v1beta/models/gemini-1.5-flash:generateContent?key={$apiKey}", [
                    'contents' => [
                        ['parts' => [['text' => $systemPrompt . "\n\nUser Request: " . $prompt]]]
                    ]
                ]);
                $css = $response->json('candidates.0.content.parts.0.text');
            } elseif ($provider == 'openrouter') {
                $response = Http::withToken($apiKey)->post('https://openrouter.ai/api/v1/chat/completions', [
                    'model' => 'openai/gpt-3.5-turbo', // Kept generic model, will use credits
                    'messages' => [
                        ['role' => 'system', 'content' => $systemPrompt],
                        ['role' => 'user', 'content' => $prompt]
                    ]
                ]);
                $css = $response->json('choices.0.message.content');
            }

            if ($response && !$response->successful()) {
                $errorMessage = $response->json('error.message') ?? $response->body();
                return back()->withErrors(['error' => 'AI API Error: ' . $errorMessage]);
            }

        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Failed to connect to the AI Provider: ' . $e->getMessage()]);
        }

        if (empty($css)) {
            return back()->withErrors(['error' => 'Failed to generate CSS. The AI returned an empty response.']);
        }

        // Clean markdown code blocks from CSS
        $css = preg_replace('/```css\s*|\s*```/', '', $css);
        $css = trim($css);

        // Update settings
        $settings->custom_css = $css;
        $settings->save();

        // Save History
        SellerStyleHistory::create([
            'seller_id' => $seller->id,
            'prompt' => $prompt,
            'custom_css' => $css,
        ]);

        return back()->with('success', 'Shop design successfully generated and applied!');
    }

    public function rollback(Request $request)
    {
        $request->validate([
            'history_id' => 'required|exists:seller_style_histories,id',
        ]);

        $seller = auth('seller')->user();
        $history = SellerStyleHistory::where('id', $request->history_id)
            ->where('seller_id', $seller->id)
            ->firstOrFail();

        $settings = $seller->shopSetting ?? new SellerShopSetting(['seller_id' => $seller->id]);
        $settings->custom_css = $history->custom_css;
        $settings->save();

        return back()->with('success', 'Successfully rolled back to the selected design.');
    }

    public function updateLayout(Request $request)
    {
        $request->validate([
            'shop_layout' => 'required|array',
        ]);

        $seller = auth('seller')->user();
        $settings = $seller->shopSetting ?? new SellerShopSetting(['seller_id' => $seller->id]);
        
        $settings->shop_layout = $request->shop_layout;
        $settings->save();

        return response()->json(['success' => true, 'message' => 'Shop layout updated successfully.']);
    }
}
