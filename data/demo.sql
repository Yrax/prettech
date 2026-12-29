INSERT INTO categorie (id, libelle) VALUES (1,'Informatique'), (2,'Vidéo'), (3,'Réseau');

INSERT INTO materiel (reference, nom, description, date_achat, valeur, etat, categorie_id) VALUES
('PC-001','Ordinateur portable','PC 15 pouces','2025-09-01',800,'en_service',1),
('CAM-001','Caméra','Caméra 4K','2024-03-15',450,'en_reparation',2),
('VP-001','Vidéoprojecteur','Full HD','2023-01-10',600,'en_service',2),
('RES-001','Kit réseau','Switch et câbles','2022-11-20',250,'hors_service',3),
('PC-002','Ordinateur portable','PC 14 pouces','2026-02-05',950,'en_service',1);
