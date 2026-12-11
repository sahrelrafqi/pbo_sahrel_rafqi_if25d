<?php

namespace PBO\Marketplace;

require_once('./Property.php');
require_once('./payment.php');

use pbo\Marketplace\Produk;
use pbo\Marketplace\Payment;

class jasa {
    use produk;   // trait dipakai di sini, bukan pakai extends

    public function payment(Payment $Payment) {

        return $Payment->pay();
    }
}