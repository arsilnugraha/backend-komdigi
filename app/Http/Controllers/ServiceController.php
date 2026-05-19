<?php

namespace App\Http\Controllers;

use App\Http\Requests\ServiceCreateRequest;
use App\Http\Resources\ServiceResource;
use App\Models\Service;
use App\Models\Requirement;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ServiceController extends Controller
{
    public function index(): AnonymousResourceCollection
    {
        $services = Service::with('requirements')->get();
        return ServiceResource::collection($services);
    }

    public function get(int $id): ServiceResource
    {
        $service = Service::with('requirements')->find($id);

        if (!$service) {
            throw new HttpResponseException(response([
                "errors" => [
                    "message" => [
                        "service not found"
                    ]
                ]
            ], 404));
        }

        return new ServiceResource($service);
    }

    public function create(ServiceCreateRequest $request): JsonResponse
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

        $data = $request->validated();

        $service = DB::transaction(function () use ($data) {
            $service = Service::create([
                'name' => $data['name'],
                'description' => $data['description'] ?? null
            ]);

            foreach ($data['requirements'] as $reqName) {
                Requirement::create([
                    'service_id' => $service->id,
                    'name' => $reqName
                ]);
            }

            return $service;
        });

        $service->load('requirements');

        return (new ServiceResource($service))
            ->response()
            ->setStatusCode(201);
    }
}
