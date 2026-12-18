-- *********************************************
-- * Stack Overcook - sample data
-- * Run after stack_overcook.sql
-- * Passwords are stored in plain text (test data only)
-- *********************************************

use stack_overcook;

-- Allow DELETE without WHERE (MySQL Workbench safe update mode)
set sql_safe_updates = 0;

-- Clean previous data (children first)
delete from Favourites;
delete from Identifications;
delete from Steps;
delete from Compositions;
delete from Recipes;
delete from Ingredients;
delete from Tags;
delete from Categories;
delete from Users;
alter table Recipes auto_increment = 1;
alter table Steps auto_increment = 1;

-- Users
insert into Users (username, email, password, userType) values
     ('admin', 'admin@stackovercook.it', 'admin', 'A'),
     ('giulia_r', 'giulia.rossi@studio.unibo.it', 'giulia', 'U'),
     ('marco_b', 'marco.bianchi@studio.unibo.it', 'marco', 'U'),
     ('sara_v', 'sara.verdi@studio.unibo.it', 'sara', 'U'),
     ('luca_f', 'luca.ferri@studio.unibo.it', 'luca', 'U');

-- Categories
insert into Categories (categoryName) values
     ('Primo'),
     ('Secondo'),
     ('Contorno'),
     ('Piatto unico'),
     ('Dolci'),
     ('Drink'),
     ('Snack');

-- Ingredients
insert into Ingredients (name) values
     ('Acqua'),
     ('Acqua frizzante'),
     ('Aglio'),
     ('Aperol'),
     ('Arancia'),
     ('Basilico'),
     ('Burro'),
     ('Cacao amaro'),
     ('Caffè'),
     ('Ceci in scatola'),
     ('Cous cous'),
     ('Farina 00'),
     ('Ghiaccio'),
     ('Latte'),
     ('Limone'),
     ('Mais per popcorn'),
     ('Mascarpone'),
     ('Menta'),
     ('Olio di semi'),
     ('Olio extravergine d''oliva'),
     ('Pane casereccio'),
     ('Parmigiano Reggiano'),
     ('Passata di pomodoro'),
     ('Patate'),
     ('Penne'),
     ('Pepe nero'),
     ('Peperoncino'),
     ('Peperoni'),
     ('Petto di pollo'),
     ('Piadina'),
     ('Pomodorini'),
     ('Prezzemolo'),
     ('Prosciutto crudo'),
     ('Prosecco'),
     ('Rosmarino'),
     ('Rucola'),
     ('Sale'),
     ('Savoiardi'),
     ('Spaghetti'),
     ('Squacquerone'),
     ('Tonno in scatola'),
     ('Uova'),
     ('Zucchero'),
     ('Zucchine');

-- Tags
insert into Tags (keyword) values
     ('alcolico'),
     ('analcolico'),
     ('aperitivo'),
     ('economico'),
     ('estivo'),
     ('microonde'),
     ('proteico'),
     ('romagnolo'),
     ('senza glutine'),
     ('vegano'),
     ('vegetariano'),
     ('veloce');

-- Recipes 1: Pasta aglio, olio e peperoncino
insert into Recipes (recipeId, name, description, image, authorEmail, categoryName) values
     (1, 'Pasta aglio, olio e peperoncino', 'Il primo salva-cena per eccellenza: pochi ingredienti, pronto in 15 minuti.', 'img/recipes/aglio-olio.jpg', 'giulia.rossi@studio.unibo.it', 'Primo');
insert into Compositions (name, recipeId, quantity, unit) values
     ('Spaghetti', 1, 100, 'g'),
     ('Aglio', 1, 1, 'spicchio'),
     ('Olio extravergine d''oliva', 1, 3, 'cucchiai'),
     ('Peperoncino', 1, null, 'q.b.'),
     ('Prezzemolo', 1, null, 'q.b.'),
     ('Sale', 1, null, 'q.b.');
insert into Steps (number, description, recipeId) values
     (1, 'Porta a ebollizione l''acqua, sala e cuoci gli spaghetti.', 1),
     (2, 'In una padella scalda l''olio con l''aglio a fettine e il peperoncino, senza far bruciare l''aglio.', 1),
     (3, 'Scola la pasta al dente tenendo da parte un mestolo d''acqua di cottura.', 1),
     (4, 'Salta la pasta in padella con un po'' d''acqua di cottura e completa con il prezzemolo tritato.', 1);
