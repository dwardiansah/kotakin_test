@extends('layouts.app')
@section('title', 'Status')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">List Status</h3>
                <a href="{{ route('status.create') }}" class="btn btn-info btn-sm float-end">Add New</a>
            </div>
            <div class="card-body">
                <table id="status-table" class="table table-bordered table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Name</th>
                            <th>Created At</th>
                            <th>#</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($statuses as $index => $status)
                            <tr @if($status->trashed()) class="table-danger" @endif>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $status->name }}</td>
                                <td>{{ $status->created_at }}</td>
                                <td>
                                    @if(!$status->trashed())
                                        <a href="{{ route('status.show', $status) }}" class="btn btn-info btn-sm">Detail</a>
                                        <a href="{{ route('status.edit', $status) }}" class="btn btn-warning btn-sm">Edit</a>

                                        <form action="{{ route('status.destroy', $status) }}" method="POST" class="d-inline"
                                            onsubmit="return confirm('Are you sure to delete?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                                        </form>
                                    @else
                                        <form action="{{ route('status.restore', $status->id) }}" method="POST" class="d-inline"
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
            $('#status-table').DataTable();
        });
    </script>
@endsection