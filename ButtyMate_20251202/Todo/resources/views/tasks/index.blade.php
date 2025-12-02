@extends('layouts.app')

@section('content')
    <div class="container">
        <h1>Todo List</h1>
        <ul>
            @foreach ($tasks as $task)
                <li>
                    {{ $task->content }}
                    @if (!$task->is_completed)
                        <form action="{{ route('tasks.update', $task->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('PATCH')
                            <button type="submit">Complete</button>
                        </form>
                    @endif
                    <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" style="display:inline;">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </li>
            @endforeach
        </ul>
        <form action="{{ route('tasks.store') }}" method="POST">
            @csrf
            <input type="text" name="content" placeholder="New task">
            <button type="submit">Add</button>
        </form>
    </div>
@endsection
