@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card">
            <div class="card-header d-flex justify-content-between align-items-center">
                <span>Note Details</span>
                <div>
                    <a href="{{ route('notes.edit', $note) }}" class="btn btn-sm btn-outline-primary">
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
            <div class="card-body">
                <h2 class="card-title">{{ $note->title }}</h2>
                <div class="text-muted mb-3">
                    Created: {{ $note->created_at->format('M d, Y H:i') }}
                    @if($note->created_at != $note->updated_at)
                    | Updated: {{ $note->updated_at->format('M d, Y H:i') }}
                    @endif
                </div>
                <div class="card-text">
                    {!! nl2br(e($note->content)) !!}
                </div>
            </div>
            <div class="card-footer">
                <a href="{{ route('notes.index') }}" class="btn btn-secondary">Back to Notes</a>
            </div>
        </div>
    </div>
</div>
@endsection