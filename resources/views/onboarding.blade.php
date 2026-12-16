<!DOCTYPE html>
<html>
<head>
    <title>Onboarding - HAUS NUO-Pay</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-2xl mx-auto px-6">
        <div class="bg-white p-8 rounded-2xl shadow">
            <h1 class="text-2xl font-bold mb-2">Welcome to HAUS NUO-Pay!</h1>
            <p class="text-gray-500 mb-6">
                {{ $application->jobOpening->title ?? 'Position' }} · {{ $application->name }}
            </p>

            <p class="text-sm text-gray-600 mb-6">
                Please complete the following onboarding tasks. All required tasks must be completed.
            </p>

            @if($errors->any())
                <div class="bg-red-100 text-red-700 p-3 rounded mb-4">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('onboarding.submit', $submission->token) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @foreach($tasks as $task)
                <div>
                    <label class="block font-semibold mb-2">
                        {{ $task->title }}
                        @if($task->is_required)<span class="text-red-500">*</span>@endif
                    </label>
                    @if($task->description)
                        <p class="text-sm text-gray-500 mb-2">{{ $task->description }}</p>
                    @endif

                    @if($task->type === 'text')
                        <input type="text" name="tasks[{{ $task->id }}]" class="w-full border p-2.5 rounded-xl" {{ $task->is_required ? 'required' : '' }}>
                    @elseif($task->type === 'checkbox')
                        <label class="flex items-center gap-2">
                            <input type="checkbox" name="tasks[{{ $task->id }}]" value="1" {{ $task->is_required ? 'required' : '' }}>
                            <span>I confirm</span>
                        </label>
                    @elseif($task->type === 'document')
                        <input type="file" name="files[{{ $task->id }}]" class="w-full border p-2.5 rounded-xl" {{ $task->is_required ? 'required' : '' }}>
                    @elseif($task->type === 'form')
                        <textarea name="tasks[{{ $task->id }}]" rows="3" class="w-full border p-2.5 rounded-xl" {{ $task->is_required ? 'required' : '' }}></textarea>
                    @endif
                </div>
                @endforeach

                <button type="submit" class="w-full bg-green-600 text-white font-semibold py-3 rounded-xl hover:bg-green-700">
                    Complete Onboarding
                </button>
            </form>
        </div>
    </div>
</body>
</html>