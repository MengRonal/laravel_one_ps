<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Customer;
use Illuminate\Support\Facades\Validator;
class CustomerController extends Controller
{
    public function index(Request $request){
        if($request->get('search') != ''){
             $customers = Customer::orderBy('id','DESC')->where('name' ,'LIKE','%'.$request->get('search').'%')->paginate(10);
        }else{
              $customers = Customer::orderBy('id','DESC')->paginate(10);
        }
      

        return view('customer/customer',[
            'customer_key'=>$customers
        ]);
    }
    public function create(){
        return view('customer/create');
    }
    public function store(Request $request){
        $validator = Validator::make($request->all(),[
            'name'=>'required|min:4',
            'phone'=>'required|numeric',
            'email'=>'required|email'
        ]);
        if($validator->passes()){
            $customer = new Customer();
            $customer->name = $request->name;
            $customer->phone = $request->phone;
            $customer->email= $request->email;

            session()->flash('success_customer' ,'Customer Create Successfully');
            $customer->save();
            return response()->json([
                'status'=>200,
                'message'=>'Customer Created Successfully'
            ]);
        }else{
            return respone([
                'status'=>500,
                'message'=>'Please config Error',
                'errors'=>$validator->errors()
            ]);
        }
    }
    public function edit(string $id){
        $customer = Customer::find($id);

        return view('customer/edit',[
            "customer"=>$customer
        ]);

    }
    public function update(Request $request , string $id){
        $customer = Customer::find($id);
        if($customer == null){
            return redirect->back()->with('error_customer' ,'Customer not found with id $id');
        }

        $validator = Validator::make($request->all(),[
            'name'=>'required|min:4',
            'phone'=>'required|numeric',
            'email'=>'required|email'
        ]);
        if($validator->passes()){
            $customer->name = $request->name;
            $customer->phone = $request->phone;
            $customer->email= $request->email;

            // session()->flash('success_customer' ,'Customer Create Successfully');
            $customer->save();
            return redirect()->route('customer')->with('update_customer' , 'Customer update Successfully');
        }else{
            return redirect()->back()->withInput()->withErrors($validator);
        }
    }
    public function delete(string $id){
        $customer = Customer::find($id);
        if ($customer == null){
            return redirecct()->back();
        }
        $customer->delete();
        return redirect()->back()->with('delete_customer' ,'Customer Delete Successfully');
    }
    
}
