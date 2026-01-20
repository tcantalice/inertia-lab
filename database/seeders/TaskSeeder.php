<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Task;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tasks = [
            [
                'title' => 'Revisar documentação do projeto',
                'description' => 'Verificar e atualizar toda a documentação técnica do sistema',
                'priority' => 'normal',
                'created_at' => now()->subDays(5),
            ],
            [
                'title' => 'Implementar autenticação',
                'description' => 'Adicionar sistema de login e registro de usuários com OAuth',
                'priority' => 'high',
                'created_at' => now()->subDays(3),
            ],
            [
                'title' => 'Corrigir bug no checkout',
                'description' => 'Usuários reportaram erro ao finalizar compra com cartão de crédito',
                'priority' => 'urgent',
                'created_at' => now()->subDays(1),
            ],
            [
                'title' => 'Reunião com equipe',
                'description' => 'Discussão sobre o roadmap do próximo trimestre',
                'priority' => 'normal',
                'created_at' => now()->subDays(7),
            ],
            [
                'title' => 'Otimizar consultas SQL',
                'description' => 'Melhorar performance das queries principais do dashboard',
                'priority' => 'high',
                'created_at' => now()->subDays(2),
            ],
            [
                'title' => 'Estudar Vue 3 Composition API',
                'description' => 'Aprofundar conhecimentos em composables e reactivity',
                'priority' => 'normal',
                'created_at' => now()->subDays(4),
            ],
        ];

        foreach ($tasks as $task) {
            Task::create($task);
        }
    }
}
