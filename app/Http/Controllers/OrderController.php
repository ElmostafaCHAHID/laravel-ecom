<?php
namespace App\Http\Controllers;
use Illuminate\Support\Facades\Mail;
use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\OrderItem;
use Barryvdh\DomPDF\Facade\Pdf;
use App\Mail\OrderMail;

class OrderController extends Controller
{
     public function validateCart(Request $request)
{
    $cart = $request->session()->get('cart', []);
    //echo  "id:".$request->session()->get('user_id');
    // 1️⃣ Create order
    $order = Order::create([
        'order_date' => date('Y-m-d'),
        'user_id' => $request->session()->get('user_id')
    ]);

    //print_r($cart);
    // 2️⃣ Save order items
    foreach ($cart as $item) {
        OrderItem::create([
            'order_id' => $order->id,
            'product_id' => $item[0],
            'quantity' => $item[1]
        ]);
    }

    // 3️⃣ Send email with order data
    $orderData = [
        'order_id' => $order->id,
        'order_date' => $order->order_date,
        'cart' => $cart,
        'user_id' => $order->user_id
    ];

    $user = \App\Models\User::find($order->user_id);
    if ($user && $user->email) {
        Mail::to($user->email)->send(new OrderMail($orderData));
    }

    // Clear cart after successful order
    $request->session()->forget('cart');

    return $this->generatePdf($orderData);
}

public function pdf(Request $request)
    {
        if (!$request->session()->has('user_id')) {
            return redirect('/login');
        }

        $data =['cart'=> $request->session()->get('cart'),
        'user_id'=> $request->session()->get('user_id')];

        //print_r($data);
        //$request->session()->forget('cart');
        return $this->generatePdf($data);
    }

    private function generatePdf($data)
    {
        $pdf = Pdf::loadView('orders.invoice', ['cart'=> $data['cart'], 'user_id'=> $data['user_id']]);
        return $pdf->download('invoice.pdf');
    }

public function mail(){
    // This method is deprecated - email is sent automatically in validateCart()
    return "Email functionality integrated with order validation";
}
}



