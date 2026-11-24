<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Http\Requests\UserDashboard\UpdateSellCarRequest;
use App\Models\SellRequest;
use App\Utils\ImageManager;
use Illuminate\Http\Request;


class DashboardController extends Controller
{
    public function index()
    {
        return view('user_dashboard.index');
    }
    public function Booking()
    {
        return view('user_dashboard.Booking');
    }
    public function sellRequest()
    {
        return view('user_dashboard.sell');
    }

    public function carDetails($id)
    {
        $sell_car = SellRequest::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        return view('user_dashboard.sell_car_details', compact('sell_car'));
    }

    public function Delete($id)
    {
        $sell_car = SellRequest::where('id', $id)->where('user_id', auth()->id())->firstOrFail();
        if (!$sell_car->sellImages == null) {
            foreach ($sell_car->sellImages as $image) {
                ImageManager::deleteimage($image->image_path);
            }
        }
        if ($sell_car->delete()) {
            return redirect()->route('dashboard.user.sell')->with('success', 'Your Request Has Been Deleteded Successfully ! ');
        } else {
            return redirect()->back()->with('error', 'please Try Again ! ');
        }
    }
    public function edit($id)
    {
        $sell_car = SellRequest::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 0)
            ->firstOrFail();
        return view('user_dashboard.edit_sell_request', compact('sell_car'));
    }

    public function updata(UpdateSellCarRequest $request, $id)
    {


        $sell_car = SellRequest::where('id', $id)
            ->where('user_id', auth()->id())
            ->where('status', 0)
            ->firstOrFail();



        //update vehicle information
        $sell_car->update([
            'car_name'     => $request->car_name,
            'car_brand'    => $request->car_brand,
            'year'         => $request->year,
            'maileage'     => $request->maileage,
            'transmission' => $request->transmission,
            'fuel_type'    => $request->fuel_type,
            'price'        => $request->price,
            'message'      => $request->message,
        ]);
        //delete selected old images
        if ($request->filled('deleted_images')) {
            $deleted_images = explode(',', $request->deleted_images);
            $images = $sell_car->sellImages()->whereIn('id', $deleted_images)->get();
            foreach ($images as $image) {
                ImageManager::deleteimage($image->image_path);
                $image->delete();
            }
        }
        //add new images
        if ($request->hasFile('image_path')) {

            $new_images = ImageManager::uploadImages(
                $request->file('image_path'),
                'sellcars'
            );

            foreach ($new_images as $image_path) {

                $sell_car->sellImages()->create([
                    'image_path' => $image_path
                ]);
            }
        }

        return redirect()->route('dashboard.user.sell')->with('success', 'Sell request updated successfully.');
    }
}
