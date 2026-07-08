<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'user_id',
        'invoice_number',
        'total_sebelum_diskon',
        'diskon_persen',
        'diskon_nominal',
        'total_price',
        'paid_amount',
        'change_amount',
        'status',
        'metode_bayar',
        'date',
    ];

    protected $casts = [
        'diskon_persen'        => 'float',
        'diskon_nominal'       => 'float',
        'total_sebelum_diskon' => 'float',
        'total_price'          => 'float',
        'paid_amount'          => 'float',
        'change_amount'        => 'float',
    ];

    public function details()
    {
        return $this->hasMany(TransactionDetail::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}
