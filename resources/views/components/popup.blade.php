<div class="modal fade" id="{{ $id }}" tabindex="-1" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
        <div class="modal-header">
            <h5 class="modal-title" id="myModalLabel">{{ $title }}</h5>
            <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
        </div>
        <div class="modal-body">
            @if ($field == 'task')
                @include('components.taskform', ['projects' => $projects])
            @elseif ($field == 'project')
                @include('components.projectform', ['project' => $project, 'formId' => 'project-create'])
            @endif
        </div>
        <div class="modal-footer">
            <p id="popup-message"></p>
            <button type="button" class="btn btn-primary" data-bs-dismiss="modal">Close</button>
        </div>
        </div>
    </div>
</div>