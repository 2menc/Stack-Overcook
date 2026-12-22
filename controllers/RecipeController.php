<?php
require_once __DIR__ . '/../utils/ResponseHelper.php';

/**
 * Handles HTTP requests related to recipes.
 */
class RecipeController {
    private $repository;

    public function __construct($repository) {
        $this->repository = $repository;
    }

    /**
     * Returns all recipes as JSON, optionally limited by the
     * 'limit' parameter.
     */
    public function index(): void {
        $limit = isset($_GET['limit']) ? $_GET['limit'] : null;
        $cat = isset($_GET['cat']) && is_string($_GET['cat']) ? trim($_GET['cat']) : '';
        $kw  = isset($_GET['kw'])  && is_string($_GET['kw'])  ? trim($_GET['kw'])  : '';

        if ($limit !== null && (!ctype_digit($limit) || $limit < 1)) {
            ResponseHelper::error('Limite non valido', 400);
            return;
        }

        ResponseHelper::json($this->repository->getAll($limit, $cat, $kw));
    }

    /**
     * Returns as JSON the recipe corresponding to the @param $id
     * Responds with HTTP 404 if the recipe does not exist.
     */

    public function show(int $id): void {
        $article = $this->repository->getById($id);

        if($article === null) {
            ResponseHelper::error('Articolo non trovato', 404);
            return;
        }
        ResponseHelper::json($article);
    }
}
