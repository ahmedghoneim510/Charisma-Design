<?php

namespace App\Http\Controllers;

use App\Services\CoreLogic\BaseService;
use App\Traits\ApiResponseTrait;

class BaseController extends Controller
{
    use ApiResponseTrait;

    private BaseService $baseService;
    private mixed $modelResource;

    public function __construct(BaseService $baseService, mixed $modelResource)
    {
        $this->baseService = $baseService;
        $this->modelResource = $modelResource;
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return $this->modelResource::collection($this->baseService->get());
    }
}
