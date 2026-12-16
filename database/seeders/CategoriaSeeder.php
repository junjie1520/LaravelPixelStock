<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Categoria::create(['nom'=>'Accio']);
        Categoria::create(['nom'=>'Shooter']);
        Categoria::create(['nom'=>'MOBA']);
        Categoria::create(['nom'=>'Tycoon']);
    }
}
