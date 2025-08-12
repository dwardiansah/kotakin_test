<?php

namespace App\Http\Controllers;

use App\Http\Requests\StatusRequest;
use App\Models\Status;

class StatusController extends Controller
{
    public function index()
    {
        $statuses = Status::withTrashed()
            ->orderByRaw('deleted_at IS NOT NULL')
            ->orderBy('created_at', 'desc')
            ->latest()->get();
        return view('status.index', compact('statuses'));
    }

    public function create()
    {
        return view('status.create');
    }

    public function store(StatusRequest $request)
    {
        $data = $request->validated();
        Status::create($data);

        return redirect()->route('status.index')->with('success', 'Status created.');
    }

    public function edit(Status $status)
    {
        return view('status.edit', compact('status'));
    }

    public function update(StatusRequest $request, Status $status)
    {
        $data = $request->validated();

        $status->update($data);

        return redirect()->route('status.index')->with('success', 'Status updated.');
    }

    public function destroy(Status $status)
    {
        $status->delete();
        return redirect()->route('status.index')->with('success', 'Status deleted.');
    }

    public function restore($id)
    {
        $status = Status::withTrashed()->findOrFail($id);
        $status->restore();

        return redirect()->route('status.index')->with('success', 'Task berhasil direstore.');
    }
}
