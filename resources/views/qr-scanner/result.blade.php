@extends('layouts.qr-scanner')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-8 text-center">
        @if($qrCode)
            <div class="mb-6">
                <h2 class="text-2xl font-bold text-gray-900 mb-2">QR Code Scanned Successfully!</h2>
                <p class="text-gray-600">{{ $qrCode->title }}</p>
            </div>

            <div class="bg-gray-50 rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">QR Code Content</h3>
                
                @switch($qrCode->type)
                    @case('url')
                        <div class="text-blue-600">
                            <svg class="w-12 h-12 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path>
                            </svg>
                            <p class="text-lg font-medium">URL</p>
                            <a href="{{ $qrCode->data }}" target="_blank" class="text-blue-500 hover:underline break-all">
                                {{ $qrCode->data }}
                            </a>
                        </div>
                        <div class="mt-4">
                            <a href="{{ $qrCode->data }}" target="_blank" class="bg-blue-500 text-white px-6 py-2 rounded hover:bg-blue-600">
                                Open Link
                            </a>
                        </div>
                        @break

                    @case('text')
                        <div class="text-gray-700">
                            <svg class="w-12 h-12 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            <p class="text-lg font-medium">Text Content</p>
                            <p class="text-base mt-2 bg-white p-4 rounded border">{{ $qrCode->data }}</p>
                        </div>
                        @break

                    @case('email')
                        <div class="text-green-600">
                            <svg class="w-12 h-12 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            </svg>
                            <p class="text-lg font-medium">Email</p>
                            <a href="mailto:{{ $qrCode->data }}" class="text-green-500 hover:underline">
                                {{ $qrCode->data }}
                            </a>
                        </div>
                        <div class="mt-4">
                            <a href="mailto:{{ $qrCode->data }}" class="bg-green-500 text-white px-6 py-2 rounded hover:bg-green-600">
                                Send Email
                            </a>
                        </div>
                        @break

                    @case('phone')
                        <div class="text-purple-600">
                            <svg class="w-12 h-12 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            </svg>
                            <p class="text-lg font-medium">Phone Number</p>
                            <a href="tel:{{ $qrCode->data }}" class="text-purple-500 hover:underline">
                                {{ $qrCode->data }}
                            </a>
                        </div>
                        <div class="mt-4">
                            <a href="tel:{{ $qrCode->data }}" class="bg-purple-500 text-white px-6 py-2 rounded hover:bg-purple-600">
                                Call Now
                            </a>
                        </div>
                        @break

                    @default
                        <div class="text-gray-700">
                            <p class="text-lg font-medium">Content</p>
                            <p class="text-base mt-2">{{ $qrCode->data }}</p>
                        </div>
                @endswitch
            </div>

            <div class="text-sm text-gray-500">
                <p>Scan #{{ $qrCode->scan_count }} • Scanned at {{ now()->format('M d, Y H:i:s') }}</p>
            </div>
        @else
            <div class="text-red-500">
                <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                </svg>
                <h2 class="text-2xl font-bold mb-2">QR Code Not Found</h2>
                <p class="text-gray-600">The QR code you scanned could not be found or may have expired.</p>
            </div>
        @endif

        <div class="mt-8 space-y-4">
            <a href="{{ route('qr-scanner.index') }}" class="block w-full bg-blue-500 text-white px-6 py-3 rounded hover:bg-blue-600">
                Back to Scanner
            </a>
            <button onclick="window.history.back()" class="block w-full bg-gray-500 text-white px-6 py-3 rounded hover:bg-gray-600">
                Go Back
            </button>
        </div>
    </div>
</div>
@endsection
