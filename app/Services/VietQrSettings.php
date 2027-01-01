<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;

class VietQrSettings
{
    // Lấy cấu hình đang sử dụng
    public static function get(bool $lock = false): array
    {
        $query = DB::table('payment_settings')
            ->where('qr_enabled', 1)
            ->whereNull('archived_at');

        if ($lock) {
            $query->lockForUpdate();
        }

        $setting = $query->first();

        if (!$setting) {

            return [
                'id' => null,
                'qr_enabled' => false,
                'bank_name' => '',
                'bank_bin' => '',
                'account_number' => '',
                'account_name' => '',
            ];
        }

        return [
            'id' => $setting->id,
            'qr_enabled' => true,
            'bank_name' => $setting->bank_name,
            'bank_bin' => $setting->bank_bin,
            'account_number' => $setting->account_number,
            'account_name' => $setting->account_name,
        ];
    }

    // Lấy danh sách cấu hình chưa lưu trữ
    public static function all()
    {
        return DB::table('payment_settings')
            ->whereNull('archived_at')
            ->orderByDesc('qr_enabled')
            ->orderBy('id')
            ->get([
                'id',
                'bank_name',
                'bank_bin',
                'account_number',
                'account_name',
                'qr_enabled',
                'created_at',
                'updated_at'
            ]);
    }

    // Kiểm tra thanh toán QR có khả dụng không
    public static function isEnabled(): bool
    {
        $bank = self::get();

        return $bank['qr_enabled']

            && isset(config('vietqr.banks')[$bank['bank_bin']])

            && preg_match(
                '/^[0-9]{4,30}$/',
                $bank['account_number']
            ) === 1

            && trim($bank['account_name']) !== '';
    }

    public static function fingerprint(array $bank): string
    {
        return hash('sha256', json_encode([
            $bank['bank_bin'],
            $bank['account_number'],
            $bank['account_name'],
        ]));
    }
}
