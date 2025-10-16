<p>Hi {{ $task->user->name }},</p>
<p>Your task "<strong>{{ $task->title }}</strong>" is due on {{ $task->deadline->format('Y-m-d') }}.</p>
<p>Please review it: <a href="{{ url('/tasks/' . $task->id) }}">Open task</a></p>
