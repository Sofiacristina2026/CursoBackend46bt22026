<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\AccessLog;
use Illuminate\View\View;

class AcessoController extends Controller
{
    public function index(): View
    {
        return view('admin.acessos', [
            'acessos' => AccessLog::with('user:id,name,email')->latest('created_at')->paginate(25),
        ]);
    }
}
