<?php

namespace App\Http\Controllers;

use App\Models\VenteModel;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $caTotal = VenteModel::sum('montant');
        $nombreVentes = VenteModel::count();
        $moyenneVente = VenteModel::avg('montant');

        // Passer les données à la vue
        return view('dashboard', [
            'caTotal' => $caTotal,
            'nombreVentes' => $nombreVentes,
            'moyenneVente' => $moyenneVente,
        ]);
    }
}