insert into Identifications (keyword, recipeId) values
     ('veloce', 1),
     ('economico', 1),
     ('vegano', 1);

-- Recipes 2: Pasta al tonno
insert into Recipes (recipeId, name, description, image, authorEmail, categoryName) values
     (2, 'Pasta al tonno', 'Classico da dispensa: tonno in scatola, pomodoro e una pasta corta.', 'img/recipes/pasta-tonno.jpg', 'marco.bianchi@studio.unibo.it', 'Primo');
insert into Compositions (name, recipeId, quantity, unit) values
     ('Penne', 2, 100, 'g'),
     ('Tonno in scatola', 2, 80, 'g'),
     ('Passata di pomodoro', 2, 150, 'g'),
     ('Aglio', 2, 1, 'spicchio'),
     ('Olio extravergine d''oliva', 2, 2, 'cucchiai'),
     ('Sale', 2, null, 'q.b.');
insert into Steps (number, description, recipeId) values
     (1, 'Fai soffriggere l''aglio nell''olio, poi aggiungi la passata e cuoci 10 minuti.', 2),
     (2, 'Nel frattempo cuoci le penne in acqua salata.', 2),
     (3, 'Aggiungi il tonno sgocciolato al sugo negli ultimi 2 minuti.', 2),
     (4, 'Scola la pasta e mescolala con il sugo.', 2);
insert into Identifications (keyword, recipeId) values
     ('economico', 2),
     ('veloce', 2);

-- Recipes 3: Petto di pollo al limone
insert into Recipes (recipeId, name, description, image, authorEmail, categoryName) values
     (3, 'Petto di pollo al limone', 'Secondo leggero e proteico, ideale per chi si allena.', 'img/recipes/pollo-limone.jpg', 'sara.verdi@studio.unibo.it', 'Secondo');
insert into Compositions (name, recipeId, quantity, unit) values
     ('Petto di pollo', 3, 200, 'g'),
     ('Limone', 3, 1, 'pz'),
     ('Farina 00', 3, 2, 'cucchiai'),
     ('Burro', 3, 15, 'g'),
     ('Sale', 3, null, 'q.b.'),
     ('Pepe nero', 3, null, 'q.b.');
insert into Steps (number, description, recipeId) values
     (1, 'Batti leggermente le fette di pollo e infarinale.', 3),
     (2, 'Sciogli il burro in padella e cuoci il pollo 3 minuti per lato.', 3),
     (3, 'Aggiungi il succo del limone e lascia addensare il fondo di cottura.', 3),
     (4, 'Regola di sale e pepe e servi subito.', 3);
insert into Identifications (keyword, recipeId) values
     ('proteico', 3),
     ('veloce', 3);

-- Recipes 4: Frittata di zucchine
insert into Recipes (recipeId, name, description, image, authorEmail, categoryName) values
     (4, 'Frittata di zucchine', 'Una frittata morbida che si mangia anche fredda il giorno dopo.', 'img/recipes/frittata-zucchine.jpg', 'luca.ferri@studio.unibo.it', 'Secondo');
insert into Compositions (name, recipeId, quantity, unit) values
     ('Uova', 4, 3, 'pz'),
     ('Zucchine', 4, 1, 'pz'),
     ('Parmigiano Reggiano', 4, 20, 'g'),
     ('Olio extravergine d''oliva', 4, 1, 'cucchiaio'),
     ('Sale', 4, null, 'q.b.');
insert into Steps (number, description, recipeId) values
     (1, 'Taglia le zucchine a rondelle e falle appassire in padella con l''olio.', 4),
     (2, 'Sbatti le uova con il parmigiano e un pizzico di sale.', 4),
     (3, 'Versa le uova sulle zucchine e cuoci a fuoco basso con il coperchio.', 4),
     (4, 'Gira la frittata aiutandoti con un piatto e cuoci altri 2 minuti.', 4);
insert into Identifications (keyword, recipeId) values
     ('vegetariano', 4),
     ('economico', 4);

