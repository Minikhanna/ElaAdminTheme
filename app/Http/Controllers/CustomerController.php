<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        
     $customers= Customer::paginate(10);
     return view('customer.index',['customers'=>$customers]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('customer.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'phone'=>'required|numeric',
            'balance'=>'required|integer',
		]);

		Customer::create([
			'name'=>$request->name,
			'phone'=>$request->phone,
			'balance'=>$request->balance,
        ]);  
		return redirect()->route('customers.index')->with('success', 'Customer created successfully.');
 } 

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $customer = Customer::where('id',$id)->first();
        return view('customer.show',compact('customer'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    { 
        $customer = Customer::where('id',$id)->first();
        return view('customer.edit', compact('customer'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
       
        $request->validate([
            'name' => 'required|string|max:255',
            'phone'=>'required|numeric',
            'balance'=>'required|integer',
        ]);
		$customer = Customer::where('id',$id)->first();
		 
        $customer->name = $request->name;
		$customer->phone= $request->phone;
		$customer->balance= $request->balance;
		$customer->save();	// Save to database

        return redirect()->route('customers.index')->with('success', 'Customer updated successfully.');
    } 

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
      
        $customer= Customer::where('id',$id)->first();
        $customer -> delete();
		return response()->json(['status'=>'success','message'=>'Customer Deleted successfully.']);
      
    }
}
