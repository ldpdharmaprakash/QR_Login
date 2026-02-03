@extends('layouts.auth')

@section('title', 'Login')
@section('subtitle', 'Choose your preferred login method')

@section('content')
<!-- Login Method Tabs -->
<div class="bg-white shadow rounded-lg">
    <div class="border-b border-gray-200">
        <nav class="flex -mb-px">
            <button type="button" onclick="showTab('password')" id="password-tab" 
                class="tab-button py-2 px-4 border-b-2 border-blue-500 font-medium text-sm text-blue-600 focus:outline-none">
                🔐 Password Login
            </button>
            <button type="button" onclick="showTab('qr')" id="qr-tab"
                class="tab-button py-2 px-4 border-b-2 border-transparent font-medium text-sm text-gray-500 hover:text-gray-700 hover:border-gray-300 focus:outline-none">
                📱 QR Code Login
            </button>
        </nav>
    </div>

    <!-- Password Login Panel -->
    <div id="password-panel" class="p-6">
        <form action="{{ route('login.post') }}" method="POST">
            @csrf
            
            @if($errors->any())
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                    <ul class="list-disc list-inside">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="space-y-4">
                <div>
                    <label for="email" class="block text-sm font-medium text-gray-700">Email Address</label>
                    <input id="email" name="email" type="email" required
                        class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                        placeholder="Enter your email" value="{{ old('email') }}">
                </div>

                <div>
                    <label for="password" class="block text-sm font-medium text-gray-700">Password</label>
                    <input id="password" name="password" type="password" required
                        class="mt-1 appearance-none relative block w-full px-3 py-2 border border-gray-300 placeholder-gray-500 text-gray-900 rounded-md focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm"
                        placeholder="Enter your password">
                </div>
            </div>

            <div class="mt-6">
                <button type="submit"
                    class="group relative w-full flex justify-center py-2 px-4 border border-transparent text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                    Sign In
                </button>
            </div>
        </form>
    </div>

    <!-- QR Login Panel -->
    <div id="qr-panel" class="p-6 hidden">
        <div class="text-center">
            <div class="mb-4">
                <h3 class="text-lg font-medium text-gray-900 mb-2">Scan Your QR Code</h3>
                <p class="text-sm text-gray-600">Use your camera to scan your personal QR code for instant login</p>
            </div>

            <div class="mb-4">
                <button onclick="startQRScanner()" id="start-scanner-btn"
                    class="bg-green-500 text-white px-6 py-3 rounded-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500">
                    📷 Start Camera Scanner
                </button>
                <button onclick="stopQRScanner()" id="stop-scanner-btn" style="display:none;"
                    class="bg-red-500 text-white px-6 py-3 rounded-md hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 ml-2">
                    ⏹ Stop Scanner
                </button>
            </div>

            <div id="qr-reader" class="border-2 border-gray-300 rounded-lg p-4 mb-4">
                <div class="text-gray-500">
                    <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                    </svg>
                    <p>Click "Start Camera Scanner" to begin</p>
                </div>
            </div>

            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h4 class="text-sm font-medium text-blue-800 mb-2">💡 How to use QR Login:</h4>
                <ul class="text-sm text-blue-700 space-y-1 text-left">
                    <li>1. Click "Start Camera Scanner"</li>
                    <li>2. Allow camera access when prompted</li>
                    <li>3. Point camera at your QR code</li>
                    <li>4. You'll be logged in automatically!</li>
                </ul>
            </div>

            <div class="mt-4">
                <a href="{{ route('register') }}" class="text-sm text-blue-600 hover:text-blue-500">
                    Don't have an account? Register here
                </a>
            </div>
        </div>
    </div>
</div>
@endsection

@section('footer')
    <p class="mt-2 text-sm text-gray-600">
        Don't have an account?
        <a href="{{ route('register') }}" class="font-medium text-blue-600 hover:text-blue-500">
            Sign up here
        </a>
    </p>
@endsection

@section('scripts')
<script>
function showTab(tabName) {
    // Hide all panels
   document.getElementById('password-panel').classList.add('hidden');
    document.getElementById('qr-panel').classList.add('hidden');
    
    // Remove active state from all tabs
    document.querySelectorAll('.tab-button').forEach(btn => {
        btn.classList.remove('border-blue-500', 'text-blue-600');
        btn.classList.add('border-transparent', 'text-gray-500');
    });
    
    // Show selected panel and activate tab
    if (tabName === 'password') {
        document.getElementById('password-panel').classList.remove('hidden');
        document.getElementById('password-tab').classList.add('border-blue-500', 'text-blue-600');
        document.getElementById('password-tab').classList.remove('border-transparent', 'text-gray-500');
    } else {
        document.getElementById('qr-panel').classList.remove('hidden');
        document.getElementById('qr-tab').classList.add('border-blue-500', 'text-blue-600');
        document.getElementById('qr-tab').classList.remove('border-transparent', 'text-gray-500');
    }
}

function startQRScanner() {
    document.getElementById('start-scanner-btn').style.display = 'none';
    document.getElementById('stop-scanner-btn').style.display = 'inline-block';
    
    const html5QrCode = new Html5Qrcode("qr-reader");
    
    html5QrCode.start(
        { facingMode: "environment" },
        {
            fps: 10,
            qrbox: { width: 250, height: 250 }
        },
        (decodedText, decodedResult) => {
            // Stop scanner on successful scan
            html5QrCode.stop();
            window.location.href = `/auth/qr/${decodedText}`;
        },
        (errorMessage) => {
            // Handle scan error silently
        }
    ).catch((err) => {
        console.error(`Unable to start scanning: ${err}`);
        document.getElementById('qr-reader').innerHTML = '<div class="text-red-500 text-center">Camera access denied or not available</div>';
        document.getElementById('start-scanner-btn').style.display = 'inline-block';
        document.getElementById('stop-scanner-btn').style.display = 'none';
    });
}

function stopQRScanner() {
    const html5QrCode = new Html5Qrcode("qr-reader");
    html5QrCode.stop().then(() => {
        document.getElementById('qr-reader').innerHTML = `
            <div class="text-gray-500">
                <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                </svg>
                <p>Scanner stopped</p>
            </div>
        `;
        document.getElementById('start-scanner-btn').style.display = 'inline-block';
        document.getElementById('stop-scanner-btn').style.display = 'none';
    }).catch((err) => {
        console.error(`Unable to stop scanning: ${err}`);
    });
}
</script>
@endsection
