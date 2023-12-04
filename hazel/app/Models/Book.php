<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Book extends Model
{
    public $timestamps = false;

    /**
     * @var array<string, bool>
     */
    protected $fillable = [
      'name',
      'active',
    ];

    /**
     * Get all the users for the book.
     */
    public function users(): \Illuminate\Database\Eloquent\Relations\BelongsToMany
    {
        return $this->belongsToMany(User::class);
    }

    /**
     * Get all the invoices for the book.
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }
}
