<?php

namespace App\Models;

use Adithwidhiantara\Crud\Http\Models\CrudModel;

class Courier extends CrudModel
{
    protected $casts = [
        'level' => 'integer',
    ];

    public function getShowOnListColumns(): array
    {
        return ['name', 'phone', 'email', 'level', 'status', 'created_at'];
    }

    public function filterableColumns(): array
    {
        return ['level', 'status'];
    }

    public function searchableColumns(): array
    {
        return ['name', 'email', 'phone'];
    }

    public function sortableColumns(): array
    {
        return ['name', 'created_at'];
    }
}
