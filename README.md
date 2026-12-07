# TheMusicJudge
**Aluno:** Rodrigo Barbosa da Silveira **Nº:** 40

"IMDb de músicas" feito em Laravel como projeto escolar. Busque álbuns, avalie, acompanhe o que está ouvindo e receba recomendações.

## Requisitos

- PHP 8.3+ (com a extensão `pdo_sqlite`)
- Composer
- Git

## Como rodar

```bash
# 1. Baixar o projeto
git clone https://github.com/rodrigobarbosa17-cmd/TheMusicJudge.git
cd TheMusicJudge

# 2. Instalar dependências
composer install

# 3. Configurar o ambiente
cp .env.example .env
php artisan key:generate

# 4. Criar o banco (SQLite) e as tabelas
touch database/database.sqlite
php artisan migrate

# 5. Importar álbuns do Deezer (precisa de internet)
php artisan vitrola:importar-populares

# 6. (Opcional) Criar usuários de exemplo
php artisan db:seed

# 7. Iniciar o servidor
php artisan serve
```

Acesse http://127.0.0.1:8000

No Windows, troque `cp .env.example .env` por `copy .env.example .env` e `touch database/database.sqlite` por `type nul > database\database.sqlite`.

## Usuários de exemplo

Criados pelo `php artisan db:seed`, todos com a senha `senha1234`:

- ana@exemplo.com
- bruno@exemplo.com
- carla@exemplo.com

## Problemas comuns

| Erro | Solução |
|---|---|
| `could not find driver` | Ative `extension=pdo_sqlite` no `php.ini` |
| `No application encryption key` | `php artisan key:generate` |
| `vendor/autoload.php` não encontrado | `composer install` |
| Importação não traz álbuns | Verifique a internet e rode o comando de novo |
| Recriar o banco do zero | `php artisan migrate:fresh` |

## Tecnologias

Laravel · SQLite · Blade · API pública do [Deezer](https://developers.deezer.com/api)
