<?php

namespace App\Http\Controllers\Api;


use App\Http\Controllers\Controller;
use App\Services\MoodleService;

class MoodleCourseController extends Controller
{
    protected $moodleService;

    public function __construct(MoodleService $moodleService)
    {
        $this->moodleService = $moodleService;
    }

    public function index()
    {
        $courses = $this->moodleService->getCourses();

        // Retourne la réponse JSON avec les cours récupérés
        if (isset($courses['error']) && $courses['error']) {
            return response()->json([
                'message' => 'Erreur lors de la récupération des cours depuis Moodle',
                'details' => $courses,
            ], 500);
        }
        
        return response()->json($courses, 200);
        
    }
}


