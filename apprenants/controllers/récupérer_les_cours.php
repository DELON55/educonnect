<?php

// Requête SQL pour récupérer les cours
$sqlCours = "SELECT id, titre FROM cours";
$resultCours = $conn->query($sqlCours);

// Requête SQL pour récupérer les révisions
$sqlRevision = "SELECT r.id, r.method_type, r.description, r.resource_url, c.titre as cours_titre
                FROM revision r
                JOIN cours c ON r.cours_id = c.id";
$resultRevision = $conn->query($sqlRevision);

?>