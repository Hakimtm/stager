<?php

namespace App\Http\Controllers;

use App\Models\ListFinalModel;
use App\Models\NoteModel;
use App\Models\SubjectsModel;
use App\Models\TeacherModel;
use Illuminate\Http\Request;

class NoteController extends Controller
{
    // عرض جميع النقاط في جدول داخل View
    public function index()
    {
        $notes = NoteModel::with(['child', 'subject', 'teacher'])->get();
        return view('notes.index', compact('notes'));
    }

    // عرض نموذج إضافة نقطة جديدة
    public function create()
    {
        $childs=ListFinalModel::all();
        $subjects = SubjectsModel::all();
        $teachers = TeacherModel::all();

        return view('notes.create', compact('childs', 'subjects', 'teachers'));
    }

    // حفظ النقطة الجديدة
    public function store(Request $request)
    {
        // $request->validate([
        //     'student_id' => 'required|exists:students,id',
        //     'subject_id' => 'required|exists:subjects,id',
        //     'note'       => 'required|numeric|min:0|max:20',
        //     'period'     => 'required|string',
        //     'year'       => 'required|string',
        //     'teacher_id' => 'nullable|exists:teachers,id',
        // ]);

        NoteModel::create($request->all());
        return redirect()->route('notes.index')->with('success', 'تمت إضافة النقطة بنجاح.');
    }

    // عرض تفاصيل نقطة واحدة
    public function show($id)
    {
        $note = NoteModel::with(['child', 'subject', 'teacher'])->findOrFail($id);
        return view('notes.show', compact('note'));
    }

    public function edit($id)
    {
        $note = NoteModel::findOrFail($id);
        $childs = ListFinalModel::all();
        $subjects = SubjectsModel::all();
        $teachers = TeacherModel::all();

        return view('notes.edit', compact('note', 'childs', 'subjects', 'teachers'));
    }

    // تحديث بيانات النقطة
    public function update(Request $request, $id)
    {
        $note = NoteModel::findOrFail($id);

        // يمكنك إضافة التحقق هنا حسب الحاجة
        // $request->validate([
        //     'student_id' => 'required|exists:students,id',
        //     'subject_id' => 'required|exists:subjects,id',
        //     'note'       => 'required|numeric|min:0|max:20',
        //     'period'     => 'required|string',
        //     'year'       => 'required|string',
        //     'teacher_id' => 'nullable|exists:teachers,id',
        // ]);

        $note->update($request->all());

        return redirect()->route('notes.index')->with('success', 'تم تحديث النقطة بنجاح.');
    }

    // حذف نقطة
    public function destroy($id)
    {
        $note = NoteModel::findOrFail($id);
        $note->delete();

        return redirect()->route('notes.index')->with('success', 'تم حذف النقطة.');
    }

    public function filterNote(Request $request)
    {
        $query = NoteModel::query();
    
        if ($request->filled('filterteacher')) {
            $teacherName = $request->filterteacher;
            
            // تقسيم الاسم إلى الاسم الأول والاسم الأخير إذا كان يحتوي على مسافة
            $nameParts = explode(' ', $teacherName);
    
            // إذا كان هناك أكثر من جزء للاسم، نقوم بالبحث في كل جزء
            if (count($nameParts) > 1) {
                $query->whereHas('teacher', function($q) use ($nameParts) {
                    $q->where('first_name', 'like', '%' . $nameParts[0] . '%')
                      ->where('last_name', 'like', '%' . $nameParts[1] . '%');
                });
            } else {
                // إذا كان الاسم مكونًا من جزء واحد فقط، نقوم بالبحث في الاسم الأول أو الأخير
                $query->whereHas('teacher', function($q) use ($teacherName) {
                    $q->where('first_name', 'like', '%' . $teacherName . '%')
                      ->orWhere('last_name', 'like', '%' . $teacherName . '%');
                });
            }
        }
    
        if ($request->filled('filtersubject')) {
            $query->whereHas('subject', function($q) use ($request) {
                $q->where('subject', 'like', '%' . $request->filtersubject . '%');
            });
        }
    
        $notes = $query->get();
    
        return view('notes.index', compact('notes'));
    }
    
 
}
