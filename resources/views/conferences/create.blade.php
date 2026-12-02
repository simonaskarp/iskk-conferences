@extends('layouts.app')

@section('title', 'Create Conference')

@section('content')
    <div class="container">
        <div class="text-center p-5">
            <h1>Create a new Conference</h1>
        </div>
        <form action="{{ route('conferences.store') }}" method="POST">
            @csrf
            @include('conferences.partials.form')
            <div class="p-3">
                <button type="submit" class="btn btn-outline-success">Create</button>
            </div>
        </form>
    </div>
@endsection
