@extends('layout.base')

@section('title', 'Create Task')

@section('content')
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
<h1>Create Task</h1>
<form action="{{ route('store') }}" method="post">
    @csrf 
    <div class="mb-3">
        <input type="text" name="title" class="form-control" placeholder="Enter title" value="{{old('title')}}" required>
    </div>
    <div class="mb-3">
        <textarea name="content" class="form-control" placeholder="Content" required>{{old('content')}}</textarea>
    </div>
    <div class="mb-3">
    <label for="priority">Select priority level:</label>
    <select name="priority" id="priority" class="form-select" required>
        <option value="high" {{ old('priority') == 'high' ? 'selected' : '' }}>High</option>
        <option value="medium" {{ old('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
        <option value="low" {{ old('priority') == 'low' ? 'selected' : '' }}>Low</option>
    </select>
    </div>

    <div class="mb-3">
        <input type="date" name="due_date" value="{{old('due_date')}}" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-primary">Add Task</button>
</form>
<a href="{{ route('index') }}" class="btn btn-link mt-3">Go back</a>
@endsection
