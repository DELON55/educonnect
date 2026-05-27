
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../views/css/connexion.css">
    <title>Votre Site de Vente</title>
</head>
<body>
    <header>
        <?php include("header.php");?>
    </header>
    <main>
        <section class="presentation first">
            <div class="product-presentation">
              <form action="../controllers/controller_connecter.php" method="POST">
                  <h2>Connexion</h2>

                  <label for="email">Adresse mail :</label>
                  <input type="text" id="email" name="email" required>

                  <label for="password">Mot de passe :</label>
                  <input type="password" id="password" name="mot_de_passe" required>

                  <button type="submit" name="Btn_connecter">Se Connecter</button>

              </form>
            </div>
            <div class="image-presentation">
                <img src="" />
            </div>
        </section>
       
    </main> 

</body>
<footer>
    <?php include("footer.php");?>
</footer>
</html