<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class ApplicantController extends Controller
{
    public function index($jobPostId)
    {
        // Mocked data for applicants
        $applicants = [
            [
                'id' => 1,
                'name' => 'John Doe',
                'email' => 'john@example.com',
                'job_post_id' => $jobPostId,
            ],
            [
                'id' => 2,
                'name' => 'Jane Smith',
                'email' => 'jane@example.com',
                'job_post_id' => $jobPostId,
            ],
        ];
        return response()->json($applicants);
    }
}
