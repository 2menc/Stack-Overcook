<?php

require_once __DIR__ . '/../utils/DbUtils.php';

class CategoryRepository {
    private DatabaseUtils $db;

    public function __construct($db) {
        $this->db = $db;
    }

    public function getAll(): array {
        $preparedStatement =
            "SELECT categoryName
            FROM Categories
            ORDER BY categoryName";

        $params = [];
        return $this->db->fetchAll($preparedStatement, $params);
    }
}
