<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Ventes</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root{--bg:#f5f7fb;--card:#fff;--muted:#6b7280;--accent:#0f4c81;--radius:12px}
        *{box-sizing:border-box}
        body{margin:0;padding:30px;background:var(--bg);font-family:Inter, 'Segoe UI', Tahoma, Verdana, sans-serif;color:#071026}
        .wrap{max-width:1100px;margin:0 auto}
        header{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px}
        .brand{display:flex;align-items:center;gap:12px}
        .logo{width:52px;height:52px;border-radius:10px;background:linear-gradient(135deg,var(--accent),#08406a);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700}
        h1{font-size:18px;margin:0}
        .lead{color:var(--muted);font-size:13px;margin-top:4px}

        .controls{display:flex;gap:10px}
        .btn{display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:10px;border:0;cursor:pointer;text-decoration:none;color:#fff;font-weight:600}
        .btn.primary{background:linear-gradient(135deg,var(--accent),#0b5b8a);box-shadow:0 8px 18px rgba(15,76,129,0.12)}
        .btn.ghost{background:transparent;color:var(--accent);border:1px solid rgba(11,18,32,0.06)}

        .card{background:var(--card);border-radius:var(--radius);padding:18px;box-shadow:0 8px 24px rgba(10,15,25,0.04);border:1px solid rgba(11,18,32,0.03)}

        .table-responsive{margin-top:18px;overflow-x:auto}
        table{width:100%;border-collapse:collapse;min-width:640px}
        th,td{padding:12px 14px;text-align:left;border-bottom:1px solid #eef2f6}
        th{background:transparent;color:var(--muted);font-weight:600;font-size:13px}
        tr:hover td{background:#fbfdff}

        .actions-cell a{margin-right:8px;color:var(--accent);text-decoration:none;font-weight:600}
        .actions-cell a.delete{color:#c0392b}

        @media (max-width:640px){
            header{flex-direction:column;align-items:flex-start}
            .controls{width:100%;justify-content:flex-start}
            table{min-width:0}
        }
    </style>
</head>
<body>
    <div class="wrap">
        <header>
            <div class="brand">
                <div class="logo">GP</div>
                <div>
                    <h1>Liste des Ventes</h1>
                    <div class="lead">Consultez et gérez les ventes enregistrées.</div>
                </div>
            </div>

            <div class="controls">
                <a class="btn ghost" href="../controllers/venteController.php?action=retour">Menu Principal</a>
                <a class="btn primary" href="../controllers/venteController.php?action=create">Ajouter une vente</a>
            </div>
        </header>

        <main class="card">
            <div class="table-responsive">
                <table aria-label="Liste des ventes">
                    <thead>
                        <tr>
                            <th>ID</th>
                            <th>Date</th>
                            <th>Quantité</th>
                            <th>Prix</th>
                            <th>Produit</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($ventes as $vente): ?>
                        <tr>
                            <td><?= htmlspecialchars($vente['idS']) ?></td>
                            <td><?= htmlspecialchars($vente['dateVente']) ?></td>
                            <td><?= htmlspecialchars($vente['qte']) ?></td>
                            <td><?= htmlspecialchars($vente['prixVente']) ?></td>
                            <td><?= htmlspecialchars($vente['nomP']) ?></td>
                            <td class="actions-cell">
                                <a href="../controllers/venteController.php?action=editVente&id=<?= $vente['idS'] ?>">Modifier</a>
                                <a class="delete" href="../controllers/venteController.php?action=deleteVente&id=<?= $vente['idS'] ?>" onclick="return confirm('Voulez-vous vraiment supprimer cette vente?')">Supprimer</a>
                            </td>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>

            <?php if(isset($message)): ?>
                <script>alert(<?= json_encode($message) ?>);</script>
            <?php endif; ?>
        </main>
    </div>
</body>
</html>