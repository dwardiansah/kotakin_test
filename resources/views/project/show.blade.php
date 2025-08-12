@extends('layouts.app')

@section('title', 'Project')

@section('content')
<div class="card card-primary card-outline mb-3">
    <div class="card-header">
        Detail Project
    </div>
    <div class="card-body">
        <table class="table">
            <tr>
                <td><strong>Name:</strong></td>
                <td> {{ $project->name }}</td>
            </tr>
            <tr>
                <td><strong>is_active:</strong></td>
                <td>
                    @if($project->is_active)
                        <i class="fas fa-check text-success"></i>
                    @else
                        <i class="fas fa-times text-danger"></i>
                    @endif
                </td>
            </tr>
            <tr>
                <td><strong>Meta:</strong></td>
                <td>
                    <pre>{{ json_encode($project->meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>
                </td>
            </tr>
            <tr>
                <td><strong>Attachment:</strong></td>
                <td>
                    @if($project->attachment)
                        <a href="{{ asset('storage/' . $project->attachment) }}" target="_blank" class="btn btn-sm btn-secondary">
                            <i class="fas fa-file-pdf"></i> Lihat File
                        </a>
                    @else
                        <span class="text-danger">Belum ada file</span>
                    @endif
                </td>
            </tr>
            <tr>
                <td><strong>Status:</strong></td>
                <td> {{ $project->status->name }}</td>
            </tr>
            <tr>
                <td><strong>Dibuat:</strong></td>
                <td> {{ $project->created_at->format('Y-m-d') }}</td>
            </tr>
        </table>
        <div class="mt-3 mb-3">
            <a href="{{ route('project.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>

<div class="card card-success card-outline collapsed-card mb-3">
    <div class="card-header">
        <h3 class="card-title">Task</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
            <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
            <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <table id="task-table" class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Title</th>
                        <th>Status</th>
                        <th>Payload</th>
                    </tr>
                </thead>
                <tbody>
                    @if(!@empty($project->tasks))
                        @foreach ($project->tasks as $index => $task)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $task->title }}</td>
                                <td>{{ $task->status->name }}</td>
                                <td><pre>{{ json_encode($task->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></td>
                            </tr>
                        @endforeach
                    @endempty
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="card card-warning card-outline mb-3">
    <div class="card-header">
        <h3 class="card-title">History</h3>
        <div class="card-tools">
            <button type="button" class="btn btn-tool" data-lte-toggle="card-collapse">
            <i data-lte-icon="expand" class="bi bi-plus-lg"></i>
            <i data-lte-icon="collapse" class="bi bi-dash-lg"></i>
            </button>
        </div>
    </div>
    <div class="card-body">
        <div class="row">
            <table id="projectsLog-table" class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Date</th>
                        <th>Action</th>
                        <th>user</th>
                        <th>Note</th>
                    </tr>
                </thead>
                <tbody>
                    @if(!@empty($project->logs))
                        @foreach ($project->logs as $indexLog => $log)
                            <tr>
                                <td>{{ $indexLog + 1 }}</td>
                                <td>{{ $log->created_at }}</td>
                                <td>{{ $log->action }}</td>
                                <td>{{ $log->user->name }}</td>
                                <td><pre>{{ json_encode($log->note, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></td>
                            </tr>
                        @endforeach
                    @endempty
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('stylecss')
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
@endsection

@section('scriptsjs')
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function () {
            $('#projectsLog-table').DataTable();
            $('#task-table').DataTable();
        });
    </script>
@endsection