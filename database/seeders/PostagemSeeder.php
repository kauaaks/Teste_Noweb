<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Postagem;
use App\Models\User;
use App\Models\Categoria;

class PostagemSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::all();
        $categorias = Categoria::all();

        if ($users->isEmpty() || $categorias->isEmpty()) {
            $this->command->info('Execute primeiro UserSeeder e CategoriaSeeder.');
            return;
        }

        $tagsExemplo = ['Notícia', 'Tutorial', 'Dica', 'Curiosidade', 'Atualização'];


        foreach (range(1, 10) as $i) {
            $user = $users->random();
            $categoria = $categorias->random();
            $tag = $tagsExemplo[array_rand($tagsExemplo)];
            $resumo = "Resumo da postagem $i sobre {$categoria->nome}.";

            Postagem::firstOrCreate(
                ['titulo' => "Postagem de teste $i"],
                [
                    'conteudo' => "Conteúdo de exemplo para a postagem $i.",
                    'resumo' => $resumo,
                    'tag' => $tag,
                    'user_id' => $user->id,
                    'categoria_id' => $categoria->id,
                ]
            );
        }
    }
}
