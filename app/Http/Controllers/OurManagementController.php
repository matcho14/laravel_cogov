<?php

namespace App\Http\Controllers;

use App\Models\our_management;
use Illuminate\Http\Request;

class OurManagementController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $managers = our_management::all();


        return view('dashboard.management.index', compact('managers'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.management.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'name_ar' => 'required',
            'name_en' => 'required',
            'job_title_ar' => 'required',
            'job_title_en' => 'required',
            'image' => 'required',
        ]);

        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images/'), $imageName);

        our_management::create([
            'name_ar' => $request->name_ar,
            'name_en' => $request->name_en,
            'job_title_ar' => $request->job_title_ar,
            'job_title_en' => $request->job_title_en,
            'image' => $imageName,

        ]);

        return redirect()->route('dashboard.management.index')->with('success', 'manger created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(our_management $our_management)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $manager = our_management::findOrFail($id); // استرجاع السلايدر المحدد
        return view('dashboard.management.edit', compact('manager')); // تمرير السلايدر إلى العرض
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {

        $manager = our_management::findOrFail($id); // استرجاع السلايدر المحدد

        // $request->validate([
        //     'name_ar' => 'required',
        //     'name_en' => 'required',
        //     'job_title_ar' => 'required',
        //     'job_title_en' => 'required',
        //     'image' => 'required',
        // ]);
        $validatedData = $request->validate([
            'name_ar' => 'required|string',
            'name_en' => 'required|string',
            'job_title_ar' => 'required|string',
            'job_title_en' => 'required|string',
            'image' => 'nullable|image',
        ]);

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $manager->image = $imageName;
        }

        $manager->update($validatedData);

        // $manager->name_ar = $request->name_ar;
        // $manager->name_en = $request->name_en;
        // $manager->job_title_ar = $request->job_title_ar;
        // $manager->job_title_en = $request->job_title_en;
        // $manager->image = $imageName;

        // $manager->save();

        return redirect()->route('dashboard.management.index')->with('success', 'تم تحديث السلايدر بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $manager = our_management::findOrFail($id); // استرجاع السلايدر المحدد
        $manager->delete(); // حذف السلايدر

        return redirect()->route('dashboard.management.index')->with('success', 'تم حذف السلايدر بنجاح.');
    }
}
