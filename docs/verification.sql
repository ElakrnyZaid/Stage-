SELECT e.id AS entreprise_id, e.nom, e.ville, e.email,
       o.id AS offre_id, o.entreprise_id AS fk_entreprise, o.titre, o.date_limite,
       c.id AS candidature_id, c.offre_stage_id AS fk_offre, c.nom_candidat, c.email_candidat, c.statut
FROM entreprise e
JOIN offre_stage o ON o.entreprise_id=e.id
JOIN candidature c ON c.offre_stage_id=o.id
WHERE e.nom='Rafi Studio' AND e.ville='Casablanca'
  AND o.titre='Développeur Full Stack Symfony'
ORDER BY c.id;

SELECT o.id, o.titre, COUNT(c.id) AS dossiers,
       SUM(c.statut='Retenue') AS retenues, SUM(c.statut='Reçue') AS recues
FROM entreprise e
JOIN offre_stage o ON o.entreprise_id=e.id
LEFT JOIN candidature c ON c.offre_stage_id=o.id
WHERE e.email='contact.rafistudio@example.com'
GROUP BY o.id, o.titre;

SELECT COUNT(*) AS total, SUM(statut='Retenue') AS retenues FROM candidature;