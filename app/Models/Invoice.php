<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;


class Invoice extends Model
{

    use HasFactory;

    protected $fillable = [
        'customer_name',
        'customer_email',
        'invoice_date',
        'total_amount',
        'status',
        'created_by'
    ];

    protected $casts = [
        'invoice_date' => 'date'
    ];

    public function createdUser()
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
