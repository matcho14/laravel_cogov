<?php

namespace App\Http\Controllers;

use App\Models\Sourcepagebody;
use Illuminate\Http\Request;

class SourcepagebodyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $sourcepagebodies= Sourcepagebody::all();
        return view('dashboard.sourcepagebody.index', compact('sourcepagebodies'));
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
        $request->validate([
            'p_head_ar' => 'required',
            'p_head_en' => 'required',
            'p_body_ar' => 'required',
            'p_body_en' => 'required',

        ]);

        // Store the data in the database
        Sourcepagebody::create([
            'p_head_ar' => $request->p_head_ar,
            'p_head_en' => $request->p_head_en,
            'p_body_ar' => $request->p_body_ar,
            'p_body_en' => $request->p_body_en,


        ]);

        // Redirect back with a success message
        return redirect()->route('dashboard.sourcepagebody.index')->with('success', 'Office location added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sourcepagebody $sourcepagebody)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Sourcepagebody $sourcepagebody)
    {
        $sourcepagebodies= Sourcepagebody::all();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id )
    {
        $request->validate([
            'p_head_ar' => 'required',
             'p_head_en' => 'required',
             'p_body_ar' => 'required',
             'p_body_en' => 'required',
         ]);

         // Retrieve the specific office location by ID
         $sourcepagebodie = Sourcepagebody::findOrFail($id);

         // Update the record in the database
         $sourcepagebodie->update([
             'p_head_ar' => $request->p_head_ar,
             'p_head_en' => $request->p_head_en,
             'p_body_ar' => $request->p_body_ar,
             'p_body_en' => $request->p_body_en,
         ]);

         // Redirect back with a success message
         return redirect()->route('dashboard.sourcepagebody.index')->with('success', 'Office location updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $sourcepagebodie = Sourcepagebody::findOrFail($id);

        // Delete the record from the database
        $sourcepagebodie->delete();

        // Redirect back with a success message
        return redirect()->route('dashboard.sourcepagebody.index')->with('success', 'Office location deleted successfully.');
    }
}
