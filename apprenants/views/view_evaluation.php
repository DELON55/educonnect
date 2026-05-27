<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../accueil/views/css/revision.css">
    <link rel="stylesheet" href="../../accueil/views/css/accueil_cours.css">
    <title>EduConnect - Leçons</title>
    <style>
        .container {
            display: block!important;
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #f0f0f0;
            border-radius: 8px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }

        .container table {
            width: 100%; /* Le tableau occupe 100% de la largeur du conteneur */
            border-collapse: collapse;
            margin-top: 20px;
        }

        .container th, .container td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .container th {
            background-color: #f2f2f2;
            font-weight: bold;
        }

        .container td {
            background-color: #fff;
        }

        .container .actions {
            white-space: nowrap;
        }

        .container .add-btn {
            margin-bottom: 10px;
        }

        .container p {
            text-align: center;
            font-style: italic;
            color: #888;
        }

    </style>
</head>
<body>
<div class="header">
    <h1>Accueil étudiant</h1>
</div>
<?php
$active = "evaluation";
include_once "../../accueil/views/apprenant_header.php";
?>
</body>
</html>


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
