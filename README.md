# IP Info

Aplicação web em Laravel que registra as visitas a um catálogo de produtos de hardware e mostra as estatísticas em um dashboard.

A cada visita a uma página monitorada, o middleware `IpInfoMiddleware` consulta a API do [IPinfo](https://ipinfo.io) e salva no banco os dados do IP (país, continente e provedor/ASN), junto com navegador, plataforma e tipo de dispositivo.

O dashboard, que exige login, apresenta total de visitas, IPs únicos, países, fabricantes e categorias mais acessados, dispositivos, navegadores, provedores e a evolução dos últimos 30 dias.

## Tecnologias

- PHP 8.2+ e Laravel 12
- MySQL
- Bootstrap 5, Vite e Chart.js

## Como rodar

O código fica na pasta `ip_info_laravel`. É preciso ter PHP, Composer, Node.js e MySQL instalados.

```bash
cd ip_info_laravel
composer install
cp .env.example .env
php artisan key:generate
```

No `.env`, configure o banco (`DB_*`; o exemplo vem com SQLite) e adicione as variáveis da API:

```env
API_IP_INFO_URL=   # URL base da API do IPinfo
API_IP_INFO_TOKEN= # seu token do IPinfo
```

Sem essas duas variáveis a aplicação funciona, mas não registra visitas.

Depois, crie as tabelas com os dados de exemplo e suba o servidor:

```bash
php artisan migrate --seed
npm install
npm run build
php artisan serve
```

## Páginas

| Rota | Descrição |
| --- | --- |
| `/public-home` | Página pública (registra visita) |
| `/vendors/{id}` | Produtos de um fabricante, por categoria (registra visita) |
| `/home` | Dashboard (exige login) |
| `/login` e `/register` | Autenticação |

## Limitações atuais

- `VendorController` e `VisitController` são usados nas rotas, mas não estão no repositório. Por isso, `/vendors/{id}` e o registro da categoria acessada não funcionam.
- Em ambiente local o IP do visitante é `127.0.0.1`, que não tem país nem provedor.
- Atrás de proxy ou balanceador, é preciso configurar `trustProxies` em `bootstrap/app.php`; sem isso, o IP registrado é o do proxy.
