<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Dueno;
use App\Models\Delito;
use App\Models\Pinko;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        Dueno::factory(5)->create();
        
        $delitos = Delito::factory(10)->create();
        
        Pinko::factory(20)->create()->each(function ($pinko) use ($delitos) {
            $pinko->delitos()->attach(
                $delitos->random(rand(1, 3))->pluck('id')->toArray()
            );
        });
    }
}