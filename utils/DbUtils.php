<?php

$config = require __DIR__ . '../config/config.php';

class Database {
    private mysqli $db;

    public function __construct() {
        mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
        $dataBase = new mysqli('host', 'user', 'password', 'dbName');
        $dataBase->set_charset('utf8mb4');
    }

    /**
     * performs a SELECT query and returns all corresponding rows as an
     * array, an empty array otherwise
     */
    public function fetchAll($sql, $params = []) {

    }

    /**
     * performs a SELECT qyuery and returns a single row, null otherwise
     */
    public function fetchOne($sql, $params = []) {

    }

    /**
     * performs a query that modifies already existing data (UPDATE or DELETE)
     * and returns the number of rows changed, or 0 if the row does not exist
     */
    public function execute($sql, $params) {

    }

    /**
     * performs an INSERT and
     *
     * @return the id that MySQL assigned to
     * the new row
     */
    public function insert($sql, $params) {

    }

    /**
     * performs a group of queries as an one operation.
     * Saves it if no instructions fail, otherwise does a rollback
     * and restores everything
     *
     * @param $callback a callback function that contains the work to do
     */
    public function transaction($callback) {

    }
}
