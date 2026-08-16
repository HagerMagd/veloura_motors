<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\Advantage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AdvantageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $Advantages=Advantage::all();
        return view('admin_dasboard.advantages_section',compact('Advantages'));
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
        
        DB::beginTransaction();
        try {
            
       $Advantage=Advantage::findOrFail($id);
       $Advantage->update([ 
        'title'       => $request->title,
        'description' => $request->description,
        'icon'        => $request->icon,
        'status'      => $request->status,]);
       DB::commit();
       return redirect()->back()->with('success','Your Advantage Updateded Successfully !');
        } catch (\Throwable $th) {
            DB::rollBack();
            dd($th);
             return redirect()->back()->with('error','Try Again');
        }
    
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
