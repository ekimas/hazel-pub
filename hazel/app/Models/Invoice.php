<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Invoice extends Model
{
    public $timestamps = false;

    /**
     * @var array<string, float, bool>
     */
    protected $fillable = [
        'book_id',
        'date',
        'description',
        'number',
        'due',
        'service_percentage',
        'atm',
        'grant_ko',
        'grant',
        'donation',
        'own_money',
        'carry_over',
        'equipment',
        'material',
        'maintenance',
        'service',
        'transport',
        'delegation',
        'accommodation',
        'salary',
        'online',
    ];
}
