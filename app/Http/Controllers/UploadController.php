<?php

namespace App\Http\Controllers;

class UploadController extends Controller
{
    public function create()
    {
        return view('uploads.create');
    }

    public function store()
    {
        //
    }
}
