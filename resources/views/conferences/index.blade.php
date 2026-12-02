@extends('layouts.app')

@section('title', 'Conferences')

@section('content')
    <div class="container pb-3">
        <h1>List of Conferences</h1>
        @auth
            <a href="{{ route('conferences.create') }}" class="btn btn-success">Create</a>
        @endauth
    </div>

    @foreach($conferences as $conference)
        <div class="container m-4 p-2">
            <h2>{{ $conference->title }}</h2>
            <p>{{ $conference->description }}</p>
            <p>{{ $conference->date }}</p>
            <p>{{ $conference->address }}</p>
            <div class="d-flex gap-2 align-items-center">
                <a href="{{ route('conferences.show', ['conference' => $conference->id]) }}" class="btn btn-outline-info">View</a>
                @auth
                    <a href="{{ route('conferences.edit', ['conference' => $conference->id]) }}" class="btn btn-outline-warning">Edit</a>
{{--                    <form action="{{ route('conferences.destroy', ['conference' => $conference->id]) }}" method="POST">--}}
{{--                        @csrf--}}
{{--                        @method('DELETE')--}}
{{--                        <button type="submit" class="btn btn-outline-danger">Delete</button>--}}
{{--                    </form>--}}
                    <button
                        type="button"
                        class="btn btn-outline-danger js-delete-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#deleteConfirmModal"
                        data-action="{{ route('conferences.destroy', ['conference' => $conference->id]) }}"
                        data-title="{{ $conference->title }}"
                    >
                        Delete
                    </button>
                @endauth
            </div>
        </div>
    @endforeach
@endsection
