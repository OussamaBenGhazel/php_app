<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/ActivityModel.php';
require_once __DIR__ . '/../models/RegistrationModel.php';

class CoachController extends Controller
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
        $coach = $this->requireRole(['entraineur']);
        $activities = $this->activityModel->forCoach($coach['id']);
        $registrations = $this->registrationModel->all();

        foreach ($activities as &$activity) {
            $activity['inscriptions'] = array_filter(
                $registrations,
                fn($inscription) => (int)$inscription['activite_id'] === (int)$activity['id']
            );
            $activity['inscrits'] = count($activity['inscriptions']);
        }
        unset($activity);

        $this->view('coach/dashboard', [
            'coach' => $coach,
            'activities' => $activities
        ], 'back/layout');
    }
}

