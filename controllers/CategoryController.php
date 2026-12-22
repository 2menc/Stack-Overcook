<?php
require_once __DIR__ . '/../utils/ResponseHelper.php';

/**
 * Handles HTTP requests related to categories.
 */
class CategoryController {
    private $repository;

    public function __construct($repository) {
        $this->repository = $repository;
    }

    /**
     * Returns all categories as JSON.
     */
    public function index(): void {
        ResponseHelper::json($this->repository->getAll());
    }
}
