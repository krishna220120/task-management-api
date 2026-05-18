<?php

namespace App\Http\Controllers\API;

use Illuminate\Http\Request;

use App\Http\Controllers\Controller;
use App\Models\Task;
class ReportController extends Controller
{
    //
    public function index()
    {
        return response()->json([
          'total_tasks' => Task::count(),
           'pending_tasks' => Task::where('status', 'pending')->count(),
           'in_progress_tasks' => Task::where('status', 'in_progress')->count(),
           'completed_tasks' => Task::where('status', 'completed')->count(),
        ]);
    }
}
