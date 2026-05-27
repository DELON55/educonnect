<?php
require_once "../../accueil/models/model_connexion_bdd.php";

// Requette pour récupérer les utilisateurs non bannis
function recupererApprenantsNonBannis() {
  global $db;
  $stmt = $db->query('SELECT utilisateurs.id, utilisateurs.nom, utilisateurs.prenom, utilisateurs.email 
                      FROM apprenants 
                      LEFT JOIN utilisateurs ON  apprenants.fk_utilisateurs = utilisateurs.id 
                      WHERE apprenants.banni = FALSE OR apprenants.banni IS NULL');
  return $stmt->fetchAll(PDO::FETCH_ASSOC);
}

// Requette pour recuperer l'enseignant
function getEnseignant($db, $userId) {
  $stmt = $db->prepare('SELECT enseignants.fk_utilisateurs, utilisateurs.id, utilisateurs.nom, utilisateurs.prenom, utilisateurs.email, utilisateurs.type_utilisateurs
                        FROM enseignants
                        JOIN utilisateurs ON enseignants.fk_utilisateurs = utilisateurs.id
                        WHERE utilisateurs.id = ?');
  $stmt->execute([$userId]);
  return $stmt->fetch(PDO::FETCH_ASSOC);
}
?>