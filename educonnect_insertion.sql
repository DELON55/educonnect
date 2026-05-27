--CREATE DATABASE educonnect ;

INSERT INTO utilisateurs ( id ,
    nom ,
    prenom ,
    mot_de_passe ,
    email ,
    type_utilisateurs ) VALUES 

(1,	"franco",	 "Rats"	,    MD5("Frurbfhrnrjuf14582"),	"franco.rats@yahoo.com",	   "apprenant"),
(2,	"lamre"	,   "judith",    MD5("Frurbfhrnrjuf14582"),	"lamre.judith@yahoo.com",	   "apprenant"),
(3,	"Jhon",	    "Anderson",   MD5("Frurbfhrnrjuf14582"),	        "lamra@gmail.com",	           "apprenant"),
(4,	"Julie",	"Amber"	,    MD5("Frurbfhrnrjuf14582"),	        "julier,amber@gmail.com",	   "apprenant"),
(5,	"Martin",	"Amber"	,    MD5("Frurbfhrnrjuf14582"),	           "martin.amber@gmail.com",	   "apprenant"),
(6, "Lamar",	"Chris"	,    MD5("Frurbfhrnrjuf14582"),	   "jhon.chris@gmail.com",         "enseignant"),
(7,	"dominic",	"lapeyr",    MD5("Frurbfhrnrjuf14582"),	       "dominic.lapeyr@yahoo.com",	   "enseignant"),
(8,	"franck",	"masoudi",   MD5("Frurbfhrnrjuf14582"),	       "franck.masoudi@gmail.com",	   "enseignant"),
(9,	"lucludo",	"luci" ,     MD5("Frurbfhrnrjuf14582"),           "ludo@yahoo,com",	           "enseignant"),
(10,"samathan",	"ilunga",   MD5("Frurbfhrnrjuf14582"),	       "samantha.ilunga@gmail.com",    "enseignant")

;

INSERT INTO forums (    id  ,
    titre,
    description_forum ,
    date_creation,
    nombre_discution
    ) VALUES 

(1,	"racine carré",	"C'est quoi la rasine carré de 3000 ?",	12/02/2023,	354),
(2,	"conjugais",	"Quand es qu' on utilise le participe simple",	14/08/2023,	562),
(3,	"sql" ,	"comment faire les insertions?",	17/09/2023,	254),
(4,	"anglais", 	"When we us 'in, on, at'",	02/05/2023,	854),
(5,	"SVT",	"c'est quoi les roches sédimentaires ?", 	20/05/2023	, 865)

;

INSERT INTO evenements (    id  ,
    titre,
    description_evenements ,
    date_debut ,
    date_fin ,
    lieux ) VALUES 

(1,	"maths", 	"vous avez un devoir a rendre",	25/05/2023	,02/09/2023	,"en ligne"),
(2,	"svt",	"vous avez unne évalution",	17/09/2023	,17/09/2023	,"en ligne"),
(3,	"français",	"forum"	,15/08/2023	,17/09/2023	,"en ligne")


;


INSERT INTO apprenants (     fk_utilisateurs  ) VALUES 

(1),
(2),
(3),
(4),
(5);


INSERT INTO enseignants ( fk_utilisateurs ) VALUES 

(6	),
(7	),
(8	),
(9	),
(10	)

;




