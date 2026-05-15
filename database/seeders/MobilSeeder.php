<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Mobil;

class MobilSeeder extends Seeder
{
    public function run(): void
    {
        Mobil::insert([
            ['nama'=>'Toyota Avanza','tipe'=>'MPV','icon'=>'🚗','kursi'=>7,'transmisi'=>'MT','harga'=>350000,'created_at'=>now(),'updated_at'=>now()],
            ['nama'=>'Honda CR-V','tipe'=>'SUV','icon'=>'🚙','kursi'=>5,'transmisi'=>'AT','harga'=>650000,'created_at'=>now(),'updated_at'=>now()],
            ['nama'=>'Toyota Hiace','tipe'=>'Minibus','icon'=>'🚐','kursi'=>12,'transmisi'=>'MT','harga'=>900000,'created_at'=>now(),'updated_at'=>now()],
            ['nama'=>'BMW 3 Series','tipe'=>'Sedan','icon'=>'🏎️','kursi'=>5,'transmisi'=>'AT','harga'=>1200000,'created_at'=>now(),'updated_at'=>now()],
        ]);
    }
}