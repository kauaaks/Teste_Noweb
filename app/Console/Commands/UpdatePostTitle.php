<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Postagem;

class UpdatePostTitle extends Command
{
    protected $signature = 'posts:update-title {title : Novo título para todas as postagens}';

    protected $description = 'Atualiza o título de todas as postagens para o valor informado';

    public function handle()
    {
        $newTitle = $this->argument('title');

        $count = Postagem::query()->update(['titulo' => $newTitle]);

        $this->info("Título atualizado para '$newTitle' em $count postagens.");
    }
}
