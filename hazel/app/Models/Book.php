<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphToMany;

class Book extends Model
{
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
    public function users(): MorphToMany
    {
        return $this->morphToMany(User::class, 'users_books');
    }

    /**
     * Get all the invoices for the book.
     */
    public function invoices(): HasMany
    {
        return $this->hasMany(Invoice::class);
    }
}
