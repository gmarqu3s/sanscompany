<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sans Company - Painel da Loja</title>
    <!-- Tailwind CSS para estilização rápida e moderna -->
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-slate-50 font-sans antialiased text-slate-800">

    <div class="min-h-screen flex">
        <!-- Sidebar de Navegação -->
        <aside class="w-64 bg-slate-900 text-slate-300 flex flex-col">
            <div class="p-6 text-xl font-bold text-white tracking-wider border-b border-slate-800">
                Sans Company
            </div>
            <nav class="flex-1 p-4 space-y-1">
                <a href="#" class="flex items-center px-4 py-2.5 rounded-lg bg-indigo-600 text-white font-medium transition">Dashboard</a>
                <a href="#" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-slate-800 hover:text-white transition">Produtos & Variações</a>
                <a href="#" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-slate-800 hover:text-white transition">Frente de Caixa (PDV)</a>
                <a href="#" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-slate-800 hover:text-white transition">Estoque</a>
                <a href="#" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-slate-800 hover:text-white transition">Clientes</a>
                <a href="#" class="flex items-center px-4 py-2.5 rounded-lg hover:bg-slate-800 hover:text-white transition">Fornecedores</a>
            </nav>
            <div class="p-4 border-t border-slate-800 text-xs text-slate-500">
                Sessão Ativa (Docker)
            </div>
        </aside>

        <!-- Conteúdo Principal -->
        <div class="flex-1 flex flex-col">
            <!-- Header Superior -->
            <header class="h-16 bg-white shadow-sm flex items-center justify-between px-8 border-b border-slate-200">
                <h2 class="text-lg font-semibold text-slate-700">Visão Geral da Loja</h2>
                <div class="flex items-center space-x-3">
                    <span class="text-sm font-medium text-slate-600">Administrador</span>
                </div>
            </header>

            <!-- Grid de Indicadores e Ações -->
            <main class="p-8 flex-1">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                        <p class="text-sm font-medium text-slate-500">Vendas Realizadas Hoje</p>
                        <p class="text-3xl font-bold text-slate-900 mt-2">R$ 0,00</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                        <p class="text-sm font-medium text-slate-500">Produtos Cadastrados</p>
                        <p class="text-3xl font-bold text-slate-900 mt-2">0</p>
                    </div>
                    <div class="bg-white p-6 rounded-xl shadow-sm border border-slate-200">
                        <p class="text-sm font-medium text-slate-500">Itens com Estoque Baixo</p>
                        <p class="text-3xl font-bold text-rose-600 mt-2">0</p>
                    </div>
                </div>

                <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
                    <h3 class="text-base font-semibold text-slate-800 mb-4">Ações Rápidas</h3>
                    <p class="text-sm text-slate-600">Utilize o menu lateral para navegar entre o catálogo de produtos, controle de estoque e o módulo de vendas.</p>
                </div>
            </main>
        </div>
    </div>

</body>
</html>