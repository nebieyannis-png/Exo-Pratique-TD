<?php

namespace App\Http\Controllers;

use App\Models\Vente;

class VenteController extends Controller
{
    

public function index()
//afficher les calculs
{
    $chiffreAffaireTotal = Vente::sum('montant');
    $nombreVentes = Vente::count();
    $moyenneVentes = Vente::avg('montant');

    return view('ventes.index', compact(
        'chiffreAffaireTotal',
        'nombreVentes',
        'moyenneVentes'
    ));
}
}
