@extends('layouts.app')

@section('title', __('app.title.edit'))

@section('content')
    <div class="container">
        <div class="text-center p-5">
            <h1>{{ __('app.edit_module.title') }}</h1>
        </div>
        <form action="{{ route('conferences.update', ['conference' => $conference->id]) }}" method="POST">
            @csrf
            @method('PUT')
            @include('conferences.partials.form')
            <div class="p-3">
                <button type="submit" class="btn btn-outline-success">{{ __('app.button.update') }}</button>
            </div>
        </form>
    </div>
@endsection
