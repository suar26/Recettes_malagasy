create DATABASE sakafo;

create Table categories(
    id int auto_increment PRIMARY key,
    nom VARCHAR(100) NOT NULL
);


CREATE Table recettes(
    id int auto_increment PRIMARY key,
    nom VARCHAR(100) NOT NULL,
    description text,
    image VARCHAR(255),
    niveau int,
    categorie_id int,
    instructions TEXT,
    Foreign Key (categorie_id) REFERENCES categories(id)
);

CREATE TABLE utilisateurs(
    id int auto_increment PRIMARY KEY,
    nom VARCHAR(100),
    email VARCHAR(100) UNIQUE,
    mot_de_passe VARCHAR(255)
);

CREATE TABLE etapes (
  id INT AUTO_INCREMENT PRIMARY KEY,
  recette_id INT NOT NULL,
  numero INT NOT NULL,
  description TEXT NOT NULL,

  FOREIGN KEY (recette_id) REFERENCES recettes(id) ON DELETE CASCADE
);
CREATE TABLE ingredients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  nom VARCHAR(100) NOT NULL
);
CREATE TABLE recette_ingredients (
  id INT AUTO_INCREMENT PRIMARY KEY,
  recette_id INT,
  ingredient_id INT,
  quantite VARCHAR(50),

  FOREIGN KEY (recette_id) REFERENCES recettes(id) ON DELETE CASCADE,
  FOREIGN KEY (ingredient_id) REFERENCES ingredients(id)
);

INSERT INTO categories (nom) VALUES ('Petit-déjeuner'), ('Déjeuner/Dîner'), ('Goûter'), ('Resistance'), ('Fêtes');

INSERT INTO recettes (nom, description, image, niveau, categorie_id, instructions) VALUES
('Romazava', 'Plat traditionnel avec viande et brèdes', 'romazava.jpg', 2, 2, 'Voir étapes détaillées'),
('Ravitoto', 'Feuilles de manioc pilées avec porc', 'ravitoto.jpg', 2, 2, 'Voir étapes détaillées'),
('Mofo Gasy', 'Beignets de riz sucrés', 'mofo.jpg', 1, 1, 'Voir étapes détaillées'),
('Koba', 'Gâteau de riz et arachides', 'koba.jpg', 2, 1, 'Voir étapes détaillées');

INSERT INTO ingredients (nom) VALUES 
('Riz'), 
('Viande de zébu'), 
('Aubergine'), 
('Tomate'), 
('Oignon'), 
('Ail'), 
('Huile'),
('Poulet'),
('Carry'),
('Cactus');
-- Romazava (id = 1)
INSERT INTO recette_ingredients (recette_id, ingredient_id, quantite) VALUES
(1, 1, '500g'),
(1, 3, '1 botte'),
(1, 8, '2 gousses'),
(1, 6, '1'),
(1, 5, 'au goût');

-- Ravitoto (id = 2)
INSERT INTO recette_ingredients VALUES
(NULL, 2, 2, '400g'),
(NULL, 2, 4, '2 tasses'),
(NULL, 2, 10, '2 gousses');

-- Mofo Gasy (id = 3)
INSERT INTO recette_ingredients VALUES
(NULL, 3, 5, '300g'),
(NULL, 3, 7, '100g'),
(NULL, 3, 9, 'huile');

-- Koba (id = 4)
INSERT INTO recette_ingredients VALUES
(NULL, 4, 5, '250g'),
(NULL, 4, 8, '150g'),
(NULL, 4, 7, '100g');

INSERT INTO etapes (recette_id, numero, description) VALUES
(1, 1, 'Couper la viande de zébu en morceaux'),
(1, 2, 'Écraser les feuilles de manioc avec un pilon'),
(1, 3, 'Faire revenir la viande dans un peu d’huile'),
(1, 4, 'Ajouter les feuilles de manioc et laisser mijoter'),
(1, 5, 'Assaisonner avec sel et poivre, servir chaud');

INSERT INTO etapes (recette_id, numero, description) VALUES
(2, 1, 'Couper les tomates et oignons en petits morceaux'),
(2, 2, 'Mélanger les légumes avec un peu de vinaigre et sel'),
(2, 3, 'Servir frais comme accompagnement');

create or replace view V_tabRecettes as select quantite, ingredient_id from recette_ingredients where recette_id = 1;
        
CREATE TABLE messagesUser (
    id INT AUTO_INCREMENT PRIMARY KEY,
    nom VARCHAR(50),
    email VARCHAR(100) NOT NULL,
    messages VARCHAR(500),
    date_envoi DATETIME DEFAULT CURRENT_TIMESTAMP
);