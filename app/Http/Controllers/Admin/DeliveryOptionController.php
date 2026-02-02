<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\DeliveryOption;
use App\Services\CloudinaryService;
use Illuminate\Http\Request;

class DeliveryOptionController extends Controller
{
    protected $cloudinaryService;

    public function __construct(CloudinaryService $cloudinaryService)
    {
        $this->cloudinaryService = $cloudinaryService;
    }

    public function index()
    {
        $deliveryOptions = DeliveryOption::latest()->paginate(20);

        return view('admin.delivery-options.index', compact('deliveryOptions'));
    }

    public function create()
    {
        return view('admin.delivery-options.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'inside_price' => 'required|numeric|min:0',
            'outside_price' => 'required|numeric|min:0',
        ]);

        $data = $request->only(['title', 'inside_price', 'outside_price']);
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('logo')) {
            try {
                $result = $this->cloudinaryService->upload($request->file('logo')->getRealPath(), 'delivery-options');
                $data['logo'] = $result['secure_url'];
            } catch (\Exception $e) {
                // If Cloudinary isn't configured, we might handle it gracefully or let it fail?
                // For now, let's catch and flash error, but proceed without logo or return back.
                // Given previous tasks, we want to be resilient.
                if ($e->getMessage() == 'Cloudinary is not configured.') {
                    return back()->withInput()->with('error', 'Cloudinary is not configured.');
                }

                return back()->withInput()->with('error', 'Image upload failed: '.$e->getMessage());
            }
        }

        DeliveryOption::create($data);

        return redirect()->route('admin.delivery-options.index')
            ->with('success', 'Delivery option created successfully!');
    }

    public function edit(DeliveryOption $deliveryOption)
    {
        return view('admin.delivery-options.edit', compact('deliveryOption'));
    }

    public function update(Request $request, DeliveryOption $deliveryOption)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'logo' => 'nullable|image|max:2048',
            'inside_price' => 'required|numeric|min:0',
            'outside_price' => 'required|numeric|min:0',
        ]);

        $data = $request->only(['title', 'inside_price', 'outside_price']);
        $data['is_active'] = $request->has('is_active');

        if ($request->hasFile('logo')) {
            try {
                $result = $this->cloudinaryService->upload($request->file('logo')->getRealPath(), 'delivery-options');
                $data['logo'] = $result['secure_url'];
            } catch (\Exception $e) {
                return back()->withInput()->with('error', 'Image upload failed: '.$e->getMessage());
            }
        }

        $deliveryOption->update($data);

        return redirect()->route('admin.delivery-options.index')
            ->with('success', 'Delivery option updated successfully!');
    }

    public function destroy(DeliveryOption $deliveryOption)
    {
        $deliveryOption->delete();

        return redirect()->route('admin.delivery-options.index')
            ->with('success', 'Delivery option deleted successfully!');
    }
}
