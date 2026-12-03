@extends('layouts.app')

@section('title', __('app.title.show'))

@section('content')
    <div class="mx-auto" style="max-width: 760px;">
        <div class="mb-3">
            <a href="{{ route('conferences.index') }}" class="text-decoration-none text-secondary small">
                ← {{ __('app.button.back') }}
            </a>
        </div>

        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-4 p-md-5">
                <div class="d-flex flex-wrap gap-2 mb-3">
                    <span class="badge bg-light text-secondary border fw-normal">
                        {{ __('app.form.date') }}: {{ $conference->date }}
                    </span>
                    <span class="badge bg-light text-secondary border fw-normal">
                        {{ __('app.form.address') }}: {{ $conference->address }}
                    </span>
                </div>

                <h1 class="h3 fw-bold mb-3">{{ $conference->title }}</h1>
                <p class="text-secondary lh-lg mb-4">{{ $conference->description }}</p>

                @auth
                    <hr class="my-4">
                    <div class="d-flex gap-2">
                        <a href="{{ route('conferences.edit', ['conference' => $conference->id]) }}" class="btn btn-outline-secondary px-3">
                            {{ __('app.button.edit') }}
                        </a>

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
                            <button type="submit" class="btn btn-outline-danger px-3">
                                {{ __('app.button.delete') }}
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </div>
@endsection
