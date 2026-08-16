<?php

namespace App\Http\Controllers\Dashboard;

use App\Http\Controllers\Controller;
use App\Models\CarImage;
use App\Utils\ImageManager;
use Illuminate\Http\Request;

class CarImageController extends Controller
{
    public function destroy(CarImage $image)
{
    ImageManager::deleteimage($image->path);
    $image->delete();
    
    return back()->with(
        'success',
        'Image deleted successfully.'
    );
}
}
