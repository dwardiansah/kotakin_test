@extends('layouts.app')

@section('title', 'Detail User')

@section('content_header')
<h1>Detail User</h1>
@endsection

@section('content')
<div class="card">
    <div class="card-body">
        <p><strong>Nama:</strong> {{ $user->name }}</p>
        <p><strong>Email:</strong> {{ $user->email }}</p>
        <p><strong>Role:</strong> {{ $user->role->name }}</p>
        <p><strong>Dibuat:</strong> {{ $user->created_at->format('Y-m-d') }}</p>
        <div class="mb-3">
            <a href="{{ route('users.index') }}" class="btn btn-secondary">Back</a>
        </div>
    </div>
</div>
@endsection