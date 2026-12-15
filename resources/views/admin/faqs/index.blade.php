@extends('layouts.admin')
@section('title', 'FAQs')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h2 class="text-2xl font-bold">FAQs</h2>
    <a href="{{ route('admin.faqs.create') }}" class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">+ Add FAQ</a>
</div>

<table class="w-full bg-white rounded shadow">
    <thead class="bg-gray-200">
        <tr>
            <th class="p-3 text-left">Question</th>
            <th class="p-3 text-left">Order</th>
            <th class="p-3 text-left">Actions</th>
        </tr>
    </thead>
    <tbody>
        @forelse($faqs as $faq)
        <tr class="border-t">
            <td class="p-3">{{ $faq->question }}</td>
            <td class="p-3">{{ $faq->order }}</td>
            <td class="p-3 space-x-2">
                <a href="{{ route('admin.faqs.show', $faq) }}" class="text-gray-600">View</a>
                <a href="{{ route('admin.faqs.edit', $faq) }}" class="text-blue-600">Edit</a>
                <form action="{{ route('admin.faqs.destroy', $faq) }}" method="POST" class="inline">
                    @csrf @method('DELETE')
                    <button class="text-red-600" onclick="return confirm('Delete this FAQ?')">Delete</button>
                </form>
            </td>
        </tr>
        @empty
        <tr><td colspan="3" class="p-3 text-center text-gray-500">No FAQs yet.</td></tr>
        @endforelse
    </tbody>
</table>
<div class="mt-4">{{ $faqs->links() }}</div>
@endsection