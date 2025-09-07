<?php

namespace App\Http\Controllers;

use App\Models\GroupModel;
use App\Models\ListFinalModel;
use Illuminate\Http\Request;

class GroupController extends Controller
{
   
    public function index()
    {

        $table = GroupModel::all();
        return view('groups.index',compact('table'));
    }

   

     public function AffichageGroupes(Request $request){
        return view('groups.create',compact('table'));
    
    }
    
    public function create(Request $request)
    {
        // Get the educational level filter from the request
            $table = GroupModel::all();
       
        return view('groups.create', compact('table'));
    }
        
    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        // Validate the incoming request
        $request->validate([
            'name_child' => 'required|string|max:255',
            'surname_child' => 'required|string|max:255',
            'group' => 'required|string|max:255',
            'Educational_level' => 'required|string|max:255',
            'email_child' => 'required|email|unique:children,email_child',
            'registration_number' => 'required|string|max:255',
        ]);

        // Create the child
        GroupModel::create($request->only([
            'child_id', 'name_child', 'surname_child', 'group', 
            'Educational_level', 'email_child', 'registration_number'
        ]));

        return redirect()->route('groups.index');
    }

  
    public function show($id)
    {
        $group=GroupModel::find($id);
        return view('groups.show', compact('group'));
    }

    public function edit($id)

    {
        $table=GroupModel::find($id);
        return view('groups.edit', compact('table'));
    }

    public function update(Request $request,$id)
    {
       GroupModel::find($id)->update($request->all());
        return redirect()->route('groups.index')->with('success', 'Groupe et informations mises à jour avec succès.');
    }
            
    public function destroy(GroupModel $child)
    {
        $child->delete();
        return redirect()->route('groups.index');
    }


   
}
