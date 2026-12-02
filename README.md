# Plataforma de E-commerce (PHP + Supabase)

Catálogo, carrinho, checkout (pagamento simulado) e painel administrativo.

## Como rodar
1. Crie um projeto em supabase.com e execute `database.sql` no SQL Editor.
2. Em `config.php` (ou variáveis de ambiente), informe `SUPABASE_URL` e a `service_role key`
   (Project Settings > API). Essa chave fica só no servidor.
3. Requisitos: PHP 8+ com a extensão cURL.
4. Na pasta do projeto: `php -S localhost:8000`
5. Loja: http://localhost:8000 | Painel: http://localhost:8000/admin/ (senha padrão: admin123)

## Próximos passos
- Integrar gateway real (Mercado Pago, Stripe, Pagar.me) em `checkout.php`
- Trocar a senha do admin por login com Supabase Auth
