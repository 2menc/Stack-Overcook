<?php

class DatabaseUtils {
    private mysqli $db;

    public function __construct() {
        $config = require __DIR__ . '/../config/config.php';

        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);  // transforsm every sql error into php throwables

        $this->db = new mysqli($config['host'], $config['user'], $config['password'], $config['dbName']);
        $this->db->set_charset('utf8mb4');
    }

    /**
     * performs a SELECT query and returns all corresponding rows as an
     * array, an empty array otherwise
     */
    public function fetchAll(string $sql, array $params = []): array {
        $preparedStatement = $this->db->prepare($sql);
        $preparedStatement->execute($params);   // automatically binds all params

        return $preparedStatement->get_result()->fetch_all(MYSQLI_ASSOC);
    }

    /**
     * performs a SELECT qyuery and returns a single row, null otherwise
     */
    public function fetchOne(string $sql, array $params = []): ?array { // array or null
        $preparedStatement = $this->db->prepare($sql);
        $preparedStatement->execute($params);   // automatically binds all params

        return $preparedStatement->get_result()->fetch_assoc();
    }

    /**
     * performs a query that modifies already existing data (UPDATE or DELETE)
     * and returns the number of rows changed, or 0 if the row does not exist
     */
    public function execute(string $sql, array $params = []): int {
        $preparedStatement = $this->db->prepare($sql);
        $preparedStatement->execute($params);   // automatically binds all params

        return $preparedStatement->affected_rows;
    }

    /**
     * performs an INSERT and returns the id that MySQL assigned to
     * the new row
     */
    public function insert(string $sql, array $params = []): int {
        $preparedStatement = $this->db->prepare($sql);
        $preparedStatement->execute($params);   // automatically binds all params

        return $preparedStatement->insert_id;
    }

    /**
     * performs a group of queries as an one operation.
     * Saves it if no instructions fail, otherwise does a rollback
     * and restores everything
     *
     * @param $callback a callback function that contains the work to do
     * @throws $Throwable sql exception if finishes with a rollback
     */
    public function transaction(callable $callback) {    // no (): passes the function
        $this->db->begin_transaction();
        try {
            $result = $callback();  // (): calls the callback function

            $this->db->commit();
            return $result;
        } catch(Throwable $e) {
            $this->db->rollback();
            throw $e;
        }
    }
}
