<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\ourlocation_head;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OurLocationHeadController extends Controller
{
    public function index()
    {
        $ourlocation_head = ourlocation_head::all();
        return view('dashboard.our_location.index', compact('ourlocation_head'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title_ar' => 'required',
            'title_en' => 'required',
            'description_ar' => 'required',
            'description_en' => 'required',
            'image' => 'required|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
            $validated['image'] = $imageName;
        }

        ourlocation_head::create($validated);

        return redirect()->route('dashboard.ourlocation_head.index')->with('success', 'Location added successfully');
    }

    public function update(Request $request, $id)
    {
        $location = ourlocation_head::findOrFail($id);

        $validated = $request->validate([
            'title_ar' => 'required',
            'title_en' => 'required',
            'description_ar' => 'required',
            'description_en' => 'required',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        if ($request->hasFile('image')) {
            // Delete old image
            if ($location->image && file_exists(public_path('images/' . $location->image))) {
                unlink(public_path('images/' . $location->image));
            }

            $image = $request->file('image');
            $imageName = time() . '.' . $image->getClientOriginalExtension();
            $image->move(public_path('images'), $imageName);
            $validated['image'] = $imageName;
        }

        $location->update($validated);

        return redirect()->route('dashboard.ourlocation_head.index')->with('success', 'Location updated successfully');
    }

    public function destroy($id)
    {
        $location = ourlocation_head::findOrFail($id);

        if ($location->image && file_exists(public_path('images/' . $location->image))) {
            unlink(public_path('images/' . $location->image));
        }

        $location->delete();

        return redirect()->route('dashboard.ourlocation_head.index')->with('success', 'Location deleted successfully');
    }
}
