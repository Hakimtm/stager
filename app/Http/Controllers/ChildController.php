<?php

namespace App\Http\Controllers;

use App\Models\ChildsModel;
use App\Models\ParentsModel;
use Illuminate\Http\Request;

class ChildController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $children = ChildsModel::all();
        return view('children.index', compact('children'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('children.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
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
    
        if ($childrenCount < 1) {
            $group = 'Groupe1';
        } elseif ($childrenCount < 2) {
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
             return redirect()->route('children.index')->with('success', 'ChildsModel created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(ChildsModel $child)
    {
        return view('children.show', compact('child'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ChildsModel $child)
    {
        return view('children.edit', compact('child'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ChildsModel $child)
    {
        $validated = $request->validate([
            'child_name' => 'required|string|max:255',
            'child_surname' => 'required|string|max:255',
            'child_birthdate' => 'required|date',
            'child_address' => 'required|string|max:255',
            'child_phone' => 'required|string|max:20',
            'child_email' => 'required|email|max:255',
        ]);

        $child->update($validated);

        return redirect()->route('children.index')->with('success', 'ChildsModel updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(ChildsModel $child)
    {
        $child->delete();
        return redirect()->route('children.index')->with('success', 'ChildsModel deleted successfully.');
    }
}
