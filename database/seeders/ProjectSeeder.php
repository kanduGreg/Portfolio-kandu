<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;

class ProjectSeeder extends Seeder
{
    public function run(): void
    {
        Project::create(['title' => "Gestionnaire d'articles"]);
        Project::create(['title' => "Plate-forme de paiement académique"]);
        Project::create(['title' => "Extension Chrome Fake News"]);
    }
}
