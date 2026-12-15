<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <title>Saisie d'une tournée</title>
    <style>
        body { font-family: Arial; max-width: 700px; margin: 30px auto; }
        form { background: #f5f5f5; padding: 20px; }
        label { display: block; margin-bottom: 15px; }
        input, select { width: 100%; padding: 8px; box-sizing: border-box; }
        button { padding: 10px 20px; }
        .message { background: #e6f4ea; padding: 10px; }
        .erreur { background: #fde8e8; padding: 10px; }
    </style>
</head>
<body>
    <h1>Saisie d'une tournée</h1>

    <?php if (!empty($message)): ?>
        <?php if (strpos($message, 'enregistrée') !== false): ?>
            <p class="message"><?= htmlspecialchars($message) ?></p>
        <?php else: ?>
            <p class="erreur"><?= htmlspecialchars($message) ?></p>
        <?php endif; ?>
    <?php endif; ?>

    <form method="post" action="/tournees">
        <label>
            Date et heure de début
            <input type="datetime-local" name="debut" value="<?= htmlspecialchars($ancien['debut'] ?? '') ?>" required>
        </label>

        <label>
            Date et heure de fin
            <input type="datetime-local" name="fin" value="<?= htmlspecialchars($ancien['fin'] ?? '') ?>" required>
        </label>

        <label>
            Recette
            <input type="number" name="recette" min="0" step="0.01" value="<?= htmlspecialchars($ancien['recette'] ?? '') ?>" required>
        </label>

        <label>
            Carburant
            <input type="number" name="carburant" min="0" step="0.01" value="<?= htmlspecialchars($ancien['carburant'] ?? '') ?>" required>
        </label>

        <label>
            Livreur
            <select name="livreur_id" required>
                <?php foreach ($livreurs as $livreur): ?>
                    <option value="<?= $livreur['livreur_id'] ?>">
                        <?= htmlspecialchars($livreur['prenom'] . ' ' . $livreur['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            Moto
            <select name="moto_id" required>
                <?php foreach ($motos as $moto): ?>
                    <option value="<?= $moto['moto_id'] ?>">
                        <?= htmlspecialchars($moto['immatriculation']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            Dépôt
            <select name="depot_id" required>
                <?php foreach ($depots as $depot): ?>
                    <option value="<?= $depot['depot_id'] ?>">
                        <?= htmlspecialchars($depot['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <label>
            Zone
            <select name="zone_id" required>
                <?php foreach ($zones as $zone): ?>
                    <option value="<?= $zone['zone_id'] ?>">
                        <?= htmlspecialchars($zone['nom']) ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </label>

        <button type="submit">Enregistrer</button>
    </form>
</body>
</html>
