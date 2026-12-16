<!DOCTYPE html>
<html>
<head>
    <title>Assignment - HAUS NUO-Pay</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-50 min-h-screen py-12">
    <div class="max-w-2xl mx-auto px-6">
        <div class="bg-white p-8 rounded-2xl shadow">
            <h1 class="text-2xl font-bold mb-2">Assignment</h1>
            <p class="text-gray-500 mb-6">
                {{ $application->jobOpening->title }} · {{ $application->name }}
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

            <form action="{{ route('assignment.submit', $submission->token) }}" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @foreach($questions as $q)
                <div>
                    <label class="block font-semibold mb-2">
                        {{ $q->question }}
                        @if($q->is_required)<span class="text-red-500">*</span>@endif
                    </label>
                    @if($q->description)
                        <p class="text-sm text-gray-500 mb-2">{{ $q->description }}</p>
                    @endif

                    @if($q->type === 'text')
                        <input type="text" name="answers[{{ $q->id }}]" class="w-full border p-2.5 rounded-xl" {{ $q->is_required ? 'required' : '' }}>
                    @elseif($q->type === 'textarea')
                        <textarea name="answers[{{ $q->id }}]" rows="4" class="w-full border p-2.5 rounded-xl" {{ $q->is_required ? 'required' : '' }}></textarea>
                    @elseif($q->type === 'file')
                        <input type="file" name="files[{{ $q->id }}]" class="w-full border p-2.5 rounded-xl" {{ $q->is_required ? 'required' : '' }}>
                    @elseif($q->type === 'choice')
                        <select name="answers[{{ $q->id }}]" class="w-full border p-2.5 rounded-xl" {{ $q->is_required ? 'required' : '' }}>
                            <option value="">Select</option>
                            @foreach($q->options ?? [] as $opt)
                                <option value="{{ $opt }}">{{ $opt }}</option>
                            @endforeach
                        </select>
                    @endif
                </div>
                @endforeach

                <button type="submit" class="w-full bg-blue-600 text-white font-semibold py-3 rounded-xl hover:bg-blue-700">
                    Submit Assignment
                </button>
            </form>
        </div>
    </div>
</body>
</html>