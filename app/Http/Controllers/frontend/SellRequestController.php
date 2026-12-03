<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Http\Requests\FrontEndRequests\SellCarRequest;
use App\Models\Admin;
use App\Models\SellRequest;
use App\Notifications\NewCarRequestNotification;
use App\Utils\ImageManager;
use App\Utils\ImageManeger;
use App\Utils\ImagesManger;
use App\utlis\ImageManeger as UtlisImageManeger;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;


class SellRequestController extends Controller
{
    public function index() {}


    public function store(SellCarRequest $request)
    {
        DB::beginTransaction();

        try {

            $data = $request->validated();

            $data['user_id'] = auth()->id();

            unset($data['images']);

            $sellcar = SellRequest::create($data);

            if ($request->hasFile('images')) {

                $images = ImageManager::uploadImages(
                    $request->images,
                    'sellcars'
                );

                foreach ($images as $image) {
                    $sellcar->sellImages()->create([
                        'image_path' => $image
                    ]);
                }
            }

            DB::commit();
            $admin = Admin::first();
            if ($admin) {
                $admin->notify(new NewCarRequestNotification($sellcar));
            }

            return redirect()->back()->with(
                'success',
                'Your request has been successfully received'
            );
        } catch (\Throwable $th) {

            DB::rollBack();

            dd($th->getMessage());
        }
    }
}
