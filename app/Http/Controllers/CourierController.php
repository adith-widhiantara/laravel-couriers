<?php

namespace App\Http\Controllers;

use Adithwidhiantara\Crud\Http\Controllers\BaseCrudController;
use Adithwidhiantara\Crud\Http\Services\BaseCrudService;
use App\Http\Requests\StoreCourierRequest;
use App\Http\Requests\UpdateCourierRequest;
use App\Http\Services\CourierService;

class CourierController extends BaseCrudController
{
    protected string $storeRequest = StoreCourierRequest::class;

    protected string $updateRequest = UpdateCourierRequest::class;

    public function service(): BaseCrudService
    {
        return new CourierService();
    }
}
