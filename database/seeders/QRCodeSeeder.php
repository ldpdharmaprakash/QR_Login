<?php

namespace Database\Seeders;

use App\Models\QRCode;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class QRCodeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $qrCodes = [
            [
                'title' => 'Company Website',
                'description' => 'Visit our official website',
                'type' => 'url',
                'data' => 'https://www.example.com',
                'is_active' => true,
            ],
            [
                'title' => 'Contact Support',
                'description' => 'Email our support team',
                'type' => 'email',
                'data' => 'support@example.com',
                'is_active' => true,
            ],
            [
                'title' => 'Call Office',
                'description' => 'Contact our office phone',
                'type' => 'phone',
                'data' => '+1234567890',
                'is_active' => true,
            ],
            [
                'title' => 'Welcome Message',
                'description' => 'A welcome message for visitors',
                'type' => 'text',
                'data' => 'Welcome to our QR Scanner System! This is a test QR code.',
                'is_active' => true,
            ],
            [
                'title' => 'Social Media',
                'description' => 'Follow us on Twitter',
                'type' => 'url',
                'data' => 'https://twitter.com/example',
                'is_active' => true,
            ],
            [
                'title' => 'Expired QR Code',
                'description' => 'This QR code has expired',
                'type' => 'text',
                'data' => 'This QR code is no longer active',
                'is_active' => true,
                'expires_at' => now()->subDays(1), // Expired yesterday
            ],
            [
                'title' => 'Inactive QR Code',
                'description' => 'This QR code is disabled',
                'type' => 'text',
                'data' => 'This QR code is currently inactive',
                'is_active' => false,
            ],
        ];

        foreach ($qrCodes as $qrCode) {
            QRCode::create([
                'code' => Str::uuid(),
                'title' => $qrCode['title'],
                'description' => $qrCode['description'],
                'type' => $qrCode['type'],
                'data' => $qrCode['data'],
                'is_active' => $qrCode['is_active'],
                'expires_at' => $qrCode['expires_at'] ?? null,
                'created_by' => null,
            ]);
        }

        $this->command->info('Sample QR codes created successfully!');
    }
}
