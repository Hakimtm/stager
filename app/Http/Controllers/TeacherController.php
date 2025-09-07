<?php

namespace App\Http\Controllers;

use App\Models\TeacherModel;
use Illuminate\Http\Request;

class TeacherController extends Controller
{
    // Afficher la liste des enseignants
    public function index()
    {
        $teachers = TeacherModel::all();
        return view('teachers.listindex', compact('teachers'));
    }

    // Afficher le formulaire de création
    public function create()
    {
        return view('teachers.create');
    }

    // Enregistrer un nouvel enseignant
    public function store(Request $request)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers',
            'subject' => 'required|string',
            'level' => 'required|string',
            'hire_date' => 'required|date',
        ]);
        $imager=$request->file('imager');
        $imagerDB=time().'.'.$imager->getClientOriginalExtension();
        $imager->storeAs('photos',$imagerDB,'public');
        TeacherModel::create(array_merge($request->all(),['password'=>'123','imager'=>$imagerDB]));

        return redirect()->route('teachers.index')->with('success', 'Enseignant ajouté avec succès.');
    }

    // Afficher un enseignant spécifique
    public function show(TeacherModel $teacher)
    {
        return view('teachers.show', compact('teacher'));
    }

    // Afficher le formulaire d’édition
    public function edit(TeacherModel $teacher)
    {
        return view('teachers.edit', compact('teacher'));
    }

    // Mettre à jour un enseignant
    public function update(Request $request, TeacherModel $teacher)
    {
        $request->validate([
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'email' => 'required|email|unique:teachers,email,' . $teacher->id,
            'subject' => 'required|string',
            'level' => 'required|string',
            'hire_date' => 'required|date',
        ]);

        $imager=$request->file('imager');
        $imagerDB=time().'.'.$imager->getClientOriginalExtension();
        $imager->storeAs('photos',$imagerDB,'public');
        $teacher->update(array_merge($request->all(),['password'=>$request->password,'imager'=>$imagerDB]));

        return redirect()->route('loginchild.create')->with('success', 'Enseignant mis à jour avec succès.');
    }

    // Supprimer un enseignant
    public function destroy(TeacherModel $teacher)
    {
        $teacher->delete();
        return redirect()->route('teachers.index')->with('success', 'Enseignant supprimé avec succès.');
    }

}