-- Recipes 5: Patate al forno
insert into Recipes (recipeId, name, description, image, authorEmail, categoryName) values
     (5, 'Patate al forno', 'Croccanti fuori e morbide dentro, si abbinano a qualsiasi secondo.', 'img/recipes/patate-forno.jpg', 'giulia.rossi@studio.unibo.it', 'Contorno');
insert into Compositions (name, recipeId, quantity, unit) values
     ('Patate', 5, 300, 'g'),
     ('Rosmarino', 5, null, 'q.b.'),
     ('Olio extravergine d''oliva', 5, 2, 'cucchiai'),
     ('Sale', 5, null, 'q.b.');
insert into Steps (number, description, recipeId) values
     (1, 'Preriscalda il forno a 200 °C.', 5),
     (2, 'Taglia le patate a spicchi e condiscile con olio, sale e rosmarino.', 5),
     (3, 'Disponile su una teglia con carta forno senza sovrapporle.', 5),
     (4, 'Cuoci per 40 minuti, girandole a metà cottura.', 5);
insert into Identifications (keyword, recipeId) values
     ('vegano', 5),
     ('senza glutine', 5);

-- Recipes 6: Zucchine trifolate
insert into Recipes (recipeId, name, description, image, authorEmail, categoryName) values
     (6, 'Zucchine trifolate', 'Contorno semplice e veloce da fare in padella.', 'img/recipes/zucchine-trifolate.jpg', 'sara.verdi@studio.unibo.it', 'Contorno');
insert into Compositions (name, recipeId, quantity, unit) values
     ('Zucchine', 6, 2, 'pz'),
     ('Aglio', 6, 1, 'spicchio'),
     ('Olio extravergine d''oliva', 6, 2, 'cucchiai'),
     ('Prezzemolo', 6, null, 'q.b.'),
     ('Sale', 6, null, 'q.b.');
insert into Steps (number, description, recipeId) values
     (1, 'Taglia le zucchine a rondelle sottili.', 6),
     (2, 'Rosola l''aglio nell''olio, poi aggiungi le zucchine.', 6),
     (3, 'Cuoci 10 minuti a fuoco medio, mescolando spesso.', 6),
     (4, 'Sala e completa con il prezzemolo tritato.', 6);
insert into Identifications (keyword, recipeId) values
     ('vegano', 6),
     ('veloce', 6),
     ('senza glutine', 6);

-- Recipes 7: Piadina crudo, squacquerone e rucola
insert into Recipes (recipeId, name, description, image, authorEmail, categoryName) values
     (7, 'Piadina crudo, squacquerone e rucola', 'Il pranzo romagnolo per eccellenza, perfetto tra una lezione e l''altra.', 'img/recipes/piadina.jpg', 'marco.bianchi@studio.unibo.it', 'Piatto unico');
insert into Compositions (name, recipeId, quantity, unit) values
     ('Piadina', 7, 1, 'pz'),
     ('Prosciutto crudo', 7, 50, 'g'),
     ('Squacquerone', 7, 60, 'g'),
     ('Rucola', 7, 20, 'g');
insert into Steps (number, description, recipeId) values
     (1, 'Scalda la piadina in una padella antiaderente, 1 minuto per lato.', 7),
     (2, 'Spalma lo squacquerone su metà piadina.', 7),
     (3, 'Aggiungi il prosciutto crudo e la rucola.', 7),
     (4, 'Chiudi a mezzaluna e servi calda.', 7);
insert into Identifications (keyword, recipeId) values
     ('veloce', 7),
     ('romagnolo', 7);

-- Recipes 8: Cous cous con verdure
insert into Recipes (recipeId, name, description, image, authorEmail, categoryName) values
     (8, 'Cous cous con verdure', 'Piatto unico colorato, ottimo anche da portare in schiscetta.', 'img/recipes/cous-cous.jpg', 'luca.ferri@studio.unibo.it', 'Piatto unico');
insert into Compositions (name, recipeId, quantity, unit) values
     ('Cous cous', 8, 80, 'g'),
     ('Zucchine', 8, 1, 'pz'),
     ('Peperoni', 8, 1, 'pz'),
     ('Ceci in scatola', 8, 100, 'g'),
     ('Olio extravergine d''oliva', 8, 2, 'cucchiai'),
     ('Sale', 8, null, 'q.b.');
