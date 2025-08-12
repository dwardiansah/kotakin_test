@extends('layouts.app')

@section('title', 'Update Role')

@section('content_header')
    <h1>Update Role</h1>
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
        <form action="{{ route('roles.update', $role) }}" method="POST">
            @csrf
            @method('PUT')
            @include('roles.form')
            
            <div class="mb-3">
                <button type="submit" class="btn btn-warning">Update</button>
                <a href="{{ route('roles.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection
