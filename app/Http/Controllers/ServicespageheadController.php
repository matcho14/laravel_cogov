<?php

namespace App\Http\Controllers;

use App\Models\Servicespagehead;
use Illuminate\Http\Request;

class ServicespageheadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $servicepageheads = Servicespagehead::all();

        return view('dashboard.servicepagehead.index', compact('servicepageheads'));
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
            'title_ar' => 'required|string',
            'title_en' => 'required|string',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'image' => 'required',
        ]);





        // Handle image upload
        $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('images'), $imageName);


        Servicespagehead::create([
            'title_ar' => $request->title_ar,
            'title_en' => $request->title_en,
            'description_ar' => $request->description_ar,
            'description_en' => $request->description_en,
            'image' => $imageName,
        ]);

        return redirect()->route('dashboard.servicepagehead.index')->with('success', 'Location Head added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Servicespagehead $servicespagehead)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Servicespagehead $servicespagehead)
    {
        $servicepageheads = Servicespagehead::all();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $servicepagehead = Servicespagehead::findOrFail($id);

        $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'image' => 'nullable|image', // Validate image
        ]);


        if ($request->hasFile('image')) {
            // Delete the old image
            if ($servicepagehead->image && file_exists(public_path('images/' . $servicepagehead->image))) {
                unlink(public_path('images/' . $servicepagehead->image));
            }

            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images'), $imageName);
            $servicepagehead->image = $imageName;
        }

        // Update other fields
        $servicepagehead->update([
            'title_ar' => $request->title_ar,
            'title_en' => $request->title_en,
            'description_ar' => $request->description_ar,
            'description_en' => $request->description_en,
        ]);

        return redirect()->route('dashboard.servicepagehead.index')->with('success', 'Locations Head updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $servicepagehead = Servicespagehead::findOrFail($id);

        // Delete the image file
        if ($servicepagehead->image && file_exists(public_path('images/' . $servicepagehead->image))) {
            unlink(public_path('images/' . $servicepagehead->image));
        }

        $servicepagehead->delete();

        return redirect()->route('dashboard.sourcepagehead.index')->with('success', 'Locations Head deleted successfully.');
    }
}
