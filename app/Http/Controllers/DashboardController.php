<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Status;
use App\Models\User;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProjects = Project::count();

        // Anggap status "Done" ada di tabel statuses
        $statusDoneId = \App\Models\Status::where('name', 'Done')->value('id');
        $totalDoneProjects = Project::where('status_id', $statusDoneId)->count();

        $projectsByStatus = Status::withCount('projects')->get();
        
        $totalStaff = User::whereHas('role', function ($q) {
            $q->where('name', 'Staff');
        })->count();

        return view('dashboard', compact('totalProjects', 'totalDoneProjects', 'totalStaff', 'projectsByStatus'));
    }
}
