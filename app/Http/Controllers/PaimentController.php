<?php

namespace App\Http\Controllers;

use App\Models\ChildsModel;
use App\Models\ListFinalModel;
use App\Models\paiement_mensuelModel;
use App\Models\PaymentModel;
use Illuminate\Http\Request;

class PaimentController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $table=paiement_mensuelModel::all();
        return view('payement.index',compact('table'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('payemnt.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $child = ListFinalModel::find($request->input('child_id'));
    
        if (!$child) {
            return redirect()->back()->with('error', 'الطفل غير موجود.');
        }
        PaymentModel::create([
            'child_id'             => $child->id,
            'child_name'    => $child->child_name,
            'child_surname' => $child->child_surname,
            'parent_name'   => $child->parents_name,
            'parent_surname'=> $child->parents_surname,
            'image'         => $child->imager,
            'registration_number'=> $child->registration_number,
            'phone'         => $child->parents_phone,
            'Paiement'      => $request->input('Paiement'),
            'status'    => $request->input('status'),
            'Month'         => $request->input('Month')
        ]);
    
        return redirect()->route('payement.index')->with('success', 'تم تسجيل الدفع بنجاح.');
    }
        
/**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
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
