<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\Jikan\JikanService;
use Illuminate\View\View;

class ImportController extends Controller
{
    public function index(JikanService $jikan): View
    {
        return view('admin.import.index');
    }
}
