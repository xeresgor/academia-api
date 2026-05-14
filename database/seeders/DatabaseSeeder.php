<?php

namespace Database\Seeders;

use App\Models\Aluno;
use App\Models\Aula;
use App\Models\Instrutor;
use App\Models\Matricula;
use App\Models\Plano;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Popula o banco com dados de demonstração para a apresentação.
     */
    public function run(): void
    {
        // ---------- Planos ----------
        $planoMensal = Plano::create([
            'nome' => 'Plano Mensal',
            'preco' => 99.90,
            'duracao_dias' => 30,
        ]);

        $planoTrimestral = Plano::create([
            'nome' => 'Plano Trimestral',
            'preco' => 269.90,
            'duracao_dias' => 90,
        ]);

        Plano::create([
            'nome' => 'Plano Anual',
            'preco' => 899.90,
            'duracao_dias' => 365,
        ]);

        // ---------- Usuários + Instrutores ----------
        $userInstrutor1 = User::create([
            'name' => 'Carlos Treinador',
            'email' => 'carlos@academia.com',
            'password' => Hash::make('senha1234'),
        ]);
        $instrutor1 = Instrutor::create([
            'user_id' => $userInstrutor1->id,
            'especialidade' => 'Musculação',
        ]);

        $userInstrutor2 = User::create([
            'name' => 'Mariana Personal',
            'email' => 'mariana@academia.com',
            'password' => Hash::make('senha1234'),
        ]);
        Instrutor::create([
            'user_id' => $userInstrutor2->id,
            'especialidade' => 'Funcional e Pilates',
        ]);

        // ---------- Usuários + Alunos ----------
        $userAluno1 = User::create([
            'name' => 'João Aluno',
            'email' => 'joao@aluno.com',
            'password' => Hash::make('senha1234'),
        ]);
        $aluno1 = Aluno::create([
            'user_id' => $userAluno1->id,
            'telefone' => '(11) 91234-5678',
            'data_nascimento' => '2000-03-15',
        ]);

        $userAluno2 = User::create([
            'name' => 'Beatriz Silva',
            'email' => 'beatriz@aluno.com',
            'password' => Hash::make('senha1234'),
        ]);
        Aluno::create([
            'user_id' => $userAluno2->id,
            'telefone' => '(11) 99876-5432',
            'data_nascimento' => '1998-07-22',
        ]);

        // ---------- Matrículas ----------
        $matricula1 = Matricula::create([
            'aluno_id' => $aluno1->id,
            'plano_id' => $planoMensal->id,
            'data_inicio' => now()->toDateString(),
            'data_fim' => now()->addDays(30)->toDateString(),
            'status' => 'ativa',
        ]);

        Matricula::create([
            'aluno_id' => $aluno1->id,
            'plano_id' => $planoTrimestral->id,
            'data_inicio' => now()->subDays(120)->toDateString(),
            'data_fim' => now()->subDays(30)->toDateString(),
            'status' => 'inativa',
        ]);

        // ---------- Aulas ----------
        Aula::create([
            'matricula_id' => $matricula1->id,
            'instrutor_id' => $instrutor1->id,
            'nome' => 'Treino A - Peito e Tríceps',
            'horario' => now()->addDays(1)->setTime(8, 0),
            'vagas' => 10,
        ]);

        Aula::create([
            'matricula_id' => $matricula1->id,
            'instrutor_id' => $instrutor1->id,
            'nome' => 'Treino B - Costas e Bíceps',
            'horario' => now()->addDays(2)->setTime(8, 0),
            'vagas' => 10,
        ]);

        // ---------- Usuário admin para testes ----------
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@academia.com',
            'password' => Hash::make('senha1234'),
        ]);
    }
}
