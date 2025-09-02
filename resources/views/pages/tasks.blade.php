<!-- resources/views/pages/tasks.blade.php -->

<x-layout>
    <x-slot:title>
        Tasks dashboard
    </x-slot:title>
    <div id="tasks-dashboard">
        <h1>Tasks Dashboard</h1>
        <div class="content">
            <section class="create-task">
                <button data-bs-toggle="modal" data-bs-target="#manage-task-popup">Create new task</button>
            </section>
            <section class="tasks">
                <form method="POST" action="{{ route('tasks.filter') }}" id="filter-tasks">
                    @csrf
                    <select name="project_id" id="project_id" required>
                        <option value="0">All Projects</option>
                        @foreach ($projects as $project)
                        <option value="{{ $project->id }}">{{ $project->name }}</option>
                        @endforeach
                    </select>
                    <button type="submit">Apply</button>
                </form>
                <table>
                    <thead>
                        <tr>
                            <th>Task Name</th>
                            <th>Project</th>
                            <th>Priority</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody id="sortable">
                        @foreach ($tasks as $task)
                            <tr data-id="{{ $task->id }}">
                                <td><div>{{ $task->name }}<div></td>
                                <td>{{ $task->project ? $task->project->name : 'Undefined' }}</td>
                                <td>{{ $task->priority }}</td>
                                <td>
                                    <span class="task-edit" data-taskid="{{ $task->id }}" data-taskname="{{ $task->name }}" 
                                        data-projectid="{{ $task->project_id }}" data-priority="{{ $task->priority }}" 
                                        data-details="{{ $task->details }}" data-bs-toggle="modal" data-bs-target="#manage-task-popup">Edit</span>
                                    <span class="task-delete" data-taskid="{{ $task->id }}">Delete</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
        </div>
    </div>

    @include('components.popup', ['field' => 'task', 'id' => 'manage-task-popup', 'title' => 'Create a new task', 'projects' => $projects])
    <div id="deleted-message" style="display:none;">Task deleted successfully!</div>
    
    @push('scripts')
    <script src="https://code.jquery.com/ui/1.13.2/jquery-ui.min.js"></script>
    <script>
        $('#manage-task-popup').on('hidden.bs.modal', function (e) {
            $('form#manage-task')[0].reset(); 
        });

        $('#manage-task').on("submit", function (e) {
            e.preventDefault();
            let actionUrl = "/tasks/create";
            let method= "POST";

            if ($('#manage-task #task_id').val()) {
                let taskId = $('#manage-task #task_id').val();
                actionUrl = "/tasks/" + taskId;
                method= "PUT";
            }

            $.ajax({
                url: actionUrl,
                type: method,
                data: $(this).serialize(),
                success: function (response) {
                    $("#popup-message").html("<p class='success'>" + response["success"] + "</p>");
                    location.reload();
                },
                error: function (xhr, status, errors) {
                    $("#popup-message").html("<p class='error'>" + errors + "</p>");
                }
            });
            $('form#manage-task')[0].reset();
        });

        // Update task form with selected task data
        $("#tasks-dashboard").on("click", ".task-edit", function (e) {
            let taskId = $(this).data("taskid");
            let taskName = $(this).data("taskname");
            let projectId = $(this).data("projectid");
            let priority = $(this).data("priority");
            let details = $(this).data("details");

            $('#manage-task #task_id').val(taskId);
            $('#manage-task #name').val(taskName);
            $('#manage-task #project_id').val(projectId);
            $('#manage-task #priority').val(priority);
            $('#manage-task #details').val(details);
        });

        // Delete the selected task entry
        $("#tasks-dashboard").on("click", ".task-delete", function (e) {
            e.preventDefault();
            let taskId = $(this).data("taskid");
            var result = confirm("Want to delete the task?");
            if (result) {
                $.ajax({
                    url: "/tasks/" + taskId,
                    type: "DELETE",
                    data: {
                        _token: '{{ csrf_token() }}'
                    },
                    success: function (response) {
                        $("#popup-message").html("<p class='success'>" + response["success"] + "</p>");
                        $("#deleted-message").css("display", "block");
                        location.reload();
                    },
                    error: function (xhr, status, error) {
                        $("#popup-message").html("<p class='error'>" + error + "</p>");
                    }
                });
            }
        });

        // Sort based on drag and drop
        $("#sortable").sortable({
            placeholder: "ui-state-highlight",
            update: function (event, ui) {
                let order = [];
                $("#sortable tr").each(function(index, element) {
                    order.push({
                        id: $(element).data("id"),
                        priority: index + 1
                    });
                });

                $.ajax({
                    url: "/tasks/reorder",
                    method: "POST",
                    data: {
                        _token: "{{ csrf_token() }}",
                        order: order
                    },
                    success: function(response) {
                        console.log("Task order updated", response);
                        location.reload();
                    },
                    error: function(xhr) {
                        alert("Failed to update task order!");
                    }
                });
            }
        });
        $("#sortable").disableSelection();
    </script>
    @endpush
</x-layout>