<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Catégories</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root{
            --bg:#f5f7fb;
            --card:#ffffff;
            --muted:#6b7280;
            --accent:#0f4c81;
            --radius:10px;
        }
        *{box-sizing:border-box}
        body{margin:0;background:var(--bg);font-family:'Inter',sans-serif;color:#0b1220;padding:30px}
        .wrap{max-width:1100px;margin:0 auto}
        header{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px}
        .brand{display:flex;align-items:center;gap:12px}
        .logo{width:48px;height:48px;border-radius:8px;background:linear-gradient(135deg,var(--accent),#08406a);display:flex;align-items:center;justify-content:center;color:white;font-weight:700}
        h1{font-size:18px;margin:0}
        .lead{color:var(--muted);font-size:13px;margin-top:4px}

        .controls{display:flex;gap:10px}
        .btn{background:var(--accent);color:#fff;padding:10px 14px;border-radius:8px;text-decoration:none;font-weight:600;box-shadow:0 6px 14px rgba(15,76,129,0.12);transition:transform .12s ease}
        .btn.ghost{background:transparent;color:var(--accent);border:1px solid rgba(15,76,129,0.08)}
        .btn:hover{transform:translateY(-3px)}

        .card{background:var(--card);border-radius:var(--radius);padding:18px;box-shadow:0 8px 24px rgba(12,18,25,0.04)}

        table{width:100%;border-collapse:collapse;font-size:14px}
        thead th{text-align:left;padding:12px 10px;color:var(--muted);font-weight:600;border-bottom:1px solid #eef2f6}
        tbody td{padding:12px 10px;border-bottom:1px solid #f3f6f9}
        .actions a{color:var(--accent);text-decoration:none;margin-right:8px}

        @media (max-width:720px){
            thead{display:none}
            table,tbody,tr,td{display:block;width:100%}
            tr{margin-bottom:12px}
            td{padding:10px;background:#fff;border-radius:8px}
            td[data-label]{font-size:13px}
        }
    </style>
</head>
<body>
    <div class="wrap">
        <header>
            <div class="brand">
                <div class="logo">GP</div>
                <div>
                    <h1>Liste des Catégories</h1>
                    <div class="lead">Gérez vos catégories — ajoutez, modifiez ou supprimez facilement.</div>
                </div>
            </div>

            <div class="controls">
                <a class="btn ghost" href="../controllers/categorieController.php?action=retour">Menu Principal</a>
                <a class="btn" href="../controllers/categorieController.php?action=createCat">Ajouter une catégorie</a>
            </div>
        </header>

        <main class="card">
            <table>
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nom</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($cats as $cat): ?>
                    <tr>
                        <td data-label="ID"><?= $cat['idC'] ?></td>
                        <td data-label="Nom"><?= htmlspecialchars($cat['nomC']) ?></td>
                        <td data-label="Actions" class="actions">
                            <a href="../controllers/categorieController.php?action=editCat&id=<?= $cat['idC'] ?>">Modifier</a>
                            <a href="../controllers/categorieController.php?action=deleteCat&id=<?= $cat['idC'] ?>" onclick="return confirm('Êtes-vous sûr de vouloir supprimer cette catégorie ?');">Supprimer</a>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </main>
    </div>
</body>
</html>