<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>New Task Created</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            line-height: 1.6;
            color: #333;
        }
        .container {
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
        }
        .header {
            background-color: #4CAF50;
            color: white;
            padding: 20px;
            text-align: center;
        }
        .content {
            padding: 20px;
            background-color: #f9f9f9;
        }
        .task-details {
            background-color: white;
            padding: 15px;
            margin: 15px 0;
            border-left: 4px solid #4CAF50;
        }
        .label {
            font-weight: bold;
            color: #555;
        }
        .footer {
            text-align: center;
            padding: 20px;
            color: #777;
            font-size: 12px;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>New Task Created</h1>
        </div>
        
        <div class="content">
            <p>Hello,</p>
            <p>A new task has been created in project <strong>{{ $task->project->name }}</strong>.</p>
            
            <div class="task-details">
                <p><span class="label">Task Title:</span> {{ $task->title }}</p>
                <p><span class="label">Description:</span> {{ $task->description ?? 'N/A' }}</p>
                <p><span class="label">Status:</span> {{ ucfirst(str_replace('_', ' ', $task->status)) }}</p>
                <p><span class="label">Assignee:</span> {{ $task->assignee->name ?? 'Unassigned' }}</p>
                <p><span class="label">Completion Date:</span> {{ $task->completion_date ? $task->completion_date->format('Y-m-d') : 'N/A' }}</p>
            </div>
            
            <p>Please log in to the system to view more details.</p>
        </div>
        
        <div class="footer">
            <p>This is an automated message from the Task Management System.</p>
        </div>
    </div>
</body>
</html>
