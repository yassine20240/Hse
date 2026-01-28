<?php
 namespace App\Http\Controllers\Admin;
 use Illuminate\Http\Request;
 use App\Models\Order;
 
use App\Http\Controllers\Controller;

class OrderController extends Controller
{
   

public function store(Request $request)
{
    $request->validate([
        'customer_name' => 'required',
        'customer_address' => 'required',
        'product_id' => 'required|exists:products,id',
    ]);

    Order::create([
        'customer_name'    => $request->customer_name,
        'customer_email'   => $request->customer_email,
        'customer_address' => $request->customer_address,
        'product_id'       => $request->product_id,
    ]);

    return back()->with('success', 'Order sent successfully');
}




public function index()
{
    $orders = Order::with('product')->latest()->get();
    return view('admin.orders', compact('orders'));
}

public function destroy(Order $order)
{
    $order->delete();
    return redirect()->back()->with('success', 'Order deleted successfully');
}


}
