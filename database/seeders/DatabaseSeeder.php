<?php

namespace Database\Seeders;

use App\Models\Album;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

/**
 * Cria usuários de exemplo e algumas avaliações para a apresentação.
 * Rode DEPOIS de importar álbuns:  php artisan vitrola:importar-populares
 *                                  php artisan db:seed
 */
class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $users = collect([
            ['Ana', 'ana@exemplo.com'],
            ['Bruno', 'bruno@exemplo.com'],
            ['Carla', 'carla@exemplo.com'],
        ])->map(fn ($u) => User::firstOrCreate(
            ['email' => $u[1]],
            ['name' => $u[0], 'password' => Hash::make('senha1234')]
        ));

        $albums = Album::inRandomOrder()->limit(12)->get();

        if ($albums->isEmpty()) {
            $this->command?->warn('Nenhum álbum no banco. Rode antes: php artisan vitrola:importar-populares');

            return;
        }

        $reviews = [
            'Disco que fica na cabeça por dias.',
            'Gostei bastante da produção.',
            'Tem altos e baixos, mas vale a audição.',
            'Faixa final é incrível.',
            null,
        ];

        foreach ($albums as $album) {
            foreach ($users as $user) {
                if (fake()->boolean(70)) {
                    $album->ratings()->updateOrCreate(
                        ['user_id' => $user->id],
                        ['score' => fake()->numberBetween(4, 10), 'review' => fake()->randomElement($reviews)]
                    );
                }
            }
        }

        $this->command?->info('Usuários de exemplo: ana@exemplo.com, bruno@exemplo.com, carla@exemplo.com (senha: senha1234)');
    }
}
