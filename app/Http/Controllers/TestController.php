<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;

class TestController extends Controller
{
    public function test()
    {
        return view('test');
    }
    public function printName($name = 'Default name')
    {
        return "Welcom $name from function name";
    }
}