insert into Steps (number, description, recipeId) values
     (1, 'Taglia zucchine e peperoni a cubetti e saltali in padella con l''olio.', 8),
     (2, 'Aggiungi i ceci sgocciolati e cuoci altri 5 minuti.', 8),
     (3, 'Versa sul cous cous lo stesso volume di acqua bollente salata e copri per 5 minuti.', 8),
     (4, 'Sgrana il cous cous con una forchetta e mescolalo con le verdure.', 8);
insert into Identifications (keyword, recipeId) values
     ('vegano', 8),
     ('economico', 8);

-- Recipes 9: Tiramisù
insert into Recipes (recipeId, name, description, image, authorEmail, categoryName) values
     (9, 'Tiramisù', 'Il dolce italiano più famoso, senza cottura.', 'img/recipes/tiramisu.jpg', 'giulia.rossi@studio.unibo.it', 'Dolci');
insert into Compositions (name, recipeId, quantity, unit) values
     ('Savoiardi', 9, 150, 'g'),
     ('Mascarpone', 9, 250, 'g'),
     ('Uova', 9, 2, 'pz'),
     ('Zucchero', 9, 60, 'g'),
     ('Caffè', 9, 200, 'ml'),
     ('Cacao amaro', 9, null, 'q.b.');
insert into Steps (number, description, recipeId) values
     (1, 'Prepara il caffè e lascialo raffreddare.', 9),
     (2, 'Monta i tuorli con lo zucchero, poi aggiungi il mascarpone.', 9),
     (3, 'Monta gli albumi a neve e incorporali delicatamente alla crema.', 9),
     (4, 'Alterna strati di savoiardi bagnati nel caffè e crema.', 9),
     (5, 'Spolvera con il cacao e lascia in frigo almeno 4 ore.', 9);
insert into Identifications (keyword, recipeId) values
     ('vegetariano', 9);

-- Recipes 10: Mug cake al cioccolato
insert into Recipes (recipeId, name, description, image, authorEmail, categoryName) values
     (10, 'Mug cake al cioccolato', 'Torta in tazza pronta in 2 minuti al microonde.', 'img/recipes/mug-cake.jpg', 'sara.verdi@studio.unibo.it', 'Dolci');
insert into Compositions (name, recipeId, quantity, unit) values
     ('Farina 00', 10, 4, 'cucchiai'),
     ('Zucchero', 10, 3, 'cucchiai'),
     ('Cacao amaro', 10, 2, 'cucchiai'),
     ('Latte', 10, 3, 'cucchiai'),
     ('Olio di semi', 10, 2, 'cucchiai'),
     ('Uova', 10, 1, 'pz');
insert into Steps (number, description, recipeId) values
     (1, 'Mescola in una tazza farina, zucchero e cacao.', 10),
     (2, 'Aggiungi l''uovo, il latte e l''olio e mescola fino a ottenere un impasto liscio.', 10),
     (3, 'Cuoci al microonde a 800 W per 90 secondi.', 10);
insert into Identifications (keyword, recipeId) values
     ('microonde', 10),
     ('veloce', 10),
     ('vegetariano', 10);

-- Recipes 11: Spritz
insert into Recipes (recipeId, name, description, image, authorEmail, categoryName) values
     (11, 'Spritz', 'L''aperitivo più diffuso del nord Italia.', 'img/recipes/spritz.jpg', 'marco.bianchi@studio.unibo.it', 'Drink');
insert into Compositions (name, recipeId, quantity, unit) values
     ('Prosecco', 11, 90, 'ml'),
     ('Aperol', 11, 60, 'ml'),
     ('Acqua frizzante', 11, 30, 'ml'),
     ('Arancia', 11, 1, 'fetta'),
     ('Ghiaccio', 11, null, 'q.b.');
insert into Steps (number, description, recipeId) values
     (1, 'Riempi un calice di ghiaccio.', 11),
     (2, 'Versa il prosecco, poi l''Aperol e infine l''acqua frizzante.', 11),
     (3, 'Mescola delicatamente e decora con una fetta d''arancia.', 11);
