<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class QRCode extends Model
{
    protected $table = 'qr_codes';
    
    protected $fillable = [
        'code',
        'title',
        'description',
        'type',
        'data',
        'is_active',
        'scan_count',
        'expires_at',
        'created_by',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'expires_at' => 'datetime',
    ];

    public function scanLogs(): HasMany
    {
        return $this->hasMany(ScanLog::class, 'qr_code_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function incrementScanCount(): void
    {
        $this->increment('scan_count');
    }

    public function isExpired(): bool
    {
        return $this->expires_at && $this->expires_at->isPast();
    }

    public function canBeScanned(): bool
    {
        return $this->is_active && !$this->isExpired();
    }
}
