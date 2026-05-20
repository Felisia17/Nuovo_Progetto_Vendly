<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use App\Models\Category;
use Illuminate\Database\Seeder;


class DatabaseSeeder extends Seeder
{

    public $categories = [
        'Elettronica',
        'Abbigliamento',
        'Casa & Giardinaggio',
        'Bellezza & Salute',
        'Sport',
        'Giocattoli & Giochi',
        'Libri',
        'Automobilistica',
        'Attrezzature',
        'Elettrodomestici'

    ];


    public function run(): void
    {
        // User::factory(10)->create();
        foreach($this->categories as $category){
            Category::create([
                'name'=> $category
            ]);
        }
    }
}