INSERT INTO cours (id, 
    titre, 
    description_cours, 
    duree_en_minute, 
    matiere, 
    date_creation, 
    statut, 
    image_url, 
    image_url2

) VALUES
(1, 'Cours de français avancé'       , 'Grammaire avancée, Conversation soutenue et analyse littéraire'                                  , 120   , 'Langues'          , 2024-06-07, 'Actif',  'https://i.pinimg.com/564x/59/89/fa/5989fabe94d173f54055527cfb48916d.jpg'," "),
(2, 'Cours d_espagnol débutant'      , 'Apprentissage des bases de la langue espagnole, vocabulaire courant, et expressions idiomatiques', 90    , 'Langues'          , 2024-06-07, 'Actif',  'https://i.pinimg.com/564x/50/f5/6e/50f56e734f43047cc87e4b1e40e880f5.jpg'," "),
(3, 'Introduction à la programmation', 'Un cours pour débutants en programmation'                                                        , 120   , 'Informatique'     , 2024-06-07, 'actif',  'https://i.pinimg.com/564x/c7/88/8b/c7888b5308bc5c5c8e120c5b895e5982.jpg'," "),
(4, 'Histoire de l_art'              , 'Exploration des mouvements artistiques à travers les siècles'                                    , 90    , 'Histoire de l_art', 2024-06-07, 'actif',  'https://i.pinimg.com/564x/29/b8/bc/29b8bc2bc9298d05e883c68bb50a9880.jpg', " "),
(5, 'Principes de la physique'       , 'Introduction aux principes fondamentaux de la physique'                                          , 110   , 'Physique'         , 2024-06-07, 'actif',  'https://i.pinimg.com/564x/2c/b4/fb/2cb4fbed10d0217242aaae70343adca5.jpg', " "),
(6, 'Mathématiques avancées'         , 'Cours de mathématiques pour les étudiants avancés'                                               , 150   , 'Mathématiques'    , 2024-06-07, 'actif',  'https://i.pinimg.com/564x/05/76/08/0576081a31434f97ca684dce18de5b64.jpg', " "),
(7, 'Littérature anglaise'           , 'Analyse des œuvres littéraires anglaises'                                                        , 100   , 'Littérature'      , 2024-06-07, 'actif',  'https://i.pinimg.com/564x/ef/14/32/ef143272f1d578f0f0e5f561b266932e.jpg', " "),
(8, 'Cours de cuisine'               , 'Apprentissage des techniques culinaires'                                                         , 120   , 'Cuisine'          , 2024-06-13, 'Actif',  'https://example.com/image.jpg'                                          , " ")

;








-- Insertion dans la table lecons
INSERT INTO lecons (
    id,
    nom,
 titre, 
 description_lecon, 
 ordre_dans_le_cours, 
 url_pdf,
 url_pdf2,
 fk_cours, 


 popularite
 
 )VALUES
(1, 'Introduction à la grammaire','Grammaire', 'Première leçon sur la grammaire avancée', 1, 'https://excerpts.numilog.com/books/9782259273848.pdf,', ' ', 1, 5),
(2, 'Bases de la conversation', 'Convertion','Techniques de conversation avancée', 2, 'http://edumedia.free.fr/manuelC2C3CH1.pdf', ' ', 1, 4),
(3, 'Vocabulaire courant','Vocabulaire' ,'Apprentissage des mots et expressions courants', 1, 'https://eu.circonscription.ac-normandie.fr/IMG/pdf/les_560_mots_les_plus_frequents.pdf', ' ', 2, 5),
(4, 'Expressions idiomatiques', 'Expression idiomatique','Usage des expressions idiomatiques en espagnol', 2, 'https://www.edu.gov.mb.ca/m12/frpub/ped/fl2/cadre_m-8/docs/expressions_idiomatiques.pdf', ' ', 2, 0),
(5, 'Introduction à Python', 'Python','Première leçon sur la programmation en Python', 1, 'https://python.sdv.univ-paris-diderot.fr/cours-python.pdf', ' ', 3, 3),
(6, 'Boucles et conditions','Boucles & Conditions' , 'Deuxième leçon sur les boucles et conditions en programmation', 2, 'https://deptinfo.cnam.fr/Enseignement/CycleA/APA/nfa031/docs/cours-boucles.pdf', ' ', 3, 1),
(7, 'Cuisine italienne', 'Cuisine Italienne','Introduction à la cuisine italienne', 1, 'https://static.fnac-static.com/multimedia/editorial/pdf/9782317027437.pdf', ' ', 8, 0);



INSERT INTO rendus ( id ,
     date_soumission ,
     contenue 
    
 ) VALUES 

(1, '2024-05-00', 'francais_exercice.pdf'),
(2, '2024-10-00', 'algèbre.xlsw'),
(3, '2024-12-00', 'present.word'),
(4, '2024-03-00', 'lajoconde.png'),
(5, '2024-01-00', 'les atomes.pdf'),
(6, '2024-02-00', 'reseaux sociaux.pdf'),
(7, '2024-05-00', 'biodiversité.word');




INSERT INTO devoirs( id ,
     titre ,
     date_debut ,
     date_fin , 
     instruction
    
 ) VALUES 

(1,	"français",		11/05/2023,	02/05/2023,"	n' utlisé pas Chat GPT"),
(2,	"maths	",	15/02/2023	,25/02/2023,	"A résoudre sans calculatrice"),
(3,	"Anglais",		14/08/2023	,20/08/2023	,"N' utilisez pas google traduction"),
(4,	"svt",		01/07/2023	,20/07/2023, " "	),
(5,"	informatique",		12/10/2023,	20/10/2023	,"n'utlisez pas Chat GPT")


;



INSERT INTO baremes( id ,
     valeurs 
    
 ) VALUES 

(1,	"60%"),
(2,	"70%"),
(3,	"50%"),
(4,	"60%"),
(5,	"70%")


;



INSERT INTO notations(    id ,
    note ,
    date_notation 
    
 ) VALUES 

(1,	"60%",	11/05/2024),
(2,	"70%",	12/08/2024),
(3,	"40%",	14/07/2024),
(4,	"90%",	02/05/2024),
(5,	"12%",	01/09/2024)


;



INSERT INTO recompenses(    id  ,
    date_obtention,
    statut,
    url
    
 ) VALUES 

(1, '2018-05-15', 'delivré','badge.png '),
(2, '2024-12-20', 'delivré', 'badge.png '),
(3, '2024-10-30', 'delivré', 'badge.png '),
(4, '2024-12-10', 'delivré', 'badge.png '),
(5, '2024-04-10', 'delivré', 'badge.png ');






INSERT INTO evaluations ( id  ,
    type_eval,
    titre ,
    date_debut  ,
    date_fin  ,
    duree_minute  ,
    instruction 
    
 ) VALUES 

(1,	"Examen",	"Examen de Mathématiques",	05/06/2024,	05/06/2024,	120,	"Apportez une calculatrice."),
(2,	"Projet",	"Présentation de projet",	12/06/2024,	12/06/2024,	90	,"Préparez vos diapositives."),
(3,	"Atelier",	"Atelier de programmation",	19/06/2024,	19/06/2024,	180	,"Apportez votre ordinateur portable."),
(4,	"Examen",	"Examen de Physique",	25/06/2024,	25/06/2024,	120	,"Révisez les chapitres 3 et 4."),
(5,	"Quiz",	"Quiz de Chimie",	28/06/2024,	28/06/2024,	60	,"Étudiez les éléments du tableau périodique.")


;




INSERT INTO soumissions (id ,
     date_soumission 
    
 ) VALUES 

(1,	15/02/2023),
(2,	27/07/2023),
(3,	20/12/2023),
(4,	30/04/2023),
(5,	01/05/2023)


;


INSERT INTO quiz(id ,
     titre ,
     date_creation ,
     description_quiz ,
     niveau_difficulte ,
     duree_minute 
    
 ) VALUES 

(1,	"histoire",	12/03/2023,	"maitriser les dates clé" ,"débutant",	10),
(2,	"Maths"	,13/05/2023	,"calcule mentale",	"intermédiare",	30),
(3,	"Français",	14/10/2023,	"conjugaisons",	"débutant"	,10),
(4,	"chimie",	20/10/2023,	"molécule",	"débutant"	,20),
(5,	"SVT",	30/01/2023	,"biodversité",	"diffiçile",	10)


;


INSERT INTO questions(id ,
    titre ,
    question_contenu
    
 ) VALUES 

(1,	"date"	, "A quel anné est la seconde guerre mondiale ?"),
(2,	" ",	"Qui était Napoléon Bonaparte et quelles ont été ses principales réalisations ?"),
(3,	" ",	"En quel annéela chute de l'Empire romain d'Occident a eu lieu")


