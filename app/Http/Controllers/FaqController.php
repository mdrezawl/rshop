<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    public function helpful(Request $request, $id)
    {
        $faq = Faq::findOrFail($id);
        $type = $request->input('type'); // 'yes' or 'no'

        // Very simple session-based protection to avoid spamming
        $votedKey = 'voted_faq_' . $id;
        if (session()->has($votedKey)) {
            return response()->json(['success' => false, 'message' => 'You already provided feedback for this FAQ.']);
        }

        if ($type === 'yes') {
            $faq->increment('helpful_count');
        } elseif ($type === 'no') {
            $faq->increment('not_helpful_count');
        }

        session()->put($votedKey, true);

        return response()->json([
            'success' => true,
            'helpful' => $faq->helpful_count,
            'not_helpful' => $faq->not_helpful_count
        ]);
    }
}
