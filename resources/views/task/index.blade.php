@extends('layouts.app')
@section('title', 'Task')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">List Task</h3>
                <a href="{{ route('task.create') }}" class="btn btn-info btn-sm float-end">Add New</a>
            </div>
            <div class="card-body">
                <table id="tasks-table" class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Project</th>
                            <th>Status</th>
                            <th>Title</th>
                            <th>Status</th>
                            <th>Payload</th>
                            <th>#</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tasks as $index => $task)
                            <tr @if($task->trashed()) class="table-danger" @endif>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $task->project->name }}</td>
                                <td>{{ $task->status->name }}</td>
                                <td>{{ $task->title }}</td>
                                <td>{{ $task->done }}</td>
                                <td><pre>{{ json_encode($task->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></td>
                                <td>
                                    @if(!$task->trashed())
                                        <a href="{{ route('task.show', $task) }}" class="btn btn-info btn-sm">Detail</a>
                                        <a href="{{ route('task.edit', $task) }}" class="btn btn-warning btn-sm">Edit</a>

                                        <form action="{{ route('task.destroy', $task) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure to delete?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    @else
                                        <form action="{{ route('task.restore', $task->id) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure to restore?')">
                                            @csrf
                                            @method('PUT')
                                            <button type="submit" class="btn btn-success btn-sm">Restore</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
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
            $('#tasks-table').DataTable();
        });
    </script>
@endsection