<?php

namespace App\Http\Controllers;

use App\Models\Todolist;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TodolistController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $datas = Todolist::all();
        return view('home',['datas'=>$datas,'isEdit'=>false]);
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
        $name = $request->input('name');
        $todo = new todolist();
        $todo->name = $name;
        $todo->save();
        return redirect('/');
    }

    /**
     * Display the specified resource.
     */
    public function show(Todolist $todolist)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Todolist $todolist)
    {
        $row = DB::table('todolists')->where('id', $todolist)->first();
        return view('edit',[
            'id'=>$todolist,
            'name'=>$row->name
            ]);
        
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Todolist $todolist)
    {
        $username =  $request->input('edit-name');
        $id = $request->input('edit-id');

        DB::table('todolists')-> where('id', $id)->update([
            'name'=>$username
        ]);
        return redirect()->route('index.home');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Todolist $todolist)
    {
            DB::table('todolists')->delete($todolist);
    return redirect()->route('index.home');

    }
}
