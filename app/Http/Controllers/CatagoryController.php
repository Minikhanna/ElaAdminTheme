<?php

namespace App\Http\Controllers;

use App\Models\Catagory;
use Illuminate\Http\Request;
use App\Models\Product;

class CatagoryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $categories= Catagory::paginate(10);
        return view('category.index',['categories'=>$categories]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('category.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255' ,
            'description' => 'required|string',
			'status'=>'required',
        ]);

		Catagory::create([
			'name'=>$request->name,
			'description'=>$request->description,
			'status'=>$request->status == true ? 1:0,
		]);

        return redirect()->route('category.index')->with('success', 'Category created successfully.');
    }  
    

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $category= Catagory::where('id',$id)->first();
        return view('category.show',compact('category'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
		$category= Catagory::where('id',$id)->first();
		return view('category.edit', compact('category'));
	}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string|max:255' ,
            'description' => 'required|string',
			'status'=>'required',
        ]);
		$category= Catagory::where('id',$id)->first();
        $category->name = $request->name;
        $category->description = $request->description;
        $category->status = $request->status == true ? 1:0;
        $category->save();
        return redirect()->route('category.index')->with('success', 'Category updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $category = Catagory::where('id',$id)->first();
        $category -> delete();
       
		return response()->json(['status'=>'success','message'=>'Category deleted successfully.']);
    }
}
