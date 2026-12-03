<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        foreach ([['San Miguel Terminal','Robinsons Marasbaras'],['Robinsons Marasbaras','San Miguel Terminal']] as [$a,$b]) {
            DB::table('bus_routes')->updateOrInsert(['origin' => $a,'destination' => $b], ['name' => "$a to $b",'is_active' => true,'created_at' => now(),'updated_at' => now()]);
        }
    }
}
