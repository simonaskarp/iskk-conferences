@extends('layouts.app')

@section('title', __('app.title.edit'))

@section('content')
    <div class="mx-auto" style="max-width: 640px;">
        <div class="mb-4">
            <a href="{{ route('conferences.index') }}" class="text-decoration-none text-secondary small">
                ← {{ __('app.button.back') }}
            </a>
            <h1 class="h3 fw-bold mt-2 mb-0">{{ __('app.edit_module.title') }}</h1>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4 p-md-5">
                <form action="{{ route('conferences.update', ['conference' => $conference->id]) }}" method="POST">
                    @csrf
                    @method('PUT')
                    @include('conferences.partials.form')

                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-brand px-4">
                            {{ __('app.button.update') }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
