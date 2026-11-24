<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\BookingRequest;
use App\Models\Car;
use Illuminate\Http\Request;

class BookingRequestsController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $book_requests=BookingRequest::latest()->paginate(9);
        return view('admin_dasboard.booking_requests.index',compact('book_requests'));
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
        // vs code 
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

    public function Showcar($id){
        $car=Car::with(['brand','booking_requests','carimages'])->findOrFail($id);
        $book_request = BookingRequest::findOrFail($id);
        return view('admin_dasboard.booking_requests.show_car',compact('car','book_request'));


    }
    public function approve($id){
        $booking=BookingRequest::findOrFail($id);
        $car=$booking->car;
        $already_reserved=$car->booking_requests()
        ->where('status','approved')
        ->where('id','!=',$booking->id)->exists();
        if($already_reserved){
              return redirect()-> back()->with('error', 'This car is already reserved.');

        }else{
            $booking->update(['status'=>'approved']);
              return redirect()-> back()->with('success', 'Booking request approved successfully');
        }
       
        

    }

    public function reject($id){
        $booking=BookingRequest::findOrFail($id);
         $booking->update(['status'=>'rejected']);
              return redirect()-> back()->with('success', 'Booking request reject ');

    }
}
