@extends('layouts.app')
@section('title', 'Documentation')
@section('content')
<div class="max-w-4xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-4">Documentation</h1>
    <p class="mb-6 text-gray-700">Find all the guides, API references, and resources you need to use our system.</p>
    <div class="space-y-8">
        <div>
            <h2 class="text-xl font-semibold mb-2">Getting Started</h2>
            <ul class="list-disc pl-6 text-gray-700">
                <li>Introduction to the system</li>
                <li>How to create and manage brands, products, and orders</li>
                <li>User roles and permissions</li>
            </ul>
        </div>
        <div>
            <h2 class="text-xl font-semibold mb-2">API Reference</h2>
            <ul class="list-disc pl-6 text-gray-700">
                <li>Authentication endpoints</li>
                <li>CRUD operations for all resources</li>
                <li>Error handling and status codes</li>
            </ul>
        </div>
        <div>
            <h2 class="text-xl font-semibold mb-2">Advanced Topics</h2>
            <ul class="list-disc pl-6 text-gray-700">
                <li>Customizing the dashboard</li>
                <li>Integrating with third-party services</li>
                <li>Performance tips</li>
            </ul>
        </div>
    </div>
</div>
@endsection 