<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\SellerShopSetting;
use Illuminate\Http\Request;

class ShippingController extends Controller
{
    public function index()
    {
        $seller = auth('seller')->user();
        $settings = $seller->shopSetting ?? new SellerShopSetting(['seller_id' => $seller->id]);

        return view('seller.shipping.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $seller = auth('seller')->user();
        $settings = $seller->shopSetting ?? new SellerShopSetting(['seller_id' => $seller->id]);

        $request->validate([
            'shipping_type' => 'required|in:flat,location_based,free',
            'shipping_fee' => 'nullable|numeric|min:0',
            'inside_city_shipping_fee' => 'nullable|numeric|min:0',
            'outside_city_shipping_fee' => 'nullable|numeric|min:0',
            'free_shipping_min_amount' => 'nullable|numeric|min:0',
            'estimated_delivery_days' => 'nullable|string|max:100',
        ]);

        $locationRates = [];
        if ($request->has('locations') && is_array($request->locations)) {
            foreach ($request->locations as $index => $loc) {
                if (!empty($loc['name']) && isset($loc['rate'])) {
                    $locationRates[] = [
                        'name' => $loc['name'],
                        'rate' => floatval($loc['rate']),
                    ];
                }
            }
        }

        $settings->shipping_type = $request->shipping_type;
        $settings->shipping_fee = $request->shipping_fee ?? 0;
        $settings->inside_city_shipping_fee = $request->inside_city_shipping_fee ?? 0;
        $settings->outside_city_shipping_fee = $request->outside_city_shipping_fee ?? 0;
        $settings->free_shipping_min_amount = $request->free_shipping_min_amount;
        $settings->estimated_delivery_days = $request->estimated_delivery_days ?? '2-4 Business Days';
        $settings->location_shipping_rates = $locationRates;

        $settings->save();

        return redirect()->back()->with('success', 'Delivery & shipping settings saved successfully!');
    }
}
