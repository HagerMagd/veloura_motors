<?php
namespace App\Http\Controllers\Frontend;
use App\Http\Controllers\Controller;
use App\Models\BookingRequest;
use App\Models\Car;
use Illuminate\Http\Request;

class BookingRequestController extends Controller
{
    public function store(Request $request, $id)
    {
        
        $validated = $request->validate([
            'messege' => ['nullable', 'string', 'max:2000'],
        ]);

        $car = Car::findOrFail($id);

      BookingRequest::create([
            'car_id' => $car->id,
            'user_id' => auth()->id(),
            'messege' => $validated['messege'] ?? null,
            'status' => 'pending',
        ]);
        return back()->with(
            'success',
            'Your booking request has been submitted successfully.'
        );
    }
}


