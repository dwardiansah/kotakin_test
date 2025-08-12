<div class="form-group mb-3">
    <label for="name">Name</label>
    <input type="text" name="name" class="form-control" value="{{ old('name', $project->name ?? '') }}" required>
</div>

<div class="form-group mb-3">
    <label>Active</label>
    <select name="is_active" class="form-select">
        <option value="1" {{ (old('is_active', $project->is_active ?? 1) == 1) ? 'selected' : '' }}>Yes</option>
        <option value="0" {{ (old('is_active', $project->is_active ?? 1) == 0) ? 'selected' : '' }}>No</option>
    </select>
</div>

<div class="form-group mb-3">
    <label>Meta (JSON)</label>
    <textarea name="meta" id="meta" class="form-control" rows="5">{{ old('meta', isset($project) ? json_encode($project->meta, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '') }}</textarea>
</div>

<div class="form-group">
    <label for="attachment">Upload File (PDF 100-500KB)</label>
    <input type="file" name="attachment" id="attachment" class="form-control" accept=".pdf">
</div>

@if(isset($project) && $project->attachment)
    <p>
        File saat ini: 
        <a href="{{ asset('storage/' . $project->attachment) }}" target="_blank">Download</a>
    </p>
@endif

<div class="form-group mb-3">
    <label>Status</label>
    <select name="status_id" class="form-select select2">
        <option value="">-- Pilih Status --</option>
        @foreach($statuses as $status)
            <option value="{{ $status->id }}" 
                {{ old('status_id', $project->status_id ?? '') == $status->id ? 'selected' : '' }}>
                {{ $status->name }}
            </option>
        @endforeach
    </select>
</div>
