<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Basurero;

class BasureroController extends Controller
{
    public function index()
    {
        $basureros = Basurero::with('user')->orderBy('created_at','desc')->get();
        return view('admin.basureros.index', compact('basureros'));
    }
}
