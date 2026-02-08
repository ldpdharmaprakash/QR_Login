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
                <h3 class="text-lg font-medium text-gray-900 mb-2">QR Code Login</h3>
                <p class="text-sm text-gray-600">Scan your QR code using camera or upload image</p>
            </div>

            <!-- QR Scanner Methods -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
                <!-- Camera Scanner -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="font-medium text-gray-900 mb-3">📷 Camera Scanner</h4>
                    <button onclick="startQRScanner()" id="start-scanner-btn"
                        class="w-full bg-green-500 text-white px-4 py-3 rounded-md hover:bg-green-600 focus:outline-none focus:ring-2 focus:ring-green-500 transition-colors">
                        Start Camera Scanner
                    </button>
                    <button onclick="stopQRScanner()" id="stop-scanner-btn" style="display:none;"
                        class="w-full bg-red-500 text-white px-4 py-3 rounded-md hover:bg-red-600 focus:outline-none focus:ring-2 focus:ring-red-500 mt-2 transition-colors">
                        Stop Scanner
                    </button>
                </div>

                <!-- File Upload -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="font-medium text-gray-900 mb-3">📁 Upload QR Image</h4>
                    <div id="drop-zone" class="border-2 border-dashed border-gray-300 rounded-lg p-4 mb-3 transition-colors hover:border-blue-400 cursor-pointer">
                        <div class="text-center text-gray-500">
                            <svg class="w-12 h-12 mx-auto mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path>
                            </svg>
                            <p class="text-sm font-medium">Drag & Drop QR Code Here</p>
                            <p class="text-xs mt-1">or</p>
                            <label for="qr-file-input" class="cursor-pointer">
                                <span class="bg-blue-500 text-white px-3 py-2 rounded text-sm hover:bg-blue-600 inline-block transition-colors">
                                    Choose File
                                </span>
                                <input id="qr-file-input" type="file" accept="image/*" class="hidden" onchange="handleFileSelect(event)">
                            </label>
                            <p class="text-xs text-gray-400 mt-2">PNG, JPG, JPEG, GIF (Max 10MB)</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Scanner Display Area -->
            <div id="qr-reader" class="border-2 border-gray-300 rounded-lg p-4 mb-4 min-h-[300px] flex items-center justify-center">
                <div class="text-gray-500 text-center">
                    <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                    </svg>
                    <p class="text-lg">Choose a scan method above</p>
                </div>
            </div>

            <!-- File Preview Area -->
            <div id="preview-area" class="hidden mb-4">
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-blue-900 mb-3">📁 Processing QR Code...</h4>
                    <div class="flex items-center space-x-4">
                        <div class="relative">
                            <img id="preview-image" src="" alt="QR Code Preview" class="w-20 h-20 object-cover border rounded">
                            <div id="scanning-overlay" class="absolute inset-0 bg-white bg-opacity-75 rounded flex items-center justify-center hidden">
                                <div class="animate-spin w-6 h-6 border-2 border-blue-500 border-t-transparent rounded-full"></div>
                            </div>
                        </div>
                        <div class="flex-1">
                            <p id="file-name" class="text-sm font-medium text-gray-900"></p>
                            <p id="file-size" class="text-sm text-gray-500"></p>
                            <div class="mt-2 space-x-2">
                                <button onclick="clearFile()" class="bg-gray-500 text-white px-3 py-2 rounded text-sm hover:bg-gray-600 transition-colors">
                                    Clear
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Scanner Results -->
            <div id="scanner-result" class="hidden mb-4">
                <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-green-800 mb-2">✅ QR Code Detected!</h4>
                    <p id="qr-result-text" class="text-sm text-green-700 font-mono break-all mb-3"></p>
                    <button onclick="loginWithQR()" class="bg-blue-500 text-white px-6 py-3 rounded hover:bg-blue-600 transition-colors">
                        🚀 Login Now
                    </button>
                </div>
            </div>

            <!-- Error Messages -->
            <div id="scanner-error" class="hidden mb-4">
                <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-red-800 mb-2">❌ Scan Failed</h4>
                    <p id="error-message" class="text-sm text-red-700"></p>
                    <button onclick="clearFile()" class="mt-2 bg-gray-500 text-white px-4 py-2 rounded text-sm hover:bg-gray-600 transition-colors">
                        Try Again
                    </button>
                </div>
            </div>

            <!-- Instructions -->
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h4 class="text-sm font-medium text-blue-800 mb-3">� How to use QR Login:</h4>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-left">
                    <div>
                        <h5 class="font-medium text-blue-900 mb-2">📷 Camera Method:</h5>
                        <ul class="text-sm text-blue-700 space-y-1">
                            <li>• Click "Start Camera Scanner"</li>
                            <li>• Allow camera access when prompted</li>
                            <li>• Point camera at your QR code</li>
                            <li>• Automatic login on detection</li>
                        </ul>
                    </div>
                    <div>
                        <h5 class="font-medium text-blue-900 mb-2">📁 Upload Method:</h5>
                        <ul class="text-sm text-blue-700 space-y-1">
                            <li>• Drag & drop QR image</li>
                            <li>• Or click "Choose File"</li>
                            <li>• Click "Scan QR Code"</li>
                            <li>• Click "Login Now" if valid</li>
                        </ul>
                    </div>
                </div>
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

