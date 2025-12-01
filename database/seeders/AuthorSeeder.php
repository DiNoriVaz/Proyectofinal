<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Author;

class AuthorSeeder extends Seeder
{
    public function run(): void
    {
        // Crear 20 autores de prueba
        Author::factory(20)->create();
    }
}
