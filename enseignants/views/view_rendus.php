<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../accueil/views/css/revision.css">
    <link rel="stylesheet" href="../../accueil/views/css/rendu.css">
    <title>Liste des Rendus</title>
    
</head>
<body>

<div class="header">
    <header>
        <nav>
            <?php include('../../accueil/views/header.php'); ?>
        </nav>
    </header>
    <h1>Liste des rendus</h1>
    <div class="navbar">
            <a href="../controllers/controller_ajouter_membre.php">Ajouter un membres</a>
            <a href="../controllers/controller_publier_cours.php">Publier Cours</a>
            <a href="../controllers/controller_supprimer_cours.php">Supprimer Cours</a>
            <a href="../controllers/controller_modifier1_cours.php">Modifier Cours</a>
            <a href="../controllers/controller_evaluation.php">Créer une évaluation</a>
            <a href="../controllers/controller_rendu.php">Noter les rendus</a>
            <a href="../../accueil/controllers/controller_deconnection.php">Déconnexion</a>
            
    </div>
</div>

<div class="container">

    <?php if (sizeof($rendus) > 0): ?>
        <table>
            <thead>
            <tr>
                <th>Apprenant</th>
                <th>Type d'évaluation</th>
                <th>Titre</th>
                <th>Date de début</th>
                <th>Date de fin</th>
                <th>Contenu</th>
                <th>Date de soumission</th>
                <th>Note</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($rendus as $rendu): ?>
                <tr>
                    <td><?php echo htmlspecialchars($rendu['nom'] . " " . $rendu['prenom'])." (".$rendu['email'].")"; ?></td>
                    <td><?php echo htmlspecialchars($rendu['type_eval']); ?></td>
                    <td><?php echo htmlspecialchars($rendu['titre']); ?></td>
                    <td><?php echo htmlspecialchars($rendu['date_debut']); ?></td>
                    <td><?php echo htmlspecialchars($rendu['date_fin']); ?></td>
                    <td><a href="<?php echo htmlspecialchars($rendu['contenue']); ?>" target="_blank">Télécharger</a></td>
                    <td><?php echo htmlspecialchars($rendu['date_soumission']); ?></td>
                    <td><?php echo htmlspecialchars($rendu['note']); ?></td>
                    <td class="actions">
                        <a href="../controllers/controller_notations.php?id=<?php echo $rendu['id']; ?>" target="_blank">Noter</a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aucun rendu trouvé.</p>
    <?php endif; ?>
</div>

</body>
</html>
