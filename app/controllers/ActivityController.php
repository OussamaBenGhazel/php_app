<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/ActivityModel.php';
require_once __DIR__ . '/../models/RegistrationModel.php';
require_once __DIR__ . '/../models/UserModel.php';

class ActivityController extends Controller
{
    private ActivityModel $activityModel;
    private RegistrationModel $registrationModel;
    private UserModel $userModel;

    public function __construct()
    {
        $this->activityModel = new ActivityModel();
        $this->registrationModel = new RegistrationModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $user = $this->requireRole(['admin', 'entraineur']);
        $activities = $this->activityModel->all();

        foreach ($activities as &$activity) {
            $activity['inscrits'] = $this->registrationModel->countForActivity($activity['id']);
        }

        $this->view('activities/index', [
            'activities' => $activities,
            'user' => $user
        ], 'back/layout');
    }

    public function create()
    {
        $user = $this->requireRole(['admin', 'entraineur']);
        $coaches = $this->coachesFor($user);

        $this->view('activities/form', [
            'activity' => null,
            'coaches' => $coaches,
            'action' => 'store'
        ], 'back/layout');
    }

    public function store()
    {
        $user = $this->requireRole(['admin', 'entraineur']);
        $data = $this->sanitize($_POST);
        $errors = $this->validate($data, $user);

        if ($errors) {
            $coaches = $this->coachesFor($user);
            $this->view('activities/form', [
                'activity' => $data,
                'coaches' => $coaches,
                'errors' => $errors,
                'action' => 'store'
            ], 'back/layout');
            return;
        }

        $this->activityModel->create($data);
        $this->redirect(BASE_URL . '?controller=activity&action=index');
    }

    public function edit()
    {
        $user = $this->requireRole(['admin', 'entraineur']);
        $id = (int)($_GET['id'] ?? 0);
        $activity = $this->activityModel->find($id);

        if (!$activity) {
            $this->redirect(BASE_URL . '?controller=activity&action=index');
            return;
        }

        if ($user['role'] === 'entraineur' && $activity['coach_id'] !== $user['id']) {
            http_response_code(403);
            die('Accès refusé');
        }

        $coaches = $this->userModel->coaches();
        $this->view('activities/form', [
            'activity' => $activity,
            'coaches' => $coaches,
            'action' => 'update'
        ], 'back/layout');
    }

    public function update()
    {
        $user = $this->requireRole(['admin', 'entraineur']);
        $id = (int)($_POST['id'] ?? 0);
        $activity = $this->activityModel->find($id);

        if (!$activity) {
            $this->redirect(BASE_URL . '?controller=activity&action=index');
            return;
        }

        if ($user['role'] === 'entraineur' && $activity['coach_id'] !== $user['id']) {
            http_response_code(403);
            die('Accès refusé');
        }

        $data = $this->sanitize($_POST);
        $errors = $this->validate($data, $user);

        if ($errors) {
            $coaches = $this->coachesFor($user);
            $data['id'] = $id;
            $this->view('activities/form', [
                'activity' => $data,
                'coaches' => $coaches,
                'errors' => $errors,
                'action' => 'update'
            ], 'back/layout');
            return;
        }

        $this->activityModel->update($id, $data);
        $this->redirect(BASE_URL . '?controller=activity&action=index');
    }

    public function delete()
    {
        $user = $this->requireRole(['admin', 'entraineur']);
        $id = (int)($_POST['id'] ?? 0);
        $activity = $this->activityModel->find($id);

        if (!$activity) {
            $this->redirect(BASE_URL . '?controller=activity&action=index');
            return;
        }

        if ($user['role'] === 'entraineur' && $activity['coach_id'] !== $user['id']) {
            http_response_code(403);
            die('Accès refusé');
        }

        $this->activityModel->delete($id);
        $this->redirect(BASE_URL . '?controller=activity&action=index');
    }

    private function validate(array &$data, array $user): array
    {
        $errors = [];

        if (empty($data['titre'])) {
            $errors[] = 'Le titre est obligatoire';
        }

        if (empty($data['jour'])) {
            $errors[] = 'Le jour est obligatoire';
        }

        if (empty($data['heure'])) {
            $errors[] = 'L\'heure est obligatoire';
        }

        $data['capacite'] = (int)($data['capacite'] ?? 0);
        if ($data['capacite'] <= 0) {
            $errors[] = 'La capacité doit être positive';
        }

        if ($user['role'] === 'entraineur') {
            $data['coach_id'] = $user['id'];
        } elseif (empty($data['coach_id'])) {
            $errors[] = 'Sélectionnez un entraîneur';
        }

        return $errors;
    }

    private function coachesFor(array $user): array
    {
        $coaches = $this->userModel->coaches();
        if ($user['role'] === 'entraineur') {
            $coaches = array_filter($coaches, fn($coach) => $coach['id'] === $user['id']);
        }
        return $coaches;
    }
}

