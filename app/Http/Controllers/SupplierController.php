<?php

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Supplier;
use Illuminate\Support\Facades\Validator;
class SupplierController extends Controller
{
    public function index (Request $request){
        if($request->get('search') != ''){
              $suppliers = Supplier::orderBy('id','desc')->where('name','like','%'.$request->get('search').'%')->paginate(10);
        }else{
            $suppliers = Supplier::orderBy('id','desc')->paginate(10);
       
        }
         return view('supplier.supplier', [
            'supplier_key' => $suppliers
         ]);
    }

    public function create(){
        return view('supplier/create');
    }

    public function store(Request $request){
        $validator = Validator::make($request->all(),[
            'name' =>'required|min:4',
            'address'=>'required',
            'phone'=>'required|numeric',
            'email'=>'required|email'
        ]);
        if($validator->passes()){
            $supplier = new Supplier();
            $supplier->name = $request->name;
            $supplier->address = $request->address;
            $supplier->phone = $request->phone;
            $supplier->email = $request->email;

             session()->flash('supp_succes','Supplier Created Successfully');
             $supplier->save();
             return response()->json(
                [
                    'status'=>200,
                    'message'=>"Supplier Create Successfully"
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
        $supplier = Supplier::find($id);

        return view('supplier/edit',[
            'supplier' =>$supplier
        ]);
    }
     public function update(Request $request , string $id){
        $supplier = Supplier::find($id);
        if($supplier == null){
            return redirect->back()->with('error_supplier' ,'Supplier not found with id $id');
        }

        $validator = Validator::make($request->all(),[
            'name' =>'required|min:4',
            'address'=>'required',
            'phone'=>'required|numeric',
            'email'=>'required|email'
        ]);
        if($validator->passes()){
            $supplier->name = $request->name;
            $supplier->address = $request->address;
            $supplier->phone = $request->phone;
            $supplier->email= $request->email;

            // session()->flash('success_supplier' ,'Customer Create Successfully');
            $supplier->save();
            return redirect()->route('supplier')->with('update_supplier' , 'Supplier update Successfully');
        }else{
            return redirect()->back()->withInput()->withErrors($validator);
        }
    }

     public function delete(string $id){
        $supplier = Supplier::find($id);
        if ($supplier == null){
            return redirecct()->back();
        }
        $supplier->delete();
        return redirect()->back()->with('delete_supplier' ,'Supplier Delete Successfully');
    }
}
