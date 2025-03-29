<?php

namespace App\Http\Controllers;

use App\Models\OurServices;
use Illuminate\Http\Request;

class OurServicesController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $services = OurServices::all();
        return view('dashboard.ourservices.index', compact('services'));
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

        OurServices::create([
            'ask_ar' => $request->ask_ar,
            'ask_en' => $request->ask_en,
            'answer_ar' => $request->answer_ar,
            'answer_en' => $request->answer_en,
        ]);

        return redirect()->route('dashboard.ourservices.index')->with('success', 'تمت إضافة السؤال بنجاح.');
    }

    /**
     * Display the specified resource.
     */
    public function show(OurServices $ourServices)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $service = OurServices::findOrFail($id);
        return view('dashboard.ourservices.edit', compact('service'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $service = OurServices::findOrFail($id);

        $request->validate([
            'ask_ar' => 'required|string|max:255',
            'ask_en' => 'required|string|max:255',
            'answer_ar' => 'required|string',
            'answer_en' => 'required|string',
        ]);

        $service->update([
            'ask_ar' => $request->ask_ar,
            'ask_en' => $request->ask_en,
            'answer_ar' => $request->answer_ar,
            'answer_en' => $request->answer_en,
        ]);

        return redirect()->route('dashboard.ourservices.index')->with('success', 'تم تعديل السؤال بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $service = OurServices::findOrFail($id);
       $service->delete();

       return redirect()->route('dashboard.ourservices.index')->with('success', 'تم حذف السؤال بنجاح.');
    }
}
