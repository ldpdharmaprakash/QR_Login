<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>QR Scanner System</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://unpkg.com/html5-qrcode@2.3.8/html5-qrcode.min.js"></script>
    <style>
        #reader {
            width: 100%;
            max-width: 500px;
            margin: 0 auto;
        }
    </style>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <!-- Header -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h1 class="text-3xl font-bold text-gray-900 text-center">QR Scanner System</h1>
                <p class="text-gray-600 text-center mt-2">Create, scan, and track QR codes with analytics</p>
            </div>

            <!-- Navigation -->
            <div class="bg-white rounded-lg shadow-md p-4 mb-8">
                <nav class="flex space-x-4 justify-center">
                    <a href="{{ route('qr-scanner.index') }}" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">Dashboard</a>
                    <a href="{{ route('qr-scanner.create') }}" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Create QR</a>
                    <a href="{{ route('qr-scanner.analytics') }}" class="px-4 py-2 bg-purple-500 text-white rounded hover:bg-purple-600">Analytics</a>
                </nav>
            </div>

            <!-- Main Content -->
            @yield('content')
        </div>
    </div>

    @section('scripts')
    <script>
        // QR Scanner functionality
        function startScanner() {
            const html5QrCode = new Html5Qrcode("reader");
            
            html5QrCode.start(
                { facingMode: "environment" },
                {
                    fps: 10,
                    qrbox: { width: 250, height: 250 }
                },
                (decodedText, decodedResult) => {
                    // Handle successful scan
                    window.location.href = `/scan/${decodedText}`;
                },
                (errorMessage) => {
                    // Handle scan error silently
                }
            ).catch((err) => {
                console.error(`Unable to start scanning: ${err}`);
                document.getElementById('reader').innerHTML = '<div class="text-red-500 text-center">Camera access denied or not available</div>';
            });
        }

        function stopScanner() {
            const html5QrCode = new Html5Qrcode("reader");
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
