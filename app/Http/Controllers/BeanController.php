<?php

namespace App\Http\Controllers;

use App\Models\Bean;

class BeanController extends Controller
{
    public function index()
    {
        $beans = Bean::all();

        return view('beans.index', compact('beans'));
    }
}
