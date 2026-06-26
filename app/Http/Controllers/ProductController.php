<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Supplier;
use App\Models\Category;
use App\Models\Product;
use App\Models\Salemodel;
use Illuminate\Support\Facades\Validator;
class ProductController extends Controller
{
    public function index(Request $request) {
    $query = Product::with(['category', 'supplier']);
    if ($request->get('search') != '') {
        $query->where('name', 'like', '%' . $request->get('search') . '%');
    }
    $product_key = $query->orderBy('id', 'desc')->paginate(10);
    $totalCount = Product::count(); 
    $totalValue = Product::selectRaw('SUM(price * stock) as total')->value('total'); 
    $totalStock = Product::sum('stock'); 

    return view('product.product', compact('product_key', 'totalCount', 'totalValue', 'totalStock'));
}

    public function Dash() {
    $product_key = Product::with(['category', 'supplier'])->orderBy('id', 'desc')->get();
    $totalCount = $product_key->count(); 
    $totalStock = $product_key->sum('stock'); 
    $totalValue = $product_key->sum(function($product) {
        return $product->price * $product->stock;
    });

    $totalRevenue = Salemodel::sum('total'); 

    return view('dashboard', compact('product_key', 'totalCount', 'totalValue', 'totalStock', 'totalRevenue'));
}
    
    public function create(){
        $categories = Category::select('id', 'name')->limit(100)->get();
        $suppliers = Supplier::select('id', 'name')->limit(100)->get();

        return view('product.create', compact('categories', 'suppliers'));
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(),[
            'name' =>'required|min:4',
            'category_id'=>'required',
            'supplier_id'=>'required',
            'price'=>'required|numeric',
            'stock'=>'required|numeric'
        ]);
        if($validator->passes()){
            $product = new Product();
            $product->name = $request->name;
            $product->category_id = $request->category_id;
            $product->supplier_id = $request->supplier_id;
            $product->price = $request->price;
            $product->stock = $request->stock;

             session()->flash('prodcut_succes','Product Created Successfully');
             $product->save();
             return response()->json(
                [
                    'status'=>200,
                    'message'=>"Product Create Successfully"
                ]
                );
        }else{
            return response([
                'status'=>500,
                'message'=>"Please config Error",
                'errors'=>$validator->errors()
            ]);
        }
    }
    public function edit(string $id){
        $product = Product::findOrFail($id);
        $categories = Category::all();
        $suppliers = Supplier::all();

        return view('product.edit', compact('product', 'categories', 'suppliers'));
    }
    public function update(Request $request , string $id){
        $product = Product::find($id);
        if($product == null){
            return redirect->back()->with('error_supplier' ,'Product not found with id $id');
        }

        $validator = Validator::make($request->all(),[
            'name' =>'required|min:4',
            'category_id'=>'required',
            'supplier_id'=>'required',
            'price'=>'required|numeric',
            'stock'=>'required|numeric'
        ]);
        if($validator->passes()){
            $product->name = $request->name;
            $product->category_id = $request->category_id;
            $product->supplier_id = $request->supplier_id;
            $product->price = $request->price;
            $product->stock = $request->stock;

            // session()->flash('success_supplier' ,'Customer Create Successfully');
            $product->save();
            return redirect()->route('product')->with('update_supplier' , 'Product update Successfully');
        }else{
            return redirect()->back()->withInput()->withErrors($validator);
        }
    }

     public function delete(string $id){
        $product = Product::find($id);
        if ($product == null){
            return redirecct()->back();
        }
        $product->delete();
        return redirect()->back()->with('delete_product' ,'Product Delete Successfully');
    }
}
