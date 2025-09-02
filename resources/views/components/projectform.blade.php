<form method="POST" id="manage-project">
    @csrf
    <input type="number" hidden id="project_id" name="project_id">
    <label for="name">Project Name</label>
    <input type="text" name="name" id="name" required>
    <label for="details">Summary</label>
    <textarea name="details" id="details" row="5" required></textarea>
    <button type="submit">Submit</button>
</form>