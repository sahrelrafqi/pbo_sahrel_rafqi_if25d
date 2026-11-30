<?php

namespace PBO\Marketplace;

require_once('./Property.php');

class jasa {
    use produk;   // trait dipakai di sini, bukan pakai extends

    public function payment($tipe) {
        return match ($tipe) {
            "virtual" => "Payment via virtual account",
            "qris" => "QRIS",
            default => "hanya bisa via virtual account dan qris"
        };
    }
}