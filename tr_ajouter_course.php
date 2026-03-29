<?php
include 'connexion.php';
error_reporting(E_ALL);
ini_set('display_errors', 1);

if (isset($_POST['submit'])) {

    // Sécurisation des données
    $point_depart  = mysqli_real_escape_string($connexion, trim($_POST['point_depart']));
    $point_arrivee  = mysqli_real_escape_string($connexion, trim($_POST['point_arrivee']));
    $date_heure = str_replace("T", " ", $_POST['date_heure']);
    // Initialiser le chemin image
    $chemin = "";

    // Vérifier si une image est envoyée
    if (!empty($_FILES['image_vehicule']['name'])) {

        $image_vehicule = $_FILES['image_vehicule']['name'];
        $extension      = strtolower(pathinfo($image_vehicule, PATHINFO_EXTENSION));
        $extensions_autorisees = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($extension, $extensions_autorisees)) {

            $nomFichier = date("Y-m-d_H-i-s") . "." . $extension;
            $chemin = "image/" . $nomFichier;

            move_uploaded_file($_FILES['image_vehicule']['tmp_name'], $chemin);
        }
    }

    // Vérification des champs obligatoires
    if (!empty($point_depart) && !empty($point_arrivee) && !empty($date_heure)) {

        $requete = "INSERT INTO courses 
                    (point_depart, point_arrivee, date_heure, statut, image_vehicule)
                    VALUES 
                    ('$point_depart', '$point_arrivee', '$date_heure', 'en attente', '$chemin')";

        $execution = mysqli_query($connexion, $requete);

        if ($execution) {
            header("Location: ajouter_course.php?success=1");
            exit();
        } else {
            die("Erreur SQL : " . mysqli_error($connexion));
        }

    } else {
        header("Location: ajouter_course.php?error=Champs obligatoires manquants");
        exit();
    }

} else {
    header("Location: ajouter_course.php");
    exit();
}
?>