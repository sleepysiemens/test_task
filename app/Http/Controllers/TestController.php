<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;

class TestController extends Controller
{
    public function index()
    {
        $test = Activity::withParents()->where('id', 8)->first();
        dd($test);
    }
}
