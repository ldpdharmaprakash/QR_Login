<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Auth System - @yield('title')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full space-y-8">
        <div>
            <div class="mx-auto h-12 w-12 flex items-center justify-center rounded-full bg-blue-100">
                <svg class="h-8 w-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                </svg>
            </div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                QR Auth System
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                @yield('subtitle')
            </p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')

        <div class="text-center">
            @yield('footer')
        </div>
    </div>

    @section('scripts')
    <script>
        // QR Scanner functionality for login
        function startQRScanner() {
            const html5QrCode = new Html5Qrcode("qr-reader");
            
            html5QrCode.start(
                { facingMode: "environment" },
                {
                    fps: 10,
                    qrbox: { width: 250, height: 250 }
                },
                (decodedText, decodedResult) => {
                    // Handle successful QR scan for login
                    window.location.href = `/auth/qr/${decodedText}`;
                },
                (errorMessage) => {
                    // Handle scan error silently
                }
            ).catch((err) => {
                console.error(`Unable to start scanning: ${err}`);
                document.getElementById('qr-reader').innerHTML = '<div class="text-red-500 text-center">Camera access denied or not available</div>';
            });
        }

        function stopQRScanner() {
            const html5QrCode = new Html5Qrcode("qr-reader");
            html5QrCode.stop().then(() => {
                console.log("Scanner stopped.");
            }).catch((err) => {
                console.error(`Unable to stop scanning: ${err}`);
            });
        }
    </script>
    @endsection
</body>
</html>
