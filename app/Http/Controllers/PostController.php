<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\TestController;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $myrequest)
    {
        // dd($myrequest->except(['name', 'age']));

        // return 'hello from posts.index';
        // return view('test');
        return redirect()->action([TestController::class, 'printName'], ['name' => 'hazem']);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return 'hello from posts.create';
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
