# Soutenance de StageFlow

Durée indicative de dix minutes, manipulations comprises. Utiliser le guide Soutenance.md pendant la diapositive 10.

## 1. StageFlow (0 min 0 s)

Bonjour, je m’appelle Yassir Rafi, étudiant en troisième année à l’EMSI, dans la classe 3IIR G10. Je vous présente StageFlow, le sujet 6 du module de développement Web avec PHP et Symfony. Je vais partir d’une situation concrète, expliquer les choix de conception puis vous montrer le parcours de deux candidatures sur une même offre.

## 2. Le suivi d’une offre de stage (0 min 30 s)

Imaginons une entreprise qui recherche un développeur pour trois mois. Le service publie son annonce et reçoit plusieurs dossiers. Il lui faut retrouver les personnes qui ont postulé, savoir si la date limite est passée et distinguer les candidatures encore à étudier. À l’écran, chaque carte résume une offre. Le nombre de candidatures donne un premier repère avant d’ouvrir le détail.

## 3. Comment éviter les doubles candidatures ? (1 min 5 s)

Une adresse email seule ne suffit pas à identifier un dossier. Prenons Ahmed, qui souhaite répondre à deux entreprises. Si nous rendons son email unique pour toute la base, sa deuxième candidature sera bloquée. À l’inverse, sans aucune vérification, il pourra envoyer deux fois le même dossier. La solution retenue est de contrôler ensemble l’adresse et l’identifiant de l’offre. Cette règle est appliquée par Symfony et par la base.

## 4. Les objectifs du service des stages (1 min 45 s)

Le premier objectif concerne les délais. Une offre qui expire aujourd’hui doit encore accepter une candidature. Le lendemain, elle reste visible dans les archives. Le deuxième objectif concerne les recherches. Le responsable doit retrouver un dossier même s’il ne connaît qu’une partie du nom. Enfin, il peut regarder les statistiques pour voir quelles offres attirent des candidatures et quels secteurs proposent des stages.

## 5. Le traitement d’un formulaire Symfony (2 min 20 s)

Voici le trajet d’un formulaire. Le navigateur envoie une requête POST avec les champs et un jeton de sécurité. Le contrôleur demande au formulaire de vérifier les valeurs. Si une erreur apparaît, la vue Twig réaffiche les données et signale le champ concerné. Si tout est correct, Doctrine prépare l’écriture puis la transmet à MariaDB. Une redirection ouvre la fiche. Cette séparation permet de modifier l’interface sans réécrire les contraintes de validation.

## 6. Les cas d’utilisation (3 min 5 s)

L’acteur principal est le responsable du service des stages. Il crée d’abord une entreprise, puis publie une offre à partir de sa fiche. Il peut aussi rechercher une offre existante pour ajouter une candidature. Les suppressions dépendent de la présence de données liées. Par exemple, une entreprise qui propose déjà une offre ne peut pas disparaître par une simple erreur de manipulation.

## 7. Les classes métier (3 min 40 s)

La classe Entreprise contient les coordonnées et une collection d’offres. Dans OffreStage, on trouve la durée, le lieu et la date limite. La méthode isExpiree compare cette date à aujourd’hui. La collection de candidatures permet de compter les dossiers. Enfin, la classe Candidature porte le nom, l’adresse email et le statut. Les méthodes d’ajout et de retrait maintiennent les deux côtés des relations en mémoire. Les clés étrangères assurent ensuite la cohérence en base.

## 8. Les relations dans MariaDB (4 min 25 s)

Le modèle logique traduit les associations en deux colonnes obligatoires. La table offre_stage contient entreprise_id. La table candidature contient offre_stage_id. Pour retrouver l’entreprise d’un candidat, il suffit de suivre ces deux liens par une jointure. Une attention particulière concerne le comptage. Avec cinq candidatures, une jointure répète cinq fois la même offre. Pour les statistiques, le service compte donc les identifiants distincts des offres.

## 9. Le tableau de bord (5 min 5 s)

Voici le tableau de bord de la démonstration. Les chiffres proviennent de la base locale. Les données fictives comprennent douze entreprises, vingt-cinq offres et soixante-quinze dossiers. Les dates sont calculées au chargement des fixtures. Les compteurs d’offres ouvertes et expirées évoluent donc avec le temps. Avant de commencer la saisie, je relève le nombre de candidatures et le nombre de dossiers retenus pour pouvoir vérifier leur évolution.

## 10. Démonstration avec Rafi Studio (5 min 45 s)

Je crée Rafi Studio à Casablanca dans le secteur du développement informatique. Depuis la fiche, je publie une offre de développeur Full Stack Symfony pour trois mois. Je fixe la clôture à trente jours et je complète la description.

Je saisis Ahmed Amrani en gardant le statut Reçue. Je reviens sur la même offre et j’ajoute Sara Benali. La fiche doit maintenant afficher exactement deux dossiers. Dans la ligne d’Ahmed, je choisis Retenue. Je recharge la page pour vérifier la décision. Sara reste au statut Reçue.

Je reviens au tableau de bord. Le nombre d’offres doit avoir augmenté d’une unité et celui des candidatures de deux. Une seule candidature supplémentaire doit apparaître dans les retenues. Dans phpMyAdmin, je lance les requêtes du guide. Comparons les identifiants sur les deux lignes. L’entreprise et l’offre sont identiques, les identifiants des candidatures diffèrent. La seconde requête doit compter deux dossiers, dont un retenu. Je vérifie enfin les totaux globaux.

## 11. Tests et répartition du travail (8 min 45 s)

Les tests utilisent une base séparée. Les scénarios créent et modifient les fiches puis vérifient leurs relations. Ils essaient également des opérations qui doivent échouer, par exemple un statut inconnu ou une suppression interdite. Une transaction annule les écritures à la fin de chaque test. Les vérifications du schéma, des templates et de la configuration complètent ces essais. La répartition individuelle doit être précisée par les participants avant la soutenance.

## 12. Conclusion et perspectives (9 min 30 s)

Pour conclure, StageFlow relie la publication d’une offre au suivi des dossiers. Le point essentiel est la cohérence entre les écrans et les données enregistrées. La prochaine étape serait de permettre à plusieurs responsables de travailler avec des droits distincts et de conserver une trace des changements. Je vous remercie pour votre attention et je suis prêt à répondre à vos questions.