<?php

namespace App\Http\Controllers;

use App\Models\ChildsModel;
use App\Models\LocationModel;
use App\Models\ParentsModel;
use App\Models\WaitingList;
use Illuminate\Http\Request;

class RegistrationController extends Controller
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
        return view('registration.creare');
    }


    /**
     * Store the parent and child data.
     */
   // Dans votre méthode store du contrôleur
   public function store(Request $request)
   {

    //!empty($request->parents_email) ➔ يعني أن المستخدم كتب شيئًا في حقل الإيميل.

    if (!empty($request->parents_email)) {
        // المستخدم كتب إيميل، نقوم بالبحث عنه
        $emailExists = ChildsModel::where('parents_email', $request->parents_email)->exists();
    
        if ($emailExists) {
            // الإيميل موجود بالفعل
            return redirect()->back()->with('error', 'This email already exists!');
        }
    }
    
    // إذا لم يكتب إيميل أو لم يكن الإيميل موجودًا → نسمح له بالمرور
    
   
       $imagename = null;
       if ($request->hasFile('imager') && $request->file('imager')->isValid()) {
           $image = $request->file('imager');
           $imagename = time() . '.' . $image->getClientOriginalExtension();
           $image->storeAs('photos', $imagename, 'public');
       }
   
       do {
           $randomNumber = rand(10000, 99999);
           $registrationNumber = date('Ymd', strtotime($request->child_birthdate)) . $randomNumber;
       } while (ChildsModel::where('registration_number', $registrationNumber)->exists());
   
       $level = $request->Educational_level;
       $childrenCount = ChildsModel::where('Educational_level', $level)->count();
   
       if ($childrenCount < 20) {
           $group = 'Groupe1';
       } elseif ($childrenCount <40) {
           $group = 'Groupe2';
       } else {
           $group = 'Groupe3';
       }
   
       $child = ChildsModel::create([
        'child_name'          => $request->child_name,
        'child_surname'       => $request->child_surname,
        'child_birthdate'     => $request->child_birthdate,
        'child_address'       => $request->child_address,
        'child_email'         => $request->child_email,
        'Educational_level'   => $request->Educational_level, // tu le remplaces par $level si calculé ailleurs
        'registration_number' => $registrationNumber,
        'imager'              => $imagename,
        'date_registration'   => now()->addDays(15),
        'Group'               => $group, 
        'parents_name'        => $request->parents_name,
        'parents_surname'     => $request->parents_surname,
        'parents_address'     => $request->parents_address,
        'parents_phone'       => $request->parents_phone,
        'parents_email'       => $request->parents_email,
    ]);
       
       WaitingList::create([
           'child_id' => $child->id,
           'paid' => 0,
           'added_at' => $child->date_registration,
           'Educational_level' => $child->Educational_level,
       ]);
   
       
       return redirect()->route('registration.create')->with('success', 'Contact created successfully!');
   }
         
    /**
     * Display the specified resource.
     */
    public function show(LocationModel $locationModel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(LocationModel $locationModel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, LocationModel $locationModel)
    {
        //
    }

    /**.
    
     * Remove the specified resource from storage.
     */
    public function destroy(LocationModel $locationModel)
    {
        //
    }
}