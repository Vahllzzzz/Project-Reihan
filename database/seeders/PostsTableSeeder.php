<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class postsTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('posts')->insert([
        //     [
        //         'title' => 'tips cepat pintar',
        //         'content' => 'lorem ipsum',
        //         'cover' => '1676543210.jpg'
        //     ],
        //     [
        //         'title' => 'Membangun visi misi sukses',
        //         'content' => 'lorem ipsum',
        //         'cover' => '1676543211.jpg'
        //     ],
        ]);
    }
}