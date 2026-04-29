<?php
// Initialise Twig
include('include/twig.php');
$twig = init_twig();

// Récupère les identifiants dans un fichier de configuration
include('include/config.php');

// Connexion à la base de données et force l'affichage des erreurs SQL
$pdo = new PDO('mysql:host=' . SERVER . ';dbname=' . BDD . ';charset=utf8', USER, PASSWORD);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING);


if (isset($_POST['isbn']) && isset($_POST['titre']) && isset($_POST['resume']) && isset($_POST['prix']) && isset($_POST['editeur'])) {
    $isbn    = $_POST['isbn'];
    $titre   = $_POST['titre'];
    $resume  = $_POST['resume'];
    $prix    = $_POST['prix'];
    $editeur = $_POST['editeur'];

    $sql = 'INSERT INTO livres (isbn, titre, resume, prix, id_editeur) VALUES (:isbn, :titre, :resume, :prix, :editeur)';
    $query = $pdo->prepare($sql);
    $query->bindValue(':isbn',    $isbn);
    $query->bindValue(':titre',   $titre);
    $query->bindValue(':resume',  $resume);
    $query->bindValue(':prix',    $prix);
    $query->bindValue(':editeur', $editeur);
    $query->execute();
}

// Récupération des données : listes des auteurs
$sql = 'SELECT * FROM livres';
$query = $pdo->prepare($sql);
$query->execute();
$tableau_livres= $query->fetchAll(PDO::FETCH_ASSOC);

// Récupération des données : listes des éditeurs
$sql = 'SELECT * FROM editeurs';
$query = $pdo->prepare($sql);
$query->execute();
$tableau_editeurs= $query->fetchAll(PDO::FETCH_ASSOC);


// Lancement du moteur Twig avec les données
echo $twig->render('liste_livres.twig', [
  'tableau_livres' => $tableau_livres,
  'tableau_editeurs' => $tableau_editeurs
]);
