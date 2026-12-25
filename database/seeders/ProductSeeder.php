<?php

namespace Database\Seeders;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
{
    DB::table('products')->insert([
        [
            'category_id' => 1,
            'name' => 'Laptop ASUS',
            'description' => 'Laptop ASUS untuk kebutuhan kerja dan belajar.',
            'stock' => 10,
            'image' => 'laptop.jpg',
        ],
        [
            'category_id' => 1,
            'name' => 'Smartphone Samsung',
            'description' => 'Smartphone Samsung dengan kamera berkualitas.',
            'stock' => 15,
            'image' => 'samsung.jpg',
        ],
        [
            'category_id' => 2,
            'name' => 'Kaos Polos',
            'description' => 'Kaos polos berbahan cotton combed.',
            'stock' => 25,
            'image' => 'kaos.jpg',
        ],
        [
            'category_id' => 2,
            'name' => 'Jaket Hoodie',
            'description' => 'Hoodie casual untuk aktivitas sehari-hari.',
            'stock' => 12,
            'image' => 'hoodie.jpg',
        ],
        [
            'category_id' => 3,
            'name' => 'Keripik Kentang',
            'description' => 'Keripik kentang renyah dan gurih.',
            'stock' => 30,
            'image' => 'keripik.jpg',
        ],
        [
            'category_id' => 3,
            'name' => 'Cokelat Premium',
            'description' => 'Cokelat premium dengan rasa yang lezat.',
            'stock' => 20,
            'image' => 'cokelat.jpg',
        ],
        [
            'category_id' => 4,
            'name' => 'Sepatu Olahraga',
            'description' => 'Sepatu nyaman untuk aktivitas olahraga.',
            'stock' => 8,
            'image' => 'sepatu.jpg',
        ],
        [
            'category_id' => 4,
            'name' => 'Bola Sepak',
            'description' => 'Bola sepak berkualitas untuk latihan.',
            'stock' => 18,
            'image' => 'bola.jpg',
        ],
        [
            'category_id' => 5,
            'name' => 'Jam Tangan',
            'description' => 'Jam tangan stylish untuk pria dan wanita.',
            'stock' => 14,
            'image' => 'jam.jpg',
        ],
        [
            'category_id' => 5,
            'name' => 'Tas Selempang',
            'description' => 'Tas selempang simpel dan praktis.',
            'stock' => 16,
            'image' => 'tas.jpg',
        ],
    ]);
}
}
