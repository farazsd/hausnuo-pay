@extends('layouts.admin')
@section('title', 'FAQ Details')

@section('content')
<a href="{{ route('admin.faqs.index') }}" class="text-blue-600 mb-4 inline-block">← Back to FAQs</a>
<h2 class="text-2xl font-bold mb-4">FAQ Details</h2>

<div class="bg-white p-6 rounded shadow space-y-3">
    <p><strong>Question:</strong> {{ $faq->question }}</p>
    <p><strong>Answer:</strong> {{ $faq->answer }}</p>
    <p><strong>Order:</strong> {{ $faq->order }}</p>
</div>
@endsection