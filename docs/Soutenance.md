# Guide de démonstration

Utiliser une base de démonstration où Rafi Studio n’existe pas encore. Relever les compteurs initiaux. Préparer les onglets Tableau de bord et phpMyAdmin. Dans phpMyAdmin choisir le serveur de la connexion DATABASE_URL puis stageflow_db. Si le poste utilise le port 3317, configurer un serveur supplémentaire avec l’hôte 127.0.0.1 et ce port, ou utiliser la procédure standard du README sur le port 3306.

1. Dans Entreprises, ajouter **Rafi Studio**, Casablanca, Développement informatique, contact.rafistudio@example.com.
2. Depuis sa fiche, cliquer sur Ajouter une offre. Saisir **Développeur Full Stack Symfony**, Rafi Studio, 3 mois, Casablanca. Obtenir la date limite avec `(Get-Date).AddDays(30).ToString('yyyy-MM-dd')`. Saisir « Développement d'une application web avec Symfony, Doctrine ORM, Twig et MySQL. »
3. Ouvrir Ajouter une candidature. Garder aujourd’hui et Reçue. Enregistrer **Ahmed Amrani**, ahmed.amrani@example.com.
4. Cliquer sur le titre de l’offre et recommencer pour **Sara Benali**, sara.benali@example.com, statut Reçue.
5. Revenir à l’offre et passer Ahmed à Retenue dans le menu déroulant. Recharger pour montrer la persistance.
6. Montrer les deux noms et le compteur de deux candidatures sur l’offre. Sara reste au statut Reçue.
7. Ouvrir le tableau de bord. Les variations attendues sont une entreprise, une offre active et deux candidatures supplémentaires, dont une retenue et une reçue. Le total des refus reste inchangé.
8. Dans l’onglet SQL de phpMyAdmin, exécuter les trois SELECT de [verification.sql](verification.sql). Comparer entreprise_id à fk_entreprise et offre_id à fk_offre. Le premier résultat doit avoir deux lignes et le deuxième doit indiquer 2, 1 et 1. Vérifier le statut de chaque personne puis comparer les totaux globaux à l’écran.

## Questions possibles du jury

**Pourquoi deux clés étrangères ?** Chaque offre dépend d’une entreprise et chaque candidature d’une offre. Une jointure retrouve l’entreprise du candidat sans répéter cette information.

**Pourquoi ne pas stocker le statut de l’offre ?** Il dépend de la date du jour. Le recalcul évite une mise à jour quotidienne et les incohérences.

**Un candidat peut-il postuler deux fois ?** L’index unique associe email et identifiant d’offre. Une autre offre reste accessible au même email.

**Que se passe-t-il lors de deux enregistrements simultanés ?** La validation Symfony aide l’utilisateur. L’index unique tranche en dernier ressort et le contrôleur intercepte la violation.

**Comment empêcher une suppression accidentelle ?** Le formulaire demande confirmation. Le contrôleur vérifie le jeton et les relations, puis les clés étrangères interdisent les références orphelines.

**Pourquoi utiliser COUNT DISTINCT ?** Une jointure produit une ligne par candidature. Sans distinction, une offre ayant cinq dossiers compterait cinq fois.

**Comment gérer une erreur réseau ?** Le menu conserve son ancienne valeur dans un attribut. En cas d’échec de Fetch, le navigateur la rétablit. Recharger permet de vérifier la valeur effectivement enregistrée.

**À quoi sert un jeton CSRF ?** Il permet au serveur de vérifier que la requête de modification provient d’un formulaire associé à la session.

**Pourquoi une base de test ?** Les scénarios peuvent modifier les données librement. Le suffixe et la transaction évitent de toucher à la démonstration.

**Quelle limite reste à traiter en priorité ?** Avant une mise en réseau, identifier les utilisateurs et restreindre les opérations selon leurs rôles.
