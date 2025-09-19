@extends('layouts.app')
@section('title', 'Contact Us')
@section('content')
<div class="max-w-2xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-4">Contact Us</h1>
    <p class="mb-6 text-gray-700">Have questions or need support? Reach out to us using the information below.</p>
    <div class="bg-white rounded-lg shadow p-6">
        <p class="mb-2"><strong>Email:</strong> <a href="mailto:support@example.com" class="text-blue-600 hover:underline">support@example.com</a></p>
        <p class="mb-2"><strong>Phone:</strong> +1 (555) 123-4567</p>
        <p class="mb-2"><strong>Support Hours:</strong> Mon-Fri, 9:00am - 6:00pm</p>
        <p class="mb-2"><strong>Address:</strong> 123 Main Street, City, Country</p>
    </div>
</div>
@endsection 