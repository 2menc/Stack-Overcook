<?php
ini_set('display_errors', '1');
ini_set('display_startup_errors', '1');
error_reporting(E_ALL);

session_start();
require_once __DIR__ . '/../utils/ResponseHelper.php';
require_once __DIR__ . '/../repositories/RecipeRepository.php';
require_once __DIR__ . '/../controllers/RecipeController.php';
/*
require_once __DIR__ . '/../repositories/CategoryRepository.php';
require_once __DIR__ . '/../controllers/CategoryController.php';
require_once __DIR__ . '/../repositories/UserRepository.php';
require_once __DIR__ . '/../controllers/UserController.php';
require_once __DIR__ . '/../controllers/AuthController.php';
require_once __DIR__ . '/../repositories/KeywordRepository.php';
require_once __DIR__ . '/../controllers/KeywordController.php';
*/
require_once __DIR__ . '/../utils/DbUtils.php';


//import the repositories and controllers

try {
    $db = new DatabaseUtils();
    $method = $_SERVER['REQUEST_METHOD'];
    $path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

    $base = str_replace(
        '\\',
        '/',
        dirname($_SERVER['SCRIPT_NAME'])
    );

    $base = rtrim($base, '/');

    if ($base === '.') {
        $base = '';
    }

    if (
        $base !== '' &&
        strncasecmp($path, $base . '/', strlen($base) + 1) !== 0 &&
        strcasecmp($path, $base) !== 0
    ) {
        ResponseHelper::error('Percorso non valido', 404);
        exit;
    }

    $resource = trim(substr($path, strlen($base)), '/');

    if ($resource === 'index.php') {
        $resource = '';
    }

    $extra = ['login'=>'POST', 'logout'=>'POST']; //'image'=>'POST'
    if (isset($extra[$resource])) {
        if ($method !== $extra[$resource]) {
            header('Allow: ' . $extra[$resource]);
            ResponseHelper::error('Metodo non consentito', 405); exit;
        }
        $auth = new AuthController(new UserRepository($db));
        switch ($resource) {
            case 'login': $auth->login(); break;
            case 'logout': $auth->logout(); break;
            // case 'image': (new ImageController())->store(); break;
        }
        exit;
    }

    if ($resource === 'categories') {
        if ($method !== 'GET') {
            header('Allow: GET');
            ResponseHelper::error('Metodo non consentito', 405);
        } else {
            (new CategoryController(new CategoryRepository($db)))->index();
        }
        exit;
    }

    if ($resource === 'recipes' || preg_match('#^recipes/([^/]+)$#', $resource, $matches)) {
        $controller = new RecipeController(new RecipeRepository($db));

        $id = null;

        if ($resource !== 'recipes') {
            if (!ctype_digit($matches[1]) || (int)$matches[1] < 1) {
                ResponseHelper::error('ID ricetta non valido', 400);
                exit;
            }
            $id = (int)$matches[1];
        }

        if ($id === null) {
            if ($method === 'GET') {
                $controller->index(); //
            }
            elseif ($method === 'POST') {
                $controller->store();
            }
            else {
                header('Allow: GET, POST');
                ResponseHelper::error('Metodo non consentito', 405);
            }
        } else {
            if ($method === 'GET') {
                $controller->show($id);
            }
            elseif ($method === 'PUT') {
                $controller->update($id);
            }
            elseif ($method === 'DELETE') {
                $controller->destroy($id);
            }
            else {
                header('Allow: GET, PUT, DELETE');
                ResponseHelper::error('Metodo non consentito', 405);
            }
        }

        exit;
    }

    if ($resource === 'users' || preg_match('#^users/([^/]+)(?:/(favourites|made|saved))?$#', $resource, $matches)) {

        $controller = new UserController(new UserRepository($db));

        $email = null;
        $action = null;

        if ($resource !== 'users') {

            $email = urldecode($matches[1]);

            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                ResponseHelper::error('Email utente non valida', 400);
                exit;
            }

            $action = $matches[2] ?? null;
        }

        if ($email === null) {
            ResponseHelper::error('Email utente richiesta', 400);
            exit;
        }

        if ($action === null) {
            if ($method === 'GET') {
                $controller->show($email);
            } else {
                header('Allow: GET');
                ResponseHelper::error('Metodo non consentito', 405);
            }
        }
        elseif ($action === 'favourites') {
            if ($method === 'GET') {
                $controller->favourites($email);
            } else {
                header('Allow: GET');
                ResponseHelper::error('Metodo non consentito', 405);
            }
        }
        elseif ($action === 'made') {
            if ($method === 'GET') {
                $controller->made($email);
            } else {
                header('Allow: GET');
                ResponseHelper::error('Metodo non consentito', 405);
            }
        }
        elseif ($action === 'saved') {
            if ($method === 'GET') {
                $controller->saved($email);
            } else {
                header('Allow: GET');
                ResponseHelper::error('Metodo non consentito', 405);
            }
        }

        exit;
    }

    if ($resource === 'keywords' || preg_match('#^keywords/([^/]+)$#', $resource, $matches)) {

        $controller = new KeywordController(new KeywordRepository($db));

        $keyword = null;

        if ($resource !== 'keywords') {
            $keyword = urldecode($matches[1]);
        }

        if ($keyword === null) {
            if ($method === 'GET') {
                $controller->index();
            }
            else {
                header('Allow: GET');
                ResponseHelper::error('Metodo non consentito', 405);
            }
        } else {
            if ($method === 'PUT') {
                $controller->update($keyword);
            }
            elseif ($method === 'DELETE') {
                $controller->destroy($keyword);
            }
            else {
                header('Allow: PUT, DELETE');
                ResponseHelper::error('Metodo non consentito', 405);
            }
        }

        exit;
    }

    ResponseHelper::error('Endpoint non trovato', 404);
} catch (mysqli_sql_exception $e) {
    if (in_array($e->getCode(), array(1452, 1062), true)) {
        ResponseHelper::error('Riferimento non valido', 400);
    } else {
        ResponseHelper::error('Errore del database: ' . $e->getMessage(), 500);
    }
} catch (Throwable $e) {
    ResponseHelper::error('Errore interno del server: ' . $e->getMessage(), 500);
}
