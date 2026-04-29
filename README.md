# 📚 Bibliothèque - Application web PHP
 
Application web de gestion d'une bibliothèque développée en PHP avec PDO et le moteur de templates Twig.
 
## 🛠️ Technologies utilisées
 
- **PHP** - Langage principal
- **PDO** - Connexion sécurisée à la base de données
- **Twig** - Moteur de templates HTML
- **MySQL** - Base de données
- **XAMPP** - Serveur local
 
## 🗄️ Base de données
 
La base de données `biblio` contient 4 tables :
 
| Table | Description |
|-------|-------------|
| `auteurs` | Les auteurs (id, nom, prénom) |
| `livres` | Les livres (isbn, titre, résumé, prix, éditeur) |
| `editeurs` | Les éditeurs (id, nom, adresse) |
| `livres_auteurs` | Table de liaison entre livres et auteurs |
