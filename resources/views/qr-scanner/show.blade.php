@extends('layouts.qr-scanner')

@section('content')
<div class="max-w-4xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <!-- QR Code Header -->
        <div class="flex justify-between items-start mb-6">
            <div>
                <h2 class="text-2xl font-bold text-gray-900">{{ $qrCode->title }}</h2>
                <p class="text-gray-600 mt-1">{{ $qrCode->description }}</p>
                <div class="flex items-center mt-2 space-x-4">
                    <span class="bg-blue-100 text-blue-800 px-3 py-1 rounded-full text-sm">{{ $qrCode->type }}</span>
                    <span class="text-sm text-gray-500">Created: {{ $qrCode->created_at->format('M d, Y') }}</span>
                    @if($qrCode->expires_at)
                        <span class="text-sm {{ $qrCode->isExpired() ? 'text-red-500' : 'text-green-500' }}">
                            Expires: {{ $qrCode->expires_at->format('M d, Y H:i') }}
                        </span>
                    @endif
                </div>
            </div>
            <div class="flex space-x-2">
                <a href="{{ route('qr-scanner.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Back
                </a>
                <form action="{{ route('qr-scanner.destroy', $qrCode) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this QR code?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                        Delete
                    </button>
                </form>
            </div>
        </div>

        <!-- QR Code Display -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <div class="text-center">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">QR Code</h3>
                <div class="bg-gray-50 p-6 rounded-lg">
                    <img src="https://api.qrserver.com/v1/create-qr-code/?size=300x300&data={{ url('/scan/' . $qrCode->code) }}" 
                         alt="QR Code for {{ $qrCode->title }}" 
                         class="mx-auto border border-gray-300 rounded">
                    <p class="text-sm text-gray-600 mt-4">Scan this code to test</p>
                    <div class="mt-4 p-3 bg-gray-100 rounded text-xs font-mono break-all">
                        {{ url('/scan/' . $qrCode->code) }}
                    </div>
                </div>
            </div>

            <div>
                <h3 class="text-lg font-semibold text-gray-900 mb-4">QR Code Details</h3>
                <div class="space-y-4">
                    <div class="border rounded-lg p-4">
                        <h4 class="font-medium text-gray-700">Content</h4>
                        <p class="text-gray-900 mt-1">{{ $qrCode->data }}</p>
                    </div>
                    
                    <div class="border rounded-lg p-4">
                        <h4 class="font-medium text-gray-700">Statistics</h4>
                        <div class="grid grid-cols-2 gap-4 mt-2">
                            <div>
                                <p class="text-sm text-gray-500">Total Scans</p>
                                <p class="text-xl font-bold text-blue-500">{{ $qrCode->scan_count }}</p>
                            </div>
                            <div>
                                <p class="text-sm text-gray-500">Status</p>
                                <p class="text-xl font-bold {{ $qrCode->is_active ? 'text-green-500' : 'text-red-500' }}">
                                    {{ $qrCode->is_active ? 'Active' : 'Inactive' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <div class="border rounded-lg p-4">
                        <h4 class="font-medium text-gray-700">Quick Actions</h4>
                        <div class="space-y-2 mt-2">
                            @if($qrCode->type == 'url')
                                <a href="{{ $qrCode->data }}" target="_blank" class="block w-full bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 text-center">
                                    Open URL
                                </a>
                            @endif
                            @if($qrCode->type == 'email')
                                <a href="mailto:{{ $qrCode->data }}" class="block w-full bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600 text-center">
                                    Send Email
                                </a>
                            @endif
                            @if($qrCode->type == 'phone')
                                <a href="tel:{{ $qrCode->data }}" class="block w-full bg-purple-500 text-white px-4 py-2 rounded hover:bg-purple-600 text-center">
                                    Call Phone
                                </a>
                            @endif
                            <button onclick="copyToClipboard('{{ url('/scan/' . $qrCode->code) }}')" 
                                    class="w-full bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                                Copy Scan Link
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Scans -->
        <div class="mt-8">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Scans ({{ $qrCode->scanLogs->count() }})</h3>
            @if($qrCode->scanLogs->count() > 0)
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Time</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">IP Address</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Device</th>
                                <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Location</th>
                            </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                            @foreach($qrCode->scanLogs as $scan)
                                <tr>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $scan->scanned_at->format('M d, Y H:i:s') }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $scan->scanner_ip }}
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $scan->metadata['device']['browser'] ?? 'Unknown' }}
                                        @if($scan->metadata['device']['is_mobile'] ?? false)
                                            <span class="ml-1 text-xs bg-blue-100 text-blue-800 px-1 rounded">Mobile</span>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                        {{ $scan->location ?? 'Unknown' }}
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    <p>No scans yet</p>
                </div>
            @endif
        </div>
    </div>
</div>

<script>
function copyToClipboard(text) {
    navigator.clipboard.writeText(text).then(function() {
        alert('Scan link copied to clipboard!');
    }, function(err) {
        console.error('Could not copy text: ', err);
    });
}
</script>
@endsection
