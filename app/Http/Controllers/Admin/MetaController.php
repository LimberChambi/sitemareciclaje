<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Meta;

class MetaController extends Controller
{
    public function index()
    {
        $metas = Meta::all();
        return view('admin.metas.index', compact('metas'));
    }
}
