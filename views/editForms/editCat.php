<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une catégorie</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        :root{--bg:#f5f7fb;--card:#fff;--muted:#6b7280;--accent:#0f4c81;--radius:12px}
        *{box-sizing:border-box}
        body{margin:0;padding:30px;background:var(--bg);font-family:Inter, 'Segoe UI', Tahoma, Verdana, sans-serif;color:#071026}
        .wrap{max-width:700px;margin:0 auto}
        header{display:flex;align-items:center;justify-content:space-between;gap:12px;margin-bottom:18px}
        .brand{display:flex;align-items:center;gap:12px}
        .logo{width:44px;height:44px;border-radius:10px;background:linear-gradient(135deg,var(--accent),#08406a);display:flex;align-items:center;justify-content:center;color:#fff;font-weight:700}
        h1{font-size:18px;margin:0}
        .lead{color:var(--muted);font-size:13px;margin-top:4px}

        .controls{display:flex;gap:10px}
        .btn{display:inline-flex;align-items:center;gap:8px;padding:10px 14px;border-radius:10px;border:0;cursor:pointer;text-decoration:none;color:#fff;font-weight:600}
        .btn.primary{background:linear-gradient(135deg,var(--accent),#0b5b8a);box-shadow:0 8px 18px rgba(15,76,129,0.12)}
        .btn.ghost{background:transparent;color:var(--accent);border:1px solid rgba(11,18,32,0.06)}

        .card{background:var(--card);border-radius:var(--radius);padding:20px;box-shadow:0 8px 24px rgba(10,15,25,0.04);border:1px solid rgba(11,18,32,0.03)}

        form{display:grid;grid-template-columns:1fr;gap:12px}
        label{font-size:14px;color:#0b1220}
        input[type="text"]{width:100%;padding:10px;border-radius:8px;border:1px solid #e6eef6;background:#fff}
        .form-actions{display:flex;gap:10px;justify-content:flex-end;margin-top:8px}
        .btn-submit{padding:10px 16px;border-radius:8px;background:var(--accent);color:#fff;border:0;font-weight:700}
        .btn-cancel{background:transparent;border:1px solid rgba(11,18,32,0.06);color:var(--accent);border-radius:8px;padding:10px 12px}

        @media (max-width:720px){
            header{flex-direction:column;align-items:flex-start}
            .form-actions{justify-content:flex-start}
        }
    </style>
</head>
<body>
    <div class="wrap">
        <header>
            <div class="brand">
                <div class="logo">GP</div>
                <div>
                    <h1>Modifier une catégorie</h1>
                    <div class="lead">Mettez à jour le nom de la catégorie.</div>
                </div>
            </div>

            <div class="controls">
                <a class="btn ghost" href="../controllers/categorieController.php?action=retour">Menu Principal</a>
                <a class="btn primary" href="../controllers/categorieController.php?action=indexCat">Liste des catégories</a>
            </div>
        </header>

        <main class="card">
            <form action="../controllers/categorieController.php?action=updateCat" method="POST">
                <input type="hidden" name="id" value="<?= intval($cat['idC']) ?>">

                <div>
                    <label for="categorie">Nom de la catégorie</label>
                    <input type="text" id="categorie" name="nomCat" value="<?= htmlspecialchars($cat['nomC']) ?>" required>
                </div>

                <div class="form-actions">
                    <a class="btn-cancel" href="../controllers/categorieController.php?action=indexCat">Annuler</a>
                    <button type="submit" class="btn-submit">Modifier</button>
                </div>
            </form>
        </main>
    </div>
</body>
</html>