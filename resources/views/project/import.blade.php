@extends('layouts.app')
@section('title', 'Export Project')

@section('content')
<form method="POST" action="{{ route('project.import') }}" enctype="multipart/form-data">
    @csrf
    <label for="file">Upload File Excel (.xlsx)</label>
    <input type="file" name="file" class="form-control">
    <button type="submit" class="btn btn-success mt-2">Import</button>
</form>
@endsection
