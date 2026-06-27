<?php

use Illuminate\Database\Seeder;
use App\ResponsibilityUser;
use App\User;

class ResponsibilityUserTableSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $user = User::find(1); 
        ResponsibilityUser::create(['id_responsibility' => '2', 'id_user' => $user->id]);
        ResponsibilityUser::create(['id_responsibility' => '5', 'id_user' => $user->id]);
    }
}
