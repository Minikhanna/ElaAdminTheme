<?php

namespace App\Http\Controllers;

use App\Models\Customer;
use App\Models\Invoice;
use App\Models\Product;
use App\Models\Unit;
use Illuminate\Http\Request;

class InvoiceController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Fetch all invoices
        $invoices = Invoice::paginate(10);
        return view('invoices.index', compact('invoices'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $customer = Customer::all();
        $product = Product::all();
        $products = Product::all();
        $unit = Unit::all();
        
        return view('invoices.create' ,compact('customer','product','unit'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'invoice_to' => 'required|string|max:255' ,
            'invoice_number'=>'required|numeric',
            'customer'=>'required|integer',
            'invoice_date'=>'required|date',
            'due_date'=>'required|date',
            'reference_number'=>'required|numeric',
            'product'=>'required|integer',
            'phone' => 'required|string|min:8|max:11' ,
            'total'=>'required|numeric',
            'paid'=>'required|numeric',
            'payment_mode' => 'required',
            'balance' => 'required|numeric',
            'status' => 'required|in:Paid,Overdue,Cancelled,Partially Paid,Draft',
            'tax' => 'required',
            'discount_type' => 'required',

        ]);

		Invoice::create([
			'invoice_to'=>$request->invoice_to ,
            'invoice_number'=>$request->invoice_number,
            'customer'=>$request->customer,
            'invoice_date'=>$request->invoice_date,
            'reference_number'=>$request->reference_number,
            'product'=>$request->product,
            'phone'=>$request->phone,
            'total'=>$request->total,
            'paid'=>$request->paid,
            'payment_mode'=>$request->payment_mode,
            'balance'=>$request->balance,
            'due_date'=>$request->due_date,
            'status'=>$request->status,
            'tax'=>$request->tax,
            'discount_type'=>$request->discount_type,

        ]);

        return redirect()->route('invoices.index')->with('success', 'Invoice created successfully.');  
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $invoice= Invoice::where('id',$id)->first();
        return view('invoices.show',compact('invoice'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        
        $invoice= Invoice::where('id',$id)->first();
        return view('invoices.edit',compact('invoice'));
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'invoice_to' => 'required|string|max:255' ,
            'invoice_number'=>'required|numeric',
            
            'customer'=>'required|integer',
            'invoice_date'=>'required|date',
            'reference_number'=>'required|numeric',
            'product'=>'required|integer',
            'phone' => 'required|string|min:8|max:11' ,
            'total'=>'required|numeric',
            'paid'=>'required|numeric',
            'payment_mode' => 'required',
            'balance' => 'required|numeric',
            'due_date' => 'nullable|date',
            'status' => 'required|in:Paid,Overdue,Cancelled,Partially Paid,Draft',
            'tax' => 'required',
            'discount_type' => 'required',


        ]);
        $invoice= Invoice::where('id',$id)->first();

          $invoice->invoice_to= $request->invoice_to;
           $invoice->invoice_number=$request->invoice_number;
             $invoice->customer=$request->customer;
             $invoice->invoice_date=$request->invoice_date;
             $invoice-> reference_number=$request->reference_number;
             $invoice->phone=$request->phone;
             $invoice->total=$request->total;
             $invoice->paid=$request->paid;
             $invoice->payment_mode=$request->payment_mode;
             $invoice->balance=$request->balance;
             $invoice->due_date=$request->due_date;
             $invoice->status=$request->status;
             $invoice->tax=$request->tax;
             $invoice->discount_type=$request->discount_type;
             $invoice->save();	// Save to database

             return redirect()->route('invoices.index')->with('success', 'Invoice updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $invoice= Invoice::where('id',$id)->first();
        $invoice-> delete();
		return response()->json(['status'=>'success','message'=>'Invoice Deleted successfully.']);
      
    }
 

}
