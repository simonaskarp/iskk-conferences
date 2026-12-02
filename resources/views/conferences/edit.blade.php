@extends('layouts.app')

@section('title', 'Edit Conference')

@section('content')
    <div class="container">
        <div class="text-center p-5">
            <h1>Edit Conference</h1>
        </div>
        <form action="{{ route('conferences.update', ['conference' => $conference->id]) }}" method="POST">
            @csrf
            @method('PUT')
            @include('conferences.partials.form')
            <div class="p-3">
                <button type="submit" class="btn btn-outline-success">Update</button>
            </div>
        </form>
    </div>
@endsection
