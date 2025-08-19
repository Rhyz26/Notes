@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h1>My Notes</h1>
    <a href="{{ route('notes.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Add New Note
    </a>
</div>

@if($notes->isEmpty())
<div class="alert alert-info">
    You don't have any notes yet. <a href="{{ route('notes.create') }}">Create your first note!</a>
</div>
@else
<div class="row">
    @foreach($notes as $note)
    <div class="col-md-6 col-lg-4 mb-4">
        <div class="card h-100">
            <div class="card-body">
                <h5 class="card-title">{{ Str::limit($note->title, 50) }}</h5>
                <p class="card-text">{{ Str::limit($note->content, 100) }}</p>
                <div class="text-muted small">
                    Created: {{ $note->created_at->format('M d, Y') }}
                </div>
            </div>
            <div class="card-footer bg-transparent">
                <div class="d-flex justify-content-between">
                    <a href="{{ route('notes.show', $note) }}" class="btn btn-sm btn-outline-primary">
                        <i class="fas fa-eye"></i> View
                    </a>
                    <div>
                        <a href="{{ route('notes.edit', $note) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="fas fa-edit"></i> Edit
                        </a>
                        <form action="{{ route('notes.destroy', $note) }}" method="POST" class="d-inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                onclick="return confirm('Are you sure you want to delete this note?')">
                                <i class="fas fa-trash"></i> Delete
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endforeach
</div>
@endif
@endsection