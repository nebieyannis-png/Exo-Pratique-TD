<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VenteModel extends Model
{
    protected $table = 'vente_models';
    
    protected $fillable = [
        'description',
        'montant',
    ];
    
    protected $casts = [
        'montant' => 'decimal:2',
    ];
}
