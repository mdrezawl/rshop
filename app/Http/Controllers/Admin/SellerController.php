<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Seller;
use Illuminate\Http\Request;

class SellerController extends Controller
{
    public function index(Request $request)
    {
        $query = Seller::with('subscription.plan')
            ->withSum([
                'orders as admin_earnings' => function ($q) {
                    $q->where('payment_status', 'paid');
                }
            ], 'commission_amount')
            ->latest();

        if ($request->has('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('shop_name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->status !== 'all') {
            $query->where('status', $request->status);
        }

        $sellers = $query->paginate(20);

        return view('admin.sellers.index', compact('sellers'));
    }

    public function show($id)
    {
        $seller = Seller::with(['products'])->findOrFail($id);

        return view('admin.sellers.show', compact('seller'));
    }

    public function updateStatus(Request $request, $id)
    {
        $seller = Seller::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,approved,suspended,rejected',
        ]);

        $seller->update([
            'status' => $request->status,
        ]);

        return back()->with('success', 'Seller status updated successfully!');
    }

    public function destroy($id)
    {
        $seller = Seller::findOrFail($id);
        $seller->delete();

        return redirect()->route('admin.sellers.index')
            ->with('success', 'Seller deleted successfully!');
    }
    public function updateCommission(Request $request, $id)
    {
        $seller = Seller::findOrFail($id);

        $request->validate([
            'is_commission_enabled' => 'nullable', // Checkbox sends 'on' or nothing
            'commission_rate' => 'nullable|numeric|min:0|max:100',
        ]);

        // If is_commission_enabled is checkbox, $request->has confirms it
        $seller->update([
            'is_commission_enabled' => $request->has('is_commission_enabled'),
            'commission_rate' => $request->commission_rate ? $request->commission_rate : 0,
        ]);

        return back()->with('success', 'Commission settings updated successfully!');
    }

    public function updatePassword(Request $request, $id)
    {
        $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $seller = Seller::findOrFail($id);
        $seller->password = \Illuminate\Support\Facades\Hash::make($request->password);
        $seller->save();

        return back()->with('success', 'Seller password updated successfully!');
    }
}
