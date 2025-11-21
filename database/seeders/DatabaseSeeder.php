<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Reply;
use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
         User::factory()->create(['email' => 'p@app.com','password'=>bcrypt("12345678")]);
         User::factory(9)->create();

         //se quiere tener que cada categoria tenga 20 preguntas
         // se buscara la relacion
         Category::factory(10)
                    ->hasThreads(20)
                    ->create();

       Reply::factory(400)->create();
    }
}
