<?php
namespace Pbo\Marketplace;

require_once ('./PropertyConstant.php');


use Pbo\Marketplace\payment;

class QRIS extends payment {
    public function pay() {
        return "Bayar via QRIS";
    }
}