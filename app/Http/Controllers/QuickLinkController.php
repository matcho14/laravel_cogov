<?php
namespace App\Http\Controllers;
use App\Models\QuickLink;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class QuickLinkController extends Controller
{
    public function index()
    {
        $quickLinks = QuickLink::all();
        return view('dashboard.quick_links.index', compact('quickLinks'));
    }

    public function create()
    {

    }

    public function store(Request $request)
    {
        $quickLinks = QuickLink::all();
        $request->validate([
            'title_ar' => 'required',
            'title_en' => 'required',
            'url' => 'nullable',
        ]);

        QuickLink::create([
            'title_ar' => $request->title_ar,
            'title_en' => $request->title_en,
            'url' => $request->url,

        ]);

        return redirect()->route('dashboard.quick_links.index')->with('success', 'تم إضافة الرابط السريع بنجاح.');
    }

    public function edit($id)
    {
        $link = QuickLink::findOrFail($id);
        return view('dashboard.quick_links.edit', compact('link'));
    }

    public function update(Request $request, $id)
    {
        $quickLink = QuickLink::findOrFail($id);

        $request->validate([
            'title_ar' => 'required',
            'title_en' => 'required',
            'url' => 'nullable|url',
        ]);

        $quickLink->title_ar = $request->title_ar;
        $quickLink->title_en = $request->title_en;
        $quickLink->url = $request->url;

        $quickLink->save();

        return redirect()->route('dashboard.quick_links.index')->with('success', 'تم تحديث الرابط السريع بنجاح.');
    }

    public function destroy($id)
{
    $link = QuickLink::findOrFail($id);
    $link->delete();
    return redirect()->route('dashboard.quick_links.index')->with('success', 'Link deleted successfully');
}
}
