<?php

namespace App\Http\Services;

use Adithwidhiantara\Crud\Http\Models\CrudModel;
use Adithwidhiantara\Crud\Http\Services\BaseCrudService;
use App\Models\Courier;
use Illuminate\Database\Eloquent\Builder;

class CourierService extends BaseCrudService
{
    public function model(): CrudModel
    {
        return new Courier();
    }

    protected function applySorting(Builder $query, ?string $sort): void
    {
        if (! $sort) {
            $query->orderBy('name', 'asc');

            return;
        }

        parent::applySorting($query, $sort);
    }
}
