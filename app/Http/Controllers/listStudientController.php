<?php

namespace App\Http\Controllers;

use App\Models\listStudientModel;
use App\Models\WaitingList;
use Illuminate\Http\Request;

class listStudientController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('listStudient.index');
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
    public function store(Request $request )
    {
        $table=WaitingList::find($request->id);
        
    }

    /**
     * Display the specified resource.
     */
    public function show(listStudientModel $listStudientModel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(listStudientModel $listStudientModel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, listStudientModel $listStudientModel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(listStudientModel $listStudientModel)
    {
        //
    }
}
