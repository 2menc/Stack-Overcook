<?php
require __DIR__ . '/utils/ResponseHelper.php'
class RecipeController {
    private $repository;

    public function __construct($repository) {
        $this->repository = $repository;
    }

    public function index() {
        ResponseHelper::json($this->repository->getAll());
    }

    public function limitedIndex(int $n) {
        ResponseHelper::json($this->repository->getAll($n));
    }

    public function show(int $id) {
        $article = $this->repository->getById($id);

        if($article === null) {
            ResponseHelper::error('Articolo non trovato', 404);
            return;
        }
        ResponseHelper::json($article);
    }
}