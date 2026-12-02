
Sobre o Projeto

O SansCompany é uma plataforma projetada para centralizar a operação comercial de uma loja de roupas, unindo o controle administrativo interno (ERP) com uma experiência de compra online (E-commerce) para o consumidor final.
O sistema resolve o fluxo completo de ponta a ponta: desde o cadastro dinâmico do catálogo e controle de estoque pela equipe interna até o pedido autônomo do cliente na vitrine, notificando os vendedores para baixa de estoque e despacho.

Arquitetura e Níveis de Acesso (RBAC)

A aplicação foi estruturada com separação clara de responsabilidades e hierarquia de permissões:
• Administrador (Acesso Total): Controle completo sobre configurações do sistema, relatórios, gestão financeira, usuários, categorias e catálogo.
• Gerente (Acesso Total): Gestão operacional completa da loja, acompanhamento de métricas nos dashboards, administração de vendedores e controle de estoque.
• Vendedor (Operacional): Acesso restrito ao registro de vendas presenciais, consulta de estoque e processamento/despacho de pedidos vindos da loja virtual.
• Cliente (Vitrine / E-commerce): Ambiente isolado e focado na experiência de compra, exibindo apenas o catálogo de produtos, carrinho de compras e checkout.

Status do Desenvolvimento (Roadmap)

O projeto encontra-se em desenvolvimento ativo. Abaixo está o status atual das entregas:

Concluído / Em funcionamento

• Estrutura Base & Banco de Dados: Arquitetura MVC configurada em Laravel com modelagem relacional em MySQL.
• Gestão Dinâmica de Catálogo: Cadastro de itens e peças de vestuário com criação dinâmica de categorias personalizadas pelo próprio usuário.
• Interface Responsiva: Telas construídas com Blade Templates e estilizadas com Tailwind CSS.

Em Desenvolvimento (Próximas Etapas)

• Autenticação Social: Login integrado via conta Google (OAuth / Laravel Socialite) e controle de sessões por nível de acesso.
• Dashboards Dinâmicos: Painéis gerenciais com indicadores de vendas, faturamento e giro de estoque em tempo real.
• Gestão de Equipe: Módulo completo para cadastro e atribuição de permissões de vendedores e gerentes.
• Fluxo de E-commerce & Pagamentos: Vitrine pública para clientes, carrinho de compras, integração com gateway de pagamento e sistema de notificação automática para baixa de estoque e envio pelo vendedor.

Tecnologias Utilizadas

• Back-end: PHP 8.2+ & Framework Laravel
• Front-end: Blade Templates, Tailwind CSS & JavaScript (compilado com Vite)
• Banco de Dados: MySQL
• Ambiente & Ferramentas: Composer, NPM, Docker (compose.yaml) e Git

Como Executar o Projeto Localmente

Atualmente o projeto roda em ambiente local (localhost). Siga os passos abaixo para testar na sua máquina:

Pré-requisitos

• PHP >= 8.2
• Composer
• Node.js & NPM
• Servidor MySQL ativo

Passo a passo

1. Clone o repositório e acesse a pasta:bash
git clone https://github.com
cd sanscompany
Use code with caution.

2. Instale as dependências do back-end e front-end:bash
composer install
npm install
Use code with caution.

3. Configure o ambiente e o banco MySQL:bash
cp .env.example .env
php artisan key:generate
Use code with caution.
Abra o arquivo .env e preencha as credenciais do seu banco MySQL (DB_DATABASE, DB_USERNAME, DB_PASSWORD).

4. Execute as migrations para criar as tabelas:bash
php artisan migrate
Use code with caution.

5. Inicie o servidor Laravel e o Vite:bash
php artisan serve
Use code with caution.
Em outro terminal, execute:bash
npm run dev
Use code with caution.

6. Acesse no navegador:
Abra http://localhost:8000

Autor

Desenvolvido por Gabriel Marques