;



INSERT INTO  exercices(id  ,
    date_publication ,
    contenue ,
    description_exercice 
    
 ) VALUES 

(1,	11/05/2023,	"upload/exercice/francais_exercice.pdf"	,"Vous redigerai une une dissertation" ),
(2,	15/02/2023,	"upload/exercice/algèbre,.pdf"	,"Faire ces exercices d'algèbre"),
(3,	14/08/2023,	"upload/exercice/anglais_participe_simple.word"	,"Vous ferez ces exercice a choix multiple"),
(4,	01/07/2023,	"upload/exercice/biodiversité.word"	,"Donner la définitoin " ),
(5,	12/10/2023,"upload/exercice/database_sql.pdf"	,"Faire le script d'dinsertion")


;



INSERT INTO  choix(id,
    choix
    
 ) VALUES 

(1,	"1949,1975,1958"),
(2,	 "476 après J.-C, 486 après J.-C., 456 après J.-C.")


;




INSERT INTO revision (id, 
question, 
answer, 
cours_id, 
method_type, 
description, 
resource_url, 
flashcard_id
) VALUES

(1, ''                                    , ''                                                                                        , 1, 'Flashcards' , 'Méthode de révision utilisant des cartes avec une question d’un côté et la réponse de l’autre.', 'https://example.com/resource4', 4),
(2, ''                                    , ''                                                                                        , 2, 'Flashcards' , 'Méthode de révision utilisant des cartes avec une question d’un côté et la réponse de l’autre.', 'https://example.com/resource8', 8),
(3, 'qui a découvert l_Amérique'          , 'Christophe Colomb'                                                                       , 0, ''           , NULL                                                                                            , NULL                           ,15),
(4, 'qui est Joe Biden'                   , 'le 46e président des Etats-Unis'                                                         , 0, ''           , NULL                                                                                            , NULL                           , 16),
(5, 'papa?'                               , '5'                                                                                       , 0, ''           , NULL                                                                                            , NULL                           , 17),
(6, 'C_est quoi la capital de la France ?', 'paris'                                                                                   , 0, ''           , NULL                                                                                            , NULL                           , 18),
(7, 'bonjour ?'                           , 'bonjour'                                                                                 , 0, ''           , NULL                                                                                            , NULL                           , 19),
(8, 'qui est joakim ?'                    , 'mon créateur'                                                                            , 0, ''           , NULL                                                                                            , NULL                           , 20),
(10, 'qui est Michael Jackson ?'           , 'le roi de la pop'                                                                        , 0, ''           , NULL                                                                                            , NULL                           , 23),
(11, 'qui est Michel ange ?'               , 'un sculpteur, peintre, architecte, poète et urbaniste florentin de la Haute Renaissance.', 0, ''           , NULL                                                                                            , NULL                           , 25),
(12, 'qui est Michel ange ?'               , 'un sculpteur, peintre, architecte, poète et urbaniste florentin de la Haute Renaissance.', 0, ''           , NULL                                                                                            , NULL                           , 36 ),
(13, 'qui est Michel ange ?'               , 'un sculpteur, peintre, architecte, poète et urbaniste florentin de la Haute Renaissance.', 0, ''           , NULL                                                                                            , NULL                           , 37),
(14, 'ggg'                                 , 'jjj'                                                                                     , 0, ''           , NULL                                                                                            , NULL                           , 38),
(15, 'qui est Michel ange ?'               , 'un sculpteur, peintre, architecte, poète et urbaniste florentin de la Haute Renaissance.', 0, ''           , NULL                                                                                            , NULL                           , 39),
(16, 'qui est Michel ange ?'               , 'un sculpteur, peintre, architecte, poète et urbaniste florentin de la Haute Renaissance.', 0, ''           , NULL                                                                                            , NULL                           , 40),
(17, 'nnn'                                 , 'jjj'                                                                                     , 0, ''           , NULL                                                                                            , NULL                           , 41),
(18, 'hhhh'                                , 'paris'                                                                                   , 0, ''           , NULL                                                                                            , NULL                           , 42),
(19, 'qui est delon ?'                     , 'un étudiant'                                                                             , 0, ''           , NULL                                                                                            , NULL                           , 43);




