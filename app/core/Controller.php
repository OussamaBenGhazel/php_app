<?php

class Controller
{
    protected function view($view, $data = [], $template = null)
    {
        $viewFile = __DIR__ . '/../views/' . $view . '.php';

        if (!file_exists($viewFile)) {
            throw new RuntimeException("View $view introuvable");
        }

        extract($data);
        ob_start();
        require $viewFile;
        $content = ob_get_clean();

        if ($template) {
            $templateFile = __DIR__ . '/../../templates/' . $template . '.php';
            if (!file_exists($templateFile)) {
                throw new RuntimeException("Template $template introuvable");
            }
            require $templateFile;
            return;
        }

        echo $content;
    }

    protected function redirect($url)
    {
        header("Location: $url");
        exit;
    }

    protected function currentUser()
    {
        return $_SESSION['user'] ?? null;
    }

    protected function requireRole(array $roles = [])
    {
        $user = $this->currentUser();

        if (!$user) {
            $this->redirect(BASE_URL . '?controller=auth&action=login');
        }

        if ($roles && !in_array($user['role'], $roles, true)) {
            http_response_code(403);
            die('Accès refusé');
        }

        return $user;
    }

    protected function isPost(): bool
    {
        return ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST';
    }

    protected function sanitize(array $inputs): array
    {
        $sanitized = [];
        foreach ($inputs as $key => $value) {
            $sanitized[$key] = is_string($value) ? trim($value) : $value;
        }
        return $sanitized;
    }
}
