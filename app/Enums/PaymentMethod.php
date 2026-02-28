<?php
namespace App\Enums;

enum PaymentMethod:int{
    case cash = 1;
    case bank_transfer = 2;
    case credit_card = 3;
}
