<?php

namespace App\Http\Controllers;

use App\Models\Introductionhead;
use Illuminate\Http\Request;

class IntroductionheadController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

    $introductionheads = Introductionhead::all();

    return view('dashboard.introductionhead.index', compact('introductionheads'));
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
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'image' => 'required',
        ]);





        // Handle image upload
        $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('images'), $imageName);


        Introductionhead::create([
            'title_ar' => $request->title_ar,
            'title_en' => $request->title_en,
            'description_ar' => $request->description_ar,
            'description_en' => $request->description_en,
            'image' => $imageName,
        ]);

        return redirect()->route('dashboard.introductionhead.index')->with('success', 'Location Head added successfully.');

    }

    /**
     * Display the specified resource.
     */
    public function show(Introductionhead $introductionhead)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $locationsHead = Introductionhead::findOrFail($id);

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $locationsHead = Introductionhead::findOrFail($id);

        $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048', // Validate image
        ]);


        if ($request->hasFile('image')) {
            // Delete the old image
            if ($locationsHead->image && file_exists(public_path('images/' . $locationsHead->image))) {
                unlink(public_path('images/' . $locationsHead->image));
            }

            $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
            $request->file('image')->move(public_path('images'), $imageName);
            $locationsHead->image = $imageName;
        }

        // Update other fields
        $locationsHead->update([
            'title_ar' => $request->title_ar,
            'title_en' => $request->title_en,
            'description_ar' => $request->description_ar,
            'description_en' => $request->description_en,
        ]);

        return redirect()->route('dashboard.introductionhead.index')->with('success', 'Locations Head updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $locationsHead = Introductionhead::findOrFail($id);

        // Delete the image file
        if ($locationsHead->image && file_exists(public_path('images/' . $locationsHead->image))) {
            unlink(public_path('images/' . $locationsHead->image));
        }

        $locationsHead->delete();

        return redirect()->route('dashboard.introductionhead.index')->with('success', 'Locations Head deleted successfully.');
    }
}
