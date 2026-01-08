<?php

namespace App\Http\Controllers\Api;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\JobApplication;


class JobController extends Controller {

    public function index(Request $request){
        $jobs = $request->user()->jobApplications()->orderBy('application_date','desc')->get();
        return response()->json($jobs);
    }

    public function store(Request $request){
        $request->validate([
            'company_name' => 'required|string|max:255',
            'position_title' => 'required|string|max:255',
            'application_status' => 'required|string|max:100',
        ]);
        return JobApplication::create([
            'user_id' => $request->user()->id,
            'company_name' => $request->company_name,
            'position_title' => $request->position_title,
            'application_status' => $request->application_status,
            'application_date' => now(),
        ]);
    }

    public function update(Request $request, $id){
        $request->validate([
            'application_status' => 'required|string|max:100',
        ]);

        $job = JobApplication::findOrFail($id);

        // ensure the authenticated user owns this job
        if($request->user()->id !== $job->user_id){
            return response()->json(['message' => 'Unauthorized'], 403);
        }

        $current = $job->application_status;
        $next = $request->application_status;

        // allowed transitions: same status, or forward one logical step
        $valid = false;
        if($current === $next) {
            $valid = true;
        } elseif($current === 'applied' && $next === 'interviewing') {
            $valid = true;
        } elseif($current === 'interviewing' && in_array($next, ['offered','accepted','rejected'])) {
            $valid = true;
        } elseif($current === 'offered' && in_array($next, ['accepted','rejected'])) {
            $valid = true;
        } elseif(in_array($current, ['accepted','rejected']) && $next === 'offered') {
            $valid = true;
        }

        if(! $valid){
            return response()->json(['message' => 'Invalid status transition'], 422);
        }

        $job->application_status = $next;
        $job->save();

        return response()->json($job);
    }

}

?>