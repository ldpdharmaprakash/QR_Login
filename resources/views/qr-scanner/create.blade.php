@extends('layouts.qr-scanner')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">Create QR Code</h2>

        @if($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('qr-scanner.store') }}" method="POST">
            @csrf
            
            <div class="mb-4">
                <label for="title" class="block text-sm font-medium text-gray-700 mb-2">Title *</label>
                <input type="text" id="title" name="title" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    value="{{ old('title') }}" placeholder="Enter QR code title">
            </div>

            <div class="mb-4">
                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">Description</label>
                <textarea id="description" name="description" rows="3"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    placeholder="Enter description (optional)">{{ old('description') }}</textarea>
            </div>

            <div class="mb-4">
                <label for="type" class="block text-sm font-medium text-gray-700 mb-2">Type *</label>
                <select id="type" name="type" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    onchange="updateDataField()">
                    <option value="url" {{ old('type') == 'url' ? 'selected' : '' }}>URL</option>
                    <option value="text" {{ old('type') == 'text' ? 'selected' : '' }}>Text</option>
                    <option value="email" {{ old('type') == 'email' ? 'selected' : '' }}>Email</option>
                    <option value="phone" {{ old('type') == 'phone' ? 'selected' : '' }}>Phone</option>
                </select>
            </div>

            <div class="mb-4">
                <label for="data" class="block text-sm font-medium text-gray-700 mb-2">Content *</label>
                <input type="text" id="data" name="data" required
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    value="{{ old('data') }}" placeholder="Enter content based on type">
                <p class="text-sm text-gray-500 mt-1" id="data-help">Enter the full URL including https://</p>
            </div>

            <div class="mb-4">
                <label for="expires_at" class="block text-sm font-medium text-gray-700 mb-2">Expiration Date (Optional)</label>
                <input type="datetime-local" id="expires_at" name="expires_at"
                    class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500"
                    value="{{ old('expires_at') }}">
                <p class="text-sm text-gray-500 mt-1">Leave empty for no expiration</p>
            </div>

            <div class="flex space-x-4">
                <button type="submit" class="flex-1 bg-blue-500 text-white px-4 py-2 rounded-md hover:bg-blue-600 transition-colors">
                    Create QR Code
                </button>
                <a href="{{ route('qr-scanner.index') }}" class="flex-1 bg-gray-500 text-white px-4 py-2 rounded-md hover:bg-gray-600 transition-colors text-center">
                    Cancel
                </a>
            </div>
        </form>
    </div>

    <!-- Preview Section -->
    <div class="bg-white rounded-lg shadow-md p-6 mt-6">
        <h3 class="text-lg font-semibold text-gray-900 mb-4">QR Code Preview</h3>
        <div id="qr-preview" class="text-center">
            <div class="border-2 border-dashed border-gray-300 rounded-lg p-8">
                <svg class="w-16 h-16 mx-auto mb-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                </svg>
                <p class="text-gray-500">QR code preview will appear here</p>
            </div>
        </div>
    </div>
</div>

<script>
function updateDataField() {
    const type = document.getElementById('type').value;
    const dataField = document.getElementById('data');
    const dataHelp = document.getElementById('data-help');
    
    switch(type) {
        case 'url':
            dataField.placeholder = 'https://example.com';
            dataField.type = 'url';
            dataHelp.textContent = 'Enter the full URL including https://';
            break;
        case 'text':
            dataField.placeholder = 'Enter your text message';
            dataField.type = 'text';
            dataHelp.textContent = 'Enter any text content';
            break;
        case 'email':
            dataField.placeholder = 'email@example.com';
            dataField.type = 'email';
            dataHelp.textContent = 'Enter the email address';
            break;
        case 'phone':
            dataField.placeholder = '+1234567890';
            dataField.type = 'tel';
            dataHelp.textContent = 'Enter the phone number with country code';
            break;
    }
}

// Initialize on page load
document.addEventListener('DOMContentLoaded', function() {
    updateDataField();
});
</script>
@endsection
