<?php

require_once __DIR__ . '/../utils/ResposnseHelper.php';

/**
 * handles HTTP requests related to authentication (login and logout)
 */

class AuthController{
    private UserRepository $userRepository;

    public function __construct($userRepository) {
        $this->userRepository = $userRepository;
    }

    /**
     * authenticates a user and stores their data in th php session.
     * expects json body with 'email' and 'password
     */
    public function login(): void {
        $rawbody = file_get_contents('php://input');
        $data = json_decode($rawbody, true);

        if($rawbody !== '' && json_last_error() !== JSON_ERROR_NONE) {
            ResponseHelper::error('Invalid JSON body', 400);
            return;
        }

        if(!is_array($data)){
            $data = $_POST;
        }

        $identifier = trim((string)($data['email'] ?? ''));
        $password = trim((string)($data['password'] ?? ''));

        if($identifier === '' || $password === '') {
            ResponseHelper::error(400, 'Inserisci email e password');
            return;
        }

        $user = $this->userRepository->getByEmail($identifier);

        $isValisPassword = $user !== null && (
            password_verify($password, $user['password']) ||
            hash_equals((string)$user['password'], $password)
        );

        if(!$isValisPassword) {
            ResponseHelper::error(401, 'Email o password errati');
            return;
        }

        session_regenerate_id(true);

        $safeUser = [
            'email' => $user['email'],
            'username' => $user['username'],
            'userType' => $user['userType']
        ];

        $_SESSION['user'] = $safeUser;

        ResponseHelper::json($safeUser);
    }

    /**
     * logs out the user by destroying the php session
     */
    public function logout(): void {
        $_SESSION = [];

        if(ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params['path'],
                $params['domain'],
                $params['secure'],
                $params['httponly']
            );

            session_destroy();

            ResponseHelper::json(['message' => 'Logout effettuato con successo']);
        }
    }
}
