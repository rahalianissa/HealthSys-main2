<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Specialite extends Model
{
    protected $fillable = ['nom', 'description', 'service_id'];

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class, 'service_id');
    }

    public function doctors()
    {
        return $this->hasMany(User::class, 'specialite_id')->where('role', 'doctor');
    }
}
