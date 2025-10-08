<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
    <title>Homepage</title>
</head>


<body>
  <!-- Navbar starts here -->
  <nav class="navbar bg-body-tertiary">
    <div class="container-fluid">
      <span class="navbar-brand mb-0 h1">Task Management System</span>
      <form class="d-flex" role="search">
        <a href="{{ route('logout') }}" class="btn btn-outline-danger">Logout</a>
      </form>
    </div>
  </nav>
  <!-- Navbar ends here -->


        <!-- Heading conttainer starts here -->
        <div class="container text-center mt-5">
            <h1>Welcome to the Task Management System</h1>
            <p class="lead">Manage your tasks efficiently and effectively.</p>
            <a href="{{  route('home') }}" class="btn btn-primary btn-sm">View Tasks</a>
            <button type="button" class="btn btn-success btn-sm" data-bs-toggle="modal" data-bs-target="#newTaskModal">
                Create New Task
            </button>
        </div>
        <!-- Heading Container ends here -->

    <!-- New Task Modal starts here -->
    <div class="modal fade" id="newTaskModal" tabindex="-1" aria-labelledby="newTaskModalLabel" aria-hidden="true">
      <div class="modal-dialog">
        <div class="modal-content">
          <form action="{{ route('tasks.add') }}" method="POST">
            @csrf
            @if ($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif
            <div class="modal-header">
              <h5 class="modal-title" id="newTaskModalLabel">Create New Task</h5>
              <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                  <label for="taskTitle" class="form-label">Title</label>
                  <input type="text" class="form-control" id="taskTitle" name="title" required>
                </div>
                <div class="mb-3">
                  <label for="taskDescription" class="form-label">Description</label>
                  <textarea class="form-control" id="taskDescription" name="description" required></textarea>
                </div>
                <div class="mb-3">
                  <label for="taskDueDate" class="form-label">Due Date</label>
                  <input type="date" class="form-control" id="taskDueDate" name="due_date" required>
                </div>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
              <button type="submit" class="btn btn-primary btn-sm">Save Task</button>
            </div>
          </form>
        </div>
      </div>
    </div>
    <!-- New Task Modal ends here -->


    <!-- table starts here -->
    <div class="container-fluid mt-5">
        <table class="table table-success table-striped">
        <thead>
          <tr>
            <th scope="col">S/N</th>
            <th scope="col">Title</th>
            <th scope="col">Description</th>
            <th scope="col">Due Date</th>
            <th scope="col">Status</th>
            <th scope="col">Actions</th>
          </tr>
        </thead>
        <tbody>
            @forelse($tasks as $i => $task)
                @php
                    $today = date('Y-m-d');
                    $status = ($task->due_date <= $today) ? 'Completed' : 'Pending';
                @endphp
                <tr>
                    <th scope="row">{{ $i + 1 }}</th>
                    <td>{{ $task->title }}</td>
                    <td>{{ $task->description }}</td>
                    <td>{{ $task->due_date }}</td>
                    <td>
                        @if($status == 'Completed')
                            <span class="badge bg-success">Completed</span>
                        @else
                            <span class="badge bg-warning text-dark">Pending</span>
                        @endif
                    </td>
                    <td>
                        <!-- Edit Button triggers modal -->
                        <button type="button" class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#editTaskModal{{ $task->id }}">Edit</button>
                        <!-- Delete Button submits form -->
                        <form action="{{ route('tasks.delete', $task->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Delete this task?')">Delete</button>
                        </form>
                    </td>
                </tr>

                <!-- Edit Task Modal starts here -->
                <div class="modal fade" id="editTaskModal{{ $task->id }}" tabindex="-1" aria-labelledby="editTaskModalLabel{{ $task->id }}" aria-hidden="true">
                  <div class="modal-dialog">
                    <div class="modal-content">
                      <form action="{{ route('tasks.edit', $task->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        <div class="modal-header">
                          <h5 class="modal-title" id="editTaskModalLabel{{ $task->id }}">Edit Task</h5>
                          <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            <div class="mb-3">
                              <label for="editTaskTitle{{ $task->id }}" class="form-label">Title</label>
                              <input type="text" class="form-control" id="editTaskTitle{{ $task->id }}" name="title" value="{{ $task->title }}" required>
                            </div>
                            <div class="mb-3">
                              <label for="editTaskDescription{{ $task->id }}" class="form-label">Description</label>
                              <textarea class="form-control" id="editTaskDescription{{ $task->id }}" name="description" required>{{ $task->description }}</textarea>
                            </div>
                            <div class="mb-3">
                              <label for="editTaskDueDate{{ $task->id }}" class="form-label">Due Date</label>
                              <input type="date" class="form-control" id="editTaskDueDate{{ $task->id }}" name="due_date" value="{{ $task->due_date }}" required>
                            </div>
                        </div>
                        <div class="modal-footer">
                          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Close</button>
                          <button type="submit" class="btn btn-primary btn-sm">Update Task</button>
                        </div>
                      </form>
                    </div>
                  </div>
                </div>
                <!-- Edit Task Modal ends here -->
            @empty
                <tr>
                    <td colspan="6" class="text-center">No tasks found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <!-- table ends here -->




<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>
</body>
</html>