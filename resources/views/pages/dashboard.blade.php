<!-- resources/views/dashboard.blade.php -->

<x-layout>
    <x-slot:title>
        Dashboard
    </x-slot:title>
    <div id="dashboard">
        <h1>Task Manage Dashboard</h1>
        <p>Create projects, assign tasks, prioritize them, and achieve goals faster all in one place.</p>
        <section>
            <button class="project-management">
                <a href="/projects">Manage Projects</a>
            </button>
            <button class="task-management">
                <a href="/tasks">Manage Tasks</a>
            </button>
        </section>
    </div>
</x-layout>