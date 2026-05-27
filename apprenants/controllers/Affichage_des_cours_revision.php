<?php
            if ($resultCours->num_rows > 0) {
                // Affichage des cours
                while ($row = $resultCours->fetch_assoc()) {
                    echo "<div class='card'>
                            <h2>" . $row["titre"] . "</h2>
                            <a href='course_detail.php?id=" . $row["id"] . "'>Lire le cours</a>
                        </div>";
                }
            } else {
                echo "<p>Aucun cours disponible pour le moment.</p>";
            }
            