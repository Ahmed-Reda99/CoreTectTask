<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'contract_id',
        'invoice_number',
        'subtotal',
        'tax_amount',
        'total',
        'status',
        'due_date',
        'paid_at',
    ];

    public static function booted()
    {
        static::addGlobalScope('tenant', function ($builder) {
            $builder->where('tenant_id', auth()->user()->tenant_id);
        });

        static::created(function ($invoice) {
            $year = date('Y');
            $month = date('m');
            $sequence = '';
            for($i = 0; $i < (4 - strlen($invoice->id)); $i++){
                $sequence .= '0';
            }
            $sequence .= $invoice->id;

            $invoice->invoice_number = "INV-{$invoice->contract->tenant_id}-$year$month-$sequence"; // INV-{TENANT_ID}-{YYYYMM}-{SEQUENCE}
            $invoice->save();
        });
    }

    public function contract()
    {
        return $this->belongsTo(Contract::class);
    }

    public function payments()
    {
        return $this->hasMany(Payment::class);
    }

    public function getRemainingBalanceAttribute()
    {
        return $this->total - $this->payments()->sum('amount');
    }
}
