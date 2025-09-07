<?php

namespace App\Http\Controllers;

use App\Models\ContactModel;
use Illuminate\Auth\Events\Validated;
use Illuminate\Http\Request;

class ContactController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contacts=ContactModel::all();
        return view('contact.index',compact('contacts'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('contact.creare');

    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',        // تحقق من وجود الاسم والتأكد من أنه نص
            'email' => 'nullable|email',  // البريد الإلكتروني غير إلزامي
            'phone'=>'required',
            'messager' => 'required|string',            // تحقق من وجود الرسالة وتأكد من أنها نص
        ]);
        ContactModel::create($request->all());
        return redirect()->back()->with('success', 'Contact created successfully!');
    }

    /**
     * Display the specified resource.
     */
    public function show(ContactModel $contactModel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(ContactModel $contactModel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, ContactModel $contactModel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        ContactModel::find($id)->delete();
        return redirect()->route('contact.index');
    }
}
