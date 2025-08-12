@extends('layouts.app')
@section('title', 'Export Project')

@section('content')
<form method="POST" action="{{ route('project.export') }}">
    @csrf
    <label for="fields">Pilih Kolom:</label><br>
    @foreach ($fields as $field)
        <label>
            <input type="checkbox" name="fields[]" value="{{ $field }}" checked> {{ $field }}
        </label><br>
    @endforeach
    <button type="submit" class="btn btn-primary">Export Excel</button>
</form>
@endsection
