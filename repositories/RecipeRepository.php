<?php

require_once __DIR__ . '/../utils/DbUtils.php';

class RecipeRepository {
    private DatabaseUtils $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * gets @param $limit recipes, $category recipe, $kw tag or ingredient or title
     */
    public function getAll(?int $limit = null, ?string $cat = null, ?string $kw = null): array {
        $hasCat = $cat !== null && $cat !== '';
        $hasKw  = $kw !== null && $kw !== '';
        $params = [];

        if (!$hasCat && !$hasKw) {
            $preparedStatement =
                "SELECT R.recipeId, R.name, R.image, R.categoryName, U.username
                FROM Recipes R
                JOIN Users U ON R.authorEmail = U.email
                ORDER BY R.name";
        } else {
            $preparedStatement =
                "SELECT R.recipeId, R.name, R.image, R.categoryName, U.username
                FROM Recipes R
                JOIN Users U ON R.authorEmail = U.email";

            $conditions = [];

            if ($hasCat) {
                $conditions[] = 'R.categoryName = ?';
                $params[] = $cat;
            }

            if ($hasKw) {
                $likeKw = '%' . $kw . '%';
                $conditions[] = '(
                    R.name LIKE ?
                    OR EXISTS (
                        SELECT 1
                        FROM Identifications ID
                        WHERE ID.recipeId = R.recipeId
                          AND ID.keyword LIKE ?
                    )
                    OR EXISTS (
                        SELECT 1
                        FROM Compositions C
                        WHERE C.recipeId = R.recipeId
                          AND C.name LIKE ?
                    )
                )';
                $params[] = $likeKw;
                $params[] = $likeKw;
                $params[] = $likeKw;
            }

            $preparedStatement .= ' WHERE ' . implode(' AND ', $conditions) . ' ORDER BY R.name';
        }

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
