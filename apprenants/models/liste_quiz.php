        <?php
        include 'bdd.php'; 
        if (isset($pdo)) {
            try {
                $stmt = $pdo->query("SELECT * FROM quiz");
                while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['titre']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['description_quiz']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['niveau_difficulte']) . "</td>";
                    echo "<td>" . htmlspecialchars($row['duree_minute']) . "</td>";
                    echo '<td><a href="../controllers/voir_quiz.php?id=' . $row['id'] . '">Prendre le quiz</a></td>';
                    echo "</tr>";
                }
            } catch (PDOException $e) {
                echo "Erreur : " . $e->getMessage();
            }
        } else {
            echo "Erreur de connexion à la base de données.";
        }
        ?>
    

 
