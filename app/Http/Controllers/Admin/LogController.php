<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Spatie\Activitylog\Models\Activity;

class LogController extends Controller
{
    public function index()
    {
        // Ambil data log terbaru beserta siapa pelakunya (causer)
        $logs = Activity::with('causer')->latest()->paginate(20);
        
        return view('admin.log.index', compact('logs'));
    }
}