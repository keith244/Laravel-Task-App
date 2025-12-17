@extends('layout.base')

@section('title', 'Edit {{$task->title}}')

@section('content')
<h1>Edit Task</h1>

@if($errors->any())
    <div class="alert alert-danger alert-dismissible fade show" role="alert">
        <ul class="mb-0">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<form action="{{ route('update', $task->id) }}" method="post">
    @csrf 
    <div class="mb-3">
        <input type="text" name="title" class="form-control" value="{{$task->title}}" placeholder="Enter title" required>
    </div>
    <div class="mb-3">
        <textarea name="content" class="form-control" placeholder="Content" required>{{$task->content}}</textarea>
    </div>
    <div class="mb-3">
        <label for="priority">Select priority level:</label>
        <select name="priority">
            <option value="high" {{ $task->priority=='high'?'selected':'' }}>High</option>
            <option value="medium" {{ $task->priority=='medium'?'selected':'' }}>Medium</option>
            <option value="low" {{ $task->priority=='low'?'selected':'' }}>Low</option>
        </select>
    </div>
    <div class="mb-3">
        <input type="date" name="due_date" class="form-control" value="{{$task->due_date}}" required>
    </div>
    <button type="submit" class="btn btn-primary">Update Task</button>
</form>
<a href="{{ route('index') }}" class="btn btn-link mt-3">Go back</a>
@endsection
