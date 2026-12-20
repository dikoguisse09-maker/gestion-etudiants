<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Classe extends Model
{
    protected $fillable = [
        'code',
        'libelle',
        'frais_inscription',
        'mensualite',
        'filiere_id',
    ];

    // Une classe appartient à une filière
    public function filiere(): BelongsTo
    {
        return $this->belongsTo(Filiere::class);
    }

    // Une classe a plusieurs étudiants
    public function etudiants(): HasMany
    {
        return $this->hasMany(Etudiant::class);
    }
}