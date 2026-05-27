<?php
            if ($resultRevision->num_rows > 0) {
                // Affichage_des_méthodes_de_révision
                
                while ($row = $resultRevision->fetch_assoc()) {
                    echo "<div class='card'>
                            <h2>" . $row["method_type"] . "</h2>
                            <p>Cours: " . $row["cours_titre"] . "</p>
                            <p>" . $row["description"] . "</p>";
                    if ($row["resource_url"]) {
                        echo "<a href='" . $row["resource_url"] . "' target='_blank'>Voir la ressource</a>";
                    }
                    echo "</div>";
                }
            } else {
                echo "<p>Aucune méthode de révision disponible pour le moment.</p>";
            }
            ?>