<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PaymentMethod;
use Illuminate\Http\Request;

class PaymentMethodController extends Controller
{
    public function index()
    {
        $paymentMethods = PaymentMethod::latest()->paginate(20);

        return view('admin.payment-methods.index', compact('paymentMethods'));
    }

    public function show(PaymentMethod $paymentMethod)
    {
        return redirect()->route('admin.payment-methods.edit', $paymentMethod);
    }

    public function create()
    {
        return view('admin.payment-methods.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'label' => 'required|string|max:255',
            'type' => 'required|in:manual,automated',
            'instructions' => 'nullable|string',
            'account_number' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'client_id' => 'nullable|required_if:type,automated|string',
            'client_secret' => 'nullable|required_if:type,automated|string',
            'mode' => 'nullable|in:sandbox,live',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');
        $data['requires_transaction_details'] = $request->has('requires_transaction_details');

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('payment-methods', 'public');
            $data['image'] = 'storage/' . $path;
        }

        PaymentMethod::create($data);

        return redirect()->route('admin.payment-methods.index')
            ->with('success', 'Payment method created successfully!');
    }

    public function edit(PaymentMethod $paymentMethod)
    {
        return view('admin.payment-methods.edit', compact('paymentMethod'));
    }

    public function update(Request $request, PaymentMethod $paymentMethod)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'label' => 'required|string|max:255',
            'type' => 'required|in:manual,automated',
            'instructions' => 'nullable|string',
            'account_number' => 'nullable|string|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'client_id' => 'nullable|required_if:type,automated|string',
            'client_secret' => 'nullable|required_if:type,automated|string',
            'mode' => 'nullable|in:sandbox,live',
        ]);

        $data = $request->all();
        $data['is_active'] = $request->has('is_active');
        $data['requires_transaction_details'] = $request->has('requires_transaction_details');

        if ($request->hasFile('image')) {
            // Delete old image if exists
            if ($paymentMethod->image && file_exists(public_path($paymentMethod->image))) {
                // Ideally use Storage::delete, but assuming 'storage/' prefix here logic handles it simply
                $oldPath = str_replace('storage/', '', $paymentMethod->image);
                \Illuminate\Support\Facades\Storage::disk('public')->delete($oldPath);
            }

            $path = $request->file('image')->store('payment-methods', 'public');
            $data['image'] = 'storage/' . $path;
        }

        $paymentMethod->update($data);

        return redirect()->route('admin.payment-methods.index')
            ->with('success', 'Payment method updated successfully!');
    }

    public function destroy(PaymentMethod $paymentMethod)
    {
        $paymentMethod->delete();

        return redirect()->route('admin.payment-methods.index')
            ->with('success', 'Payment method deleted successfully!');
    }
}
