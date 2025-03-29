<?php

namespace App\Http\Controllers;

use App\Models\Sourcepagehead;
use Illuminate\Http\Request;

class SourcepageheadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $resourcesheads = Sourcepagehead::all();

        return view('dashboard.sourcepagehead.index', compact('resourcesheads'));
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


        Sourcepagehead::create([
            'title_ar' => $request->title_ar,
            'title_en' => $request->title_en,
            'description_ar' => $request->description_ar,
            'description_en' => $request->description_en,
            'image' => $imageName,
        ]);

        return redirect()->route('dashboard.sourcepagehead.index')->with('success', 'Location Head added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Sourcepagehead $sourcepagehead)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $locationsHead = Sourcepagehead::findOrFail($id);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $resourceshead = Sourcepagehead::findOrFail($id);

        $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate image
        ]);


        if ($request->hasFile('image')) {
            // Delete the old image
            if ($resourceshead->image && file_exists(public_path('images/' . $resourceshead->image))) {
                unlink(public_path('images/' . $resourceshead->image));
            }

            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images'), $imageName);
            $resourceshead->image = $imageName;
        }

        // Update other fields
        $resourceshead->update([
            'title_ar' => $request->title_ar,
            'title_en' => $request->title_en,
            'description_ar' => $request->description_ar,
            'description_en' => $request->description_en,
        ]);

        return redirect()->route('dashboard.sourcepagehead.index')->with('success', 'Locations Head updated successfully.');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $resourceshead = Sourcepagehead::findOrFail($id);

        // Delete the image file
        if ($resourceshead->image && file_exists(public_path('images/' . $resourceshead->image))) {
            unlink(public_path('images/' . $resourceshead->image));
        }

        $resourceshead->delete();

        return redirect()->route('dashboard.sourcepagehead.index')->with('success', 'Locations Head deleted successfully.');
    }
}
