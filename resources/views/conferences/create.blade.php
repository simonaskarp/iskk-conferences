@extends('layouts.app')

@section('title', __('app.title.create'))

@section('content')
    <div class="container">
        <div class="text-center p-5">
            <h1>{{ __('app.create_module.title') }}</h1>
        </div>
        <form action="{{ route('conferences.store') }}" method="POST">
            @csrf
            @include('conferences.partials.form')
            <div class="p-3">
                <button type="submit" class="btn btn-outline-success">{{ __('app.button.create') }}</button>
            </div>
        </form>
    </div>
@endsection
