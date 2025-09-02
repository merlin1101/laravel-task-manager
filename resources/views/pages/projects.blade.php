<!-- resources/views/pages/projects.blade.php -->

<x-layout>
    <x-slot:title>
        Projects dashboard
    </x-slot:title>
    <div id="projects-dashboard">
        <h1>Projects Dashboard</h1>
        <div class="content">
            <section class="create-project">
                <button data-bs-toggle="modal" data-bs-target="#manage-project-popup">Create a new project</button>
            </section>
            <section class="projects">
                <p class="warning">Warning: Deleting a project will delete all of the tasks assigned to it and it is not reversible.</p>
                <table>
                    <thead>
                        <tr>
                            <th>Project Name</th>
                            <th>Project Summary</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($projects as $project)
                            <tr>
                                <td><div>{{ $project->name }}</div></td>
                                <td><div>{{ $project->details }}</div></td>
                                <td>
                                    <span class="project-edit" data-projectid="{{ $project->id }}"
                                        data-name="{{ $project->name }}" data-summary="{{ $project->details }}"
                                        data-bs-toggle="modal" data-bs-target="#manage-project-popup">Edit</span>
                                    <span class="project-delete" data-projectid="{{ $project->id }}">Delete</span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </section>
        </div>
    </div>

    @include('components.popup', ['field' => 'project', 'id' => 'manage-project-popup', 'title' => 'Create a new project', 'project' => null])
    <div id="deleted-message" style="display:none;">Project deleted successfully!</div>

    @push('scripts')
    <script>
        $('#manage-project-popup').on('hidden.bs.modal', function (e) {
            $('form#manage-project')[0].reset(); 
        });

        $('#manage-project').on("submit", function (e) {
            e.preventDefault();
            let actionUrl = "/projects/create";
            let method= "POST";

            if ($('#manage-project #project_id').val()) {
                let projectId = $('#manage-project #project_id').val();
                actionUrl = "/projects/" + projectId;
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
                error: function (xhr, status, error) {
                    $("#popup-message").html("<p class='error'>" + error + "</p>");
                }
            });
            $('form#manage-project')[0].reset();
        });

        // Update form with selected project details
        $("#projects-dashboard").on("click", ".project-edit", function (e) {
            let projectId = $(this).data("projectid");
            let name = $(this).data("name");
            let summary = $(this).data("summary");

            $("#manage-project #project_id").val(projectId);
            $("#manage-project #name").val(name);
            $("#manage-project #details").val(summary);
        });

        // Delete the selected project entry
        $("#projects-dashboard").on("click", ".project-delete", function (e) {
            e.preventDefault();
            let projectId = $(this).data("projectid");
            var result = confirm("Want to delete the project?");
            if (result) {
                $.ajax({
                    url: "/projects/" + projectId,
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
    </script>
    @endpush
</x-layout>