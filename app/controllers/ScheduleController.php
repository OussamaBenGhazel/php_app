<?php
require_once __DIR__ . '/../core/Controller.php';
require_once __DIR__ . '/../models/ActivityModel.php';
require_once __DIR__ . '/../models/RegistrationModel.php';

class ScheduleController extends Controller
{
    private ActivityModel $activityModel;
    private RegistrationModel $registrationModel;

    public function __construct()
    {
        $this->activityModel = new ActivityModel();
        $this->registrationModel = new RegistrationModel();
    }

    public function index()
    {
        $dayFilter = $_GET['day'] ?? 'all';
        $query = strtolower(trim($_GET['q'] ?? ''));
        $activities = $this->activityModel->all();

        $uniqueDays = array_values(array_unique(array_map(fn($a) => $a['jour'], $activities)));
        sort($uniqueDays);

        foreach ($activities as &$activity) {
            $activity['inscrits'] = $this->registrationModel->countForActivity($activity['id']);
            $activity['remaining'] = max(0, $activity['capacite'] - $activity['inscrits']);
            $activity['fillRate'] = $activity['capacite'] > 0
                ? round(($activity['inscrits'] / $activity['capacite']) * 100)
                : 0;
        }
        unset($activity);

        $filtered = array_filter($activities, function ($activity) use ($dayFilter, $query) {
            $matchDay = ($dayFilter === 'all') || strcasecmp($activity['jour'], $dayFilter) === 0;
            $matchQuery = !$query || str_contains(strtolower($activity['titre'] . ' ' . $activity['description']), $query);
            return $matchDay && $matchQuery;
        });

        $this->view('schedule/index', [
            'activities' => $filtered,
            'days' => $uniqueDays,
            'selectedDay' => $dayFilter,
            'search' => $query,
        ], 'front/layout');
    }
}