INSERT INTO discussions (id, fk_forum, utilisateur_id, contenu, created_at) VALUES
(1, 1, 2, 'je voudrais qu\'on parle du cours de math', '2024-06-12 11:06:34'),
(2, 1, 3, 'Oui personnellement je trouve que c\'était null', '2024-06-12 11:06:34'),
(3, 1, 2, 'merci je croyais être le seul mdrr', '2024-06-12 11:06:34'),
(4, 1, 0, 'non il n\'explique il ne fait que parler et parler', '2024-06-12 11:08:57'),
(5, 1, 3, 'Il n\'explique rien il ne fait que crier dans nos oreilles', '2024-06-12 11:09:49'),
(6, 1, 2, 'exactement', '2024-06-12 11:21:09'),
(7, 1, 2, 'bon c\'est mieux on laisse', '2024-06-13 10:05:57'),
(8, 1, 2, 'c\'est mieux', '2024-06-13 10:06:18'),
(9, 1, 3, 't\'as raison', '2024-06-13 10:06:47'),
(10, 1, 3, 'les gars sa vous dit d\'aller manger dehors ?', '2024-06-14 08:46:52'),
(11, 1, 1, 'Oe sa me dit !', '2024-06-14 08:47:21'),
(12, 1, 1, 'cool', '2024-06-14 09:45:30');


INSERT INTO commentaires (id, contenu, date_creation, fk_utilisateurs, fk_cours) VALUES
(1, 'Très utile, merci !', '2024-06-05', 1, 1),
(2, 'Explications claires et précises.', '2024-06-05', 2, 1),
(3, 'Bonne leçon, mais j\'aurais aimé plus d\'exemples.', '2024-06-05', 3, 2),
(4, 'Supper! c est exellent', '2024-07-05', 4, 3);


UPDATE notations SET fk_enseignants = 
			CASE 
            WHEN id = 1 THEN 6
            WHEN id = 2 THEN 7
            WHEN id = 3 THEN 8
            WHEN id = 4 THEN 9
            WHEN id = 5 THEN 10
            END;


UPDATE rendus SET fk_notations = 
			CASE 
            WHEN id = 1 THEN 1 
            WHEN id = 2 THEN 2
            WHEN id = 3 THEN 3
            WHEN id = 4 THEN 4
            WHEN id = 5 THEN 5
            WHEN id = 6 THEN 5
            WHEN id = 7 THEN 5
            END;

UPDATE rendus SET fk_apprenants = 
			CASE 
            WHEN id = 1 THEN 1 
            WHEN id = 2 THEN 1
            WHEN id = 3 THEN 1
            WHEN id = 4 THEN 1
            WHEN id = 5 THEN 1
            WHEN id = 6 THEN 1
            WHEN id = 7 THEN 1
            END;

UPDATE rendus SET fk_devoirs = 
			CASE 
            WHEN id = 1 THEN 1 
            WHEN id = 2 THEN 2
            WHEN id = 3 THEN 3
            WHEN id = 4 THEN 4
            WHEN id = 5 THEN 5
            WHEN id = 6 THEN 5
            WHEN id = 7 THEN 5
            END;

UPDATE rendus SET fk_exercices = 
			CASE 
            WHEN id = 1 THEN 1 
            WHEN id = 2 THEN 2
            WHEN id = 3 THEN 3
            WHEN id = 4 THEN 4
            WHEN id = 5 THEN 5
            WHEN id = 6 THEN 5
            WHEN id = 7 THEN 5
            END;









UPDATE baremes SET fk_exercices = 
			CASE 
            WHEN id = 1 THEN 1 
            WHEN id = 2 THEN 2
            WHEN id = 3 THEN 3
            WHEN id = 4 THEN 4
            WHEN id = 5 THEN 5
            END;

