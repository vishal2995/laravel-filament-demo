@php($pageTitle = 'Help Center')
@php($pageDescription = 'Find answers, guides, and resources to help you use our system effectively.')

<div class="max-w-4xl mx-auto py-10">
    <div class="bg-white rounded-2xl shadow-lg p-8 mb-8 border border-gray-100">
        <div class="flex items-center mb-6">
            <div class="bg-gradient-to-r from-amber-500 to-orange-500 rounded-lg w-16 h-16 flex items-center justify-center mr-4">
                <svg class="w-14 h-14 text-white" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 14h.01M16 10h.01M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9 9 4.03 9 9z" />
                </svg>
            </div>
            <div>
                <h1 class="text-3xl font-bold text-gray-900">Help Center</h1>
                <p class="text-gray-500 mt-1">Find answers, guides, and resources to help you use our system effectively.</p>
            </div>
        </div>
        <form class="mb-6">
            <label for="help-search" class="sr-only">Search Help Center</label>
            <div class="relative">
                <input id="help-search" type="text" placeholder="Search articles, topics, or keywords..." class="w-full rounded-lg border border-gray-200 pl-10 pr-4 py-2 focus:ring-amber-500 focus:border-amber-500 text-gray-800" disabled>
                <div class="absolute left-3 top-2.5 text-gray-400">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="11" cy="11" r="8" />
                        <line x1="21" y1="21" x2="16.65" y2="16.65" />
                    </svg>
                </div>
            </div>
        </form>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            <a href="/faq" class="flex items-center p-5 bg-amber-50 rounded-xl border border-amber-100 hover:bg-amber-100 transition">
                <div class="bg-amber-500 text-white rounded-lg w-16 h-16 flex items-center justify-center mr-4">
                    <svg class="w-14 h-14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8 10h.01M12 14h.01M16 10h.01M21 12c0 4.97-4.03 9-9 9s-9-4.03-9-9 4.03-9 9-9 9 4.03 9 9z" />
                    </svg>
                </div>
                <div>
                    <div class="font-semibold text-lg text-amber-900">Frequently Asked Questions</div>
                    <div class="text-amber-800 text-sm">Browse common questions and answers.</div>
                </div>
            </a>
            <a href="/documentation" class="flex items-center p-5 bg-blue-50 rounded-xl border border-blue-100 hover:bg-blue-100 transition">
                <div class="bg-blue-500 text-white rounded-lg w-16 h-16 flex items-center justify-center mr-4">
                    <svg class="w-14 h-14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 20h9" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m0 0H3" />
                    </svg>
                </div>
                <div>
                    <div class="font-semibold text-lg text-blue-900">Documentation</div>
                    <div class="text-blue-800 text-sm">Read guides and API references.</div>
                </div>
            </a>
            <a href="/contact-us" class="flex items-center p-5 bg-green-50 rounded-xl border border-green-100 hover:bg-green-100 transition">
                <div class="bg-green-500 text-white rounded-lg w-16 h-16 flex items-center justify-center mr-4">
                    <svg class="w-14 h-14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 10.34V6a2 2 0 0 0-2-2H5a2 2 0 0 0-2 2v8a2 2 0 0 0 2 2h5.34" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 10.34a8.38 8.38 0 0 1-7.34 7.34" />
                        <circle cx="21" cy="21" r="1" />
                    </svg>
                </div>
                <div>
                    <div class="font-semibold text-lg text-green-900">Contact Support</div>
                    <div class="text-green-800 text-sm">Get in touch with our team.</div>
                </div>
            </a>
            <a href="/system-status" class="flex items-center p-5 bg-purple-50 rounded-xl border border-purple-100 hover:bg-purple-100 transition">
                <div class="bg-purple-500 text-white rounded-lg w-16 h-16 flex items-center justify-center mr-4">
                    <svg class="w-14 h-14" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <circle cx="12" cy="12" r="10" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6l4 2" />
                    </svg>
                </div>
                <div>
                    <div class="font-semibold text-lg text-purple-900">System Status</div>
                    <div class="text-purple-800 text-sm">Check current system health.</div>
                </div>
            </a>
        </div>
    </div>
    <div class="text-center text-gray-400 text-sm mt-8">
        &copy; {{ date('Y') }} {{ config('app.name', 'Laravel') }}. All rights reserved.
    </div>
</div> 