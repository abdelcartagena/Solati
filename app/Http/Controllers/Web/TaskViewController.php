<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class TaskViewController extends Controller
{
    public function index()
    {
        return view('tasks.index');
    }
}