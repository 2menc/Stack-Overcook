--login
SELECT username, email, userType
FROM Users
WHERE email = ?
AND password = ?;

--recipes
SELECT R.recipeId, R.name, R.image, R.categoryName, U.username
FROM Recipes R, Users U
WHERE R.authorEmail = U.email
ORDER BY R.name;

-- recipes fdetails
    --recipe data and author
SELECT R.*, U.username
FROM Recipes R, Users U
WHERE R.authorEmail = U.email
AND R.recipeId = ?;

    --ingredients
SELECT name, quantity, unit
FROM Compositions
WHERE recipeId = ?;

    --procedure
SELECT number, description
FROM Steps
WHERE recipeId = ?
ORDER BY number;

    --keywords
SELECT keyword
FROM Identifications
WHERE recipeId = ?;


--get registered user favourites
SELECT *
FROM Favourites
WHERE email = ?
AND recipeId = ?;

-- search by keywords
SELECT DISTINCT R.recipeId, R.name, R.image, R.categoryName, U.username
FROM Recipes R
JOIN Users U ON R.authorEmail = U.email
LEFT JOIN Compositions C ON R.recipeId = C.recipeId
WHERE (R.name LIKE CONCAT('%', ?, '%')
       OR C.name LIKE CONCAT('%', ?, '%'))
AND (? IS NULL OR R.categoryName = ?)
ORDER BY R.name;

--categories
SELECT categoryName
FROM Categories
ORDER BY categoryName;

--create a new recipe
INSERT INTO Recipes (name, description, image, authorEmail, categoryName)
VALUES (?, ?, ?, ?, ?);

--ingredient insert
INSERT INTO Ingredients (name)
VALUES (?);
--unit of measure linking
INSERT INTO Compositions (name, recipeId, quantity, unit)
VALUES (?, ?, ?, ?);

--inserts ONE step
INSERT INTO Steps (number, description, recipeId)
VALUES (?, ?, ?);

--inserst ONE keyword
INSERT IGNORE INTO Tags (keyword)
VALUES (?);
--links ONE kw to the recipe
INSERT INTO Identifications (keyword, recipeId)
VALUES (?, ?);

--get user recipes
SELECT recipeId, name, image, categoryName
FROM Recipes
WHERE authorEmail = ?
ORDER BY name;

--ingredients, step and kw deletion
DELETE FROM Compositions WHERE recipeId = ?;
DELETE FROM Steps WHERE recipeId = ?;
DELETE FROM Identifications WHERE recipeId = ?;

--deleting an user recipe
DELETE FROM Recipes
WHERE recipeId = ?
AND authorEmail = ?;

--user facourites
    --saves ONE
INSERT INTO Favourites (email, recipeId)
VALUES (?, ?);
    --remove ONE
DELETE FROM Favourites
WHERE email = ?
AND recipeId = ?;
    --gets ALL
SELECT R.recipeId, R.name, R.image, R.categoryName
FROM Favourites F, Recipes R
WHERE F.recipeId = R.recipeId
AND F.email = ?;

--! ADMIN
--recipe deletion
DELETE FROM Recipes
WHERE recipeId = ?;

--gets ALL keywords
SELECT T.keyword, COUNT(I.recipeId) AS utilizzi
FROM Tags T
LEFT JOIN Identifications I ON T.keyword = I.keyword
GROUP BY T.keyword
ORDER BY T.keyword;

--keyword modify
UPDATE Tags
SET keyword = ?
WHERE keyword = ?;

UPDATE Identifications
SET keyword = ?        -- new name
WHERE keyword = ?;     -- old name
DELETE FROM Tags
WHERE keyword = ?;     -- old name

--delete a kw
DELETE FROM Tags
WHERE keyword = ?;


--* to get the last id (temporary for php, if needed)
SELECT LAST_INSERT_ID();
