<?php

namespace App\Http\Controllers;

use App\Models\AdminModel;
use App\Models\ListFinalModel;
use App\Models\LoginChildModel;
use App\Models\TeacherModel;
use Illuminate\Http\Request;

class LoginChildController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
{
    // صفحة الفورم
    return view('login.create');
}

public function store(Request $request)
{
    $email = $request->email;
    $password = $request->password;

    $child = ListFinalModel::where('child_email', $email)
                           ->where('password', $password)
                           ->first();
    $teacher=TeacherModel::where('email',$email)->where('password',$password)->first();
    $admin=AdminModel::where('email',$email)->where('password',$password)->exists();
    if ($child) {
        // عرض معلومات الطفل في صفحة index فقط عند التحقق
        return view('login.index', ['child' => $child])
               ->with('success', 'تم تسجيل الدخول بنجاح');
    }
    // elseif($teacher){
    //     // return view('teachers.index',['teacher' => $teacher]);
    //     return redirect()->route('teachers.index')->with(compact('teacher'));
    // }
    if ($teacher) {
        return view('teachers.index', ['teacher' => $teacher])
               ->with('success', 'Welcome Teacher');
    }
    elseif($admin){
        return redirect()->route('admin.index');

    }

    // رجوع إلى الفورم مع رسالة الخطأ
    return redirect()->route('loginchild.create')->with('error', 'Les informations de connexion sont incorrectes');
}

    /**
     * Display the specified resource.
     */
    public function show(LoginChildModel $LoginChildModel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $edits=ListFinalModel::find($id);
        return view('login.edit',compact('edits'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
{
    $child = ListFinalModel::find($id);
    $child->update([
        'password' => $request->password,
        'child_email' => $request->email,
    ]);

    return redirect()->route('loginchild.create')->with('success', '✅ Password updated successfully');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy(LoginChildModel $LoginChildModel)
    {
        //
    }
}
