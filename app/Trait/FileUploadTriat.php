<?php

namespace App\Trait;
use Illuminate\Http\Request;
// use Request;

trait FileUploadTriat
{

    function uploadImage(Request $request, $inputName, $path = "/uploads")
    {
        if ($request->hasFile($inputName)) {
            $image = $request->{$inputName};
            $ext = $image->getClientOriginalExtension();
            $imageName = "madia_" . uniqid() . '.' . $ext;

            $image->move(public_path($path), $imageName);

            return $path.'/'.$imageName;
        }
    }
}