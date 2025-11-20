<?php

namespace Database\Seeders;

use App\Models\HomeworkProof;
use Illuminate\Database\Seeder;

class HomeworkProofSeeder extends Seeder
{
    public function run(): void
    {
        HomeworkProof::factory()->count(20)->create();
    }
}