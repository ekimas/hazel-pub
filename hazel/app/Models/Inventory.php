<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Inventory extends Model
{
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'date',
        'name',
        'doc_number',
        'quantity',
        'value',
        'book',
        'record_number',
        'description',
        'financial_book'
    ];
}
