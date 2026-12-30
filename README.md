# Tattoo as Art

Projeto de portfólio de um site para estúdio de tatuagem fictício, feito com Laravel, Blade, Vite e Tailwind CSS.

## Requisitos

- PHP 8.2 ou superior
- Composer
- Node.js e npm
- SQLite ou outro banco configurado no arquivo `.env`

## Instalação

```bash
composer install
cp .env.example .env
php artisan key:generate
```

Configure o banco no `.env`. Para usar SQLite, crie o arquivo `database/database.sqlite` e defina `DB_CONNECTION=sqlite`. Em seguida, execute:

```bash
php artisan migrate
npm ci
npm run build
```

## Desenvolvimento

Em um terminal, inicie o Laravel:

```bash
php artisan serve
```

Em outro terminal, inicie o Vite:

```bash
npm run dev
```

Abra o endereço informado pelo servidor Laravel. A seção de pedido é uma demonstração local: use apenas dados fictícios. O JavaScript valida os campos e exibe um resumo na própria página, sem abrir WhatsApp, enviar informações, armazenar pedidos ou efetuar agendamentos. Não há endereço real nem mapa de um estúdio associado ao projeto.

## Testes do formulário

```bash
npm test
```

Os testes usam o executor nativo do Node.js e verificam a geração do resumo e a rejeição de campos vazios.
