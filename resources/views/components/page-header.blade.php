@props(['title', 'description' => null, 'actions' => null])

<div class="mb-6">
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between">
        <div class="flex-1">
            <h1 class="text-2xl font-bold text-gray-900">{{ $title }}</h1>
            @if($description)
                <p class="mt-2 text-gray-600">{{ $description }}</p>
            @endif
        </div>
        @if($actions)
            <div class="mt-4 sm:mt-0 sm:ml-4">
                {{ $actions }}
            </div>
        @endif
    </div>
</div> 