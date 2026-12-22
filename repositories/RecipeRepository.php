<?php

require_once __DIR__ . '/../utils/DbUtils.php';

class RecipeRepository {
    private DatabaseUtils $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * gets @param $limit recipes
     */
    public function getAll(?int $limit = null, ?string $cat = null, ?string $kw = null): array {
        $preparedStatement =
            "SELECT R.recipeId, R.name, R.image, R.categoryName, U.username
            FROM Recipes R
            JOIN Users U ON R.authorEmail = U.email";

        $conditions = [];
        $params = [];

        if ($cat !== null && $cat !== '') {
            $conditions[] = 'R.categoryName = ?';
            $params[] = $cat;
        }

        if ($kw !== null && $kw !== '') {
            $conditions[] = 'EXISTS (
                SELECT 1
                FROM Identifications ID
                WHERE ID.recipeId = R.recipeId
                  AND ID.keyword = ?
            )';
            $params[] = $kw;
        }

        if ($conditions) {
            $preparedStatement .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $preparedStatement .= ' ORDER BY R.name';

        if ($limit !== null) {
            $preparedStatement .= ' LIMIT ?';
            $params[] = $limit;
        }

        return $this->db->fetchAll($preparedStatement, $params);
    }

    /**
     * gets the recipe with the given @param $id
     */
    public function getById(int $id): ?array {
        $recipe = $this->db->fetchOne(
            "SELECT R.*, U.username
            FROM Recipes R
            JOIN Users U ON R.authorEmail = U.email
            WHERE R.recipeId = ?",
            [$id]);

        if($recipe === null) return null;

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
}
