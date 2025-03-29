<?php

namespace App\Http\Controllers;

use App\Models\OurResources;
use Illuminate\Http\Request;

class OurResourcesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $resources = OurResources::all();
        return view('dashboard.resources.index', compact('resources'));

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
            'ask_ar' => 'required|string|max:255',
            'ask_en' => 'required|string|max:255',
            'answer_ar' => 'required|string',
            'answer_en' => 'required|string',
        ]);

        OurResources::create([
            'ask_ar' => $request->ask_ar,
            'ask_en' => $request->ask_en,
            'answer_ar' => $request->answer_ar,
            'answer_en' => $request->answer_en,
        ]);

        return redirect()->route('dashboard.resources.index')->with('success', 'تمت إضافة السؤال بنجاح.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $resource = OurResources::findOrFail($id);
        return view('dashboard.resources.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $resource = OurResources::findOrFail($id);

        $request->validate([
            'ask_ar' => 'required|string|max:255',
            'ask_en' => 'required|string|max:255',
            'answer_ar' => 'required|string',
            'answer_en' => 'required|string',
        ]);

        $resource->update([
            'ask_ar' => $request->ask_ar,
            'ask_en' => $request->ask_en,
            'answer_ar' => $request->answer_ar,
            'answer_en' => $request->answer_en,
        ]);

        return redirect()->route('dashboard.resources.index')->with('success', 'تم تعديل السؤال بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
        $resource = OurResources::findOrFail($id);
        $resource->delete();

        return redirect()->route('dashboard.resources.index')->with('success', 'تم حذف السؤال بنجاح.');
    }
}
