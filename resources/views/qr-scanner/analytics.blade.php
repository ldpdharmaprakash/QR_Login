@extends('layouts.qr-scanner')

@section('content')
<div class="max-w-6xl mx-auto">
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-2xl font-bold text-gray-900 mb-6">QR Scanner Analytics</h2>

        <!-- Overview Stats -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-8">
            <div class="bg-blue-50 rounded-lg p-6 text-center">
                <h3 class="text-lg font-semibold text-blue-900">Total QR Codes</h3>
                <p class="text-3xl font-bold text-blue-600 mt-2">{{ $totalQRs }}</p>
            </div>
            <div class="bg-green-50 rounded-lg p-6 text-center">
                <h3 class="text-lg font-semibold text-green-900">Total Scans</h3>
                <p class="text-3xl font-bold text-green-600 mt-2">{{ $totalScans }}</p>
            </div>
            <div class="bg-purple-50 rounded-lg p-6 text-center">
                <h3 class="text-lg font-semibold text-purple-900">Active Codes</h3>
                <p class="text-3xl font-bold text-purple-600 mt-2">{{ $activeQRs }}</p>
            </div>
            <div class="bg-orange-50 rounded-lg p-6 text-center">
                <h3 class="text-lg font-semibold text-orange-900">Avg Scans/QR</h3>
                <p class="text-3xl font-bold text-orange-600 mt-2">{{ $totalQRs > 0 ? round($totalScans / $totalQRs, 1) : 0 }}</p>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
            <!-- Top Performing QR Codes -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Top Performing QR Codes</h3>
                @if($topQRs->count() > 0)
                    <div class="space-y-3">
                        @foreach($topQRs as $index => $qrCode)
                            <div class="bg-white rounded-lg p-4 flex justify-between items-center">
                                <div>
                                    <h4 class="font-medium text-gray-900">{{ $qrCode->title }}</h4>
                                    <p class="text-sm text-gray-600">{{ $qrCode->type }}</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-2xl font-bold text-blue-500">{{ $qrCode->scan_logs_count }}</p>
                                    <p class="text-xs text-gray-500">scans</p>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <p>No QR codes with scans yet</p>
                    </div>
                @endif
            </div>

            <!-- Recent Scans -->
            <div class="bg-gray-50 rounded-lg p-6">
                <h3 class="text-lg font-semibold text-gray-900 mb-4">Recent Scans</h3>
                @if($recentScans->count() > 0)
                    <div class="space-y-3">
                        @foreach($recentScans as $scan)
                            <div class="bg-white rounded-lg p-4">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h4 class="font-medium text-gray-900">{{ $scan->qrCode->title }}</h4>
                                        <p class="text-sm text-gray-600">{{ $scan->scanned_at->diffForHumans() }}</p>
                                    </div>
                                    <div class="text-right">
                                        <p class="text-sm text-gray-500">{{ $scan->scanner_ip }}</p>
                                        <p class="text-xs text-gray-400">{{ $scan->metadata['device']['browser'] ?? 'Unknown' }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-8 text-gray-500">
                        <p>No scans recorded yet</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Device Analytics -->
        <div class="mt-8 bg-gray-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Device Analytics</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white rounded-lg p-4 text-center">
                    <h4 class="font-medium text-gray-700">Mobile vs Desktop</h4>
                    <div class="mt-4">
                        <div class="text-2xl font-bold text-blue-500">
                            {{ $recentScans->filter(function($scan) { return $scan->metadata['device']['is_mobile'] ?? false; })->count() }}
                        </div>
                        <p class="text-sm text-gray-500">Mobile Scans</p>
                    </div>
                    <div class="mt-2">
                        <div class="text-2xl font-bold text-green-500">
                            {{ $recentScans->filter(function($scan) { return !($scan->metadata['device']['is_mobile'] ?? false); })->count() }}
                        </div>
                        <p class="text-sm text-gray-500">Desktop Scans</p>
                    </div>
                </div>

                <div class="bg-white rounded-lg p-4 text-center">
                    <h4 class="font-medium text-gray-700">Top Browsers</h4>
                    <div class="mt-4 space-y-2">
                        @php
                            $browsers = $recentScans->groupBy(function($scan) {
                                return $scan->metadata['device']['browser'] ?? 'Unknown';
                            })->map->count()->sortDesc()->take(3);
                        @endphp
                        @foreach($browsers as $browser => $count)
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">{{ $browser }}</span>
                                <span class="text-sm font-medium text-gray-900">{{ $count }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div class="bg-white rounded-lg p-4 text-center">
                    <h4 class="font-medium text-gray-700">Top Platforms</h4>
                    <div class="mt-4 space-y-2">
                        @php
                            $platforms = $recentScans->groupBy(function($scan) {
                                return $scan->metadata['device']['platform'] ?? 'Unknown';
                            })->map->count()->sortDesc()->take(3);
                        @endphp
                        @foreach($platforms as $platform => $count)
                            <div class="flex justify-between items-center">
                                <span class="text-sm text-gray-600">{{ $platform }}</span>
                                <span class="text-sm font-medium text-gray-900">{{ $count }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <!-- Export Options -->
        <div class="mt-8 bg-gray-50 rounded-lg p-6">
            <h3 class="text-lg font-semibold text-gray-900 mb-4">Export Data</h3>
            <div class="flex space-x-4">
                <button onclick="exportData('csv')" class="bg-blue-500 text-white px-4 py-2 rounded hover:bg-blue-600">
                    Export as CSV
                </button>
                <button onclick="exportData('json')" class="bg-green-500 text-white px-4 py-2 rounded hover:bg-green-600">
                    Export as JSON
                </button>
                <a href="{{ route('qr-scanner.index') }}" class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
                    Back to Dashboard
                </a>
            </div>
        </div>
    </div>
</div>

<script>
function exportData(format) {
    // This would typically make an AJAX call to export the data
    alert(`Export functionality for ${format.toUpperCase()} would be implemented here with a backend endpoint.`);
}
</script>
@endsection
