<?php

namespace App\Http\Controllers;

use App\Models\RecyclingRecord;
use Illuminate\Http\Request;

class RecyclingController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('recycling.recycling');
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
        $materialType = $request->input('material_type');
        $weight = $request->input('weight_kg');
        $photos = $request->file('photos');

        return redirect()->back();
    }

    /**
     * Display the specified resource.
     */
    public function show(RecyclingRecord $recyclingRecord)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RecyclingRecord $recyclingRecord)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RecyclingRecord $recyclingRecord)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RecyclingRecord $recyclingRecord)
    {
        //
    }
}
