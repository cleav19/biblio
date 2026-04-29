<?php
// Initialise Twig
include('include/twig.php');
$twig = init_twig();

// Récupère les identifiants dans un fichier de configuration
include('include/config.php');

// Connexion à la base de données et force l'affichage des erreurs SQL
$pdo = new PDO('mysql:host=' . SERVER . ';dbname=' . BDD . ';charset=utf8', USER, PASSWORD);
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_WARNING);

// Récupération des données : listes des auteurs
$sql = 'SELECT * FROM auteurs';
$query = $pdo->prepare($sql);
$query->execute();
$tableau_auteurs = $query->fetchAll(PDO::FETCH_ASSOC);


// Traitement du formulaire d'ajout d'un auteur
if(isset($_POST['nom']) && isset($_POST['prenom'])) {
$nom    = $_POST['nom'] ;
$prenom = $_POST['prenom'] ; 
$sql = 'INSERT INTO auteurs (nom, prenom) VALUES (:nom, :prenom)';
$query = $pdo->prepare($sql);
$query->bindValue(':nom', $nom);
$query->bindValue(':prenom', $prenom);
$query->execute();
}


// Lancement du moteur Twig avec les données
echo $twig->render('liste_auteurs.twig', [
  'tableau_auteurs' => $tableau_auteurs
]);
