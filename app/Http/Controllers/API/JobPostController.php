<?php

namespace App\Http\Controllers\API;

use App\Http\Controllers\Controller;
use App\Models\JobPost;
use App\Http\Requests\StoreJobPostRequest;
use App\Http\Requests\UpdateJobPostRequest;
use App\Http\Resources\JobPostResource;
use Illuminate\Http\Request;

class JobPostController extends Controller
{
    public function index()
    {
        $jobs = JobPost::orderByDesc('created_at')->paginate(10);
        return JobPostResource::collection($jobs);
    }

    public function store(StoreJobPostRequest $request)
    {
        $job = JobPost::create($request->validated());
        return new JobPostResource($job);
    }

    public function show($id)
    {
        $jobPost = JobPost::find($id);
        if (!$jobPost) {
            return response()->json(['message' => 'Job post not found'], 404);
        }
        return new JobPostResource($jobPost);
    }

    public function update(UpdateJobPostRequest $request, $id)
    {
        $jobPost = JobPost::find($id);
        if (!$jobPost) {
            return response()->json(['message' => 'Job post not found'], 404);
        }
        $jobPost->update($request->validated());
        return new JobPostResource($jobPost);
    }

    public function destroy($id)
    {
        $jobPost = JobPost::find($id);
        if (!$jobPost) {
            return response()->json(['message' => 'Job post not found'], 404);
        }
        $jobPost->delete();
        return response()->json(['message' => 'Job post deleted']);
    }
}