@push('scripts')
<script>
// Test library loading immediately
console.log('Script loaded');
console.log('Html5Qrcode available:', typeof Html5Qrcode !== 'undefined');

// Wait for HTML5-QRCode library to be fully loaded
document.addEventListener('DOMContentLoaded', function() {
    // Verify libraries are available
    if (typeof Html5Qrcode === 'undefined') {
        console.error('HTML5-QRCode library not loaded');
        alert('QR Scanner library not loaded. Please refresh the page.');
        return;
    }
    
    console.log('QR Scanner library loaded successfully');
    
    // Initialize drag and drop
    initializeDragAndDrop();
});

let html5QrCodeScanner = null;
let isScanning = false;
let selectedFile = null;
let scannedQRData = null;

function showTab(tabName) {
    console.log('Switching to tab:', tabName);
    
    // Stop scanner if switching away from QR tab
    if (tabName !== 'qr' && isScanning) {
        stopQRScanner();
    }
    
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
    } else if (tabName === 'qr') {
        document.getElementById('qr-panel').classList.remove('hidden');
        document.getElementById('qr-tab').classList.add('border-blue-500', 'text-blue-600');
        document.getElementById('qr-tab').classList.remove('border-transparent', 'text-gray-500');
    }
}

// 🎯 FIXED: Smart URL handling for QR codes
function processQRData(decodedText) {
    console.log('Processing QR data:', decodedText);
    
    if (!decodedText || !decodedText.trim()) {
        showScannerError('Invalid QR code format');
        return null;
    }
    
    const trimmedData = decodedText.trim();
    
    // Check if QR data is already a full URL
    try {
        const url = new URL(trimmedData);
        
        // If it's a full URL, use it directly
        if (url.protocol && url.hostname) {
            console.log('QR contains full URL, using directly:', trimmedData);
            return trimmedData;
        }
    } catch (e) {
        // Not a valid URL, treat as token
        console.log('QR is not a URL, treating as token');
    }
    
    // If it's just a token/UUID, construct the URL
    const currentOrigin = window.location.origin;
    const loginUrl = `${currentOrigin}/auth/qr/${trimmedData}`;
    console.log('Constructed login URL:', loginUrl);
    
    return loginUrl;
}

