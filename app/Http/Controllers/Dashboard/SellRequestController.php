<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\SellRequest;
use Illuminate\Http\Request;

class SellRequestController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
       
        $sell_requests=SellRequest::with('sellImages')->latest()->paginate(9);
        
        return view('admin_dasboard.sell_requests.index',compact('sell_requests'));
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
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
    public function updateStatus( Request $request ,SellRequest $sell_request){
        $request->validate(['status'=>'required|in:1,0,2']);
        $sell_request->update(['status'=>$request->status]);


    return back()->with('success', 'Sell request status updated successfully.');

    }
}

 