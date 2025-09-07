<?php

namespace App\Http\Controllers;

use App\Models\Absence_recordModel;
use App\Models\ChildsModel;
use App\Models\ListFinalModel;
use App\Models\TeacherModel;
use Dom\ChildNode;
use Illuminate\Http\Request;

class Absence_recordController extends Controller
{
    public function index(Request $request)
    {
        $query = Absence_recordModel::with(['child', 'teacher']);
    
        // تصفية بالتاريخ إن وجد
        if ($request->filled('date')) {
            $query->whereDate('date', $request->date);
        }
    
        // تصفية بالبحث إن وجد
        if ($request->filled('search')) {
            $search = $request->search;
    
            $query->where(function ($q) use ($search) {
                // بحث عن الطفل حسب رقم التسجيل
                $q->whereHas('child', function ($childQuery) use ($search) {
                    $childQuery->where('registration_number', 'like', "%$search%");
                });
    
                // بحث عن الأستاذ حسب الاسم الكامل
                $q->orWhereHas('teacher', function ($teacherQuery) use ($search) {
                    $parts = explode(' ', $search, 2);
                    $first = $parts[0] ?? '';
                    $last = $parts[1] ?? '';
    
                    $teacherQuery->where(function ($tq) use ($first, $last) {
                        $tq->where('first_name', 'like', "%$first%");
                        if (!empty($last)) {
                            $tq->where('last_name', 'like', "%$last%");
                        }
                    });
                });
            });
        }
    
        // تنفيذ الاستعلام
        $absences = $query->orderBy('date', 'desc')->get();
    
        // إن لم توجد نتائج مع وجود بحث أو تاريخ، نعيد للمستخدم مع إشعار
        if (($request->filled('search') || $request->filled('date')) && $absences->isEmpty()) {
            return redirect()->back()->withInput()->with('success', 'لا توجد نتائج مطابقة لبحثك.');
        }
    
        return view('absences.index', compact('absences'));
    }
    


    public function create()
    {
        $students = ListFinalModel::all();
        $teachers = TeacherModel::all();
        return view('absences.create', compact('students', 'teachers'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'child_id' => 'nullable|exists:childs,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late',
            'note' => 'nullable|string',
            'warning' => 'boolean',
        ]);

        Absence_recordModel::create($validated);
        return redirect()->route('absences.index')->with('success', 'تم تسجيل الغياب بنجاح.');
    }

    public function show($id)
    {
        // $absence = Absence_recordModel::with(['child', 'teacher'])->findOrFail($id);
        // return view('absences.show', compact('absence'));
    }

    public function edit($id)
    {
        $absence = Absence_recordModel::findOrFail($id);
        $students = ChildsModel::all();
        $teachers = TeacherModel::all();
        return view('absences.edit', compact('absence', 'students', 'teachers'));
    }

    public function update(Request $request, $id)
    {
        $absence = Absence_recordModel::findOrFail($id);

        $validated = $request->validate([
            'student_id' => 'nullable|exists:childs,id',
            'teacher_id' => 'nullable|exists:teachers,id',
            'date' => 'required|date',
            'status' => 'required|in:present,absent,late',
            'note' => 'nullable|string',
            'warning' => 'boolean',
        ]);

        $absence->update($validated);
        return redirect()->route('absences.index')->with('success', 'تم التحديث بنجاح.');
    }

    public function destroy($id)
    {
        $absence = Absence_recordModel::findOrFail($id);
        $absence->delete();
        return redirect()->route('absences.index')->with('success', 'تم الحذف بنجاح.');
    }
}
