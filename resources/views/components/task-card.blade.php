@props(['task'])

@php
    $statusClasses = [
        'pending' => 'bg-yellow-100 text-yellow-800',
        'in_progress' => 'bg-blue-100 text-blue-800',
        'completed' => 'bg-green-100 text-green-800',
    ];
@endphp

<article class="task-card flex h-full flex-col rounded-lg border border-gray-200 bg-white p-5 shadow-sm">
    <h3 class="mb-3 text-lg font-semibold text-gray-900">
        {{ $task->title }}
    </h3>

    <p class="mb-4 line-clamp-3 flex-1 text-sm text-gray-600">
        {{ $task->description ?: 'No description provided.' }}
    </p>

    <div class="mb-4 flex items-center justify-between gap-3">
        <span class="rounded-full px-3 py-1 text-xs font-medium {{ $statusClasses[$task->status] ?? 'bg-gray-100 text-gray-800' }}">
            {{ ucfirst(str_replace('_', ' ', $task->status)) }}
        </span>

        <span class="text-sm text-gray-500">
            {{ $task->due_date?->format('M d, Y') ?? 'Not set' }}
        </span>
    </div>

    <div class="flex flex-wrap gap-2 border-t border-gray-100 pt-4">
        <a href="{{ route('tasks.show', $task) }}" class="rounded bg-gray-100 px-3 py-2 text-sm hover:bg-gray-200">
            View
        </a>

        <a href="{{ route('tasks.edit', $task) }}" class="rounded bg-blue-600 px-3 py-2 text-sm text-white hover:bg-blue-700">
            Edit
        </a>

        <button type="button" class="rounded bg-red-600 px-3 py-2 text-sm text-white hover:bg-red-700" data-id="{{ $task->id }}" onclick="openDeleteConfirmation(this)">
            Delete
        </button>
    </div>
</article>