UPDATE baremes SET fk_devoirs = 
			CASE 
            WHEN id = 1 THEN 1 
            WHEN id = 2 THEN 2
            WHEN id = 3 THEN 3
            WHEN id = 4 THEN 4
            WHEN id = 5 THEN 5
            END;




UPDATE revision SET fk_apprenants = 
			CASE 
            WHEN id = 1 THEN 1 
            WHEN id = 2 THEN 2
            WHEN id = 3 THEN 3
            WHEN id = 4 THEN 4
            WHEN id = 5 THEN 5
            WHEN id = 6 THEN 1
            WHEN id = 7 THEN 2
            WHEN id = 8 THEN 3
            WHEN id = 9 THEN 4
            WHEN id = 10 THEN 5
            WHEN id = 11 THEN 1
            WHEN id = 12 THEN 2
            WHEN id = 13 THEN 3
            WHEN id = 14 THEN 4
            WHEN id = 15 THEN 5
            WHEN id = 16 THEN 1
            WHEN id = 17 THEN 2
            WHEN id = 18 THEN 3
            WHEN id = 19 THEN 4
            END;





UPDATE soumissions SET fk_quiz = 
			CASE 
            WHEN id = 1 THEN 1 
            WHEN id = 2 THEN 2
            WHEN id = 3 THEN 3
            WHEN id = 4 THEN 4
            WHEN id = 5 THEN 5
            END;

UPDATE soumissions SET fk_apprenants = 
			CASE 
            WHEN id = 1 THEN 1 
            WHEN id = 2 THEN 2
            WHEN id = 3 THEN 3
            WHEN id = 4 THEN 4
            WHEN id = 5 THEN 5
            END;




UPDATE cours SET fk_revision = 
			CASE 
            WHEN id = 1 THEN 1 
            WHEN id = 2 THEN 2
            WHEN id = 3 THEN 3
            WHEN id = 4 THEN 4
            WHEN id = 5 THEN 5
            WHEN id = 6 THEN 6
            WHEN id = 7 THEN 7
            WHEN id = 8 THEN 8
            END;






UPDATE questions SET fk_quiz = 
			CASE 
            WHEN id = 1 THEN 1 
            WHEN id = 2 THEN 1
            WHEN id = 3 THEN 1
            END;














UPDATE lecons SET fk_cours = 
			CASE 
            WHEN id = 1 THEN 1
            WHEN id = 2 THEN 1
            WHEN id = 3 THEN 2
            WHEN id = 4 THEN 2
            WHEN id = 5 THEN 3
            WHEN id = 6 THEN 3
            WHEN id = 7 THEN 8
            END;





INSERT INTO apprenants_recompenses (apprenants_id, recompenses_id) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5);

 INSERT INTO apprenants_lecons (apprenants_id, lecons_id) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5);

  INSERT INTO apprenants_evaluations (apprenants_id, evaluations_id) VALUES
(1, 1),
(2, 2),
(3, 3),
(4, 4),
(5, 5);









INSERT INTO utilisateurs_forums (utilisateurs_id, forums_id) VALUES
(1, 1),
(2, 1),
(3, 2),
(4, 3),
(5, 3),
(1, 2),
(1, 3),
(1, 4),
(1, 5);

 INSERT INTO utilisateurs_evenements (utilisateurs_id, evenements_id) VALUES
 (1, 1),
 (2, 2) ,
 (3, 2) ,
 (4, 3) ,
 (5, 3)
 ;










  INSERT INTO enseignants_cours (enseignants_id, cours_id) VALUES
(6, 1),
(6, 7),
(7, 2),
(7, 8),
(8, 3),
(9, 4),
(10, 5);




   INSERT INTO enseignants_apprenants (enseignants_id, apprenants_id) VALUES
 (6, 1),
 (7, 2) ,
 (8, 3) ,
 (9, 4) ,
 (10, 5)

 ;





   INSERT INTO devoirs_exercices (devoirs_id, exercices_id) VALUES
 (1, 1),
 (2, 2) ,
 (3, 3) ,
 (4, 4) ,
 (5, 5)
 ;