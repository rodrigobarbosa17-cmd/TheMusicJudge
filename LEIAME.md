# Vitrola — "IMDb de músicas" em Laravel

Estes arquivos são a **parte do projeto que você escreve**. Eles se encaixam em um Laravel novo
(a pasta `vitrola/` tem a mesma estrutura do projeto: `app/`, `routes/`, `resources/`, `database/`, `public/`).

## 1. Criar o projeto Laravel

```bash
composer global require laravel/installer     # só na primeira vez
laravel new vitrola
```

No instalador:
- **Starter kit:** escolha **None** (o login já está nestes arquivos).
- **Banco de dados:** **SQLite**.
- Pode aceitar o padrão nas outras perguntas.

(Sem o instalador: `composer create-project laravel/laravel vitrola`.)

## 2. Copiar os arquivos

Copie o conteúdo desta pasta `vitrola/` **por cima** do projeto que você criou, confirmando a substituição.
Vão ser substituídos: `routes/web.php` e `database/seeders/DatabaseSeeder.php`.

## 3. Rodar

```bash
cd vitrola
php artisan migrate
php artisan vitrola:importar-populares     # puxa ~20 álbuns do Deezer (precisa de internet)
php artisan db:seed                        # opcional: usuários e avaliações de exemplo
php artisan serve
```

Abra http://127.0.0.1:8000. Não precisa do `npm run dev`: o CSS é um arquivo simples em `public/css/vitrola.css`.

Usuários de exemplo (se rodou o seed): `ana@exemplo.com`, `bruno@exemplo.com`, `carla@exemplo.com`, senha `senha1234`.

## Mapa do código (bom para a apresentação)

| Pasta / arquivo | O que faz |
|---|---|
| `database/migrations/` | Tabelas: artistas, álbuns, faixas, gêneros, avaliações, progresso, recomendações |
| `app/Models/` | Models e relacionamentos (**polimórficos** em `Rating`, `ListeningStatus`, `Recommendation`: servem para álbuns e faixas) |
| `app/Services/DeezerClient.php` | Fala com a API do Deezer (`Http::get`) |
| `app/Services/CatalogService.php` | Salva no seu banco o álbum buscado (uma vez só) |
| `app/Services/RecommendationService.php` | **Recomendação por gênero** (explicada no topo do arquivo) |
| `app/Http/Controllers/` | Um controller por assunto (busca, álbum, avaliação, progresso, etc.) |
| `routes/web.php` | Todas as rotas; `auth` protege o que exige login |
| `resources/views/` | Telas em Blade |

## Como funciona

- **Busca:** consulta o Deezer ao vivo. Ao clicar em um resultado, o álbum e suas faixas são salvos no seu banco; dali em diante a página usa a cópia local.
- **Notas:** de 0,5 a 5 estrelas, guardadas como 1 a 10.
- **Progresso:** quero ouvir / ouvindo / ouvido / abandonei, com contagem de faixas ouvidas no álbum.
- **Recomendações:** automáticas (gêneros dos álbuns que você avaliou com 4★+) e de amigos (por e-mail do usuário).

## Problemas comuns

- **"Não consegui buscar no Deezer":** conferir a internet. A API é pública, sem chave.
- **Página sem estilo:** confirme que `public/css/vitrola.css` foi copiado.
- **`could not find driver`:** ative a extensão `pdo_sqlite` no `php.ini`.
