@extends('layouts.app')

@section('title', __('app.title.index'))

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="h3 fw-bold mb-0">{{ __('app.index_module.title') }}</h1>

        @auth
            <a href="{{ route('conferences.create') }}" class="btn btn-brand px-3">
                + {{ __('app.button.create') }}
            </a>
        @endauth
    </div>

    @if ($conferences->isEmpty())
        <div class="card border-0 shadow-sm rounded-3">
            <div class="card-body p-5 text-center text-muted">
                {{ __('app.index_module.empty') }}
            </div>
        </div>
    @else
        <div class="d-flex flex-column gap-3">
            @foreach ($conferences as $conference)
                <div class="card border-0 shadow-sm rounded-3">
                    <div class="card-body p-4">
                        <div class="d-flex flex-wrap gap-2 mb-2">
                            <span class="badge bg-light text-secondary border fw-normal">
                                {{ __('app.form.date') }}: {{ $conference->date }}
                            </span>
                            <span class="badge bg-light text-secondary border fw-normal">
                                {{ __('app.form.address') }}: {{ $conference->address }}
                            </span>
                        </div>

                        <h2 class="h5 fw-semibold mb-2">
                            <a href="{{ route('conferences.show', $conference) }}" class="text-decoration-none text-dark">
                                {{ $conference->title }}
                            </a>
                        </h2>

                        <p class="text-secondary mb-3">
                            {{ Str::limit($conference->description, 180) }}
                        </p>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('conferences.show', ['conference' => $conference->id]) }}" class="btn btn-sm btn-outline-dark px-3">
                                {{ __('app.button.view') }}
                            </a>

                            @auth
                                <a href="{{ route('conferences.edit', ['conference' => $conference->id]) }}" class="btn btn-sm btn-outline-secondary px-3">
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
                                    <button type="submit" class="btn btn-sm btn-outline-danger px-3">
                                        {{ __('app.button.delete') }}
                                    </button>
                                </form>
                            @endauth
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @endif
@endsection
