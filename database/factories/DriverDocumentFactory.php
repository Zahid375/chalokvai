<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;
use App\Models\DriverDocument;

class DriverDocumentFactory extends Factory
{
    protected $model = DriverDocument::class;

    public function definition()
    {
        return [
            'driver_id' => 1,
            'type' => 'license',
            'file_path' => 'driver_docs/example.pdf',
            'status' => 'pending',
        ];
    }
}
