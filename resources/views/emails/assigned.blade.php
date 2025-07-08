<h2>Hello {{ $task->assignedTo->name }},</h2>

<p>You have been assigned a new task in the project <strong>{{ $task->project->name }}</strong>.</p>

<p><strong>Task Name:</strong> {{ $task->name }}</p>
<p><strong>Description:</strong> {{ $task->description }}</p>
<p><strong>Due Date:</strong> {{ $task->due_date?->format('Y-m-d') ?? 'N/A' }}</p>

<p>Please check your dashboard to start working on it.</p>

<p>Thanks,<br>The Team</p>
