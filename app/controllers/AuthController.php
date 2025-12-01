<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/UserModel.php';
require_once __DIR__ . '/../models/PasswordResetModel.php';
require_once __DIR__ . '/../services/Mailer.php';

class AuthController extends Controller
{
    public function login()
    {
        if ($this->currentUser()) {
            $this->redirect($this->redirectUrl($this->currentUser()['role']));
        }

        $this->view('auth/login', [], 'front/layout');
    }

    public function loginPost()
    {
        $inputs = $this->sanitize($_POST);
        $email = $inputs['email'] ?? '';
        $password = $inputs['password'] ?? '';
        $errors = [];

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email invalide';
        }

        if (strlen($password) < 6) {
            $errors[] = 'Mot de passe trop court';
        }

        if ($errors) {
            $this->view('auth/login', ['error' => implode('<br>', $errors), 'email' => $email], 'front/layout');
            return;
        }

        $userModel = new UserModel();
        $user = $userModel->findByEmail($email);

        if (!$user || !password_verify($password, $user['password'])) {
            $this->view('auth/login', ['error' => 'Email ou mot de passe incorrect', 'email' => $email], 'front/layout');
            return;
        }

        $_SESSION['user'] = [
            'id' => $user['id'],
            'nom' => $user['nom'],
            'role' => $user['role']
        ];

        $this->redirect($this->redirectUrl($user['role']));
    }

    public function logout()
    {
        session_destroy();
        $this->redirect(BASE_URL . '?controller=auth&action=login');
    }

    public function forgot()
    {
        if ($this->currentUser()) {
            $this->redirect($this->redirectUrl($this->currentUser()['role']));
        }

        $this->view('auth/forgot', [], 'front/layout');
    }

    public function forgotPost()
    {
        $inputs = $this->sanitize($_POST);
        $email = $inputs['email'] ?? '';
        $feedback = 'Si un compte existe avec cet email, un lien de réinitialisation a été envoyé.';

        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $this->view('auth/forgot', ['error' => 'Veuillez saisir un email valide', 'email' => $email], 'front/layout');
            return;
        }

        $userModel = new UserModel();
        $passwordResetModel = new PasswordResetModel();
        $passwordResetModel->purgeExpired();

        $user = $userModel->findByEmail($email);
        if ($user) {
            $token = bin2hex(random_bytes(16));
            $expiresAt = new DateTimeImmutable('+1 hour');
            $passwordResetModel->create($user['id'], $token, $expiresAt);
            $resetLink = BASE_URL . '?controller=auth&action=reset&token=' . $token;

            $body = "
                <p>Bonjour {$user['nom']},</p>
                <p>Vous (ou quelqu'un d'autre) avez demandé à réinitialiser votre mot de passe.</p>
                <p><a href=\"{$resetLink}\">Cliquez ici pour définir un nouveau mot de passe</a></p>
                <p>Ce lien expirera dans une heure.</p>
            ";
            $mailSent = Mailer::send($user['email'], 'Réinitialisation de mot de passe', $body);

            $feedback = $mailSent
                ? 'Un email vient de vous être envoyé avec un lien sécurisé.'
                : 'Le courrier n’a pas pu être envoyé automatiquement. Utilisez le lien temporaire ci-dessous.';

            $feedback .= "<br><small>Lien temporaire: <a href=\"{$resetLink}\">Réinitialiser maintenant</a></small>";
            $feedback .= "<br><small>En local, vérifiez également le fichier storage/mail.log.</small>";
        }

        $this->view('auth/forgot', ['success' => $feedback, 'email' => $email], 'front/layout');
    }

    public function reset()
    {
        $token = $_GET['token'] ?? '';
        $passwordResetModel = new PasswordResetModel();
        $record = $token ? $passwordResetModel->findValid($token) : null;

        if (!$record) {
            $this->view('auth/reset', ['error' => 'Lien expiré ou invalide', 'token' => $token], 'front/layout');
            return;
        }

        $this->view('auth/reset', ['token' => $token, 'user' => $record], 'front/layout');
    }

    public function resetPost()
    {
        $inputs = $this->sanitize($_POST);
        $token = $inputs['token'] ?? '';
        $password = $inputs['password'] ?? '';
        $confirm = $inputs['password_confirmation'] ?? '';
        $passwordResetModel = new PasswordResetModel();
        $record = $passwordResetModel->findValid($token);

        if (!$record) {
            $this->view('auth/reset', ['error' => 'Lien expiré ou invalide', 'token' => $token], 'front/layout');
            return;
        }

        $errors = [];

        if (strlen($password) < 6) {
            $errors[] = 'Le mot de passe doit contenir au moins 6 caractères';
        }

        if ($password !== $confirm) {
            $errors[] = 'La confirmation ne correspond pas';
        }

        if ($errors) {
            $this->view('auth/reset', [
                'error' => implode('<br>', $errors),
                'token' => $token
            ], 'front/layout');
            return;
        }

        $userModel = new UserModel();
        $userModel->updatePassword($record['utilisateur_id'], password_hash($password, PASSWORD_BCRYPT));
        $passwordResetModel->markUsed($record['id']);

        $this->view('auth/login', [
            'success' => 'Mot de passe mis à jour. Vous pouvez vous connecter.',
            'email' => $record['email']
        ], 'front/layout');
    }

    private function redirectUrl(string $role): string
    {
        if ($role === 'admin') {
            return BASE_URL . '?controller=admin&action=dashboard';
        }

        if ($role === 'entraineur') {
            return BASE_URL . '?controller=coach&action=dashboard';
        }

        return BASE_URL . '?controller=member&action=dashboard';
    }
}
