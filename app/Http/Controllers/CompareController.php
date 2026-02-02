<?php

namespace App\Http\Controllers;

class CompareController extends Controller
{
    public function index()
    {
        try {
            $compareIds = session()->get('compare_list', []);
            $products = \App\Models\Product::with('images')
                ->whereIn('id', $compareIds)
                ->get();
        } catch (\Exception $e) {
            $products = collect();
        }

        return view('compare', compact('products'));
    }

    public function add($productId)
    {
        try {
            $compareList = session()->get('compare_list', []);

            if (!in_array($productId, $compareList)) {
                if (count($compareList) >= 4) {
                    array_shift($compareList); // Keep only last 4
                }
                $compareList[] = $productId;
                session()->put('compare_list', $compareList);
                session()->put('compare_count', count($compareList));
            }

            return response()->json([
                'success' => true,
                'message' => 'Product added to comparison list!',
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Error: ' . $e->getMessage(),
            ], 500);
        }
    }

    public function remove($productId)
    {
        try {
            $compareList = session()->get('compare_list', []);
            $compareList = array_diff($compareList, [$productId]);
            session()->put('compare_list', $compareList);
            session()->put('compare_count', count($compareList));

            return back()->with('success', 'Product removed from comparison list.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
