<?php

namespace App\Http\Controllers;

use App\Models\LeadershipNews;
use Illuminate\Http\Request;

class LeadershipNewsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $news = LeadershipNews::all();
       return view('dashboard.leadershipnews.index', compact('news'));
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
            'content_ar' => 'required|string',
            'content_en' => 'required|string',
            'image' => 'required|image',
        ]);

        $imageName = time().'.'.$request->image->extension();
        $request->image->move(public_path('images/'), $imageName);



        LeadershipNews::create([
            'title_ar' => $request->title_ar,
            'title_en' => $request->title_en,
            'content_ar' => $request->content_ar,
            'content_en' => $request->content_en,
            'image' =>$imageName
        ]);

        return redirect()->route('dashboard.LeadershipNews.index')->with('success', 'تمت إضافة الفقرة بنجاح.');


    }


    public function show(LeadershipNews $leadershipNews)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LeadershipNews $leadershipNews)
    {

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $leadershipNews = LeadershipNews::findOrFail($id);


        $request->validate([
            'title_ar' => 'required|string|max:255',
            'title_en' => 'required|string|max:255',
            'content_ar' => 'required|string',
            'content_en' => 'required|string',
            'image' => 'nullable|image',
        ]);


        if ($request->hasFile('image')) {
            $imageName = time().'.'.$request->image->extension();
            $request->image->move(public_path('images'), $imageName);
            $leadershipNews->image = $imageName;
        }

        $leadershipNews->title_ar = $request->title_ar;
        $leadershipNews->title_en = $request->title_en;
        $leadershipNews->content_ar = $request->content_ar;
        $leadershipNews->content_en = $request->content_en;

        if ($request->hasFile('image')) {
            $imageName = $request->image->getClientOriginalName();
            $request->image->move(public_path('images/'), $imageName);
            $leadershipNews->image = 'images/' . $imageName;
        }

        $leadershipNews->save();

        return redirect()->route('dashboard.LeadershipNews.index')->with('success', 'تم تحديث الفقرة بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {

        $leadershipNews = LeadershipNews::findOrFail($id); // استرجاع السلايدر المحدد
        $leadershipNews->delete(); // حذف السلايدر


    return redirect()->route('dashboard.LeadershipNews.index')->with('success', 'تم حذف الفقرة بنجاح.');
    }
}
