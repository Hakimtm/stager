<?php

namespace App\Http\Controllers;

use App\Models\ChildsModel;
use App\Models\GroupModel;
use App\Models\GroupModeml;
use App\Models\ListFinalModel;
use App\Models\paiement_mensuelModel;
use App\Models\PayementMoisModel;
use App\Models\WaitingList;
use Carbon\Carbon;
use Illuminate\Http\Request;

class ListfinalController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $table=ListFinalModel::all();
        return view('admin.listfinal.index',compact('table'));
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
         $child = ChildsModel::find($request->input('child_id'));
     
         if (!$child) {
            return redirect()->back()->with('error', '❌ No children or parents found.');
        }
     
         $existing = ListFinalModel::where('registration_number', $child->registration_number)
                     ->first();
     
         if ($existing) {
            return redirect()->back()->with('info', '⚠️This child is already added.');
        }

        
     
ListFinalModel::create([
            'child_id'             => $child->id,
             'child_name'          => $child->child_name,
             'child_surname'       => $child->child_surname,
             'parents_name'        => $child->parents_name,
             'parents_surname'     => $child->parents_surname,
             'date_registration'   => Carbon::today(),
             'date_payment'        => Carbon::now(),
             'child_email'         => $child->child_email,
             'password'            => 'ecole1234',
             'Educational_level'   => $child->Educational_level,
             'registration_number' => $child->registration_number,
             'Group'               => $child->Group,
             'imager'              => $child->imager,
             'parents_phone'       => $child->parents_phone,
         ]);
     
         $waiting = WaitingList::where('child_id', $child->id)->first();
         if ($waiting) {
             $waiting->delete();
         }
        $currentMonth = Carbon::now()->format('Y-m');

         paiement_mensuelModel::create([
            'child_id' => $child->id,
            'child_name' => $child->child_name,
            'child_surname' => $child->child_surname,
            'parent_name' => $child->parents_name,
            'parent_surname' => $child->parents_surname,
            'image' => $child->imager,
            'phone' => $child->parents_phone,
            'registration_number'=>$child->registration_number,
            'Month' => $currentMonth,
            'mois_traite' => now()->toDateString(), // ✅ يعطي 2025-05-02
            'Paiement' => 0, 
            'status' => 'unpaid',
            'created_at' => now(), 
        ]);

        GroupModel::create([
            'name_child' => $child->child_name,
            'surname_child' => $child->child_surname,
            'group' => $child->Group,
            'Educational_level' => $child->Educational_level,
            'email_child' => $child->child_email,
            'registration_number' => $child->registration_number,
            'child_id' => $child->id,
        ]);

        return redirect()->back()->with('success', 'Contact created successfully!');
    }
          public function show($id)
    {
                $table=ListFinalModel::find($id);
                return view('admin.listfinal.show',compact('table'));
                // return redirect()->back()->with('success', 'Contact created successfully!');

    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}