<?php

namespace Database\Seeders;
use App\Models\User;
use App\Models\Order;
use App\Models\AccessRule;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */


    // public function run(): void
    // {
        // \App\Models\User::factory(10)->create();

        // \App\Models\User::factory()->create([
        //     'name' => 'Test User',
        //     'email' => 'test@example.com',
        // ]);
    // AccessRule::create([
    // 'entity' => 'Order',
    // 'action' => 'update',
    // 'conditions' => [
    //     'status' => 'pending'
    // ]]);
    // }
  

public function run(): void
{
    $user = User::factory()->create([
        'name' => 'Test User',
        'email' => 'test@example.com',
    ]);

    Order::create([
        'user_id' => $user->id,
        'status' => 'pending',
        'description' => 'First Test Order'
    ]);

    AccessRule::create([
        'entity' => 'Order',
        'action' => 'update',
        'conditions' => [
            'status' => 'pending',
            'is_owner' => true
        ]
    ]);
    
    AccessRule::create([
        'entity' => 'Order',
        'action' => 'update',
        'conditions' => [
            'status' => 'rejected',
            'is_owner' => true
        ]
    ]);
}
}
