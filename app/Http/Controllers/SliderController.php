<?php

namespace App\Http\Controllers;

use App\Models\Slider;
use App\Models\QuickLink;
use Illuminate\Http\Request;

class SliderController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {

        $sliders = Slider::all();


        return view('dashboard.slider.index', compact('sliders'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('dashboard.slider.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        $request->validate([
            'title_ar' => 'required',
            'title_en' => 'required',
            'image' => 'required',
        ]);

        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images/sliders'), $imageName);

        Slider::create([
            'title_ar' => $request->title_ar,
            'title_en' => $request->title_en,
            'description_ar' => $request->description_ar,
            'description_en' => $request->description_en,
            'image' => $imageName,
            'is_active' => $request->has('is_active'),
        ]);

        return redirect()->route('dashboard.slider.index')->with('success', 'Slider created successfully.');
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
    public function edit(string $id)
    {
        $slider = Slider::findOrFail($id); // استرجاع السلايدر المحدد
        return view('dashboard.slider.edit', compact('slider')); // تمرير السلايدر إلى العرض
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $slider = Slider::findOrFail($id); // استرجاع السلايدر المحدد

        $request->validate([
            'title_ar' => 'required',
            'title_en' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg|max:2048',
        ]);

        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images/sliders'), $imageName);
            $slider->image = $imageName;
        }

        $slider->title_ar = $request->title_ar;
        $slider->title_en = $request->title_en;
        $slider->description_ar = $request->description_ar;
        $slider->description_en = $request->description_en;
        $slider->is_active = $request->has('is_active');
        $slider->save();

        return redirect()->route('dashboard.slider.index')->with('success', 'تم تحديث السلايدر بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
     $slider = Slider::findOrFail($id); // استرجاع السلايدر المحدد
    $slider->delete(); // حذف السلايدر

    return redirect()->route('dashboard.slider.index')->with('success', 'تم حذف السلايدر بنجاح.');
    }
}
