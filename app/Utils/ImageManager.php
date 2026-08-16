<?php

namespace App\Utils;

use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class ImageManager
{
    public static function uploadImages($images, $folder)
    {
        $paths = [];

        foreach ($images as $image) {

            $imageName = self::generateImageName($image);

            $path = self::storeImageInLocal($image, $folder, $imageName);

            $paths[] = $path;
        }




        return $paths;
    }
    public static function uploadImage($image, $folder)
    {

        $imageName = self::generateImageName($image);
        $path = self::storeImageInLocal($image, $folder, $imageName);
        return $path;
    }


    public static function generateImageName($image)
    {
        return Str::uuid() . '.' . $image->getClientOriginalExtension();
    }

    public static function storeImageInLocal($image, $folder, $imageName)
    {
        return $image->storeAs(
            $folder,
            $imageName,
            'uploads'
        );
    }


   public static function deleteimage($path)
{
    if (Storage::disk('uploads')->exists($path)) {
        Storage::disk('uploads')->delete($path);
    }
}
}
