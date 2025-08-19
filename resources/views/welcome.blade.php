@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header">Welcome to Notes App</div>
            <div class="card-body text-center">
                <h3>Organize Your Thoughts</h3>
                <p class="lead">Create, edit, and manage your notes easily</p>

                @auth
                <a href="{{ route('notes.index') }}" class="btn btn-primary btn-lg">View My Notes</a>
                @else
                <div class="d-grid gap-2 d-md-block">
                    <a href="{{ route('login') }}" class="btn btn-primary btn-lg me-md-2">Login</a>
                    <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">Register</a>
                </div>
                @endauth
            </div>
        </div>
    </div>
</div>
@endsection