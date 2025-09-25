<?php

namespace App\Http\Controllers;

use App\Models\Vendor;
use Illuminate\Http\Request;

class VendorController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $vendors = Vendor::paginate(10);
        
        return view('persons.index',['vendors'=>$vendors]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {   
         return view('persons.create'); 
     }
    

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'vendor_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'name' => 'required|string|max:255' ,
            'phone' => 'required|string|min:8|max:11',
            'email'=>'required|string',
            'balance'=>'required|integer',

        ]);
        if($request->hasFile('vendor_image')){
            $image = $request->file('vendor_image');
            $imageName = time().'.'.$image->getClientOriginalExtension();

            $image->move(public_path('vendors/'),$imageName);
           }else
           {
            $imageName=null;
           }

		Vendor::create([
			'vendor_image'=>$imageName ,
            'name'=>$request->name,
            'phone' =>$request->phone,
            'email'=>$request->email,
            'balance'=>$request->balance,
		]);

        return redirect()->route('persons.index')->with('success', 'vendor created successfully.');
    }  

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $vendor = Vendor::where('id',$id)->first();
        return view('persons.show',compact('vendor'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $vendor = Vendor::where('id',$id)->first(); 
        return view('persons.edit',compact('vendor'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'vendor_image' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'name' => 'required|string|max:255' ,
            'phone' => 'required|string|min:8|max:11',
            'email'=>'required|string',
            'balance'=>'required|integer',
        ]);
        $vendor = Vendor::where('id',$id)->first();
        if ($request->hasFile('vendor_image')) {
            if ($vendor->vendor_image && file_exists(public_path('vendors/' . $vendor->vendor_image))) {
                unlink(public_path('vendors/' . $vendor->vendor_image));
            }

            $image = $request->file('vendor_image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('vendors/'), $imageName);
            $vendor->vendor_image= $imageName;
        }
             $vendor->name=$request->name;
             $vendor->phone =$request->phone;
             $vendor->email=$request->email;
             $vendor->balance=$request->balance;
             $vendor->save();
             return redirect()->route('persons.index')->with('success', 'Vendors Updated successfully.');
		
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $vendor = Vendor::where('id',$id)->first();
        if ($vendor->vendor_image && file_exists(public_path('vendors/' . $vendor->vendor_image))) {
            unlink(public_path('vendors/' . $vendor->vendor_image));
        }
        $vendor -> delete();
		
		return response()->json(['status'=>'success','message'=>'Vendors deleted successfully']);
    }
    
}
