<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Order;
use App\Models\OrderItem;
class ProductController extends Controller
{
    // public function __construct()
    // {
    //     if (!session()->has('user_id')) {
    //         return redirect('/login')->send();
    //     }
    // }
    public function index( Request $request)

    {   if (!$request->session()->get('user_id'))   return redirect('/login');

        $email = $request->session()->get('email');
        $privelege = $request->session()->get('privelege');
        $prods = Product::all();
        return view('product.index')->with(['prods' => $prods, 'email' => $email, 'privelege' => $privelege]);

    }
    public function create()
    {$cats = Category::all();
    return view('product.form')->with('cats', $cats);
        // return view('product.form');

    }
    public function store(Request $request)
    {
        $prod = new Product();
        $prod->name = $request->input('name');
        $prod->description = $request->input('description');
        $prod->production_date = $request->input('production_date');
        $prod->type = $request->input('type');



        $prod->picture = $request->input('picture');
        $request->validate(['picture' => 'required|image|mimes:jpeg,png,jpg,gif|max:5000000',]) ;
        $pictureName = uniqid().'.'.$request->picture->extension();
        $request->picture->move(public_path('images'), $pictureName);
        $prod->picture = $pictureName;




        $prod->category_id = $request->input("category_id");
        $prod->price = $request->input("price");
        $prod->save();
        return redirect()->route('products');}
    public function show($id)
    {
        $prod = Product::find($id);
        return view('product.show')->with(['prod' => $prod]);
    }
    public function delete($id)
    {
        $prod = Product::find($id);
        $prod ->delete();
        return redirect()->route('products');}

    public function edit($id)
    { $prod = Product::find($id);
        $cats = Category::all();
    return view('product.edit')->with(['prod' => $prod, 'cats' => $cats]);


    //     $prod = Product::find($id);
    //   return view('product.edit')->with(['prod' => $prod]);

}
    public function update(Request $request)
    {
        $id = $request->input('id');
        $prod = Product::find($id);
        $prod->name = $request->input('name');
        $prod->description = $request->input('description');
        $prod->production_date = $request->input('production_date');
        $prod->type = $request->input('type');
        $prod->picture = $request->input('picture');
        $prod->category_id = $request->input("category_id");
        $prod->save();
        return redirect()->route('products');

    }
    public function search(Request $request)
    {
       $criteria = $request->input('search');
       $prods = Product::where('name', 'LIKE', "%$criteria%")
                        ->orWhere('description', 'LIKE', "%$criteria%")
                        ->orWhere('type', 'LIKE', "%$criteria%")
                        ->get();
       return view('product.index')->with(['prods' => $prods]);
    }
  public function addToCart(Request $request, $id)
{
    $cart = $request->session()->get('cart', []);

    $found = false;

    foreach ($cart as $index => $item) {


        if (!is_array($item) || !isset($item[0]) || !isset($item[1])) {
            continue;
        }


        if ($item[0] == $id) {
            $cart[$index][1]++;
            $found = true;
            break;
        }
    }


    if (!$found) {
        $cart[] = [$id, 1];
    }

    $request->session()->put('cart', $cart);

    return redirect()->route('products')->with('msg', 'Product added to cart!');
}



   public function showCart(Request $request)
    {
        $cart = $request->session()->get('cart', []);
        $total = 0;
        foreach ($cart as $item) {
            $product = Product::find($item[0]);
            if ($product) {
                $total += $product->price * $item[1];
            }
        }
        return view('product.cart')->with(['cart' => $cart, 'total' => $total]);
    }
//     public function validateCart(Request $request)
//     {
//         $cart = $request->session()->get('cart', []);
//         if (empty($cart)) {
//             return redirect()->route('cart.show')->with('msg', 'Your cart is empty!');
//         }

//         $totalPrice = 0;
//         foreach ($cart as $item) {
//             $product = Product::find($item[0]);
//             if ($product) {
//                 $totalPrice += $product->price * $item[1];
//             }
//         }

//         $order = new Order();
//         $order->user_id = $request->session()->get('user_id');
//         $order->quantity = count($cart);
//         $order->total_price = $totalPrice;
//         $order->save();

//         foreach ($cart as $item) {
//             $product = Product::find($item[0]);
//             if ($product) {
//                 $orderItem = new OrderItem();
//                 $orderItem->order_id = $order->id;
//                 $orderItem->product_id = $product->id;
//                 $orderItem->quantity = $item[1];
//                 $orderItem->price = $product->price;
//                 $orderItem->save();
//             }
//         }

//         $request->session()->forget('cart');

//         return redirect()->route('products')->with('msg', 'Order validated successfully!');
//     }




public function removeFromCart(Request $request, $index)
{
    $cart = $request->session()->get('cart', []);
    unset($cart[$index]);
    $cart = array_values($cart); // reindex
    $request->session()->put('cart', $cart);
    return redirect()->route('cart.show');
}
// public function validateCart(Request $request)
// {
//     $cart = $request->session()->get('cart', []);
//     $total = 0;

//     foreach ($cart as $item) {
//         $product = Product::find($item[0]);
//         $total += $product->price * $item[1];
//     }

//    $order = Order::create([
//     'user_id' => $request->session()->get('user_id'),
//     'quantity' => count($cart),
//     'total_price' => $total
// ]);



//     foreach ($cart as $item) {
//         OrderItem::create([
//             'order_id' => $order->id,
//             'product_id' => $product->id,
//             'quantity' => $item[1],
//             'price' => $product->price
//         ]);
//     }

//     $request->session()->forget('cart');

//     return redirect()->route('orders.index');
// }


}

