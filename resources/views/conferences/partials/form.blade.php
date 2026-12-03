<div class="mb-3">
    <label for="conference-title-input" class="form-label fw-medium">{{ __('app.form.title') }}</label>
    <input
        id="conference-title-input"
        type="text"
        class="form-control @error('title') is-invalid @enderror"
        name="title"
        value="{{ old('title', optional($conference ?? null)->title) }}"
    >
    @error('title')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-3">
    <label for="conference-description-input" class="form-label fw-medium">{{ __('app.form.description') }}</label>
    <textarea
        id="conference-description-input"
        class="form-control @error('description') is-invalid @enderror"
        name="description"
        rows="4"
    >{{ old('description', optional($conference ?? null)->description) }}</textarea>
    @error('description')
    <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="row g-3 mb-4">
    <div class="col-md-5">
        <label for="conference-date-input" class="form-label fw-medium">{{ __('app.form.date') }}</label>
        <input
            id="conference-date-input"
            type="text"
            class="form-control flatpickr @error('date') is-invalid @enderror"
            name="date"
            value="{{ old('date', optional($conference ?? null)->date) }}"
        >
        @error('date')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-7">
        <label for="conference-address-input" class="form-label fw-medium">{{ __('app.form.address') }}</label>
        <input
            id="conference-address-input"
            type="text"
            class="form-control @error('address') is-invalid @enderror"
            name="address"
            value="{{ old('address', optional($conference ?? null)->address) }}"
        >
        @error('address')
        <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>
</div>
