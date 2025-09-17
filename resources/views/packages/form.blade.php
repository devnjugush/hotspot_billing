<div class="mb-3">
    <label>Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $package->name ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Description</label>
    <textarea name="description" class="form-control">{{ old('description', $package->description ?? '') }}</textarea>
</div>

<div class="mb-3">
    <label>Price (KES)</label>
    <input type="number" name="price_kes" class="form-control" value="{{ old('price_kes', $package->price_kes ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Duration (Minutes)</label>
    <input type="number" name="duration_minutes" class="form-control" value="{{ old('duration_minutes', $package->duration_minutes ?? '') }}" required>
</div>

<div class="mb-3">
    <label>Data Limit (MB)</label>
    <input type="number" name="data_limit_mb" class="form-control" value="{{ old('data_limit_mb', $package->data_limit_mb ?? '') }}">
</div>

<div class="form-check mb-3">
    <input type="checkbox" name="is_featured" class="form-check-input" value="1" {{ old('is_featured', $package->is_featured ?? false) ? 'checked' : '' }}>
    <label class="form-check-label">Featured</label>
</div>

<div class="form-check mb-3">
    <input type="checkbox" name="is_active" class="form-check-input" value="1" {{ old('is_active', $package->is_active ?? true) ? 'checked' : '' }}>
    <label class="form-check-label">Active</label>
</div>
