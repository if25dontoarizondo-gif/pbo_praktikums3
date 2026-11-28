<?php

namespace pbo_donto\Marketplace;

require_once('./PropertyConstant.php');

use pbo_donto\Marketplace\Produk;

class Jasa {
    use Produk;
    public function payment($tipe){
        return match ($tipe){
            "virtual" => "Virtual Account",
            "qris" => "QRIS",
            default => "hanya bisa va dan qris"
        };
    }
    
}