<x-mail::message>
# Order Confirmation

Thank you for your order!

**Order ID:** {{ $data['order_id'] }}
**Order Date:** {{ $data['order_date'] }}

## Order Items

| Product | Quantity | Price | Subtotal |
|---------|----------|-------|----------|
@php $total = 0; @endphp
@foreach($data['cart'] as $item)
@php
    $product = \App\Models\Product::find($item[0]);
    $price = $product ? $product->price : 0;
    $sub = $price * $item[1];
    $total += $sub;
@endphp
| {{ $product->name ?? 'Deleted product' }} | {{ $item[1] }} | {{ $price }} | {{ $sub }} |
@endforeach

**Total Amount:** {{ $total }}

We will process your order shortly. You will receive a shipping confirmation email once your order is dispatched.

Thanks,<br>
{{ config('app.name') }}
</x-mail::message>
