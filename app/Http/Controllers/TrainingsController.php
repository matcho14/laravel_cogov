<?php

namespace App\Http\Controllers;

use App\Models\trainings;
use Illuminate\Http\Request;

class TrainingsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $trainings = trainings::all();


        return view('dashboard.training.index', compact('trainings'));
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
        $validatedData = $request->validate([
            'title_ar' => 'required|string',
            'title_en' => 'required|string',
            'description_ar' => 'required|string',
            'description_en' => 'required|string',
            'image' => 'required|image',
        ]);

        // Handle image upload
        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $validatedData['image'] = $imageName;
        }

        trainings::create($validatedData);

        return redirect()->route('dashboard.training.index')->with('success', 'Training added successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(trainings $trainings)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $trainings = trainings::findOrFail($id); // استرجاع السلايدر المحدد
        return view('dashboard.training.edit', compact('trainings'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $training = trainings::findOrFail($id);
    $validatedData = $request->validate([
        'title_ar' => 'required|string',
        'title_en' => 'required|string',
        'description_ar' => 'required|string',
        'description_en' => 'required|string',
        'image' => 'nullable|image',
    ]);

    if ($request->hasFile('image')) {
        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images'), $imageName);
        $validatedData['image'] = $imageName;
    }

    $training->update($validatedData);

    return redirect()->route('dashboard.training.index')->with('success', 'Training updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $trainings = trainings::findOrFail($id);
        $trainings->delete(); //

        return redirect()->route('dashboard.training.index')->with('success', 'تم حذف السلايدر بنجاح.');
    }
}
