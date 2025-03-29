<?php

namespace App\Http\Controllers;

use App\Models\OfficesLocationBody;
use Illuminate\Http\Request;

class OfficesLocationBodyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $locationsbodies= OfficesLocationBody::all();
        return view('dashboard.locations_body.index', compact('locationsbodies'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validate the incoming request

    $request->validate([
        'office_name_ar' => 'required',
        'office_name_en' => 'required',
        'address_ar' => 'required',
        'address_en' => 'required',
        'phone' => 'required',
        'email' => 'required',
    ]);

    // Store the data in the database
    OfficesLocationBody::create([
        'office_name_ar' => $request->office_name_ar,
        'office_name_en' => $request->office_name_en,
        'address_ar' => $request->address_ar,
        'address_en' => $request->address_en,
        'phone' => $request->phone,
        'email' => $request->email,
    ]);

    // Redirect back with a success message
    return redirect()->route('dashboard.locations_body.index')->with('success', 'Office location added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(OfficesLocationBody $officesLocationBody)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $locationBody = OfficesLocationBody::findOrFail($id);
        return view('dashboard.locations_body.edit', compact('locationBody'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id )
    {
        $request->validate([
            'office_name_ar' => 'required|string|max:255',
            'office_name_en' => 'required|string|max:255',
            'address_ar' => 'required|string|max:255',
            'address_en' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|max:255',
        ]);

        // Retrieve the specific office location by ID
        $locationBody = OfficesLocationBody::findOrFail($id);

        // Update the record in the database
        $locationBody->update([
            'office_name_ar' => $request->office_name_ar,
            'office_name_en' => $request->office_name_en,
            'address_ar' => $request->address_ar,
            'address_en' => $request->address_en,
            'phone' => $request->phone,
            'email' => $request->email,
        ]);

        // Redirect back with a success message
        return redirect()->route('dashboard.locations_body.index')->with('success', 'Office location updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id )
    {
         // Retrieve the specific office location by ID
    $locationBody = OfficesLocationBody::findOrFail($id);

    // Delete the record from the database
    $locationBody->delete();

    // Redirect back with a success message
    return redirect()->route('dashboard.locations_body.index')->with('success', 'Office location deleted successfully.');
    }
}
