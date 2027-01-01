<?php

namespace App\Models;

use App\Models\User;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

use Illuminate\Database\Eloquent\Relations\HasMany;

class Shop extends Model
{
    use HasFactory;

    protected $fillable = ['name', 'phone', 'email', 'plan', 'plan_ends_at'];

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}