function startQRScanner() {
    console.log('startQRScanner called');
    console.log('Html5Qrcode available:', typeof Html5Qrcode !== 'undefined');
    
    // Prevent multiple instances
    if (isScanning) {
        console.log('Scanner is already running');
        return;
    }
    
    // Verify library is available
    if (typeof Html5Qrcode === 'undefined') {
        console.error('HTML5-QRCode library not available');
        showScannerError('QR Scanner library not loaded. Please refresh the page.');
        return;
    }

    console.log('Starting QR Scanner...');
    
    // Update UI
    const startBtn = document.getElementById('start-scanner-btn');
    const stopBtn = document.getElementById('stop-scanner-btn');
    const readerElement = document.getElementById('qr-reader');
    
    console.log('Elements found:', { startBtn, stopBtn, readerElement });
    
    if (startBtn) startBtn.style.display = 'none';
    if (stopBtn) stopBtn.style.display = 'inline-block';
    
    // Clear previous content and show loading
    if (readerElement) {
        readerElement.innerHTML = `
            <div class="text-blue-500 text-center p-4">
                <div class="animate-spin w-8 h-8 border-2 border-blue-500 border-t-transparent rounded-full mx-auto mb-4"></div>
                <p>Initializing camera...</p>
            </div>
        `;
    }
    
    // Initialize scanner with error handling
    try {
        console.log('Creating Html5Qrcode instance...');
        html5QrCodeScanner = new Html5Qrcode("qr-reader");
        console.log('Html5Qrcode instance created:', html5QrCodeScanner);
        
        isScanning = true;
        
        const config = {
            fps: 10,
            qrbox: { width: 250, height: 250 },
            aspectRatio: 1.0,
            disableFlip: false
        };
        
        console.log('Starting scanner with config:', config);
        
        html5QrCodeScanner.start(
            { facingMode: "environment" },
            config,
            (decodedText, decodedResult) => {
                // Success callback - 🎯 FIXED: Use smart URL processing
                console.log('QR Code detected:', decodedText);
                stopQRScanner();
                
                const loginUrl = processQRData(decodedText);
                if (loginUrl) {
                    window.location.href = loginUrl;
                } else {
                    showScannerError('Invalid QR code format');
                }
            },
            (errorMessage) => {
                // Error callback (silent - normal during scanning)
                if (errorMessage && !errorMessage.includes('No QR code found')) {
                    console.warn('QR Scan warning:', errorMessage);
                }
            }
        ).then(() => {
            console.log('Scanner started successfully');
        }).catch((err) => {
            console.error('Failed to start scanner:', err);
            isScanning = false;
            handleScannerError(err);
        });
        
    } catch (error) {
        console.error('Scanner initialization error:', error);
        isScanning = false;
        handleScannerError(error);
    }
}

function handleScannerError(error) {
    console.error('Handling scanner error:', error);
    
    let errorMessage = 'Camera access failed';
    
    if (error.name === 'NotAllowedError') {
        errorMessage = 'Camera permission denied. Please allow camera access and try again.';
    } else if (error.name === 'NotFoundError') {
        errorMessage = 'No camera found. Please connect a camera and try again.';
    } else if (error.name === 'NotSupportedError') {
        errorMessage = 'Camera not supported in this browser.';
    } else if (error.name === 'NotReadableError') {
        errorMessage = 'Camera is already in use by another application.';
    }
    
    showScannerError(errorMessage);
}

function showScannerError(message) {
    console.log('Showing scanner error:', message);
    
    const readerElement = document.getElementById('qr-reader');
    const startBtn = document.getElementById('start-scanner-btn');
    const stopBtn = document.getElementById('stop-scanner-btn');
    
    if (readerElement) {
        readerElement.innerHTML = `
            <div class="text-red-500 text-center p-4">
                <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856m1.17 5H20m-7 3v3m0-6v3m-9 3h9"></path>
                </svg>
                <p class="font-medium">Camera Error</p>
                <p class="text-sm mt-2">${message}</p>
                <button onclick="startQRScanner()" class="mt-3 bg-blue-500 text-white px-4 py-2 rounded text-sm hover:bg-blue-600 transition-colors">
                    Try Again
                </button>
            </div>
        `;
    }
    
    // Reset buttons
    if (startBtn) startBtn.style.display = 'inline-block';
    if (stopBtn) stopBtn.style.display = 'none';
}

function stopQRScanner() {
    console.log('stopQRScanner called');
    
    if (!isScanning || !html5QrCodeScanner) {
        console.log('Scanner is not running');
        return;
    }
    
    console.log('Stopping scanner...');
    isScanning = false;
    
    // Stop scanner
    html5QrCodeScanner.stop().then(() => {
        console.log('Scanner stopped successfully');
        html5QrCodeScanner = null;
        resetScannerUI();
    }).catch((err) => {
        console.error('Error stopping scanner:', err);
        isScanning = false;
        html5QrCodeScanner = null;
        resetScannerUI();
    });
}

function resetScannerUI() {
    console.log('Resetting scanner UI');
    
    const readerElement = document.getElementById('qr-reader');
    const startBtn = document.getElementById('start-scanner-btn');
    const stopBtn = document.getElementById('stop-scanner-btn');
    
    if (readerElement) {
        readerElement.innerHTML = `
            <div class="text-gray-500 text-center p-4">
                <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z"></path>
                </svg>
                <p class="text-lg">Choose a scan method above</p>
            </div>
        `;
    }
    
    // Reset buttons
    if (startBtn) startBtn.style.display = 'inline-block';
    if (stopBtn) stopBtn.style.display = 'none';
}

// 📁 Drag & Drop and File Upload Functions
function initializeDragAndDrop() {
    const dropZone = document.getElementById('drop-zone');
    
    if (!dropZone) return;
    
    dropZone.addEventListener('dragover', (e) => {
        e.preventDefault();
        dropZone.classList.add('border-blue-500', 'bg-blue-50');
    });
    
    dropZone.addEventListener('dragleave', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-blue-500', 'bg-blue-50');
    });
    
    dropZone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropZone.classList.remove('border-blue-500', 'bg-blue-50');
        
        const files = e.dataTransfer.files;
        if (files.length > 0) {
            handleFile(files[0]);
        }
    });
}

function handleFileSelect(event) {
    const file = event.target.files[0];
    if (file) {
        handleFile(file);
    }
}

function handleFile(file) {
    // Validate file type
    if (!file.type.startsWith('image/')) {
        showScannerError('Please select an image file (PNG, JPG, JPEG, GIF)');
        return;
    }

    // Validate file size (10MB max)
    if (file.size > 10 * 1024 * 1024) {
        showScannerError('File size must be less than 10MB');
        return;
    }

    selectedFile = file;
    showFilePreview(file);
    
    // 🚀 AUTOMATIC: Start scanning immediately
    setTimeout(() => {
        scanQRImage();
    }, 500); // Small delay to ensure preview renders
}

function showFilePreview(file) {
    const reader = new FileReader();
    
    reader.onload = function(e) {
        document.getElementById('preview-image').src = e.target.result;
        document.getElementById('file-name').textContent = file.name;
        document.getElementById('file-size').textContent = formatFileSize(file.size);
        
        // Hide other areas and show preview
        document.getElementById('qr-reader').classList.add('hidden');
        document.getElementById('preview-area').classList.remove('hidden');
        document.getElementById('scanner-result').classList.add('hidden');
        document.getElementById('scanner-error').classList.add('hidden');
    };
    
    reader.readAsDataURL(file);
}

function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}

function scanQRImage() {
    if (!selectedFile) {
        showScannerError('Please select a file first');
        return;
    }

    // 🚀 AUTOMATIC: Show scanning overlay
    const scanningOverlay = document.getElementById('scanning-overlay');
    const previewTitle = document.querySelector('#preview-area h4');
    
    if (scanningOverlay) scanningOverlay.classList.remove('hidden');
    if (previewTitle) previewTitle.textContent = '📁 Analyzing QR Code...';

    // 🎯 CRITICAL FIX: Stop camera scanner first (mutually exclusive modes)
    if (isScanning && html5QrCodeScanner) {
        console.log('Stopping camera scanner before image scan');
        stopQRScanner();
        
        // Wait a moment for camera cleanup
        setTimeout(() => {
            performImageScan(scanningOverlay, previewTitle);
        }, 300);
    } else {
        // Camera not running, proceed directly
        performImageScan(scanningOverlay, previewTitle);
    }
}

