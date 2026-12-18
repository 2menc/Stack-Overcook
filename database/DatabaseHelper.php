<?php

require_once __DIR__ . '/../utils/DbUtils.php';

class DatabaseHelper {
    private DatabaseUtils $db;

    public function __construct() {
        $this->db = new DatabaseUtils();
    }

    /** Returns the user if the credentials are valid, null otherwise. */
    public function login(string $email, string $password): ?array {
        return $this->db->fetchOne(
            "SELECT username, email, userType
            FROM Users
            WHERE email = ? AND password = ?",
            [$email, $password]);
    }

    /** All recipes, for the home page. */
    public function recipes(): array {
        return $this->db->fetchAll(
            "SELECT R.recipeId, R.name, R.image, R.categoryName, U.username
            FROM Recipes R
            JOIN Users U ON R.authorEmail = U.email
            ORDER BY R.name");
    }

    /** Full recipe (ingredients, steps, tags), null if it does not exist. */
    public function recipe(int $id): ?array {
        $recipe = $this->db->fetchOne(
            "SELECT R.*, U.username
            FROM Recipes R
            JOIN Users U ON R.authorEmail = U.email
            WHERE R.recipeId = ?",
            [$id]);

        if ($recipe === null) {
            return null;
        }

        $recipe['ingredients'] = $this->db->fetchAll(
            "SELECT name, quantity, unit
            FROM Compositions
            WHERE recipeId = ?",
            [$id]);

        $recipe['steps'] = $this->db->fetchAll(
            "SELECT number, description
            FROM Steps
            WHERE recipeId = ?
            ORDER BY number",
            [$id]);

        $recipe['tags'] = array_column($this->db->fetchAll(
            "SELECT keyword
            FROM Identifications
            WHERE recipeId = ?",
            [$id]), 'keyword');

        return $recipe;
    }

    /** Search by title or ingredient; null category = all categories. */
    public function search(string $text, ?string $category = null): array {
        return $this->db->fetchAll(
            "SELECT DISTINCT R.recipeId, R.name, R.image, R.categoryName, U.username
            FROM Recipes R
            JOIN Users U ON R.authorEmail = U.email
            LEFT JOIN Compositions C ON R.recipeId = C.recipeId
            WHERE (R.name LIKE CONCAT('%', ?, '%') OR C.name LIKE CONCAT('%', ?, '%'))
            AND (? IS NULL OR R.categoryName = ?)
            ORDER BY R.name",
            [$text, $text, $category, $category]);
    }

    /** Recipes created by a user. */
    public function myRecipes(string $email): array {
        return $this->db->fetchAll(
            "SELECT recipeId, name, image, categoryName
            FROM Recipes
            WHERE authorEmail = ?
            ORDER BY name",
            [$email]);
    }

    /** All categories, for filters and forms. */
    public function categories(): array {
        return array_column($this->db->fetchAll(
            "SELECT categoryName
            FROM Categories
            ORDER BY categoryName"), 'categoryName');
    }

    /**
     * Creates a recipe and returns its id.
     * $data: name, description, image, category,
     *        ingredients [[name, quantity|null, unit]], steps [description], tags [keyword]
     */
    public function addRecipe(string $email, array $data): int {
        $this->validate($data);

        return $this->db->transaction(function () use ($email, $data) {
            $id = $this->db->insert(
                "INSERT INTO Recipes (name, description, image, authorEmail, categoryName)
                VALUES (?, ?, ?, ?, ?)",
                [$data['name'], $data['description'], $data['image'], $email, $data['category']]);

            $this->saveParts($id, $data);
            return $id;
        });
    }

    /** Updates a recipe of the user; false if it is not theirs. Same $data as addRecipe. */
    public function updateRecipe(int $id, string $email, array $data): bool {
        $this->validate($data);

        return $this->db->transaction(function () use ($id, $email, $data) {
            if (!$this->isAuthor($id, $email)) {
                return false;
            }

            $this->db->execute(
                "UPDATE Recipes
                SET name = ?, description = ?, image = ?, categoryName = ?
                WHERE recipeId = ?",
                [$data['name'], $data['description'], $data['image'], $data['category'], $id]);

            // Replace ingredients, steps and tags
            $this->db->execute("DELETE FROM Compositions WHERE recipeId = ?", [$id]);
            $this->db->execute("DELETE FROM Steps WHERE recipeId = ?", [$id]);
            $this->db->execute("DELETE FROM Identifications WHERE recipeId = ?", [$id]);

            $this->saveParts($id, $data);
            return true;
        });
    }

    /** Deletes a recipe of the user; false if it is not theirs. */
    public function deleteRecipe(int $id, string $email): bool {
        return $this->db->execute(
            "DELETE FROM Recipes
            WHERE recipeId = ? AND authorEmail = ?",
            [$id, $email]) > 0;
    }

    /** Favourite recipes of a user. */
    public function favourites(string $email): array {
        return $this->db->fetchAll(
            "SELECT R.recipeId, R.name, R.image, R.categoryName
            FROM Favourites F
            JOIN Recipes R ON F.recipeId = R.recipeId
            WHERE F.email = ?
            ORDER BY R.name",
            [$email]);
    }

    /** True if the recipe is among the user's favourites. */
    public function isFavourite(string $email, int $id): bool {
        return $this->db->fetchOne(
            "SELECT recipeId
            FROM Favourites
            WHERE email = ? AND recipeId = ?",
            [$email, $id]) !== null;
    }

    /** Adds to favourites (no error if already there). */
    public function addFavourite(string $email, int $id): void {
        $this->db->execute(
            "INSERT IGNORE INTO Favourites (email, recipeId)
            VALUES (?, ?)",
            [$email, $id]);
    }

    /** Removes from favourites. */
    public function removeFavourite(string $email, int $id): void {
        $this->db->execute(
            "DELETE FROM Favourites
            WHERE email = ? AND recipeId = ?",
            [$email, $id]);
    }

    /** Deletes any recipe (admin only: check userType before calling). */
    public function removeRecipe(int $id): bool {
        return $this->db->execute(
            "DELETE FROM Recipes
            WHERE recipeId = ?",
            [$id]) > 0;
    }

    /** All tags with the number of recipes using them. */
    public function tags(): array {
        return $this->db->fetchAll(
            "SELECT T.keyword, COUNT(I.recipeId) AS uses
            FROM Tags T
            LEFT JOIN Identifications I ON T.keyword = I.keyword
            GROUP BY T.keyword
            ORDER BY T.keyword");
    }

    /** Renames a tag; merges it if the new name already exists. */
    public function renameTag(string $old, string $new): void {
        $this->db->transaction(function () use ($old, $new) {
            $exists = $this->db->fetchOne(
                "SELECT keyword FROM Tags WHERE keyword = ?",
                [$new]) !== null;

            if (!$exists) {
                // ON UPDATE CASCADE updates Identifications too
                $this->db->execute(
                    "UPDATE Tags SET keyword = ? WHERE keyword = ?",
                    [$new, $old]);
                return;
            }

            // Merge: move links to the existing tag, skip duplicates, drop the old one
            $this->db->execute(
                "UPDATE IGNORE Identifications SET keyword = ? WHERE keyword = ?",
                [$new, $old]);
            $this->db->execute(
                "DELETE FROM Tags WHERE keyword = ?",
                [$old]);
        });
    }

    /** Deletes a tag (and its links, via ON DELETE CASCADE). */
    public function deleteTag(string $keyword): bool {
        return $this->db->execute(
            "DELETE FROM Tags WHERE keyword = ?",
            [$keyword]) > 0;
    }

    /** True if the user created the recipe. */
    private function isAuthor(int $id, string $email): bool {
        return $this->db->fetchOne(
            "SELECT recipeId FROM Recipes WHERE recipeId = ? AND authorEmail = ?",
            [$id, $email]) !== null;
    }

    /** At least one ingredient and one step are required. */
    private function validate(array $data): void {
        if (empty($data['ingredients']) || empty($data['steps'])) {
            throw new InvalidArgumentException("A recipe needs at least one ingredient and one step");
        }
    }

    /** Inserts ingredients, steps and tags of a recipe. */
    private function saveParts(int $id, array $data): void {
        foreach ($data['ingredients'] as [$name, $quantity, $unit]) {
            $this->db->execute("INSERT IGNORE INTO Ingredients (name) VALUES (?)", [$name]);
            $this->db->execute(
                "INSERT INTO Compositions (name, recipeId, quantity, unit) VALUES (?, ?, ?, ?)",
                [$name, $id, $quantity, $unit]);
        }

        foreach ($data['steps'] as $i => $description) {
            $this->db->execute(
                "INSERT INTO Steps (number, description, recipeId) VALUES (?, ?, ?)",
                [$i + 1, $description, $id]);
        }

        foreach ($data['tags'] ?? [] as $keyword) {
            $this->db->execute("INSERT IGNORE INTO Tags (keyword) VALUES (?)", [$keyword]);
            $this->db->execute(
                "INSERT INTO Identifications (keyword, recipeId) VALUES (?, ?)",
                [$keyword, $id]);
        }
    }
}
