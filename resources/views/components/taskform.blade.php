<form method="POST" id="manage-task">
    @csrf
    <input type="number" name="task_id" id="task_id" hidden>
    <label for="name">Task Name</label>
    <input type="text" name="name" id="name" required>
    <label for="project_id">Project</label>
    <select name="project_id" id="project_id" required>
        @foreach ($projects as $project)
        <option value="{{ $project->id }}">{{ $project->name }}</option>
        @endforeach
    </select>
    <label for="priority">Priority</label>
    <input type="number" id="priority" name="priority" required>
    <label for="details">Detail</label>
    <textarea name="details" id="details" row="5" required></textarea>
    <button type="submit">Submit</button>
</form>