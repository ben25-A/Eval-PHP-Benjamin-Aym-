<?php
//Benjamin Aymé


$messages = [
    'nom' => "",
    'prenom' => "",
    'email' => "",
    'age' => "",
    'conditions' => "",
];
if($_SERVER['REQUEST_METHOD'] === 'POST'){
    $nom = $_POST["nom"];
    $prenom = $_POST["prenom"];
    $email = $_POST["email"];
    $age = $_POST["age"];
    $conditions = $_POST["conditions"] ? 'oui' : 'non';
    //Il affiche un message d'erreur "undefined array key" Mais ça fonctionne.
    if ($nom === '') {
    $messages['nom'] = "<p style='color:red;'>Le nom est requis</p>";
    } elseif (strlen($nom) < 2) {
        $messages['nom'] = "<p>Le nom ne peut pas être inférieur à 2 caractéres.</p>";
    } elseif (strlen($nom) > 50) {
        $messages['nom'] = "<p>Le nom ne peut pas dépasser 50 caractères</p>";
    }

    if ($prenom === '') {
        $messages['prenom'] = "<p style='color:red;'>Le prénom est requis.</p>";
    } elseif (strlen($prenom) < 2) {
        $messages['prenom'] = "<p>Le prénom ne peut pas être inférieur à 2 caractéres.</p>";
    } elseif (strlen($prenom) >= 50) {
        $messages['prenom'] = "<p>Le prénom ne peut pas dépasser 50 caractères</p>";
    }

    if ($email === '') {
        $messages['email'] = "<p style='color:red;'>L'émail est requis.</p>";
    } /*A VOIR elseif () {
        $messages['email'] = "<p>L'email est incorrect.</p>
    }*/

    if ($age === '') {
    $messages['age'] = "<p style='color:red;'>L'âge est requis.</p>";
    } elseif ($age < 16) {
        $messages['age'] = "<p>Vous devez avoir au moins 16 ans pour vous inscrire.</p>";
    }

    if ($conditions == 'non') {
        $messages['conditions'] = "<p>Vous devez accepter les conditions générales pour vous inscrire.</p>";
    }

    if (!$messages) {
        echo "<h3>Inscription réussie ! Bienvenue". $prenom. $nom ."</h3>";
    }

}

?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Eval PHP</title>
</head>
<body>
    <form action="" method="post">
        <label for="nom">Nom :</label>
        <input type="text" id="nom" name="nom" placeholder="Votre nom :">
        <?php echo $messages['nom']; ?>
        <br> <br>

        <label for="prenom">Prenom :</label>
        <input type="text" id="prenom" name="prenom" placeholder="Votre prenom :">
        <?php echo $messages['prenom']; ?>
        <br><br>

        <label for="email"></label>
        <input type="email" id="email" name="email" placeholder="Votre email :">
        <?php echo $messages['email']; ?>
        <br><br>

        <label for="age"></label>
        <input type="number" id="age" name="age" placeholder="Votre âge :">
        <?php echo $messages['age']; ?>
        <br><br>

        <label for="conditions">J'accepte les conditions générales</label>
        <input type="checkbox" id="conditions" name="conditions">
        <?php echo $messages['conditions']; ?>
        <br><br>

        <button type="submit">
            Envoyer
        </button>
    </form>
</body>
</html>