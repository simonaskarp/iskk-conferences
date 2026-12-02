@extends('layouts.app')

@section('title', 'View Conference')

@section('content')
    <div class="container mt-4 pt-2">
        <h2>{{ $conference->title }}</h2>
        <p>{{ $conference->description }}</p>
        <p>{{ $conference->date }}</p>
        <p>{{ $conference->address }}</p>
        <div class="d-flex gap-2 align-items-center">
            <a href="{{ route('conferences.index') }}" class="btn btn-outline-info">Back</a>
            @auth
                <a href="{{ route('conferences.edit', ['conference' => $conference->id]) }}" class="btn btn-outline-warning">Edit</a>
                <form action="{{ route('conferences.destroy', ['conference' => $conference->id]) }}" method="POST">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-outline-danger">Delete</button>
                </form>
            @endauth
        </div>
    </div>
@endsection
