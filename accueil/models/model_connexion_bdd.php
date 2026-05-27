<?php
try {
    $db = new PDO("mysql:host=localhost;dbname=educonnect", "root", "");
    $db->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch (PDOException $e) {
    die("La connexion a échoué: " . $e->getMessage());
}
?>