insert into Identifications (keyword, recipeId) values
     ('alcolico', 11),
     ('aperitivo', 11),
     ('estivo', 11);

-- Recipes 12: Limonata fatta in casa
insert into Recipes (recipeId, name, description, image, authorEmail, categoryName) values
     (12, 'Limonata fatta in casa', 'Fresca e dissetante, senza alcol.', 'img/recipes/limonata.jpg', 'luca.ferri@studio.unibo.it', 'Drink');
insert into Compositions (name, recipeId, quantity, unit) values
     ('Limone', 12, 3, 'pz'),
     ('Zucchero', 12, 60, 'g'),
     ('Acqua', 12, 1000, 'ml'),
     ('Menta', 12, null, 'q.b.'),
     ('Ghiaccio', 12, null, 'q.b.');
insert into Steps (number, description, recipeId) values
     (1, 'Spremi i limoni e filtra il succo.', 12),
     (2, 'Sciogli lo zucchero in un bicchiere d''acqua tiepida.', 12),
     (3, 'Unisci succo, sciroppo e il resto dell''acqua fredda.', 12),
     (4, 'Servi con ghiaccio e foglie di menta.', 12);
insert into Identifications (keyword, recipeId) values
     ('analcolico', 12),
     ('estivo', 12),
     ('vegano', 12);

-- Recipes 13: Bruschette al pomodoro
insert into Recipes (recipeId, name, description, image, authorEmail, categoryName) values
     (13, 'Bruschette al pomodoro', 'Snack veloce o antipasto per una serata tra coinquilini.', 'img/recipes/bruschette.jpg', 'giulia.rossi@studio.unibo.it', 'Snack');
insert into Compositions (name, recipeId, quantity, unit) values
     ('Pane casereccio', 13, 4, 'fette'),
     ('Pomodorini', 13, 200, 'g'),
     ('Aglio', 13, 1, 'spicchio'),
     ('Basilico', 13, null, 'q.b.'),
     ('Olio extravergine d''oliva', 13, 2, 'cucchiai'),
     ('Sale', 13, null, 'q.b.');
insert into Steps (number, description, recipeId) values
     (1, 'Taglia i pomodorini a cubetti e condiscili con olio, sale e basilico.', 13),
     (2, 'Tosta le fette di pane in forno o in padella.', 13),
     (3, 'Strofina l''aglio sul pane ancora caldo.', 13),
     (4, 'Distribuisci i pomodorini sulle bruschette.', 13);
insert into Identifications (keyword, recipeId) values
     ('vegano', 13),
     ('aperitivo', 13),
     ('veloce', 13);

-- Recipes 14: Popcorn al microonde
insert into Recipes (recipeId, name, description, image, authorEmail, categoryName) values
     (14, 'Popcorn al microonde', 'Lo snack da serata film, senza pentole.', 'img/recipes/popcorn.jpg', 'marco.bianchi@studio.unibo.it', 'Snack');
insert into Compositions (name, recipeId, quantity, unit) values
     ('Mais per popcorn', 14, 50, 'g'),
     ('Olio di semi', 14, 1, 'cucchiaio'),
     ('Sale', 14, null, 'q.b.');
insert into Steps (number, description, recipeId) values
     (1, 'Mescola il mais con l''olio e il sale in una ciotola adatta al microonde.', 14),
     (2, 'Copri con un piatto lasciando uno spiraglio.', 14),
     (3, 'Cuoci a massima potenza per 3 minuti, fermandoti quando gli scoppi rallentano.', 14);
insert into Identifications (keyword, recipeId) values
     ('microonde', 14),
     ('economico', 14),
     ('senza glutine', 14);

-- Favourites
insert into Favourites (email, recipeId) values
     ('giulia.rossi@studio.unibo.it', 7),
     ('giulia.rossi@studio.unibo.it', 11),
     ('marco.bianchi@studio.unibo.it', 9),
     ('marco.bianchi@studio.unibo.it', 1),
     ('sara.verdi@studio.unibo.it', 7),
     ('sara.verdi@studio.unibo.it', 14),
     ('luca.ferri@studio.unibo.it', 9),
     ('luca.ferri@studio.unibo.it', 3);

-- Restore Workbench default
set sql_safe_updates = 1;