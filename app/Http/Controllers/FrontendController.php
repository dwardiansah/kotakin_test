<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;

class FrontendController extends Controller
{
    public function index()
    {
        $totalProjects = Project::count();

        // Anggap status "Done" ada di tabel statuses
        $statusDoneId = \App\Models\Status::where('name', 'Done')->value('id');
        $totalDoneTasks = Task::where('status_id', $statusDoneId)->count();

        $totalStaff = User::whereHas('role', function ($q) {
            $q->where('name', 'Staff');
        })->count();

        return view('frontend', compact('totalProjects', 'totalDoneTasks', 'totalStaff'));
    }
}
