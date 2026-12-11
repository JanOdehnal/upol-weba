<?php

class UserController extends BaseController {
    private $userModel;

    public function __construct(PDO $pdo) {
        parent::__construct($pdo);
        $this->userModel = new UserModel($pdo);
    }

    public function allUsers() {
        $this->checkSession();
        $users = $this->userModel->getAllUsers();
        $this->renderView('pages/users', ['users' => $users, 'page' => 'users']);
    }

    public function deleteUser() {
        $acceptsJson = str_contains($_SERVER['HTTP_ACCEPT'] ?? '', 'application/json');
        if (!isset($_SESSION['user_id'])) {
            if ($acceptsJson) {
                $this->jsonResponse(['success' => false, 'message' => 'You must be logged in.'], 401);
            }
            header('Location: /login');
            exit;
        }

        $userId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);

        if (!$userId) {
            if (!$acceptsJson) {
                header('Location: /users?error=invalid_user_id');
                exit;
            }
            $this->jsonResponse(['success' => false, 'message' => 'Invalid user ID.'], 400);
        }

        try {
            $deleted = $this->userModel->deleteUser($userId);
        } catch (PDOException $exception) {
            error_log('Failed to delete user: ' . $exception->getMessage());
            if (!$acceptsJson) {
                header('Location: /users?error=delete_failed');
                exit;
            }
            $this->jsonResponse(['success' => false, 'message' => 'Failed to delete user.'], 500);
        }

        if (!$deleted) {
            if (!$acceptsJson) {
                header('Location: /users?error=delete_failed');
                exit;
            }
            $this->jsonResponse(['success' => false, 'message' => 'User not found or could not be deleted.'], 404);
        }

        if (!$acceptsJson) {
            header('Location: /users?deleted=1');
            exit;
        }

        $this->jsonResponse([
            'success' => true,
            'message' => 'User deleted successfully.'
        ]);
    }

    public function createUser() {
        if (!isset($_SESSION['user_id'])) {
            $this->jsonResponse(['success' => false, 'message' => 'You must be logged in.'], 401);
        }

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header('Location: /users');
            exit;
        }

        $name = trim($_POST['jmeno'] ?? '');
        $surname = trim($_POST['surname'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $password = $_POST['password'] ?? '';
        $role = $_POST['role'] ?? '';
        $phoneNumber = trim($_POST['phone_number'] ?? '');
        $class = trim($_POST['class'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (
            $name === ''
            || $surname === ''
            || $email === ''
        ) {
            $this->jsonResponse([
                'success' => false,
                'message' => 'Please provide valid values for all required fields.'
            ], 400);
        }

        try {
            $created = $this->userModel->createUser(
                $name,
                $surname,
                $email,
                $password,
                $role,
                $phoneNumber,
                $class,
                $description
            );
        } catch (PDOException $exception) {
            error_log('Failed to create user: ' . $exception->getMessage());
            $this->jsonResponse([
                'success' => false,
                'message' => 'Failed to create user. The email may already be in use.' . $exception->getMessage()
            ], 500);
        }

        if (!$created) {
            $this->jsonResponse(['success' => false, 'message' => 'Failed to create user.'], 500);
        }

        $this->jsonResponse([
            'success' => true,
            'user_id' => $created,
            'message' => 'User created successfully.'
        ], 201);
    }

    private function jsonResponse(array $data, int $status = 200): void
    {
        http_response_code($status);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode($data, JSON_UNESCAPED_UNICODE);
        exit;
    }

    public function modifyUser()
    {
        $this->checkSession();
        $userId = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        $name = trim($_POST['jmeno'] ?? '');
        $surname = trim($_POST['surname'] ?? '');
        $email = trim($_POST['email'] ?? '');
        $role = $_POST['role'] ?? '';
        $phoneNumber = trim($_POST['phone_number'] ?? '');
        $class = trim($_POST['class'] ?? '');
        $description = trim($_POST['description'] ?? '');

        if (
            !$userId
            || $name === ''
            || $surname === ''
            || $email === ''
            || !in_array($role, ['student', 'teacher'], true)
        ) {
            http_response_code(400);
            $this->renderView('pages/error', ['message' => 'Vyplňte správně všechna povinná pole.']);
            return;
        }

        $updated = $this->userModel->updateUser(
            $userId,
            $name,
            $surname,
            $email,
            '',
            $role,
            $phoneNumber,
            $class,
            $description
        );

        if (!$updated) {
            $this->renderView('pages/error', ['message' => 'Nepodařilo se upravit uživatele.']);
            return;
        }

        header('Location: /users');
        exit;
    }

    public function modifyPage()
    {
        $this->checkSession();
        $userId = filter_var($_GET['id'] ?? null, FILTER_VALIDATE_INT);
        $user = $userId ? $this->userModel->getUserById($userId) : false;

        if (!$user) {
            http_response_code(404);
            $this->renderView('pages/error', ['message' => 'Uživatel nebyl nalezen.']);
            return;
        }

        $this->renderView('pages/detail', ['page' => 'users', 'user' => $user]);
    }

    public function dashboard() {
        $this->checkSession();
        $users = $this->userModel->getLastLogged();
        $this->renderView('pages/dashboard', ['page' => 'dashboard', 'users' => $users]);
    }
}