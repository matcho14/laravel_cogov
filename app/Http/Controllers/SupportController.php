<?php

namespace App\Http\Controllers;

use App\Models\Support;
use Illuminate\Http\Request;

class SupportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $supportHeads = Support::all();
    return view('dashboard.support.index', compact('supportHeads'));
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
            'title_ar' => 'required',
            'title_en' => 'required',
            'description_ar' => 'required',
            'description_en' => 'required',
            'email_info_ar' => 'required',
            'email_info_en' => 'required',
            'image' => 'required',
        ]);





        // Handle image upload
        $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
        $request->file('image')->move(public_path('images'), $imageName);


        Support::create([
            'title_ar' => $request->title_ar,
            'title_en' => $request->title_en,
            'description_ar' => $request->description_ar,
            'description_en' => $request->description_en,
            'email_info_ar' => $request->email_info_ar,
            'email_info_en' => $request->email_info_en,

            'image' => $imageName,
        ]);

        return redirect()->route('dashboard.support.index')->with('success', 'Location Head added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Support $support)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Support $support)
    {
        $supportHeads = Support::all();
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {

        // dd($request->all());
        // Validate the incoming request
        $request->validate([
            'title_ar' => 'required|string',
            'title_en' => 'required|string',
            'description_ar' => 'nullable|string',
            'description_en' => 'nullable|string',
            'email_info_ar' => 'nullable|string',
            'email_info_en' => 'nullable|string',
            'image' => 'nullable|image',
        ]);


   // Retrieve the specific record
   $supportHead = Support::findOrFail($id);


   if ($request->hasFile('image')) {
    $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
    $request->file('image')->move(public_path('images'), $imageName);
    $supportHead->image = $imageName; // Update the image
}


    // Update the record in the database
    $supportHead->update([
        'title_ar' => $request->title_ar,
        'title_en' => $request->title_en,
        'description_ar' => $request->description_ar,
        'description_en' => $request->description_en,
        'email_info_ar' => $request->email_info_ar,
        'email_info_en' => $request->email_info_en,
        'image' => $supportHead->image, // Keep the old image if no new image is uploaded
    ]);

    // Redirect back with a success message
    return redirect()->route('dashboard.support.index')->with('success', 'تم تعديل البيانات بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $supportHead = Support::findOrFail($id);

        // Delete the image file
        if ($supportHead->image && file_exists(public_path('images/' . $supportHead->image))) {
            unlink(public_path('images/' . $supportHead->image));
        }

        $supportHead->delete();

        return redirect()->route('dashboard.support.index')->with('success', 'Locations Head deleted successfully.');
    }
}
