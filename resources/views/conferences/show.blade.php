@extends('layouts.app')

@section('title', 'View Conference')

@section('content')
    <div class="container mt-4 pt-2">
        <h2>{{ $conference->title }}</h2>
        <p>{{ $conference->description }}</p>
        <p>{{ $conference->date }}</p>
        <p>{{ $conference->address }}</p>
        <div class="d-flex gap-2 align-items-center">
            <a href="{{ route('conferences.index') }}"><button type="button" class="btn btn-outline-info">Back</button></a>
            <a href="{{ route('conferences.edit', ['conference' => $conference->id]) }}"><button type="button" class="btn btn-outline-warning">Edit</button></a>
            <form action="{{ route('conferences.destroy', ['conference' => $conference->id]) }}" method="POST">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-outline-danger">Delete</button>
            </form>
        </div>
    </div>
@endsection
