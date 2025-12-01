<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/RegistrationModel.php';
require_once __DIR__ . '/../models/ActivityModel.php';
require_once __DIR__ . '/../models/UserModel.php';

class RegistrationController extends Controller
{
    private RegistrationModel $registrationModel;
    private ActivityModel $activityModel;
    private UserModel $userModel;

    public function __construct()
    {
        $this->registrationModel = new RegistrationModel();
        $this->activityModel = new ActivityModel();
        $this->userModel = new UserModel();
    }

    public function index()
    {
        $user = $this->requireRole(['admin', 'entraineur']);
        $registrations = $this->registrationModel->all();

        if ($user['role'] === 'entraineur') {
            $registrations = array_filter($registrations, fn($r) => (int)$r['coach_id'] === (int)$user['id']);
        }

        $this->view('registrations/index', ['registrations' => $registrations], 'back/layout');
    }

    public function create()
    {
        $user = $this->requireRole(['admin', 'entraineur']);
        $members = $this->userModel->members();
        $activities = $user['role'] === 'admin'
            ? $this->activityModel->all()
            : $this->activityModel->forCoach($user['id']);

        $this->view('registrations/form', [
            'members' => $members,
            'activities' => $activities
        ], 'back/layout');
    }

    public function store()
    {
        $user = $this->requireRole(['admin', 'entraineur']);
        $data = $this->sanitize($_POST);
        $memberId = (int)($data['member_id'] ?? 0);
        $activityId = (int)($data['activity_id'] ?? 0);

        $activity = $this->activityModel->find($activityId);
        $errors = [];

        if (!$memberId || !$activity) {
            $errors[] = 'Sélection invalide';
        }

        if ($user['role'] === 'entraineur' && $activity && $activity['coach_id'] !== $user['id']) {
            $errors[] = 'Vous ne pouvez gérer que vos activités';
        }

        if ($this->registrationModel->findByUserAndActivity($memberId, $activityId)) {
            $errors[] = 'L’adhérent est déjà inscrit';
        }

        if ($activity && $this->registrationModel->countForActivity($activityId) >= $activity['capacite']) {
            $errors[] = 'Capacité maximale atteinte';
        }

        if ($errors) {
            $members = $this->userModel->members();
            $activities = $user['role'] === 'admin'
                ? $this->activityModel->all()
                : $this->activityModel->forCoach($user['id']);

            $this->view('registrations/form', [
                'members' => $members,
                'activities' => $activities,
                'errors' => $errors,
                'selected' => ['member_id' => $memberId, 'activity_id' => $activityId]
            ], 'back/layout');
            return;
        }

        $this->registrationModel->create($memberId, $activityId);
        $this->redirect(BASE_URL . '?controller=registration&action=index');
    }

    public function delete()
    {
        $user = $this->requireRole(['admin', 'entraineur']);
        $id = (int)($_POST['id'] ?? 0);
        $registration = $this->registrationModel->find($id);

        if (!$registration) {
            $this->redirect(BASE_URL . '?controller=registration&action=index');
            return;
        }

        $activity = $this->activityModel->find($registration['activite_id']);
        if ($user['role'] === 'entraineur' && $activity['coach_id'] !== $user['id']) {
            http_response_code(403);
            die('Accès refusé');
        }

        $this->registrationModel->delete($id);
        $this->redirect(BASE_URL . '?controller=registration&action=index');
    }
}

