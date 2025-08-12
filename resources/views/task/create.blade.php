@extends('layouts.app')

@section('title', 'Add Task')

@section('content_header')
    <h1>Add Task</h1>
@stop

@section('content')
<div class="card">
    <div class="card-body">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('task.store') }}" method="POST">
            @csrf
            @include('task.form', ['task' => new App\Models\Task])
            
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Submmit</button>
                <a href="{{ route('task.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection
