<?php

namespace App\Http\Controllers;

use App\Models\QRCode;
use App\Models\ScanLog;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\JsonResponse;

class QRScannerController extends Controller
{
    public function index(): View
    {
        $qrCodes = QRCode::withCount('scanLogs')
            ->orderBy('created_at', 'desc')
            ->paginate(10);
            
        return view('qr-scanner.index', compact('qrCodes'));
    }

    public function create(): View
    {
        return view('qr-scanner.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'type' => 'required|in:url,text,email,phone',
            'data' => 'required|string',
            'expires_at' => 'nullable|date|after:now',
        ]);

        $validated['code'] = Str::uuid();
        $validated['created_by'] = auth()->id();

        QRCode::create($validated);

        return redirect()->route('qr-scanner.index')
            ->with('success', 'QR Code created successfully!');
    }

    public function show(QRCode $qrCode): View
    {
        $qrCode->load(['scanLogs' => function ($query) {
            $query->latest()->limit(10);
        }]);

        return view('qr-scanner.show', compact('qrCode'));
    }

    public function scan(string $code): JsonResponse|RedirectResponse
    {
        $qrCode = QRCode::where('code', $code)->first();

        if (!$qrCode) {
            return response()->json([
                'success' => false,
                'message' => 'QR Code not found'
            ], 404);
        }

        if (!$qrCode->canBeScanned()) {
            return response()->json([
                'success' => false,
                'message' => $qrCode->isExpired() ? 'QR Code has expired' : 'QR Code is inactive'
            ], 403);
        }

        // Log the scan
        $scanLog = ScanLog::create([
            'qr_code_id' => $qrCode->id,
            'scanner_ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
            'location' => request()->header('X-Forwarded-For') ?? request()->ip(),
            'metadata' => [
                'referer' => request()->header('Referer'),
                'device' => $this->getDeviceInfo(),
            ],
        ]);

        // Increment scan count
        $qrCode->incrementScanCount();

        // Return response based on request type
        if (request()->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'QR Code scanned successfully!',
                'data' => [
                    'title' => $qrCode->title,
                    'type' => $qrCode->type,
                    'content' => $qrCode->data,
                    'scan_count' => $qrCode->scan_count,
                ]
            ]);
        }

        // For web requests, redirect based on QR type
        return match ($qrCode->type) {
            'url' => redirect($qrCode->data),
            'text' => redirect()->route('qr-scanner.result', ['code' => $code])->with('content', $qrCode->data),
            'email' => redirect()->away('mailto:' . $qrCode->data),
            'phone' => redirect()->away('tel:' . $qrCode->data),
            default => redirect()->route('qr-scanner.result', ['code' => $code]),
        };
    }

    public function result(string $code): View
    {
        $qrCode = QRCode::where('code', $code)->firstOrFail();
        
        return view('qr-scanner.result', compact('qrCode'));
    }

    public function analytics(): View
    {
        $totalScans = ScanLog::count();
        $totalQRs = QRCode::count();
        $activeQRs = QRCode::where('is_active', true)->count();
        
        $recentScans = ScanLog::with('qrCode')
            ->latest('scanned_at')
            ->limit(10)
            ->get();

        $topQRs = QRCode::withCount('scanLogs')
            ->orderBy('scan_logs_count', 'desc')
            ->limit(5)
            ->get();

        return view('qr-scanner.analytics', compact(
            'totalScans',
            'totalQRs',
            'activeQRs',
            'recentScans',
            'topQRs'
        ));
    }

    public function destroy(QRCode $qrCode): RedirectResponse
    {
        $qrCode->delete();

        return redirect()->route('qr-scanner.index')
            ->with('success', 'QR Code deleted successfully!');
    }

    private function getDeviceInfo(): array
    {
        $userAgent = request()->userAgent();
        
        return [
            'is_mobile' => preg_match('/Mobile|Android|iPhone|iPad/', $userAgent),
            'browser' => $this->getBrowser($userAgent),
            'platform' => $this->getPlatform($userAgent),
        ];
    }

    private function getBrowser(string $userAgent): string
    {
        if (preg_match('/Chrome/', $userAgent)) return 'Chrome';
        if (preg_match('/Firefox/', $userAgent)) return 'Firefox';
        if (preg_match('/Safari/', $userAgent)) return 'Safari';
        if (preg_match('/Edge/', $userAgent)) return 'Edge';
        return 'Unknown';
    }

    private function getPlatform(string $userAgent): string
    {
        if (preg_match('/Windows/', $userAgent)) return 'Windows';
        if (preg_match('/Mac/', $userAgent)) return 'macOS';
        if (preg_match('/Linux/', $userAgent)) return 'Linux';
        if (preg_match('/Android/', $userAgent)) return 'Android';
        if (preg_match('/iOS|iPhone|iPad/', $userAgent)) return 'iOS';
        return 'Unknown';
    }
}
