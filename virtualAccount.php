<?php
namespace Pbo\Marketplace;

require_once ('./PropertyConstant.php');


use Pbo\Marketplace\payment;

class virtualAccount extends payment {
    public function pay() {
        return "Bayar via VA";
    }
}