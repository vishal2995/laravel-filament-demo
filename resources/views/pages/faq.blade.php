@extends('layouts.app')
@section('title', 'FAQ')
@section('content')
<div class="max-w-3xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-4">Frequently Asked Questions</h1>
    <div class="space-y-6">
        <div>
            <h2 class="text-xl font-semibold">How do I reset my password?</h2>
            <p class="text-gray-700">Go to the login page and click on "Forgot Password?". Follow the instructions to reset your password via email.</p>
        </div>
        <div>
            <h2 class="text-xl font-semibold">How can I contact support?</h2>
            <p class="text-gray-700">You can contact us via the <a href="/contact-us" class="text-blue-600 hover:underline">Contact Us</a> page or email us at support@example.com.</p>
        </div>
        <div>
            <h2 class="text-xl font-semibold">Where can I find the documentation?</h2>
            <p class="text-gray-700">All documentation is available on the <a href="/documentation" class="text-blue-600 hover:underline">Documentation</a> page.</p>
        </div>
        <div>
            <h2 class="text-xl font-semibold">How do I report a bug?</h2>
            <p class="text-gray-700">Please use the <a href="/contact-us" class="text-blue-600 hover:underline">Contact Us</a> page to report any issues or bugs you encounter.</p>
        </div>
    </div>
</div>
@endsection 