@extends('layouts.app')
@section('title', 'System Status')
@section('content')
<div class="max-w-2xl mx-auto py-10">
    <h1 class="text-3xl font-bold mb-4">System Status</h1>
    <div class="bg-white rounded-lg shadow p-6">
        <p class="mb-4 text-gray-700">All systems are operational.</p>
        <ul class="list-disc pl-6 text-gray-700">
            <li>API: <span class="text-green-600 font-semibold">Operational</span></li>
            <li>Database: <span class="text-green-600 font-semibold">Operational</span></li>
            <li>Web Interface: <span class="text-green-600 font-semibold">Operational</span></li>
        </ul>
        <p class="mt-4 text-sm text-gray-500">Last updated: {{ now()->format('Y-m-d H:i:s') }}</p>
    </div>
</div>
@endsection 