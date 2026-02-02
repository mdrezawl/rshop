<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\StreamedResponse;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $seller = Auth::guard('seller')->user();

        // Date Filter for Chart and Export
        $dateFrom = $request->input('date_from', Carbon::now()->subDays(29)->format('Y-m-d'));
        $dateTo = $request->input('date_to', Carbon::now()->format('Y-m-d'));

        // Get seller statistics with safe defaults
        $totalProducts = Product::where('seller_id', $seller->id)->count();

        // Total Orders (Direct or Mixed)
        $totalOrdersQuery = Order::where(function ($q) use ($seller) {
            $q->where('seller_id', $seller->id)
                ->orWhereHas('items.product', function ($subQ) use ($seller) {
                    $subQ->where('seller_id', $seller->id);
                });
        });

        $totalOrders = $totalOrdersQuery->count();

        // Pending Orders
        $pendingOrders = (clone $totalOrdersQuery)->where('order_status', 'pending')->count();

        // Calculate total revenue (sum of seller's items only from paid/delivered orders)
        $deliveredItems = \Illuminate\Support\Facades\DB::table('order_items')
            ->join('orders', 'order_items.order_id', '=', 'orders.id')
            ->join('products', 'order_items.product_id', '=', 'products.id')
            ->where('products.seller_id', $seller->id)
            ->whereIn('orders.order_status', ['delivered', 'completed'])
            ->where('orders.payment_status', 'paid')
            ->select('order_items.line_total')
            ->get();

        $totalEarnings = 0;
        $commissionRate = 0;

        if ($seller->is_commission_enabled) {
            $commissionRate = $seller->commission_rate ?? 0;
        } else {
            $settings = \Illuminate\Support\Facades\DB::table('settings')->first();
            $commissionRate = $settings->default_seller_commission ?? 0;
        }

        $adminEarnings = 0;
        foreach ($deliveredItems as $item) {
            $amount = $item->line_total;
            if ($commissionRate > 0) {
                $commission = $amount * ($commissionRate / 100);
                $amount -= $commission;
                $adminEarnings += $commission;
            }
            $totalEarnings += $amount;
        }

        $totalRevenue = $totalEarnings;

        // 2. Total Withdrawn (status 'completed')
        $totalWithdrawn = \App\Models\SellerWithdrawal::where('seller_id', $seller->id)
            ->where('status', 'completed')
            ->sum('amount');

        // 3. Pending Withdrawals (status 'pending')
        $pendingWithdrawalAmount = \App\Models\SellerWithdrawal::where('seller_id', $seller->id)
            ->where('status', 'pending')
            ->sum('amount');

        // 4. Available Balance (Earnings - Withdrawn - Pending)
        $availableBalance = $totalEarnings - $totalWithdrawn - $pendingWithdrawalAmount;

        // Get recent orders
        $recentOrders = (clone $totalOrdersQuery)
            ->with([
                'user',
                'items' => function ($q) use ($seller) {
                    $q->with('product');
                }
            ])
            ->latest()
            ->take(10)
            ->get();

        // Get top selling products
        $topProducts = Product::where('seller_id', $seller->id)
            ->withCount('orderItems') // or 'items' depending on model, assuming 'orderItems' relation exists on Product
            ->orderBy('order_items_count', 'desc')
            ->take(5)
            ->get();

        // Calculate revenue for the selected date range
        $revenueData = [];
        $startDate = Carbon::parse($dateFrom);
        $endDate = Carbon::parse($dateTo);

        while ($startDate->lte($endDate)) {
            $date = $startDate->format('Y-m-d');

            // Get delivered orders for this date involving this seller
            $dailyOrders = Order::whereDate('created_at', $date)
                ->where('order_status', 'delivered')
                ->where(function ($q) use ($seller) {
                    $q->where('seller_id', $seller->id)
                        ->orWhereHas('items.product', function ($subQ) use ($seller) {
                            $subQ->where('seller_id', $seller->id);
                        });
                })
                ->with([
                    'items' => function ($q) use ($seller) {
                        $q->whereHas('product', function ($pq) use ($seller) {
                            $pq->where('seller_id', $seller->id);
                        });
                    }
                ])
                ->get();

            $dailyRevenue = 0;
            foreach ($dailyOrders as $order) {
                $dailyRevenue += $order->items->sum('line_total');
            }

            $revenueData[] = [
                'date' => $startDate->format('M d'),
                'revenue' => $dailyRevenue,
            ];

            $startDate->addDay();
        }

        return view('seller.dashboard', compact(
            'seller',
            'totalProducts',
            'totalOrders',
            'pendingOrders',
            'totalRevenue',
            'recentOrders',
            'topProducts',
            'revenueData',
            'availableBalance',
            'availableBalance',
            'adminEarnings',
            'dateFrom',
            'dateTo'
        ));
    }

    public function exportOrderHistory(Request $request)
    {
        $seller = Auth::guard('seller')->user();
        $dateFrom = $request->input('date_from', Carbon::now()->subDays(29)->format('Y-m-d'));
        $dateTo = $request->input('date_to', Carbon::now()->format('Y-m-d'));

        $orders = Order::whereDate('created_at', '>=', $dateFrom)
            ->whereDate('created_at', '<=', $dateTo)
            ->where(function ($q) use ($seller) {
                $q->where('seller_id', $seller->id)
                    ->orWhereHas('items.product', function ($subQ) use ($seller) {
                        $subQ->where('seller_id', $seller->id);
                    });
            })
            ->with([
                'user',
                'items' => function ($q) use ($seller) {
                    $q->whereHas('product', function ($pq) use ($seller) {
                        $pq->where('seller_id', $seller->id);
                    });
                }
            ])
            ->latest()
            ->get();

        $response = new StreamedResponse(function () use ($orders) {
            $handle = fopen('php://output', 'w');

            // Header
            fputcsv($handle, [
                'Order ID',
                'Date',
                'Customer Name',
                'Customer Email',
                'Status',
                'Payment Status',
                'Total Amount',
                'Items Count'
            ]);

            foreach ($orders as $order) {
                // Calculate total for this seller only
                $sellerTotal = $order->items->sum('line_total');

                fputcsv($handle, [
                    $order->order_number,
                    $order->created_at->format('Y-m-d H:i:s'),
                    $order->user->name ?? 'Guest',
                    $order->user->email ?? 'N/A',
                    $order->order_status,
                    $order->payment_status,
                    number_format($sellerTotal, 2),
                    $order->items->count()
                ]);
            }

            fclose($handle);
        });

        $response->headers->set('Content-Type', 'text/csv');
        $response->headers->set('Content-Disposition', 'attachment; filename="order_history_' . $dateFrom . '_to_' . $dateTo . '.csv"');

        return $response;
    }
}

