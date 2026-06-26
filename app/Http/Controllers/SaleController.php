<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;
use App\Models\Salemodel;
use App\Models\Product;
use App\Models\Customer;
use App\Models\SaleItem;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;

class SaleController extends Controller
{
    public function index()
    {
        $sale_key = Salemodel::with(['customer', 'user'])->orderBy('id', 'desc')->get();

        return view('sales.sales', compact('sale_key'));
    }

    public function create()
    {
        // Fetch all products that have stock [cite: 90]
        $products = Product::where('stock', '>', 0)->get();

        // Fetch all customers 
        $customers = Customer::all();

        // Pass BOTH variables to the view
        return view('sales.create', compact('products', 'customers'));
    }
    

  public function store(Request $request)
{
    // 1. Validate exactly what is needed for a single item sale
    $request->validate([
        'customer_id' => 'required|exists:customers,id',
        'product_id'  => 'required|exists:products,id',
        'qty'         => 'required|numeric|min:1',
    ]);

    try {
        // 2. Start a Database Transaction to ensure both tables are updated
        DB::transaction(function () use ($request) {
            $product = Product::findOrFail($request->product_id);

            // Calculate total for the sales table 
            $totalAmount = $product->price * $request->qty;

            // 3. Create the main Sale record 
            $sale = Salemodel::create([
                'user_id'     => auth()->id() ?? 1, // Must have a user_id 
                'customer_id' => $request->customer_id,
                'total'       => $totalAmount,
                'qty'          => $request->qty,
            ]);

            // 4. Create the detailed Sale Item 
            SaleItem::create([
                'sale_id'    => $sale->id,
                'product_id' => $product->id,
                'qty'        => $request->qty,
                'price'      => $product->price, // From products table [cite: 90]
            ]);

            // 5. Update stock in the products table [cite: 90]
            $product->decrement('stock', $request->qty);
        });

        return response()->json([
            'status' => 200,
            'message' => 'Sale recorded in database!'
        ]);

    } catch (\Exception $e) {
        return response()->json([
            'status' => 500,
            'message' => 'Database Error: ' . $e->getMessage()
        ], 500);
    }
}
public function report()
{
    $total_revenue = \App\Models\Salemodel::sum('total');
    $total_sales_count = \App\Models\Salemodel::count();
    $sales = \App\Models\Salemodel::with(['customer', 'user'])->latest()->get();

    return view('sales.report ', compact('total_revenue', 'total_sales_count', 'sales'));
}   
    public function print($customer_id) 
{
    // Fetch all sales for this specific customer
    $sales = Salemodel::where('customer_id', $customer_id)
                      ->with('customer')
                      ->get();

    if ($sales->isEmpty()) {
        abort(404);
    }

    // We use the first record just to get customer info (name, etc.)
    $customer = $sales->first()->customer;

    return view('sales.print', compact('sales', 'customer'));
}

}