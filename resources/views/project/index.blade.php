@extends('layouts.app')
@section('title', 'Project')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">List Project</h3>
                <a href="{{ route('project.create') }}" class="btn btn-info btn-sm float-end">Add new</a>
            </div>
            <div class="card-body">
                <table id="projects-table" class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Project</th>
                            <th>Active</th>
                            <th>Description</th>
                            <th>Created At</th>
                            <th>#</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $index => $project)
                            <tr @if($project->trashed()) class="table-danger" @endif>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $project->name }}</td>
                                <td>
                                    @if($project->is_active)
                                        <i class="fas fa-check text-success"></i>
                                    @else
                                        <i class="fas fa-times text-danger"></i>
                                    @endif
                                </td>
                                <td><pre>{{ json_encode($project->meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre></td>
                                <td>{{ $project->created_at }}</td>
                                <td>
                                    @if(!$project->trashed())
                                        <a href="{{ route('project.show', $project) }}" class="btn btn-info btn-sm">Detail</a>
                                        <a href="{{ route('project.edit', $project) }}" class="btn btn-warning btn-sm">Edit</a>

                                        <form action="{{ route('project.destroy', $project) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure to delete?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    @else
                                        <form action="{{ route('project.restore', $project->id) }}" method="POST" class="d-inline"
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
            $('#projects-table').DataTable();
        });
    </script>
@endsection