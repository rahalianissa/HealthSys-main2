<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $table = 'services';
    protected $fillable = ['nom', 'description'];

    /**
     * Relation avec les spécialités
     */
    public function specialites(): HasMany
    {
        return $this->hasMany(Specialite::class, 'service_id');
    }

    /**
     * Relation avec les médecins du service
     */
    public function doctors(): HasMany
    {
        return $this->hasMany(Doctor::class, 'service_id');
    }

    /**
     * Relation avec les secrétaires du service
     */
    public function secretaries(): HasMany
    {
        return $this->hasMany(User::class, 'service_id')->where('role', 'secretaire');
    }

    /**
     * La secrétaire responsable (la plus ancienne ou première trouvée)
     */
    public function responsibleSecretary()
    {
        return $this->secretaries()->first();
    }

    /**
     * Tous les messages/demandes liés à ce service
     */
    public function messages(): HasMany
    {
        return $this->hasMany(Message::class, 'service_id');
    }

    /**
     * Tous les utilisateurs du service (médecins + secrétaires)
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class, 'service_id');
    }
}
