<?php

namespace Database\Factories;

use App\Models\Author;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookFactory extends Factory
{
    public function definition()
    {
        return [
            'titulo' => $this->faker->sentence(3),
            'anio_publicacion' => $this->faker->year(),

            // Relaciones
            'author_id' => Author::factory(),
            'category_id' => Category::factory(),
        ];
    }
}
