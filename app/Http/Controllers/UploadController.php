<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreUploadRequest;
use App\Models\Upload;

class UploadController extends Controller
{
    public function create()
    {
        return view('uploads.create');
    }

    public function store(StoreUploadRequest $request)
    {
        $validated = $request->validated();

        $file_path = $request->file('file')->store('uploads');

        Upload::create([
            'title' => $validated['title'],
            'file_path' => $file_path,
            'author' => $validated['author'],
        ]);

        return redirect('/');
    }
}
