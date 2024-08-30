<?php

namespace App\Http\Controllers;

use App\Models\TempImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Session;

class UploadController extends Controller
{
    public function index()
    {
        return redirect('/');
        
    }
  
    public function store(Request $request)
    {
        //process upload from filepond
        $file = $request->file('image');
        $filename = hexdec(uniqid()) . '.' . $file->extension();
        Session::put('filename', $filename); //save session filename
        $file->storeAs('files/tmp/' . $filename);

        TempImage::create([
            'image' => $filename
        ]);
        
        return 'success';
    }


    public function destroy(TempImage $temporaryImage)
    {
        $namefile = Session::get('filename');

        $path = storage_path() . '/app/files/tmp/' . $namefile;
        if (File::exists($path)) {
            File::delete($path);

            TempImage::where([
                'image' => $namefile
            ])->delete();

            return 'success';
        }

        else {
            return 'not found';
        }
    }
}
