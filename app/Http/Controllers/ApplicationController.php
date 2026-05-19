<?php

namespace App\Http\Controllers;

use App\Http\Requests\ApplicationCreateRequest;
use App\Http\Requests\ApplicationReviewRequest;
use App\Http\Resources\ApplicationResource;
use App\Models\Application;
use App\Models\ApplicationDocument;
use App\Models\Service;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ApplicationController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin') {
            $applications = Application::with(['user', 'service', 'applicationDocuments.requirement'])->get();
        } else {
            $applications = Application::where('user_id', $user->id)
                ->with(['service', 'applicationDocuments.requirement'])
                ->get();
        }

        return ApplicationResource::collection($applications);
    }

    public function get(int $id): ApplicationResource
    {
        $user = Auth::user();
        
        $application = Application::with(['user', 'service', 'applicationDocuments.requirement'])->find($id);

        if (!$application) {
            throw new HttpResponseException(response([
                "errors" => [
                    "message" => [
                        "application not found"
                    ]
                ]
            ], 404));
        }

        if ($user->role !== 'admin' && $application->user_id !== $user->id) {
            throw new HttpResponseException(response([
                "errors" => [
                    "message" => [
                        "forbidden"
                    ]
                ]
            ], 403));
        }

        return new ApplicationResource($application);
    }

    public function create(ApplicationCreateRequest $request): JsonResponse
    {
        $user = Auth::user();

        if ($user->role !== 'user') {
            throw new HttpResponseException(response([
                "errors" => [
                    "message" => [
                        "forbidden"
                    ]
                ]
            ], 403));
        }

        $data = $request->validated();
        $serviceId = $data['service_id'];

        $service = Service::with('requirements')->find($serviceId);
        if (!$service) {
            throw new HttpResponseException(response([
                "errors" => [
                    "service_id" => [
                        "service not found"
                    ]
                ]
            ], 404));
        }

        $uploadedDocs = $data['documents']; 
        $requirements = $service->requirements;

        foreach ($requirements as $requirement) {
            if (!isset($uploadedDocs[$requirement->id]) || !$request->hasFile("documents.{$requirement->id}")) {
                throw new HttpResponseException(response([
                    "errors" => [
                        "documents" => [
                            "document for requirement '{$requirement->name}' is required."
                        ]
                    ]
                ], 400));
            }
        }

        $application = DB::transaction(function () use ($user, $serviceId, $uploadedDocs, $request) {
            $application = Application::create([
                'user_id' => $user->id,
                'service_id' => $serviceId,
                'status' => 'pending'
            ]);

            foreach ($uploadedDocs as $reqId => $file) {
                $path = $file->store('documents', 'public');

                ApplicationDocument::create([
                    'application_id' => $application->id,
                    'requirement_id' => $reqId,
                    'file_path' => $path
                ]);
            }

            return $application;
        });

        $application->load(['user', 'service', 'applicationDocuments.requirement']);

        return (new ApplicationResource($application))
            ->response()
            ->setStatusCode(201);
    }

    public function review(int $id, ApplicationReviewRequest $request): ApplicationResource
    {
        $user = Auth::user();

        if ($user->role !== 'admin') {
            throw new HttpResponseException(response([
                "errors" => [
                    "message" => [
                        "forbidden"
                    ]
                ]
            ], 403));
        }

        $application = Application::with(['user', 'service', 'applicationDocuments.requirement'])->find($id);

        if (!$application) {
            throw new HttpResponseException(response([
                "errors" => [
                    "message" => [
                        "application not found"
                    ]
                ]
            ], 404));
        }

        $data = $request->validated();

        $application->status = $data['status'];
        if ($data['status'] === 'rejected') {
            $application->rejection_reason = $data['rejection_reason'];
        } else {
            $application->rejection_reason = null; 
        }
        $application->save();

        return new ApplicationResource($application);
    }
}
