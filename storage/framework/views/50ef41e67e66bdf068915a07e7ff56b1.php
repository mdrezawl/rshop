<!DOCTYPE html>
<html>

<head>
    <meta charset="utf-8">
    <title>Invoice - <?php echo e($order->order_number); ?></title>
    <style>
        body {
            font-family: 'Helvetica', 'Arial', sans-serif;
            font-size: 14px;
            color: #333;
        }

        .invoice-box {
            max-width: 800px;
            margin: auto;
            padding: 30px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            margin-bottom: 20px;
            border-bottom: 2px solid #3b82f6;
            padding-bottom: 20px;
        }

        .company-info {
            text-align: right;
        }

        .invoice-info {
            margin-bottom: 30px;
        }

        .table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        .table th,
        .table td {
            padding: 12px;
            border-bottom: 1px solid #eee;
            text-align: left;
        }

        .table th {
            background-color: #f8f9fa;
            font-weight: bold;
        }

        .text-right {
            text-align: right;
        }

        .total-section {
            float: right;
            width: 300px;
        }

        .total-row {
            display: flex;
            justify-content: space-between;
            padding: 5px 0;
        }

        .grand-total {
            font-size: 18px;
            font-weight: bold;
            color: #3b82f6;
            border-top: 1px solid #333;
            margin-top: 10px;
            padding-top: 10px;
        }

        .badge {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            color: white;
        }

        .bg-success {
            background-color: #10b981;
        }

        .bg-warning {
            background-color: #f59e0b;
        }

        .footer {
            margin-top: 50px;
            text-align: center;
            font-size: 12px;
            color: #777;
        }
    </style>
</head>

<body>
    <?php
        $settings = \App\Models\Setting::getInstance();
        $logoPath = null;
        $logoBase64 = null;

        if ($settings->logo) {
            // Try different paths for compatibility
            $paths = [
                public_path('storage/' . $settings->logo),
                storage_path('app/public/' . $settings->logo),
                $settings->logo // If it's already an absolute path
            ];

            foreach ($paths as $path) {
                if ($path && file_exists($path)) {
                    $logoPath = $path;
                    break;
                }
            }

            if ($logoPath) {
                try {
                    $logoData = base64_encode(file_get_contents($logoPath));
                    $logoBase64 = 'data:image/' . pathinfo($logoPath, PATHINFO_EXTENSION) . ';base64,' . $logoData;
                } catch (\Exception $e) {
                    \Log::error('PDF Logo Error: ' . $e->getMessage());
                }
            }
        }
    ?>
    <div class="invoice-box">
        <table width="100%">
            <tr>
                <td>
                    <?php if($logoBase64): ?>
                        <img src="<?php echo e($logoBase64); ?>" style="max-height: 70px; margin-bottom: 10px;">
                    <?php else: ?>
                        <h2 style="color: #3b82f6; margin: 0;"><?php echo e($settings->company_name ?? config('app.name')); ?></h2>
                    <?php endif; ?>
                    <p style="margin: 5px 0;"><?php echo e($settings->company_name ?? config('app.name')); ?> Marketplace</p>
                </td>
                <td align="right">
                    <h2 style="margin: 0;">INVOICE</h2>
                    <p style="margin: 5px 0;">#<?php echo e($order->order_number); ?></p>
                    <p style="margin: 5px 0;">Date: <?php echo e($order->created_at->format('M d, Y')); ?></p>
                </td>
            </tr>
        </table>

        <div style="margin: 40px 0;">
            <table width="100%">
                <tr>
                    <td width="50%" valign="top">
                        <h4 style="margin-bottom: 10px;">Billing To:</h4>
                        <p style="margin: 0;"><strong><?php echo e($order->user->name); ?></strong></p>
                        <?php if($order->shippingAddress): ?>
                            <p style="margin: 0;"><?php echo e($order->shippingAddress->line1); ?></p>
                            <p style="margin: 0;"><?php echo e($order->shippingAddress->city); ?>, <?php echo e($order->shippingAddress->state); ?>

                                <?php echo e($order->shippingAddress->postcode); ?>

                            </p>
                            <p style="margin: 0;">Phone: <?php echo e($order->shippingAddress->phone); ?></p>
                        <?php else: ?>
                            <p style="margin: 0;"><?php echo e($order->delivery_address); ?></p>
                            <p style="margin: 0;">Phone: <?php echo e($order->phone_number); ?></p>
                        <?php endif; ?>
                    </td>
                    <td width="50%" align="right" valign="top">
                        <h4 style="margin-bottom: 10px;">Payment Details:</h4>
                        <p style="margin: 0;">Method: <?php echo e(strtoupper($order->payment->method ?? 'N/A')); ?></p>
                        <p style="margin: 0;">Status: <?php echo e(ucfirst($order->payment_status)); ?></p>
                        <p style="margin: 0;">Order Status: <?php echo e(ucfirst($order->order_status)); ?></p>
                    </td>
                </tr>
            </table>
        </div>

        <table class="table">
            <thead>
                <tr>
                    <th>Item Description</th>
                    <th class="text-right">Price</th>
                    <th class="text-right">Qty</th>
                    <th class="text-right">Total</th>
                </tr>
            </thead>
            <tbody>
                <?php $__currentLoopData = $order->items; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <tr>
                        <td>
                            <?php echo e($item->name); ?>

                            <?php if($item->variant_id): ?>
                                <br><small style="color: #666;">SKU: <?php echo e($item->sku); ?></small>
                            <?php endif; ?>
                        </td>
                        <td class="text-right"><?php echo e(number_format($item->unit_price, 2)); ?></td>
                        <td class="text-right"><?php echo e($item->quantity); ?></td>
                        <td class="text-right"><?php echo e(number_format($item->line_total, 2)); ?></td>
                    </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </tbody>
        </table>

        <div style="width: 100%; overflow: hidden;">
            <div style="float: right; width: 40%;">
                <table width="100%">
                    <tr>
                        <td align="left">Subtotal:</td>
                        <td align="right">
                            <?php echo e(number_format($order->total_price - $order->delivery_cost + $order->coupon_discount, 2)); ?>

                        </td>
                    </tr>
                    <?php if($order->delivery_cost > 0): ?>
                        <tr>
                            <td align="left">Shipping:</td>
                            <td align="right"><?php echo e(number_format($order->delivery_cost, 2)); ?></td>
                        </tr>
                    <?php endif; ?>
                    <?php if($order->coupon_discount > 0): ?>
                        <tr>
                            <td align="left" style="color: #ef4444;">Discount:</td>
                            <td align="right" style="color: #ef4444;">-<?php echo e(number_format($order->coupon_discount, 2)); ?></td>
                        </tr>
                    <?php endif; ?>
                    <tr>
                        <td align="left" style="font-weight: bold; border-top: 1px solid #ccc; padding-top: 5px;">Total:
                        </td>
                        <td align="right"
                            style="font-weight: bold; border-top: 1px solid #ccc; padding-top: 5px; color: #3b82f6;">
                            <?php echo e(number_format($order->total_price, 2)); ?>

                        </td>
                    </tr>
                </table>
            </div>
        </div>

        <div class="footer">
            <p>Thank you for shopping with us!</p>
            <p>This is a computer generated invoice and does not require a physical signature.</p>
        </div>
    </div>
</body>

</html><?php /**PATH /Users/mdrezawl/Desktop/rubbyn/resources/views/pdf/invoice.blade.php ENDPATH**/ ?>