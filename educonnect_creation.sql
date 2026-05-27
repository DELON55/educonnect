
CREATE TABLE utilisateurs (
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    nom VARCHAR(255),
    prenom VARCHAR(255),
    mot_de_passe VARCHAR(255),
    email VARCHAR(255) NOT NULL UNIQUE,
    type_utilisateurs VARCHAR(255)
    

    );
    
CREATE TABLE apprenants (

    fk_utilisateurs  INT PRIMARY KEY NOT NULL 
    
    );
    
CREATE TABLE enseignants (


    fk_utilisateurs INT PRIMARY KEY NOT NULL

    
     );

CREATE TABLE cours (
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL ,
    titre VARCHAR(255),
    description_cours VARCHAR(255),
    duree_en_minute INT,
    matiere VARCHAR(255),
    date_creation DATE,
    statut VARCHAR(255) ,
    image_url VARCHAR(255),
    image_url2  VARCHAR(255),

    fk_revision INT

    );


 CREATE TABLE lecons (
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    nom VARCHAR(255),
    titre VARCHAR(255),
    description_lecon VARCHAR(255),
    ordre_dans_le_cours INT,
    url_pdf VARCHAR(255),
    url_pdf2 VARCHAR(255),

    fk_cours INT,
    popularite INT
    
    );




CREATE TABLE rendus (
     id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
     date_soumission DATE,
     contenue VARCHAR(255),
     

     fk_notations INT,
     fk_exercices INT,
     fk_devoirs INT,
     fk_apprenants INT
    );


CREATE TABLE devoirs(
     id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
     titre VARCHAR(255),
     description_devoirs VARCHAR(255),
     date_debut DATE,
     date_fin DATE, 
     instruction VARCHAR(255)

);


CREATE TABLE baremes (
     id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
     valeurs INT,


     fk_exercices INT,
     fk_devoirs INT

    );


CREATE TABLE notations (
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    note INT ,
    date_notation DATE,

    fk_enseignants INT 
    
    );

CREATE TABLE evenements (

    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL ,
    titre VARCHAR(255),
    description_evenements VARCHAR(255),
    date_debut DATE ,
    date_fin DATE ,
    lieux VARCHAR(255)

    
    );

 CREATE TABLE recompenses (
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL ,
    date_obtention DATE,
    statut VARCHAR(255),
    url VARCHAR(255)

    
    );

CREATE TABLE evaluations (
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL ,
    type_eval VARCHAR(255) ,
    titre VARCHAR(255),
    date_debut DATE NOT NULL,
    date_fin DATE NOT NULL,
    duree_minute INT ,
    instruction VARCHAR(255)


    );





CREATE TABLE soumissions (
     id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
     date_soumission DATE,



     fk_quiz INT,
     fk_apprenants INT




    );

    
 CREATE TABLE quiz (
     id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
     titre VARCHAR(255),
     date_creation DATE ,
     description_quiz VARCHAR(255),
     niveau_difficulte INT ,
     duree_minute INT 
     );

 CREATE TABLE questions (
    id INT PRIMARY KEY  AUTO_INCREMENT NOT NULL,
    titre VARCHAR(255),
    question_contenu VARCHAR(255),
    Auter VARCHAR(255),

    fk_quiz INT
    
     );




CREATE TABLE forums (
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL ,
    titre VARCHAR(255),
    description_forum VARCHAR(255),
    date_creation DATE NOT NULL,
    nombre_discution INT 

    );


CREATE TABLE exercices (
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL ,
    date_publication DATE,
    contenue VARCHAR(255),
    description_exercice VARCHAR(255)

);





CREATE TABLE choix (
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    choix VARCHAR(255)


    
);





CREATE TABLE revision (
    id INT PRIMARY KEY AUTO_INCREMENT NOT NULL,
    question TEXT NOT NULL,
    answer TEXT NOT NULL,
    cours_id INT NOT NULL,
    method_type VARCHAR(255) NOT NULL,
    description TEXT,
    resource_url VARCHAR(255),
    flashcard_id INT NOT NULL,

    fk_apprenants INT
);




CREATE TABLE commentaires (
  id int(11) NOT NULL,
  contenu text DEFAULT NULL,
  date_creation date DEFAULT NULL,
  fk_utilisateurs int(11) DEFAULT NULL,
  fk_cours int(11) DEFAULT NULL
);







CREATE TABLE discussions (
  id int(11) NOT NULL,
  fk_forum int(11) DEFAULT NULL,
  utilisateur_id int(11) NOT NULL,
  contenu text NOT NULL,
  created_at timestamp NOT NULL DEFAULT current_timestamp()
);





ALTER TABLE apprenants 
ADD CONSTRAINT fk_utilisteur_a
FOREIGN KEY(fk_utilisateurs)
REFERENCES utilisateurs(id);








ALTER TABLE revision
ADD CONSTRAINT fk_apprenants_cours
FOREIGN KEY(fk_apprenants)
REFERENCES apprenants(fk_utilisateurs);


ALTER TABLE cours 
ADD CONSTRAINT fk_revision_cours
FOREIGN KEY(fk_revision)
REFERENCES revision(id);



ALTER TABLE lecons 
ADD CONSTRAINT fk_lecons_lecons
FOREIGN KEY(fk_cours)
REFERENCES cours(id);





