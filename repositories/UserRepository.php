<?php

require_once __DIR__ . '/../utils/DbUtils.php';
class UserRepository {
    private DatabaseUtils $db;

    public function __construct($db) {
        $this->db = $db;
    }

    /**
     * gets the user with the given @param $email
     */
    public function getByEmail(string $email): ?array {
        return $this->db->fetchOne(
            "SELECT *
            FROM Users
            WHERE email = ?",
            [$email]);
    }
}
