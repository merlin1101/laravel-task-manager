# Laravel Task Management App

A simple Laravel-based Task Management Web Application with Projects and Tasks.  
Supports task creation, editing, deletion, drag-and-drop priority, and project-based filtering.

---

## Features

- **Tasks**
  - Create, edit, and delete tasks
  - Assign tasks to projects
  - Drag-and-drop reordering of tasks
  - Automatic priority update based on drag and drop position
- **Projects**
  - Create, edit, and delete projects
- **UI**
  - Modal popups for creating and editing tasks/projects
  - Tasks table supports dynamic filtering by project

## Environment datas / Dependencies

- PHP : 8.2.12
- Laravel : 12.26.2
- MySQL
- Composer

## Setup from Zip Folder

1. **Extract the zip file** to your local server directory (e.g., `htdocs` or `www`).

2. **Open terminal/command prompt** inside the extracted folder.

3. **Install dependencies** composer install

4. **Create a database table and update the data on .env file**

5. **Run migration** php artisan migrate

6. **Serve the application** php artisan serve

7. **Access the application** http://localhost:8000
