<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/ActivityModel.php';
require_once __DIR__ . '/../models/RegistrationModel.php';

class AdminController extends Controller
{
    private UserModel $userModel;
    private ActivityModel $activityModel;
    private RegistrationModel $registrationModel;

    public function __construct()
    {
        $this->userModel = new UserModel();
        $this->activityModel = new ActivityModel();
        $this->registrationModel = new RegistrationModel();
    }

    public function dashboard()
    {
        $this->requireRole(['admin']);

        $counts = $this->userModel->countByRole();
        $activityCount = $this->activityModel->countAll();
        $registrationCount = $this->registrationModel->countAll();

        $this->view('admin/dashboard', [
            'counts' => $counts,
            'activityCount' => $activityCount,
            'registrationCount' => $registrationCount,
        ], 'back/layout');
    }

    public function users()
    {
        $this->requireRole(['admin']);
        $users = $this->userModel->all();
        $this->view('admin/users', ['users' => $users], 'back/layout');
    }

    public function createUser()
    {
        $this->requireRole(['admin']);
        $this->view('admin/user_form', [
            'user' => null,
            'action' => 'storeUser',
            'title' => 'Créer un utilisateur'
        ], 'back/layout');
    }

    public function storeUser()
    {
        $this->requireRole(['admin']);

        $data = $this->sanitize($_POST);
        $errors = $this->validateUser($data, true);

        if ($errors) {
            $this->view('admin/user_form', [
                'errors' => $errors,
                'user' => $data,
                'action' => 'storeUser',
                'title' => 'Créer un utilisateur'
            ], 'back/layout');
            return;
        }

        $data['password'] = password_hash($data['password'], PASSWORD_BCRYPT);
        $this->userModel->create($data);

        $this->redirect(BASE_URL . '?controller=admin&action=users');
    }

    public function editUser()
    {
        $this->requireRole(['admin']);
        $id = (int)($_GET['id'] ?? 0);
        $user = $this->userModel->find($id);

        if (!$user) {
            $this->redirect(BASE_URL . '?controller=admin&action=users');
            return;
        }

        $this->view('admin/user_form', [
            'user' => $user,
            'action' => 'updateUser',
            'title' => 'Modifier un utilisateur'
        ], 'back/layout');
    }

    public function updateUser()
    {
        $this->requireRole(['admin']);
        $id = (int)($_POST['id'] ?? 0);
        $data = $this->sanitize($_POST);
        $errors = $this->validateUser($data, false, $id);

        if ($errors) {
            $data['id'] = $id;
            $this->view('admin/user_form', [
                'errors' => $errors,
                'user' => $data,
                'action' => 'updateUser',
                'title' => 'Modifier un utilisateur'
            ], 'back/layout');
            return;
        }

        $payload = [
            'nom' => $data['nom'],
            'email' => $data['email'],
            'role' => $data['role'],
            'password' => !empty($data['password']) ? password_hash($data['password'], PASSWORD_BCRYPT) : null,
        ];

        $this->userModel->update($id, $payload);
        $this->redirect(BASE_URL . '?controller=admin&action=users');
    }

    public function deleteUser()
    {
        $this->requireRole(['admin']);
        $id = (int)($_POST['id'] ?? 0);
        if ($id) {
            $this->userModel->delete($id);
        }
        $this->redirect(BASE_URL . '?controller=admin&action=users');
    }

    private function validateUser(array $data, bool $isCreate, ?int $currentId = null): array
    {
        $errors = [];

        if (empty($data['nom'])) {
            $errors[] = 'Le nom est obligatoire';
        }

        if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email invalide';
        }

        if (empty($data['role']) || !in_array($data['role'], ['admin', 'entraineur', 'adherent'], true)) {
            $errors[] = 'Rôle invalide';
        }

        if ($isCreate && (empty($data['password']) || strlen($data['password']) < 6)) {
            $errors[] = 'Mot de passe requis (6 caractères minimum)';
        }

        if (!$isCreate && !empty($data['password']) && strlen($data['password']) < 6) {
            $errors[] = 'Mot de passe trop court';
        }

        if (empty($errors)) {
            $existing = $this->userModel->findByEmail($data['email']);
            if ($existing && ($isCreate || $existing['id'] != $currentId)) {
                $errors[] = 'Email déjà utilisé';
            }
        }

        return $errors;
    }
}

