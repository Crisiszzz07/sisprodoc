<?php

use Illuminate\Database\Seeder;
use App\User;

class UsersTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        //Usuario inicial
        User::create([
            'name' => 'Administrador inicial',
            'email' => 'AdminInicial@1.com',
            'password' => Hash::make('123456789'),
            'activo' => true
        ]);
    }
}
