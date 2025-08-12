<div class="form-group mb-3">
    <label for="project_id">Project</label>
    <select name="project_id" class="form-control" required>
        @foreach ($projects as $index => $project)
            <option value="{{ $project->id }}" {{ old('project_id', $project->id) == $task->project_id ? 'selected' : '' }}>{{ $project->name }}</option>
        @endforeach
    </select>
</div>

<div class="form-group mb-3">
    <label for="status_id">Status</label>
    <select name="status_id" class="form-control" required>
        @foreach ($statuses as $index => $status)
            <option value="{{ $status->id }}" {{ old('status_id', $status->id) == $task->status_id ? 'selected' : '' }}>{{ $status->name }}</option>
        @endforeach
    </select>
</div>

<div class="form-group mb-3">
    <label for="title">Title</label>
    <input type="text" name="title" value="{{ old('title', $task->title) }}" class="form-control">
</div>

<div class="form-group mb-3">
    <label>Done</label>
    <select name="done" class="form-select">
        <option value="1" {{ (old('done', $task->done ?? 1) == 1) ? 'selected' : '' }}>Yes</option>
        <option value="0" {{ (old('done', $task->done ?? 1) == 0) ? 'selected' : '' }}>No</option>
    </select>
</div>

<div class="form-group mb-3">
    <label>Payload (JSON)</label>
    <textarea name="payload" id="payload" class="form-control" rows="5">{{ old('payload', isset($task) ? json_encode($task->payload, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '') }}</textarea>
</div>

<div class="form-group">
    <label for="attachment">Upload File (PDF 100-500KB)</label>
    <input type="file" name="attachment" id="attachment" class="form-control" accept=".pdf">
</div>

@if(isset($task) && $task->attachment)
    <p>
        File saat ini: 
        <a href="{{ asset('storage/' . $task->attachment) }}" target="_blank">Download</a>
    </p>
@endif