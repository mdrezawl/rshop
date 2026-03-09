<x-mail::message>
    # Order Confirmation - #{{ $order->order_number }}

    Dear {{ $order->user->name }},

    Thank you for your purchase! We have successfully received your order.

    **Status:** {{ ucfirst($order->order_status) }}
    **Payment Status:** {{ ucfirst($order->payment_status) }}

    <x-mail::panel>
        ## Order Summary
        @foreach($order->items as $item)
            - **{{ $item->name }}**
            Qty: {{ $item->quantity }} | Price: {{ number_format($item->unit_price, 2) }}
        @endforeach

        ---
        **Subtotal:** {{ number_format($order->total_price - $order->shipping_cost + $order->discount_total, 2) }}
        **Shipping:** {{ number_format($order->shipping_cost, 2) }}
        **Total:** {{ number_format($order->total_price, 2) }}
    </x-mail::panel>

    @php
        $digitalItems = $order->items->filter(function ($item) {
            return $item->product && $item->product->is_digital;
        });
    @endphp

    @if($digitalItems->count() > 0 && $order->payment_status === 'paid')
        <x-mail::panel>
            ## 📥 Your Digital Downloads
            Thank you for your digital purchase! You can access your files below:

            @foreach($digitalItems as $item)
                @if($item->product->files->count() > 0)
                    ### {{ $item->name }}
                    @foreach($item->product->files as $file)
                        - [{{ $file->file_name ?: 'Download file' }}]({{ $file->file_path }})
                    @endforeach
                @endif
            @endforeach
        </x-mail::panel>
    @endif

    You can view your order status and history at any time by clicking the button below:

    <x-mail::button :url="route('orders.index')">
        View Order History
    </x-mail::button>

    <x-mail::button :url="route('order.invoice', $order->order_number)" color="success">
        Download Invoice
    </x-mail::button>

    If you have any questions, feel free to contact our support team.

    Thanks,<br>
    {{ config('app.name') }}
</x-mail::message>