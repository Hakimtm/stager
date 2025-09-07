<?php

namespace App\Http\Controllers;

use App\Models\Absence_recordModel;
use App\Models\AbsenceHistoriqueModel;
use App\Models\AdminModel;
use App\Models\ChildsModel;
use App\Models\ContactModel;
use App\Models\GroupModel;
use App\Models\ListFinalModel;
use App\Models\NoteModel;
use App\Models\paiement_mensuelModel;
use App\Models\PayementMoisModel;
use App\Models\SubjectsModel;
use App\Models\TeacherModel;
use App\Models\WaitingList;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contact=ContactModel::count();
        $payement=PayementMoisModel::count();
        $listiscription=ChildsModel::count();
        $listfinal=ListFinalModel::count();
        $subject=SubjectsModel::count();
        $waiting=WaitingList::count();
        $teacher=TeacherModel::count();
        $absence=Absence_recordModel::count();
        $absencehistorique=AbsenceHistoriqueModel::count();
        $unpaidCount = paiement_mensuelModel::where('status', 'unpaid')->count();

        return view('admin.index',compact('absencehistorique','absence','teacher','contact','waiting','subject','listfinal','listiscription','payement','unpaidCount'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $email=$request->email;
        $password=$request->password;
        $verifier=AdminModel::where('email',$email)->where("password",$password)->first();
        if($verifier){
            return redirect()->route('admin.index');
        }
        else{
            return redirect()->back()->with('success','you have problem in email or password');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(AdminModel $adminModel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AdminModel $adminModel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AdminModel $adminModel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AdminModel $adminModel)
    {
        //
    }

    //------------------------Editeacher---------------------------------------------------------------------------

    public function editeacher($id){
        $editeteachers=TeacherModel::find($id);
        return view('admin.editteacher.editteacher',compact('editeteachers'));
    }


    //------------------------PostEditTeacher---------------------------------------------------------------------------

    public function postediteacher(Request $request,$id){
        // $imager=$request->file('imager');
        // $imagerDB=time().'.'.$imager->getClientOriginalExtension();
        // $imager->storeAs('photos',$imagerDB,'public');
        TeacherModel::find($id)->update(array_merge($request->all(),['password'=>$request->password]));
        return redirect()->route('teachers.index');
    }


    //------------------------ListNote---------------------------------------------------------------------------
    public function listnote(){
        $listnotechilds=NoteModel::all();
        return view('admin.listnote.index',compact('listnotechilds'));
    }

     //------------------------FilterListNote---------------------------------------------------------------------------

    public function filterlistNote(Request $request){
        $query = NoteModel::query();
    
        if ($request->filled('filterchild')) {
            $childName = $request->filterchild;
            
            // تقسيم الاسم إلى الاسم الأول والاسم الأخير إذا كان يحتوي على مسافة
            $nameParts = explode(' ', $childName);
    
            // إذا كان هناك أكثر من جزء للاسم، نقوم بالبحث في كل جزء
            if (count($nameParts) > 1) {
                $query->whereHas('child', function($q) use ($nameParts) {
                    $q->where('child_name', 'like', '%' . $nameParts[0] . '%')
                      ->where('child_surname', 'like', '%' . $nameParts[1] . '%');
                });
            } else {
                // إذا كان الاسم مكونًا من جزء واحد فقط، نقوم بالبحث في الاسم الأول أو الأخير
                $query->whereHas('child', function($q) use ($childName) {
                    $q->where('child_name', 'like', '%' . $childName . '%')
                      ->orWhere('child_surname', 'like', '%' . $childName . '%');
                });
            }
        }
    
    
        $listnotechilds = $query->get();
    
        return view('admin.listnote.index', compact('listnotechilds'));
    }


    //--------------------------FilterNotesChild----------------------------------------------------------------------------
    public function filterNotesChild(Request $request)
    {
        $query = NoteModel::query();
    
        if ($request->filled('registration_number')) {
            $registration_number = $request->registration_number;
    
            $query->whereHas('child', function($q) use ($registration_number) {
                $q->where('registration_number', 'like', '%' . $registration_number . '%');
            });
        }
    
        // نحمل العلاقات باش نخدمو عليهم فـ blade
        $registration_numbers = $query->with(['child', 'subject', 'teacher'])->get();
    
        return view('admin.Notechilds.index', compact('registration_numbers'));
    }
    
    //--------------------------NoteManagemetAdmin----------------------------------------------------------------------------

    public function notemanagemetAdmin(){
        $NoteManagementAdmin=NoteModel::all();
        return view('admin.NoteManagementAdmin.index',compact('NoteManagementAdmin'));
    }

    public function filternotemanagemetAdmin(Request $request){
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
    
        $NoteManagementAdmin = $query->get();
    
        return view('admin.NoteManagementAdmin.index', compact('NoteManagementAdmin'));
    }
}


