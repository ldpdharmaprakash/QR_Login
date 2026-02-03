<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - QR Auth System</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100 min-h-screen">
    <!-- Navigation -->
    <nav class="bg-white shadow-lg">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <h1 class="text-xl font-bold text-gray-900">QR Auth System</h1>
                </div>
                <div class="flex items-center space-x-4">
                    <span class="text-gray-700">Welcome, {{ Auth::user()->name }}!</span>
                    <a href="{{ route('profile') }}" class="text-gray-600 hover:text-gray-900">Profile</a>
                    <a href="{{ route('qr-scanner.index') }}" class="text-gray-600 hover:text-gray-900">QR Scanner</a>
                    <form action="{{ route('logout') }}" method="POST" class="inline">
                        @csrf
                        <button type="submit" class="text-red-600 hover:text-red-900">Logout</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                <!-- User Information -->
                <div class="lg:col-span-1">
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Your Profile</h3>
                            <div class="space-y-3">
                                <div>
                                    <p class="text-sm text-gray-500">Full Name</p>
                                    <p class="font-medium">{{ Auth::user()->name }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Email Address</p>
                                    <p class="font-medium">{{ Auth::user()->email }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Account Type</p>
                                    <p class="font-medium">{{ ucfirst(Auth::user()->role) }}</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">Member Since</p>
                                    <p class="font-medium">{{ Auth::user()->created_at->format('M d, Y') }}</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- QR Code Section -->
                <div class="lg:col-span-2">
                    <div class="bg-white overflow-hidden shadow rounded-lg">
                        <div class="p-6">
                            <div class="flex justify-between items-center mb-6">
                                <h3 class="text-lg font-medium text-gray-900">Your Personal QR Code</h3>
                                <form action="{{ route('regenerate-qr') }}" method="POST" class="inline">
                                    @csrf
                                    <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white px-4 py-2 rounded text-sm">
                                        🔄 Regenerate QR
                                    </button>
                                </form>
                            </div>

                            @if(Auth::user()->qr_token)
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    <!-- QR Code Display -->
                                    <div class="text-center">
                                        <div class="bg-gray-50 p-6 rounded-lg">
                                            <img src="https://api.qrserver.com/v1/create-qr-code/?size=250x250&data={{ url('/auth/qr/' . Auth::user()->qr_token) }}" 
                                                 alt="Your Personal QR Code" 
                                                 class="mx-auto border border-gray-300 rounded-lg">
                                            <p class="text-sm text-gray-600 mt-4">Scan this code for instant login</p>
                                        </div>
                                    </div>

                                    <!-- QR Code Information -->
                                    <div>
                                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                                            <h4 class="font-medium text-blue-900 mb-3">🔐 How to use your QR Code:</h4>
                                            <ul class="text-sm text-blue-800 space-y-2">
                                                <li>• Go to the login page</li>
                                                <li>• Click "QR Code Login" tab</li>
                                                <li>• Scan your QR code with camera</li>
                                                <li>• You'll be logged in instantly!</li>
                                            </ul>
                                        </div>

                                        <div class="bg-green-50 border border-green-200 rounded-lg p-4 mt-4">
                                            <h4 class="font-medium text-green-900 mb-2">📱 Mobile Access:</h4>
                                            <p class="text-sm text-green-800 mb-3">Save this QR code to your phone for quick access:</p>
                                            <div class="space-y-2">
                                                <button onclick="downloadQR()" class="w-full bg-green-500 text-white px-4 py-2 rounded text-sm hover:bg-green-600">
                                                    📥 Download QR Code
                                                </button>
                                                <button onclick="copyQRLink()" class="w-full bg-gray-500 text-white px-4 py-2 rounded text-sm hover:bg-gray-600">
                                                    📋 Copy Login Link
                                                </button>
                                            </div>
                                        </div>

                                        <div class="mt-4 p-3 bg-gray-100 rounded text-xs font-mono break-all">
                                            <strong>Login URL:</strong><br>
                                            {{ url('/auth/qr/' . Auth::user()->qr_token) }}
                                        </div>
                                    </div>
                                </div>
                            @else
                                <div class="text-center py-8 text-red-500">
                                    <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <p>QR Code not available</p>
                                    <p class="text-sm mt-2">Please contact support to generate your QR code.</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="bg-white overflow-hidden shadow rounded-lg p-6 text-center">
                    <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V8a2 2 0 00-2-2h-5m-4 0V5a2 2 0 114 0v1m-4 0a2 2 0 104 0m-4 0v3a2 2 0 104 0v-3z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">QR Scanner</h3>
                    <p class="text-gray-600 mt-2">Create and manage QR codes</p>
                    <a href="{{ route('qr-scanner.index') }}" class="inline-block mt-4 text-blue-600 hover:text-blue-800">
                        Access Scanner →
                    </a>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg p-6 text-center">
                    <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">Profile</h3>
                    <p class="text-gray-600 mt-2">Update your account details</p>
                    <a href="{{ route('profile') }}" class="inline-block mt-4 text-green-600 hover:text-green-800">
                        Edit Profile →
                    </a>
                </div>

                <div class="bg-white overflow-hidden shadow rounded-lg p-6 text-center">
                    <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center mx-auto mb-4">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-medium text-gray-900">Analytics</h3>
                    <p class="text-gray-600 mt-2">View QR code statistics</p>
                    <a href="{{ route('qr-scanner.analytics') }}" class="inline-block mt-4 text-purple-600 hover:text-purple-800">
                        View Stats →
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script>
        function downloadQR() {
            const link = document.createElement('a');
            link.href = 'https://api.qrserver.com/v1/create-qr-code/?size=500x500&data={{ url('/auth/qr/' . Auth::user()->qr_token) }}';
            link.download = '{{ Auth::user()->name }}-QR-Code.png';
            link.click();
        }

        function copyQRLink() {
            const link = '{{ url('/auth/qr/' . Auth::user()->qr_token) }}';
            navigator.clipboard.writeText(link).then(function() {
                alert('Login link copied to clipboard!');
            });
        }
    </script>
</body>
</html>
