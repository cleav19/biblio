<?php
// Initialise Twig
include('include/twig.php');
$twig = init_twig();

// Récupère les identifiants dans un fichier de configuration
include('include/config.php');

// Connexion à la base de données et force l'affichage des erreurs SQL
$pdo = new PDO('mysql:host=' . SERVER . ';dbname=' . BDD . ';charset=utf8', USER, PASSWORD);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING);

// Traitement du formulaire d'ajout d'un auteur
if(isset($_POST['nom']) && isset($_POST['adresse'])) {
$nom    = $_POST['nom'] ;
$adresse = $_POST['adresse'] ; 
$sql = 'INSERT INTO editeurs (nom, adresse) VALUES (:nom, :adresse)';
$query = $pdo->prepare($sql);
$query->bindValue(':nom', $nom);
$query->bindValue(':adresse', $adresse);
$query->execute();
}

// Récupération des données : listes des auteurs
$sql = 'SELECT * FROM editeurs';
$query = $pdo->prepare($sql);
$query->execute();
$tableau_editeurs= $query->fetchAll(PDO::FETCH_ASSOC);

// Lancement du moteur Twig avec les données
echo $twig->render('liste_editeurs.twig', [
  'tableau_editeurs' => $tableau_editeurs
]);
