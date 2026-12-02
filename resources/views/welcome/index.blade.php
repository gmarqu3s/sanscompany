@extends('components.layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto">
        <!-- Título da Seção -->
        <div class="mb-8">
            <span class="text-xs font-mono text-purple-400 tracking-widest block uppercase">Sans Company // Visão Geral</span>
            <h1 class="text-3xl font-black text-white tracking-wider mt-1">DASHBOARD CENTRAL</h1>
        </div>

        <!-- Cards de Métricas Rápidas -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-8">
            <div class="bg-slate-950 border border-slate-900 p-5 rounded-2xl shadow-sm">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block mb-1">Itens Cadastrados</span>
                <span class="text-2xl font-black text-emerald-400">1,248</span>
            </div>
            <div class="bg-slate-950 border border-slate-900 p-5 rounded-2xl shadow-sm">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block mb-1">Estoque Total</span>
                <span class="text-2xl font-black text-white">14,390 un</span>
            </div>
            <div class="bg-slate-950 border border-slate-900 p-5 rounded-2xl shadow-sm">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block mb-1">Pedidos na Loja</span>
                <span class="text-2xl font-black text-emerald-400">84</span>
            </div>
            <div class="bg-slate-950 border border-slate-900 p-5 rounded-2xl shadow-sm">
                <span class="text-[11px] font-bold text-slate-500 uppercase tracking-wider block mb-1">Drops Ativos</span>
                <span class="text-2xl font-black text-purple-400">3</span>
            </div>
        </div>

        <!-- Painel Central de Boas-Vindas -->
        <div class="bg-slate-950 border border-slate-900 p-10 rounded-2xl text-center py-20">
            <h2 class="text-xl font-bold text-white mb-2">Painel de Operações ERP</h2>
            <p class="text-xs text-slate-400 max-w-md mx-auto mb-6 leading-relaxed">
                Navegue através do menu lateral esquerdo para gerenciar o cadastro de novos itens, consultar o estoque em tempo real ou administrar os canais da loja.
            </p>
            <div class="flex items-center justify-center gap-3">
                <a href="#" class="px-6 py-3 bg-emerald-500 hover:bg-emerald-400 text-black font-black text-xs uppercase tracking-wider rounded-xl transition-all shadow-lg shadow-emerald-500/10">
                    Novo Cadastro de Item +
                </a>
            </div>
        </div>
    </div>
@endsection