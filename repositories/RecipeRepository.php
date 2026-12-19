<?php

require __DIR__ . '/database/DatabaseHelper.php';

class RecipeRepository {
    private DatabaseUtils $db
    
    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll(?int $limit = null): array {
        $preparedStatement = "SELECT R.recipeId, R.name, R.image, R.categoryName, U.username
            FROM Recipes R
            JOIN Users U ON R.authorEmail = U.email
            ORDER BY R.name";

        if($limit !== null) {
            $preparedStatement . 'LIMIT ?';
            $params[] = $limit;
        }

        return $this->db->fetchAll($preparedStatement, $params);
    }
}