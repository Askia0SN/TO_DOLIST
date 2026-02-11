<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formulaire</title>
</head>
<body>
  <h1 style="text-align : center" >formulaire TEST</h1>
  <form action="form.php" method="GET" >
    <label for="USERNAME">Nom:</label>
    <input type="text" name="nom" id="nom" required >

    <label for="MTP">Mot de passe:</label>
    <input type="password" id="mtp" name="password" required >

    <label for="email">Email</label>
    <input type="email" name="Email" id="Email">
    <input type="submit" value="envoyer">
  </form>
  <?php
    echo('<pre>');
        var_dump($_SERVER);
        echo("<br>");
        print_r($_GET);
    echo('<pre>');
  ?>
</body>
</html>