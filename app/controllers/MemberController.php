<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/ActivityModel.php';
require_once __DIR__ . '/../models/RegistrationModel.php';

class MemberController extends Controller
{
    private ActivityModel $activityModel;
    private RegistrationModel $registrationModel;

    public function __construct()
    {
        $this->activityModel = new ActivityModel();
        $this->registrationModel = new RegistrationModel();
    }

    public function dashboard()
    {
        $member = $this->requireRole(['adherent']);
        $registrations = $this->registrationModel->findByUser($member['id']);

        $this->view('member/dashboard', [
            'member' => $member,
            'registrations' => $registrations
        ], 'back/layout');
    }

    public function activities()
    {
        $member = $this->requireRole(['adherent']);
        $activities = $this->activityModel->all();
        $registrations = $this->registrationModel->findByUser($member['id']);
        $registeredIds = array_column($registrations, 'activite_id');

        foreach ($activities as &$activity) {
            $activity['inscrits'] = $this->registrationModel->countForActivity($activity['id']);
            $activity['isRegistered'] = in_array($activity['id'], $registeredIds, true);
        }

        $this->view('member/activities', [
            'activities' => $activities
        ], 'back/layout');
    }

    public function register()
    {
        $member = $this->requireRole(['adherent']);
        $activityId = (int)($_POST['activity_id'] ?? 0);
        $activity = $this->activityModel->find($activityId);

        if ($activity && !$this->registrationModel->findByUserAndActivity($member['id'], $activityId)) {
            if ($this->registrationModel->countForActivity($activityId) < $activity['capacite']) {
                $this->registrationModel->create($member['id'], $activityId);
            }
        }

        $this->redirect(BASE_URL . '?controller=member&action=activities');
    }

    public function cancel()
    {
        $member = $this->requireRole(['adherent']);
        $activityId = (int)($_POST['activity_id'] ?? 0);
        $this->registrationModel->deleteByUserAndActivity($member['id'], $activityId);
        $this->redirect(BASE_URL . '?controller=member&action=activities');
    }
}

