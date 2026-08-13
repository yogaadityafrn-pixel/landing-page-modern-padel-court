<?php

namespace App\Http\Controllers;

use App\Models\Field; // Robot untuk mengambil data lapangan dari database
use Illuminate\Http\Request;

class FieldController extends Controller
{
    public function index()
    {
        // 1. Ambil semua data lapangan dari database
        $fields = Field::all();

        // 2. Lempar data tersebut ke tampilan 'welcome.blade.php'
        return view('welcome', compact('fields'));
    }
}