<?php

namespace App\Http\Controllers;

use App\Models\Faq;
use Illuminate\Http\Request;

class FaqController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $faqs = Faq::all();
        return view('dashboard.faq.index', compact('faqs'));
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

        Faq::create([
            'ask_ar' => $request->ask_ar,
            'ask_en' => $request->ask_en,
            'answer_ar' => $request->answer_ar,
            'answer_en' => $request->answer_en,
        ]);

        return redirect()->route('dashboard.faq.index')->with('success', 'تمت إضافة السؤال بنجاح.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Faq $faq)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit( $id)
    {
        $faqs = Faq::findOrFail($id);
        return view('dashboard.faq.edit', compact('faqs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $id)
    {
        $faqs = Faq::findOrFail($id);

        $request->validate([
            'ask_ar' => 'required|string|max:255',
            'ask_en' => 'required|string|max:255',
            'answer_ar' => 'required|string',
            'answer_en' => 'required|string',
        ]);

        $faqs->update([
            'ask_ar' => $request->ask_ar,
            'ask_en' => $request->ask_en,
            'answer_ar' => $request->answer_ar,
            'answer_en' => $request->answer_en,
        ]);

        return redirect()->route('dashboard.faq.index')->with('success', 'تم تعديل السؤال بنجاح.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
        $faq = Faq::findOrFail($id);
        $faq->delete();

        return redirect()->route('dashboard.resources.index')->with('success', 'تم حذف السؤال بنجاح.');
    }
}
