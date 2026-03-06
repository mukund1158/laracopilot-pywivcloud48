<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Todo;

class TodoSeeder extends Seeder
{
    public function run()
    {
        $todos = [
            ['title' => 'Buy groceries', 'description' => 'Milk, eggs, bread, and vegetables', 'completed' => false],
            ['title' => 'Finish project report', 'description' => 'Complete the quarterly report for management', 'completed' => false],
            ['title' => 'Call mom', 'description' => 'Check in on weekend plans', 'completed' => false],
            ['title' => 'Pay bills', 'description' => 'Electricity, water, and internet', 'completed' => true],
            ['title' => 'Exercise', 'description' => '30 minutes of cardio', 'completed' => false],
            ['title' => 'Read book', 'description' => 'Finish chapter 5', 'completed' => false],
            ['title' => 'Clean room', 'description' => 'Vacuum and organize', 'completed' => false],
            ['title' => 'Plan vacation', 'description' => 'Research destinations and flights', 'completed' => false],
            ['title' => 'Update resume', 'description' => 'Add recent projects and skills', 'completed' => false],
            ['title' => 'Learn Laravel', 'description' => 'Complete online course', 'completed' => false]
        ];
        
        foreach ($todos as $todo) {
            Todo::create($todo);
        }
    }
}