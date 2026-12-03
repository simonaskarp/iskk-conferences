@extends('layouts.app')

@section('title', __('app.title.index'))

@section('content')
    <div class="container pb-3">
        <h1>{{ __('app.index_module.title') }}</h1>
        @auth
            <a href="{{ route('conferences.create') }}" class="btn btn-success">{{ __('app.button.create') }}</a>
        @endauth
    </div>

    @foreach($conferences as $conference)
        <div class="container m-4 p-2">
            <h2>{{ $conference->title }}</h2>
            <p>{{ $conference->description }}</p>
            <p>{{ $conference->date }}</p>
            <p>{{ $conference->address }}</p>
            <div class="d-flex gap-2 align-items-center">
                <a href="{{ route('conferences.show', ['conference' => $conference->id]) }}" class="btn btn-outline-info">{{ __('app.button.view') }}</a>
                @auth
                    <a href="{{ route('conferences.edit', ['conference' => $conference->id]) }}" class="btn btn-outline-warning">{{ __('app.button.edit') }}</a>
                    <form
                        action="{{ route('conferences.destroy', ['conference' => $conference->id]) }}"
                        method="POST"
                        class="m-0 js-delete-form"
                        data-title="{{ __('app.layout.sweetalert.confirm_delete_title') }}"
                        data-text="{{ __('app.layout.sweetalert.confirm_delete_text', ['title' => $conference->title]) }}"
                        data-confirm="{{ __('app.button.confirm_delete') }}"
                        data-cancel="{{ __('app.button.cancel') }}"
                    >
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger">{{ __('app.button.delete') }}</button>
                    </form>
                @endauth
            </div>
        </div>
    @endforeach
@endsection
