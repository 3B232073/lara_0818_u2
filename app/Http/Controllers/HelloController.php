<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HelloController extends Controller
{
    public function index($name = 'Everybody')
    {
        $data = ['name' => $name];
        return view('hello.index', $data);
    }

}
