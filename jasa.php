<?php

namespace Pbo\Marketplace;

require_once('./Property-Constant.php');

use Pbo\Marketplace\Produk;

class jasa {

    use Produk;
    public const PAJAK = 0.11;
    public function payment($tipe) {

        return match($tipe) {
            "virtual" => "Virtual Account",
            "qris" => "QRIS",
            default => "Pembayaran hanya bisa va dan qris"
        };
    }
}