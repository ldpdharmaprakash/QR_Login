<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScanLog extends Model
{
    protected $table = 'scan_logs';
    
    protected $fillable = [
        'qr_code_id',
        'scanner_ip',
        'user_agent',
        'location',
        'metadata',
        'scanned_at',
    ];

    protected $casts = [
        'metadata' => 'array',
        'scanned_at' => 'datetime',
    ];

    public function qrCode(): BelongsTo
    {
        return $this->belongsTo(QRCode::class, 'qr_code_id');
    }

    protected static function boot()
    {
        parent::boot();

        static::creating(function ($scanLog) {
            $scanLog->scanned_at = $scanLog->scanned_at ?? now();
            $scanLog->scanner_ip = $scanLog->scanner_ip ?? request()->ip();
            $scanLog->user_agent = $scanLog->user_agent ?? request()->userAgent();
        });
    }
}
