<?php

namespace App\Http\Controllers;

use App\Models\Unit;
use Illuminate\Http\Request;

class UnitController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $units= Unit::paginate(10);
        return view('units.index',['units'=>$units]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('units.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'unit_name' => 'required|string|max:255' ,
            'short_name' => 'required|string|max:255' ,
        ]);

		Unit::create([
			'unit_name'=>$request->unit_name ,
            'short_name'=>$request->short_name,


		]);

        return redirect()->route('units.index')->with('success', 'Unit created successfully.');
    }  
    

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $unit= Unit::where('id',$id)->first();
        return view('units.show',compact('unit'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
		$unit= Unit::where('id',$id)->first();
		return view('units.edit', compact('unit'));
	}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'unit_name' => 'required|string|max:255' ,
            'short_name' => 'required|string|max:255' 	
        ]);
        $unit= Unit::where('id',$id)->first();
        $unit->unit_name = $request->unit_name;
        $unit->short_name = $request->short_name;
       
        $unit->save();
        return redirect()->route('units.index')->with('success', 'Unit updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $unit = Unit::where('id',$id)->first();
        $unit -> delete();
       
		return response()->json(['status'=>'success','message'=>'Unit deleted successfully.']);
    }
}
