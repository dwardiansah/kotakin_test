@extends('layouts.app')

@section('title', 'Add Status')

@section('content_header')
    <h1>Add Status</h1>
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
        <form action="{{ route('status.store') }}" method="POST">
            @csrf
            @include('status.form', ['status' => new App\Models\Status])
            
            <div class="mb-3">
                <button type="submit" class="btn btn-primary">Submit</button>
                <a href="{{ route('status.index') }}" class="btn btn-secondary">Back</a>
            </div>
        </form>
    </div>
</div>
@endsection
