INSERT INTO categorie (id, libelle) VALUES (1,'Informatique'), (2,'Vidéo'), (3,'Réseau');

INSERT INTO materiel (reference, nom, description, date_achat, valeur, etat, categorie_id) VALUES
('PC-001','Ordinateur portable','PC 15 pouces','2025-09-01',800,'en_service',1),
('CAM-001','Caméra','Caméra 4K','2024-03-15',450,'en_reparation',2),
('VP-001','Vidéoprojecteur','Full HD','2023-01-10',600,'en_service',2),
('RES-001','Kit réseau','Switch et câbles','2022-11-20',250,'hors_service',3),
('PC-002','Ordinateur portable','PC 14 pouces','2026-02-05',950,'en_service',1);

INSERT INTO emprunteur (id, nom, prenom, email) VALUES
(1,'Martin','Léa','lea.martin@example.com'),
(2,'Durand','Paul','paul.durand@example.com');

INSERT INTO emprunt (materiel_id, emprunteur_id, date_emprunt, date_retour_prevue, date_retour) VALUES
(1,1,'2026-12-01','2026-12-08',NULL),
(3,2,'2026-12-28','2027-01-15',NULL),
(5,2,'2026-11-02','2026-11-09','2026-11-08');