function performImageScan(scanningOverlay, previewTitle) {
    // 🎯 FIXED: Use HTML5-QRCode library with File object
    if (typeof Html5Qrcode === 'undefined') {
        showScannerError('QR Scanner library not loaded');
        return;
    }

    // 🎯 CRITICAL FIX: Create separate element for image scanning
    // Create hidden element for image scanning if it doesn't exist
    let imageScanElement = document.getElementById('image-qr-scanner');
    if (!imageScanElement) {
        imageScanElement = document.createElement('div');
        imageScanElement.id = 'image-qr-scanner';
        imageScanElement.style.display = 'none';
        document.body.appendChild(imageScanElement);
    }

    // Create scanner instance with separate element
    const imageScanner = new Html5Qrcode("image-qr-scanner");
    
    // 🎯 GOOGLE LENS STYLE: Analyze QR and extract link immediately
    const scanResult = imageScanner.scanFile(
        selectedFile,  // Pass the File object directly
        false, // Don't show image (we have our own preview)
    );
    
    // 🎯 CRITICAL FIX: Validate scanFile() returns a Promise
    if (!scanResult || typeof scanResult.then !== 'function') {
        console.error('scanFile() did not return a Promise. Scanner state invalid.');
        showScannerError('Scanner initialization failed. Please try again.');
        return;
    }
    
    scanResult.then(decodedText => {
        // Success callback - GOOGLE LENS STYLE: Immediate link extraction
        console.log('QR Code analyzed:', decodedText);
        
        // Clean up scanner instance
        try {
            imageScanner.clear();
        } catch (clearErr) {
            console.warn('Error clearing scanner:', clearErr);
        }
        
        // 🎯 GOOGLE LENS STYLE: Update UI to show link found
        if (scanningOverlay) scanningOverlay.classList.add('hidden');
        if (previewTitle) previewTitle.textContent = '✅ Link Found!';
        
        scannedQRData = decodedText;
        
        // 🎯 GOOGLE LENS STYLE: Show the extracted link briefly
        const readerElement = document.getElementById('qr-reader');
        if (readerElement) {
            readerElement.innerHTML = `
                <div class="text-green-600 text-center p-4">
                    <svg class="w-16 h-16 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.828 10.172a4 4 0 00-5.656 0l-4 4a4 4 0 105.656 5.656l1.102-1.101m-.758-4.899a4 4 0 005.656 0l4-4a4 4 0 00-5.656-5.656l-1.1 1.1"></path>
                    </svg>
                    <p class="text-lg font-medium mb-2">Link Extracted!</p>
                    <p class="text-sm font-mono break-all bg-gray-100 p-2 rounded">${decodedText}</p>
                    <p class="text-xs mt-2 text-gray-500">Redirecting automatically...</p>
                </div>
            `;
        }
        
        // 🎯 GOOGLE LENS STYLE: Very brief delay then immediate redirect
        setTimeout(() => {
            const loginUrl = processQRData(decodedText);
            if (loginUrl) {
                console.log('🚀 Redirecting to extracted link:', loginUrl);
                window.location.href = loginUrl;
            } else {
                showScannerError('Invalid QR code format');
            }
        }, 1500); // Show link for 1.5 seconds then redirect
        
    }).catch((err) => {
        // Error callback
        console.error('Failed to analyze QR from image:', err);
        
        // Clean up scanner instance
        try {
            imageScanner.clear();
        } catch (clearErr) {
            console.warn('Error clearing scanner:', clearErr);
        }
        
        // Hide scanning overlay and show error
        if (scanningOverlay) scanningOverlay.classList.add('hidden');
        if (previewTitle) previewTitle.textContent = '❌ Analysis Failed';
        showScannerError('No QR code found in the image. Please try with a different image.');
        
        // Reset scanner UI
        resetScannerUI();
    });
}

function showScanResult(qrData) {
    document.getElementById('qr-result-text').textContent = qrData;
    document.getElementById('scanner-result').classList.remove('hidden');
    document.getElementById('scanner-error').classList.add('hidden');
}

function clearFile() {
    selectedFile = null;
    scannedQRData = null;
    
    document.getElementById('qr-file-input').value = '';
    document.getElementById('qr-reader').classList.remove('hidden');
    document.getElementById('preview-area').classList.add('hidden');
    document.getElementById('scanner-result').classList.add('hidden');
    document.getElementById('scanner-error').classList.add('hidden');
    
    // 🚀 AUTOMATIC: Reset preview title
    const previewTitle = document.querySelector('#preview-area h4');
    if (previewTitle) previewTitle.textContent = '📁 Upload QR Image';
}

function loginWithQR() {
    if (!scannedQRData) {
        showScannerError('No QR code data available. Please scan a QR code first.');
        return;
    }

    // 🎯 FIXED: Use smart URL processing
    const loginUrl = processQRData(scannedQRData);
    
    if (loginUrl) {
        window.location.href = loginUrl;
    } else {
        showScannerError('Invalid QR code format. Please use a valid login QR code.');
    }
}

// Cleanup on page unload
window.addEventListener('beforeunload', () => {
    if (isScanning && html5QrCodeScanner) {
        html5QrCodeScanner.stop().catch(() => {
            // Ignore errors during cleanup
        });
    }
});

// Handle visibility change (tab switching, app background)
document.addEventListener('visibilitychange', () => {
    if (document.hidden && isScanning && html5QrCodeScanner) {
        console.log('Page hidden, pausing scanner');
        stopQRScanner();
    }
});
</script>
@endpush