ALTER TABLE soumissions
ADD CONSTRAINT fk_quiz_soum
FOREIGN KEY(fk_quiz)
REFERENCES quiz(id);

ALTER TABLE soumissions
ADD CONSTRAINT fk_apprenants_soum
FOREIGN KEY(fk_apprenants)
REFERENCES apprenants(fk_utilisateurs);








ALTER TABLE enseignants
ADD CONSTRAINT fk_utilisteur_e
FOREIGN KEY(fk_utilisateurs)
REFERENCES utilisateurs(id);




ALTER TABLE discussions
  ADD CONSTRAINT fk_forum_discussion FOREIGN KEY (fk_forum) REFERENCES forums (id);





ALTER TABLE notations
ADD CONSTRAINT fk_enseignants_notation
FOREIGN KEY(fk_enseignants)
REFERENCES enseignants(fk_utilisateurs);




ALTER TABLE commentaires
  ADD CONSTRAINT fk_cours_commentaire FOREIGN KEY (fk_cours) REFERENCES cours (id),
  ADD CONSTRAINT fk_utilisateur_commentaire FOREIGN KEY (fk_utilisateurs) REFERENCES utilisateurs (id);



ALTER TABLE rendus
ADD CONSTRAINT fk_notation_rendu
FOREIGN KEY(fk_notations)
REFERENCES notations(id);


ALTER TABLE rendus
ADD CONSTRAINT fk_apprenants_rendu
FOREIGN KEY(fk_apprenants)
REFERENCES apprenants(fk_utilisateurs);

ALTER TABLE rendus
ADD CONSTRAINT fk_devoirs_rendu
FOREIGN KEY(fk_devoirs)
REFERENCES devoirs(id);

ALTER TABLE rendus
ADD CONSTRAINT fk_exercices_rendu
FOREIGN KEY(fk_exercices)
REFERENCES exercices(id);






ALTER TABLE questions
ADD CONSTRAINT fk_quiz_question
FOREIGN KEY(fk_quiz)
REFERENCES quiz(id);


ALTER TABLE evaluations ADD COLUMN sujet VARCHAR(255);
ALTER TABLE evaluations ADD COLUMN utilisateur_id INT;
ALTER TABLE evaluations ADD COLUMN difficulte TINYINT NOT NULL;



-- pppppppppppppppppppppppppppppppppppppppppppppppppppppppppppppppppppppppppppppppppppp




CREATE TABLE apprenants_recompenses (
    apprenants_id INT NOT NULL,
    recompenses_id INT NOT NULL,
    FOREIGN KEY (apprenants_id) REFERENCES apprenants(fk_utilisateurs) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (recompenses_id) REFERENCES recompenses(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    PRIMARY KEY (apprenants_id, recompenses_id)
);

CREATE TABLE apprenants_evaluations (
    apprenants_id INT NOT NULL,
    evaluations_id INT NOT NULL,
    FOREIGN KEY (apprenants_id) REFERENCES apprenants(fk_utilisateurs) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (evaluations_id) REFERENCES evaluations(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    PRIMARY KEY (apprenants_id, evaluations_id)
    );

CREATE TABLE apprenants_lecons (
    apprenants_id INT NOT NULL,
    lecons_id INT NOT NULL,
    FOREIGN KEY (apprenants_id) REFERENCES apprenants(fk_utilisateurs) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (lecons_id) REFERENCES lecons(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    PRIMARY KEY (apprenants_id, lecons_id)
    );










CREATE TABLE utilisateurs_forums (
    utilisateurs_id INT NOT NULL,
    forums_id INT NOT NULL,
    FOREIGN KEY (utilisateurs_id) REFERENCES utilisateurs(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (forums_id) REFERENCES forums(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    PRIMARY KEY (utilisateurs_id, forums_id)
    );

CREATE TABLE utilisateurs_evenements (
    utilisateurs_id INT NOT NULL,
    evenements_id INT NOT NULL,
    FOREIGN KEY (utilisateurs_id) REFERENCES utilisateurs(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (evenements_id) REFERENCES evenements(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    PRIMARY KEY (utilisateurs_id, evenements_id)
    );



CREATE TABLE enseignants_cours (
    enseignants_id INT NOT NULL,
    cours_id INT NOT NULL,
    FOREIGN KEY (enseignants_id) REFERENCES enseignants(fk_utilisateurs) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (cours_id) REFERENCES cours(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    PRIMARY KEY (enseignants_id, cours_id)
    );



CREATE TABLE devoirs_exercices (
    devoirs_id INT NOT NULL,
    exercices_id INT NOT NULL,
    FOREIGN KEY (devoirs_id) REFERENCES devoirs(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (exercices_id) REFERENCES exercices(id) ON DELETE RESTRICT ON UPDATE CASCADE,
    PRIMARY KEY (devoirs_id, exercices_id)
    );

CREATE TABLE enseignants_apprenants (
    enseignants_id INT NOT NULL,
    apprenants_id INT NOT NULL,
    FOREIGN KEY (enseignants_id) REFERENCES enseignants(fk_utilisateurs) ON DELETE RESTRICT ON UPDATE CASCADE,
    FOREIGN KEY (apprenants_id) REFERENCES apprenants(fk_utilisateurs) ON DELETE RESTRICT ON UPDATE CASCADE,
    PRIMARY KEY (enseignants_id, apprenants_id)
    
    )

