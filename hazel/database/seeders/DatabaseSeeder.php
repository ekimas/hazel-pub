<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        DB::table('books')->insert([
            'name' => 'Random Test Force',
            'active' => true,
        ]);

        $this->call([
            UserSeeder::class,
        ]);

        Book::first()->users()->attach(1);
        Book::save();
    }
}
