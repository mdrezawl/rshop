<x-mail::message>
    # Order Status Updated

    Dear {{ $order->user->name }},

    The status of your order **#{{ $order->order_number }}** has been updated to:
    **{{ ucfirst($order->order_status) }}**.

    @if($order->order_status == 'shipped')
        Your order is on its way!
    @elseif($order->order_status == 'delivered')
        Your order has been delivered. We hope you enjoy your purchase!
    @endif

    <x-mail::button :url="route('order.show', $order->order_number)">
        View Order
    </x-mail::button>

    Thanks,<br>
    {{ config('app.name') }}
</x-mail::message>