<?php

if (!function_exists('tanggal_indo')) {
    function tanggal_indo_wib($datetime)
    {
        $bulan = [
            1 => 'Januari', 'Februari', 'Maret', 'April',
            'Mei', 'Juni', 'Juli', 'Agustus',
            'September', 'Oktober', 'November', 'Desember'
        ];

        // Asumsikan datetime dari database adalah UTC
        $dt = new DateTime($datetime, new DateTimeZone('UTC'));
        $dt->setTimezone(new DateTimeZone('Asia/Jakarta'));

        return $dt->format('d') . ' ' .
            $bulan[(int)$dt->format('m')] . ' ' .
            $dt->format('Y H:i:s');
    }
}