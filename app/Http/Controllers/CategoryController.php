<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Category;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\File;
class CategoryController extends Controller
{
    public function index(Request $request){

        if($request->get('search')!=''){
             $categorys = Category::orderBy('id','desc')->where('name','LIKE','%'.$request->get('search').'%')->paginate(10);
        }else{
            $categorys = Category::orderBy('id','desc')->paginate(10);
           
        }
        return view('category.category',[
                'category_key'=>$categorys
            ]);
      
    }
    public function create(){
        return view('category/create');
    }
    public function store(Request $request){
        $validator = Validator::make($request->all(), [
            'name' => 'required|min:4',
            'description' => 'required'
        ]);

        if ($validator->passes()) {
            $category = new Category();
            $category->name = $request->input('name');
            $category->description = $request->input('description'); // safer to use input()
            $category->save();

            session()->flash('success', 'Category Created Successfully');

            return response()->json([
                'status' => 200,
                'message' => 'Category Created Successfully'
            ]);
        } else {
            return response()->json([
                'status' => 400,
                'message' => 'Validation Error',
                'errors' => $validator->errors()
            ]);
        }
    }
     public function edit(string $id){
        $category = Category::find($id);
        return view('category/edit',[
            'category'=>$category
        ]);

    }
    public function update(Request $request , string $id){
        $category = Category::find($id);

        if($category == null){
            return redirect->back()->with('error','Category not fuond with id $id');
        }
        $validator = Validator::make($request->all(),[
            'name' => 'required|string',
            'description' =>'required'
        ]);
        if ($validator->passes()){
            $category->name = $request->name;
            $category->description = $request->description;
            $category->save();

            return redirect()->route('category')->with('update_succes', 'Category updated success');
        }else{
            return redirect()->back()->withInput()->withErrors($validator);
        }
    }
    public function delete(string $id){
        $category = Category::find($id);
        if($category ==null){
            return redirect()->back();
        }
        $category->delete();
        return redirect()->back()->with('delete_success','Category Deletedd Successfully');
    }

   

}
