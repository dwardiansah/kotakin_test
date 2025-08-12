@extends('layouts.app')

@section('title', 'Add Roles')

@section('content_header')
    <h1>Add Roles</h1>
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
        <form action="{{ route('roles.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @include('roles.form', ['role' => new App\Models\Role])
            
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Submit</button>
                <a href="{{ route('roles.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection
