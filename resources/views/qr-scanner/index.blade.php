@extends('layouts.qr-scanner')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <!-- Scanner Section -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">QR Scanner</h2>
        
        <div class="mb-4">
            <button onclick="startScanner()" class="w-full bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600 mb-2">
                Start Scanner
            </button>
            <button onclick="stopScanner()" class="w-full bg-red-500 text-white px-4 py-2 rounded hover:bg-red-600">
                Stop Scanner
            </button>
        </div>

        <div id="reader" class="border-2 border-gray-300 rounded-lg p-4">
            <div class="text-gray-500 text-center">
                <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                </svg>
                <p>Click "Start Scanner" to begin scanning QR codes</p>
            </div>
        </div>
    </div>

    <!-- Recent QR Codes -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-4">Recent QR Codes</h2>
        
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="space-y-3">
            @forelse($qrCodes as $qrCode)
                <div class="border rounded-lg p-4 hover:bg-gray-50">
                    <div class="flex justify-between items-start">
                        <div class="flex-1">
                            <h3 class="font-semibold text-gray-900">{{ $qrCode->title }}</h3>
                            <p class="text-sm text-gray-600 mt-1">{{ $qrCode->description }}</p>
                            <div class="flex items-center mt-2 text-xs text-gray-500">
                                <span class="bg-blue-100 text-blue-800 px-2 py-1 rounded">{{ $qrCode->type }}</span>
                                <span class="ml-2">Scans: {{ $qrCode->scan_count }}</span>
                                @if($qrCode->isExpired())
                                    <span class="ml-2 text-red-500">Expired</span>
                                @endif
                            </div>
                        </div>
                        <div class="flex space-x-2 ml-4">
                            <a href="{{ route('qr-scanner.show', $qrCode) }}" class="text-blue-500 hover:text-blue-700">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                </svg>
                            </a>
                            <form action="{{ route('qr-scanner.destroy', $qrCode) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-red-500 hover:text-red-700">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            @empty
                <div class="text-center py-8 text-gray-500">
                    <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    <p>No QR codes created yet</p>
                    <a href="{{ route('qr-scanner.create') }}" class="mt-4 inline-block bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                        Create Your First QR Code
                    </a>
                </div>
            @endforelse
        </div>

        @if($qrCodes->hasPages())
            <div class="mt-6">
                {{ $qrCodes->links() }}
            </div>
        @endif
    </div>
</div>

<!-- Quick Stats -->
<div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
    <div class="bg-white rounded-lg shadow-md p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-900">Total QR Codes</h3>
        <p class="text-3xl font-bold text-blue-500 mt-2">{{ $qrCodes->total() }}</p>
    </div>
    <div class="bg-white rounded-lg shadow-md p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-900">Total Scans</h3>
        <p class="text-3xl font-bold text-green-500 mt-2">{{ $qrCodes->sum('scan_count') }}</p>
    </div>
    <div class="bg-white rounded-lg shadow-md p-6 text-center">
        <h3 class="text-lg font-semibold text-gray-900">Active Codes</h3>
        <p class="text-3xl font-bold text-purple-500 mt-2">{{ $qrCodes->where('is_active', true)->count() }}</p>
    </div>
</div>
@endsection
