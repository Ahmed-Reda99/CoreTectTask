<?php
namespace App\Enums;

enum ContractStatus:int{
    case draft = 1;
    case active = 2;
    case expired = 3;
    case terminated = 4;
}
