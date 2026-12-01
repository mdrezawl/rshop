<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryOption;
use App\Models\Order;
use App\Services\CloudinaryService;
use App\Services\DeliveryDispatchService;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class DeliveryOptionController extends Controller
{
    protected CloudinaryService $cloudinaryService;
    protected DeliveryDispatchService $dispatchService;

    public function __construct(CloudinaryService $cloudinaryService, DeliveryDispatchService $dispatchService)
    {
        $this->cloudinaryService = $cloudinaryService;
        $this->dispatchService = $dispatchService;
    }

    public function index()
    {
        if (!is_feature_enabled('ShippingMatrix')) {
            return redirect()->route('admin.plugins.index')
                ->with('error', 'The Delivery Companies & Courier API feature is currently deactivated. Please activate it from Plugins & Features.');
        }

        $deliveryOptions = DeliveryOption::latest()->paginate(20);
        $recentOrders = Order::latest()->take(15)->get();

        return view('admin.delivery-options.index', compact('deliveryOptions', 'recentOrders'));
    }

    public function create()
    {
        if (!is_feature_enabled('ShippingMatrix')) {
            return redirect()->route('admin.plugins.index')
                ->with('error', 'The Delivery Companies & Courier API feature is currently deactivated. Please activate it from Plugins & Features.');
        }

        $generatedToken = Str::random(32);
        return view('admin.delivery-options.create', compact('generatedToken'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'provider' => 'required|string|in:manual,steadfast,pathao,redx,paperfly,ecourier,custom_api',
            'logo' => 'nullable|image|max:2048',
            'inside_price' => 'required|numeric|min:0',
            'outside_price' => 'required|numeric|min:0',
            'delivery_days' => 'nullable|string|max:100',
            'api_key' => 'nullable|string',
            'api_secret' => 'nullable|string',
            'api_endpoint' => 'nullable|string|max:500',
            'api_environment' => 'required|in:live,sandbox',
            'auto_send_status' => 'required|in:on_placement,confirmed,processing',
            'webhook_token' => 'nullable|string|max:100',
        ]);

        $data = $request->only([
            'title',
            'provider',
            'inside_price',
            'outside_price',
            'delivery_days',
            'api_key',
            'api_secret',
            'api_endpoint',
            'api_environment',
            'auto_send_status',
            'webhook_token',
        ]);

        $data['is_active'] = $request->has('is_active');
        $data['auto_send_order'] = $request->has('auto_send_order');

        // Automatically assign a webhook token if automated provider chosen and token is empty
        if ($data['provider'] !== 'manual' && empty($data['webhook_token'])) {
            $data['webhook_token'] = Str::random(32);
        }

        // Store provider-specific additional credentials if any
        $extraCreds = [];
        if ($request->filled('store_id')) {
            $extraCreds['store_id'] = $request->store_id;
        }
        if ($request->filled('client_id')) {
            $extraCreds['client_id'] = $request->client_id;
        }
        if (!empty($extraCreds)) {
            $data['api_credentials'] = $extraCreds;
        }

        if ($request->hasFile('logo')) {
            try {
                $result = $this->cloudinaryService->upload($request->file('logo'), 'delivery-options');
                $data['logo'] = $result['secure_url'];
            } catch (\Exception $e) {
                // Handle fallback without crashing if Cloudinary not active
                $image = $request->file('logo');
                $filename = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('uploads/delivery'), $filename);
                $data['logo'] = asset('uploads/delivery/' . $filename);
            }
        }

        DeliveryOption::create($data);

        return redirect()->route('admin.delivery-options.index')
            ->with('success', 'Delivery company & API method created successfully!');
    }

    public function edit(DeliveryOption $deliveryOption)
    {
        if (!is_feature_enabled('ShippingMatrix')) {
            return redirect()->route('admin.plugins.index')
                ->with('error', 'The Delivery Companies & Courier API feature is currently deactivated. Please activate it from Plugins & Features.');
        }

        return view('admin.delivery-options.edit', compact('deliveryOption'));
    }

    public function update(Request $request, DeliveryOption $deliveryOption)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'provider' => 'required|string|in:manual,steadfast,pathao,redx,paperfly,ecourier,custom_api',
            'logo' => 'nullable|image|max:2048',
            'inside_price' => 'required|numeric|min:0',
            'outside_price' => 'required|numeric|min:0',
            'delivery_days' => 'nullable|string|max:100',
            'api_key' => 'nullable|string',
            'api_secret' => 'nullable|string',
            'api_endpoint' => 'nullable|string|max:500',
            'api_environment' => 'required|in:live,sandbox',
            'auto_send_status' => 'required|in:on_placement,confirmed,processing',
            'webhook_token' => 'nullable|string|max:100',
        ]);

        $data = $request->only([
            'title',
            'provider',
            'inside_price',
            'outside_price',
            'delivery_days',
            'api_key',
            'api_secret',
            'api_endpoint',
            'api_environment',
            'auto_send_status',
            'webhook_token',
        ]);

        $data['is_active'] = $request->has('is_active');
        $data['auto_send_order'] = $request->has('auto_send_order');

        if ($data['provider'] !== 'manual' && empty($data['webhook_token'])) {
            $data['webhook_token'] = Str::random(32);
        }

        $extraCreds = $deliveryOption->api_credentials ?: [];
        if ($request->has('store_id')) {
            $extraCreds['store_id'] = $request->store_id;
        }
        if ($request->has('client_id')) {
            $extraCreds['client_id'] = $request->client_id;
        }
        $data['api_credentials'] = $extraCreds;

        if ($request->hasFile('logo')) {
            try {
                $result = $this->cloudinaryService->upload($request->file('logo'), 'delivery-options');
                $data['logo'] = $result['secure_url'];
            } catch (\Exception $e) {
                $image = $request->file('logo');
                $filename = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('uploads/delivery'), $filename);
                $data['logo'] = asset('uploads/delivery/' . $filename);
            }
        }

        $deliveryOption->update($data);

        return redirect()->route('admin.delivery-options.index')
            ->with('success', 'Delivery company & API method updated successfully!');
    }

    public function destroy(DeliveryOption $deliveryOption)
    {
        $deliveryOption->delete();

        return redirect()->route('admin.delivery-options.index')
            ->with('success', 'Delivery option deleted successfully!');
    }

    /**
     * Test connection with delivery company API.
     */
    public function testConnection($id)
    {
        $deliveryOption = DeliveryOption::findOrFail($id);
        $result = $this->dispatchService->testConnection($deliveryOption);

        if ($result['success']) {
            return back()->with('success', $result['message'] . (isset($result['balance']) ? ' (Current Balance: ' . $result['balance'] . ')' : ''));
        }

        return back()->with('error', $result['message']);
    }

    /**
     * Simulate an inbound courier webhook from the admin panel to test auto-status change.
     */
    public function simulateWebhook(Request $request)
    {
        $request->validate([
            'order_id' => 'required|exists:orders,id',
            'status' => 'required|string|in:in_review,in_transit,shipped,out_for_delivery,delivered,cancelled,returned',
            'notes' => 'nullable|string|max:255',
        ]);

        $order = Order::findOrFail($request->order_id);

        $payload = [
            'consignment_id' => $order->consignment_id ?: ($order->tracking_number ?: 'SIM-' . $order->order_number),
            'invoice' => $order->order_number,
            'status' => $request->status,
            'message' => $request->notes ?: "Simulated test webhook status change to " . ucfirst($request->status),
            'location' => 'Central Sorting Hub',
        ];

        $result = $this->dispatchService->processWebhook($payload, 'simulation');

        if ($result['success']) {
            return back()->with('success', "Webhook simulation executed! Order #{$order->order_number} status is now [{$result['new_order_status']}].");
        }

        return back()->with('error', "Webhook simulation failed: " . ($result['message'] ?? 'Unknown error'));
    }

    /**
     * Seed Default Courier Presets for Bangladesh & Global ecommerce.
     */
    public function seedPresets()
    {
        $presets = [
            [
                'title' => 'Steadfast Courier (API Automated)',
                'provider' => 'steadfast',
                'inside_price' => 60.00,
                'outside_price' => 120.00,
                'delivery_days' => '24-48 Hours',
                'api_endpoint' => 'https://portal.steadfast.com.bd/api/v1',
                'api_environment' => 'sandbox',
                'auto_send_order' => true,
                'auto_send_status' => 'confirmed',
                'webhook_token' => Str::random(32),
                'is_active' => true,
            ],
            [
                'title' => 'Pathao Courier (API Automated)',
                'provider' => 'pathao',
                'inside_price' => 70.00,
                'outside_price' => 130.00,
                'delivery_days' => '1-3 Business Days',
                'api_endpoint' => 'https://api-hermes.pathao.com',
                'api_environment' => 'sandbox',
                'auto_send_order' => true,
                'auto_send_status' => 'confirmed',
                'webhook_token' => Str::random(32),
                'is_active' => true,
            ],
            [
                'title' => 'RedX Courier (API Automated)',
                'provider' => 'redx',
                'inside_price' => 60.00,
                'outside_price' => 110.00,
                'delivery_days' => '2-4 Days',
                'api_endpoint' => 'https://openapi.redx.com.bd/v1.0.0-beta',
                'api_environment' => 'sandbox',
                'auto_send_order' => true,
                'auto_send_status' => 'confirmed',
                'webhook_token' => Str::random(32),
                'is_active' => true,
            ],
            [
                'title' => 'Standard Express (Manual Courier)',
                'provider' => 'manual',
                'inside_price' => 50.00,
                'outside_price' => 100.00,
                'delivery_days' => '3-5 Days',
                'api_environment' => 'live',
                'auto_send_order' => false,
                'auto_send_status' => 'confirmed',
                'is_active' => true,
            ],
        ];

        $created = 0;
        foreach ($presets as $preset) {
            if (!DeliveryOption::where('title', $preset['title'])->exists()) {
                DeliveryOption::create($preset);
                $created++;
            }
        }

        return back()->with('success', "{$created} standard courier presets generated successfully!");
    }
}
