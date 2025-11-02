<div class="mb-3">
    <label for="title" class="form-label">Judul</label>
    <input type="text" class="form-control @error('title') is-invalid @enderror" id="title" name="title" value="{{ old('title', $library->title ?? '') }}" required>
    <label for="image" class="form-label">Gambar (Opsional)</label>
    <input type="file" class="form-control @error('image') is-invalid @enderror" id="image" name="image">
    @error('title')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>

<div class="mb-4">
    <label for="description" class="form-label">Deskripsi</label>
    <textarea class="form-control @error('description') is-invalid @enderror" id="description" name="description" rows="5" required>{{ old('description', $library->description ?? '') }}</textarea>
    @error('description')
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>
@if (isset($library) && $library->image)
    <div class="mb-4">
        <label class="form-label">Gambar Saat Ini:</label>
        <div>
            <img src="{{ asset('storage/' . $library->image) }}" alt="Gambar {{ $library->title }}" class="img-thumbnail" width="200">
        </div>
    </div>
@endif