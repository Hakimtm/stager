<?php

namespace App\Http\Controllers;

use App\Models\SubjectsModel;
use Illuminate\Http\Request;

class SubjectsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $groupedSubjects = SubjectsModel::all()->groupBy('level');
    
        return view('subjects.index', compact('groupedSubjects'));
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('subjects.create');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'level' => 'required|string|max:255',
            'core_subjects' => 'nullable|string',
            'additional_subjects' => 'nullable|string',
        ]);
    
        $level = $request->level;
    
        // تحويل النص إلى array بعد إزالة الفراغات الفاصلة
        $coreSubjects = array_filter(array_map('trim', explode(',', $request->core_subjects)));
        $additionalSubjects = array_filter(array_map('trim', explode(',', $request->additional_subjects)));
    
        foreach ($coreSubjects as $subject) {
            SubjectsModel::create([
                'level' => $level,
                'subject' => $subject,
                'type' => 'core',
            ]);
        }
    
        foreach ($additionalSubjects as $subject) {
            SubjectsModel::create([
                'level' => $level,
                'subject' => $subject,
                'type' => 'additional',
            ]);
        }
    
        return redirect()->route('subjects.index')->with('success', 'تمت إضافة المواد بنجاح!');
    }
    


    /**
     * Display the specified resource.
     */
    public function show(SubjectsModel $subjectsModel)
    {
        //return view('subjects.show', compact('subject'));

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $subject=SubjectsModel::find($id);
        return view('subjects.edit', compact('subject'));

    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'level' => 'required|string|max:255',
            'subject' => 'required|string|max:255',
            'type' => 'required|in:core,additional',
        ]);
    
        $subject = SubjectsModel::findOrFail($id);
        $subject->update([
            'level' => $request->level,
            'subject' => $request->subject,
            'type' => $request->type,
        ]);
    
        return redirect()->route('subjects.index')->with('success', 'تم تحديث المادة الدراسية بنجاح!');
    }
    
        
    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        SubjectsModel::find($id)->delete();
        return redirect()->route('subjects.index')->with('success', 'تم حذف المادة الدراسية بنجاح!');

    }
}
