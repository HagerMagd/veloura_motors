<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Http\Requests\FrontEndRequests\SellCarRequest;
use App\Models\BookingRequest;
use App\Models\Brand;
use App\Models\Car;
use App\Models\Contact;
use App\Models\SellRequest;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $car_count = Car::count();
        $brand_count = Brand::count();
        $contact_count = Contact::count();
        $booking_count = BookingRequest::count();
        $latest_sell_car=SellRequest::latest()->take(5)->get();
        $latest_conntact=Contact::latest()->take(2)->get();
        $latest_booking=BookingRequest::latest()->take(2)->get();
        $latest_cars=Car::latest()->take(4)->get();
      
        return view('admin_dasboard.home', compact(
            'car_count',
            'brand_count',
            'contact_count',
            'booking_count',
            'latest_sell_car',
            'latest_conntact',
            'latest_booking',
            'latest_cars'
        ));
    }
}
