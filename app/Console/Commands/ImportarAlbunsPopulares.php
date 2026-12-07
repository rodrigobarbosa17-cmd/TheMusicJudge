<?php

namespace App\Console\Commands;

use App\Services\CatalogService;
use App\Services\DeezerClient;
use Illuminate\Console\Command;

class ImportarAlbunsPopulares extends Command
{
    protected $signature = 'vitrola:importar-populares {--limite=20 : Quantidade de álbuns}';

    protected $description = 'Importa os álbuns do ranking do Deezer para popular o catálogo do site.';

    public function handle(DeezerClient $deezer, CatalogService $catalog): int
    {
        $items = $deezer->chartAlbums((int) $this->option('limite'));

        if (empty($items)) {
            $this->error('Não consegui buscar os álbuns no Deezer. Verifique sua conexão com a internet.');

            return self::FAILURE;
        }

        $bar = $this->output->createProgressBar(count($items));
        $bar->start();

        $imported = 0;
        foreach ($items as $item) {
            if ($catalog->importAlbum((int) $item['id'])) {
                $imported++;
            }
            $bar->advance();
            usleep(300000); // respeita o limite de requisições do Deezer
        }

        $bar->finish();
        $this->newLine(2);
        $this->info("{$imported} álbuns importados.");

        return self::SUCCESS;
    }
}
