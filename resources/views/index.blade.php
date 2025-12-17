@extends('layout.base')

@section('title', 'Index - Todo App')

@section('content')
<p class="text-center text-muted">All tasks will be displayed here</p>

<table class="table table-bordered">
    <thead class="table-dark">
        <tr>
            <th>#</th>
            <th>Title</th>
            <th>Content</th>
            <th>Priority</th>
            <th>Due Date</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($tasks as $index => $task)
        @php
            $rowClass = '';
            if($task->priority === 'high') $rowClass = 'table-danger';
            elseif($task->priority === 'medium') $rowClass = 'table-warning';
            elseif($task->priority === 'low') $rowClass = 'table-success';
        @endphp
        <tr class="{{ $rowClass }}">
            <td>{{$index + 1}}</td>
            <td>{{ $task->title }}</td>
            <td>{{ $task->content }}</td>
            <td>{{ ucfirst($task->priority) }}</td>
            <td>{{ $task->due_date }}</td>
            <td>
                <a href="{{route('edit',$task->id)}}" class="text-primary me-2">
                    <i class="bi bi-pencil-fill"></i>
                </a>
                <form action="{{route('destroy', $task->id)}}" method="post" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-link p-0 text-danger" onclick="return confirm('Are you sure to delete?')">
                        <i class="bi bi-trash-fill"></i>
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
