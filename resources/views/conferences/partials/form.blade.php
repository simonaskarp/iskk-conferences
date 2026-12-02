<div class="container">
    <div class="mb-3">
        <label for="conference-title-input" class="form-label">Title</label>
        <input id="conference-title-input" type="text" class="form-control" name="title" value="{{ old('title', optional($conference ?? null)->title) }}">
        @error('title')
            <p>{{ $message }}</p>
        @enderror
    </div>
    <div class="mb-3">
        <label for="conference-description-input" class="form-label">Description</label>
        <textarea id="conference-description-input" class="form-control" name="description">{{ old('description', optional($conference ?? null)->description) }}</textarea>
        @error('description')
            <p>{{ $message }}</p>
        @enderror
    </div>
    <div class="mb-3">
        <label for="conference-date-input" class="form-label">Date</label>
        <input id="conference-date-input" type="date" class="flatpickr" name="date" value="{{ old('date', optional($conference ?? null)->date) }}">
        @error('date')
            <p>{{ $message }}</p>
        @enderror
    </div>
    <div class="mb-3">
        <label for="conference-address-input" class="form-label">Address</label>
        <input id="conference-address-input" type="text" class="form-control" name="address" value="{{ old('address', optional($conference ?? null)->address) }}">
        @error('address')
            <p>{{ $message }}</p>
        @enderror
    </div>
</div>
