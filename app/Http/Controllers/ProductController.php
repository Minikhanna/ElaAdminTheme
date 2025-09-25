<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Catagory;
use App\Models\Unit;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class ProductController  extends Controller
{
    /**
     * Display a listing of the resource.
     */
   

    public function index()
    {
        $products= Product::with('category','unit')->paginate(10);
       // echo"<pre>";print_r($products);die;
      
        
        return view('products.index',['products'=>$products]);
    }

    public function create()
	{
        $category = Catagory::all();
        $unit = Unit::all();
        return view('products.create', compact('category','unit'));

    
    }
   
    public function store(Request $request)
    {
        
	//	dd($request->all());
        $request->validate([
            'item_type'=>'required|',
            'name' => 'required|string|max:255' ,
            'description' => 'required|string',
            'selling_price'=>'required|numeric',
            'purchase_price'=>'required|numeric',
            'quantity'=>'required|integer',
            'units'=>'required|integer',
            'discount_type'=>'required',
            'tax'=>'required',
            'alert_quantity'=>'required|numeric',
           'product_image' => 'required|image|mimes:jpeg,png,jpg|max:2048', 
            'category'=>'required|integer',
        ]);
       
        if($request->hasFile('product_image')){
            $image=$request->file('product_image');
            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('images'),$imageName);
           }else
           {
            $imageName=null;
           }

		Product::create([
            'item_type'=>$request->item_type,
			'name'=>$request->name,
			'description'=>$request->description,
			'selling_price'=>$request->selling_price,
            'purchase_price'=>$request->purchase_price,
            'quantity'=>$request->quantity,
            'units'=>$request->units,
            'discount_type'=>$request->discount_type,
            'tax'=>$request->tax,
            'alert_quantity'=>$request->alert_quantity,
            'product_image'=>$imageName,
			'category_id'=>$request->category,
		]);      
       

        return redirect()->route('products.index')->with('success', 'Product created successfully.');
    }  
    

    /**
     * Display the specified resource.
     */
    
      
    public function show($id)
    {
        $product = Product::with('category','unit')->where('id',$id)->first();
        $product = Product::find($id);

        if ($product) {
            return response()->json([
                'item_type' => $product->name, // Adjust according to your product attributes
                'quantity' => $product->quantity,
                'units' => $product->units,
                'discount_type' => $product->discount_type,
                'tax' => $product->tax,
                'id' => $product->id,
            ]);
            
       
        }
        return view('products.show',compact('product'));
    }


    public function edit($id)
	{
        $product = Product::where('id',$id)->first();
        $category = Catagory::get();
        $unit = Unit::get();
        return view('products.edit', compact('product','category','unit'));
    }



    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'item_type'=>'required|integer',
            'name' => 'required|string|max:255' ,
            'description' => 'required|string',
            'selling_price'=>'required|numeric',
            'purchase_price'=>'required|numeric',
            'quantity'=>'required|integer',
            'units'=>'required|integer',
            'discount_type'=>'required|string',
            'tax'=>'required|string',
            'alert_quantity'=>'required|numeric',
            'product_image' => 'required|image|mimes:jpeg,png,jpg|max:2048', 
            'category'=>'required|integer',
        ]);
		$product = Product::where('id',$id)->first();
        $product->item_type = $request->item_type;
		$product->name = $request->name;
		$product->description=$request->description;
		$product->selling_price=$request->selling_price;
        $product->purchase_price=$request->purchase_price;
        $product->quantity=$request->quantity;
        $product->units=$request->units;
        $product->discount_type=$request->discount_type;
        $product->tax=$request->tax;
        $product->alert_quantity=$request->alert_quantity;
        if ($request->hasFile('product_image')) {
            if ($product->product_image && file_exists(public_path('images/' . $product->product_image))) {
                unlink(public_path('images/' . $product->product_image));
            }

            $image = $request->file('product_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
            $product->product_image = $imageName;
        }

        $product->category_id= $request->category;
       
		$product->save();
		return redirect()->route('products.index')->with('success', 'Product Updated successfully.');
    }  


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $product = Product::where('id',$id)->first();
        if ($product->product_image && file_exists(public_path('images/' . $product->product_image))) {
            unlink(public_path('images/' . $product->product_image));
        }
        $product -> delete();
		return response()->json(['status'=>'success','message'=>'Product deleted successfully']);
       
    }
   
    }
  

