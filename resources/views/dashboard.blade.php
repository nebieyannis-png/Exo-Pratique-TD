<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Gestion des Ventes</a>
            <div class="ms-auto">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm">Se déconnecter</button>
                </form>
            </div>
        </div>
    </nav>

    <!-- Contenu -->
    <div class="container mt-4">
        <h4 class="mb-4">Dashboard</h4>

        <!-- Cartes statistiques -->
        <div class="row g-3 mb-4">
            <!-- CA Total -->
            <div class="col-md-4">
                <div class="card text-white bg-primary text-center p-3">
                    <h5 class="card-title">CA Total</h5>
                    <p class="card-text fs-3 fw-bold">{{ number_format($caTotal, 2, ',', ' ') }} FCFA</p>
                    <small>Total des ventes</small>
                </div>
            </div>

            <!-- Nombre de ventes -->
            <div class="col-md-4">
                <div class="card text-white bg-success text-center p-3">
                    <h5 class="card-title">Nombre de Ventes</h5>
                    <p class="card-text fs-3 fw-bold">{{ $nombreVentes }}</p>
                    <small>Total des transactions</small>
                </div>
            </div>

            <!-- Moyenne -->
            <div class="col-md-4">
                <div class="card text-white bg-warning text-center p-3">
                    <h5 class="card-title">Moyenne par Vente</h5>
                    <p class="card-text fs-3 fw-bold">{{ number_format($moyenneVente, 2, ',', ' ') }} FCFA</p>
                    <small>Montant moyen par vente</small>
                </div>
            </div>
        </div>

        <!-- Message -->
        <div class="card p-3">
            <p class="mb-0">Vous êtes connecté</p>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>