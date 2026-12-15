<?php

namespace Database\Factories;

use App\Enums\Plataforma;
use App\Models\Categoria;
use App\Models\Producte;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Producte>
 */
class ProducteFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $plataforma = fake()->randomElement(Plataforma::cases());
        $sku = substr($plataforma->value,0,4).'-'.sprintf('%04d', rand(1, 9999));
        return [
            'sku' => fake()->unique()->$sku,
            'nom' => fake()->words(2,true),
            'plataforma' => $plataforma,
            'preu_venda' => fake()->randomFloat(0,1000),
            'categoria_id' => Categoria::inRandomOrder()->first()->id,
        ];
    }

}
