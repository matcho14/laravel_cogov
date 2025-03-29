<?php

namespace App\Http\Controllers;

use App\Models\Introductionbody;
use Illuminate\Http\Request;

class IntroductionbodyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $introductionbodies= Introductionbody::all();
        return view('dashboard.introductionbody.index', compact('introductionbodies'));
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
        Introductionbody::create([
            'p_head_ar' => $request->p_head_ar,
            'p_head_en' => $request->p_head_en,
            'p_body_ar' => $request->p_body_ar,
            'p_body_en' => $request->p_body_en,


        ]);

        // Redirect back with a success message
        return redirect()->route('dashboard.introductionbody.index')->with('success', 'Office location added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Introductionbody $introductionbody)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Introductionbody $introductionbody)
    {
        $introductionbodies= Introductionbody::all();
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
        $locationBody = Introductionbody::findOrFail($id);

        // Update the record in the database
        $locationBody->update([
            'p_head_ar' => $request->p_head_ar,
            'p_head_en' => $request->p_head_en,
            'p_body_ar' => $request->p_body_ar,
            'p_body_en' => $request->p_body_en,
        ]);

        // Redirect back with a success message
        return redirect()->route('dashboard.introductionbody.index')->with('success', 'Office location updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $locationBody = Introductionbody::findOrFail($id);

    // Delete the record from the database
    $locationBody->delete();

    // Redirect back with a success message
    return redirect()->route('dashboard.introductionbody.index')->with('success', 'Office location deleted successfully.');
    }
}
