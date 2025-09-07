<?php

namespace App\Http\Controllers;

use App\Models\AccontUserModel;
use Illuminate\Http\Request;

class AccontUserController extends Controller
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
        return view('accountuser.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(AccontUserModel $accontUserModel)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(AccontUserModel $accontUserModel)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, AccontUserModel $accontUserModel)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(AccontUserModel $accontUserModel)
    {
        //
    }
}
