<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!--<link rel="stylesheet" href="../../accueil/views/css/revision.css">-->
    <link rel="stylesheet" href="../../accueil/views/css/evaluation.css">
    <link rel="stylesheet" href="../../accueil/views/css/revision.css"> 
    <title>Liste des Évaluations</title>
</head>
<body>

<div class="header">
    <header>
        <nav>
            <?php include('../../accueil/views/header.php'); ?>
        </nav>
    </header>
    <h1>Listes des evaluations</h1>
    </div>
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
    <?php if ($type_utilisateurs === 'enseignant') : ?>
    <div class="add-btn">
        <a href="../views/view_ajouter_evaluation.php">Ajouter une évaluation</a>
    </div>
    <?php endif; ?>

    <?php if (sizeof($evaluations) > 0): ?>
        <table>
            <thead>
            <tr>
                <th>Type</th>
                <th>Titre</th>
                <th>Date de début</th>
                <th>Date de fin</th>
                <th>Actions</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($evaluations as $evaluation): ?>
                <tr>
                    <td><?php echo htmlspecialchars($evaluation['type_eval']); ?></td>
                    <td><?php echo htmlspecialchars($evaluation['titre']); ?></td>
                    <td><?php echo htmlspecialchars($evaluation['date_debut']); ?></td>
                    <td><?php echo htmlspecialchars($evaluation['date_fin']); ?></td>
                    <td class="actions">
                        <a href="<?php echo htmlspecialchars($evaluation['sujet']); ?>" target="_blank">Télécharger</a>
                        <?php if ($type_utilisateurs === 'enseignant') : ?>
                            <form action="../controllers/controller_supprimer_evaluation.php" method="post" style="display: inline-block;">
                                <input type="hidden" name="id" value="<?php echo htmlspecialchars($evaluation['id']); ?>">
                                <input type="submit" value="Supprimer">
                            </form>
                        <?php else : ?>
                            <a href="../../apprenants/controllers/controller_soumettre_evaluation.php?id=<?php echo htmlspecialchars($evaluation['id']); ?>">Soumettre l'évaluation</a>
                        <?php endif; ?>

                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    <?php else: ?>
        <p>Aucune évaluation trouvée.</p>
    <?php endif; ?>
</div>

</body>
</html>
