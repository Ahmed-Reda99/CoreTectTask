<?php
namespace App\Enums;

enum InvoiceStatus:int{
    case pending = 1;
    case paid = 2;
    case partially_paid = 3;
    case overdue = 4;
    case cancelled = 5;
}
