@extends('components.layouts.app')

@section('content')
    <div class="max-w-6xl mx-auto px-4 py-6" x-data="productForm(@js($categories ?? []), @js($brands ?? []), @js($collections ?? []))">

        <!-- Header -->
        <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between border-b border-street-border pb-6 gap-4">
            <div>
                <span class="text-street-purple font-mono text-xs tracking-widest uppercase font-bold px-2 py-1 bg-street-purple/10 rounded border border-street-purple/25">
                    Sans Company // Cadastro de Itens
                </span>
                <h1 class="text-4xl md:text-5xl font-syne font-extrabold tracking-tight mt-2 text-white">
                    CADASTRO | <span class="text-street-green">ITENS & VARIAÇÕES</span>
                </h1>
            </div>
            <div class="text-xs font-mono text-gray-400" x-show="breadcrumbText !== 'Nenhuma'">
                Caminho: <span class="text-street-green font-bold" x-text="breadcrumbText"></span>
            </div>
        </div>

        @if ($errors->any())
            <div class="mb-6 bg-red-950/50 border border-red-500/40 text-red-200 rounded-xl p-4 text-xs font-mono space-y-1">
                <p class="font-bold uppercase text-red-400">Revise os campos antes de salvar:</p>
                @foreach ($errors->all() as $error)
                    <p>• {{ $error }}</p>
                @endforeach
            </div>
        @endif

        <form  method="POST" enctype="multipart/form-data" class="space-y-8">
            @csrf

            <!-- ETAPA 1: CATEGORIA (Nível 1 -> + abre Nível 2 -> opcional Nível 3) -->
            <div class="bg-street-card border border-street-border rounded-xl p-6 shadow-2xl relative overflow-hidden space-y-5">
                <div class="absolute top-0 left-0 w-1 h-full bg-street-purple"></div>

                <div class="flex flex-wrap items-center justify-between gap-2">
                    <h2 class="text-sm font-mono uppercase tracking-wider text-street-purple font-bold">
                        01. Categoria & Subcategoria (Máx. 3 Níveis)
                    </h2>
                    <span class="text-[11px] font-mono text-gray-400" x-text="breadcrumbText"></span>
                </div>

                <!-- Nível 1: Selecionar ou digitar + clicar no "+" -->
                <div class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                    <div class="md:col-span-5">
                        <label class="block text-xs font-mono uppercase text-gray-400 mb-1.5">Categoria (Nível 1)</label>
                        <select x-model="selectedLevel1" @change="onLevel1Change()"
                            class="w-full bg-black/50 border border-street-border rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-street-green">
                            <option value="">Selecione ou crie ao lado...</option>
                            <template x-for="cat in level1Categories" :key="cat.id">
                                <option :value="cat.id" x-text="cat.name"></option>
                            </template>
                        </select>
                    </div>

                    <div class="md:col-span-5">
                        <label class="block text-xs font-mono uppercase text-gray-400 mb-1.5">Nova Categoria (Nível 1)</label>
                        <input type="text" x-model="newLevel1Name" @keydown.enter.prevent="addLevel1Category()"
                            placeholder="Ex: Camiseta, Calça, Calçado, Acessório..."
                            class="w-full bg-black/50 border border-street-border rounded-lg px-3.5 py-2.5 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-street-purple">
                    </div>

                    <div class="md:col-span-2">
                        <button type="button" @click="addLevel1Category()"
                            title="Confirmar categoria e abrir subcategoria"
                            class="w-full bg-street-purple/20 text-street-purple border border-street-purple/40 hover:bg-street-purple hover:text-white font-mono font-bold py-2.5 rounded-lg transition-all">
                            +
                        </button>
                    </div>
                </div>

                <!-- Nível 2: Abre assim que Nível 1 é selecionado/criado -->
                <div x-show="selectedLevel1" x-transition class="pt-4 border-t border-street-border/70 grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                    <div class="md:col-span-5">
                        <label class="block text-xs font-mono uppercase text-gray-400 mb-1.5">Subcategoria (Nível 2)</label>
                        <select x-model="selectedLevel2" @change="onLevel2Change()"
                            class="w-full bg-black/50 border border-street-border rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-street-green">
                            <option value="">Opcional / Manter Nível 1</option>
                            <template x-for="cat in level2Categories" :key="cat.id">
                                <option :value="cat.id" x-text="cat.name"></option>
                            </template>
                        </select>
                    </div>

                    <div class="md:col-span-5">
                        <label class="block text-xs font-mono uppercase text-gray-400 mb-1.5">Nova Subcategoria (Nível 2)</label>
                        <input type="text" x-model="newLevel2Name" @keydown.enter.prevent="addLevel2Category()"
                            placeholder="Ex: Oversized, Cargo, Tênis, Relógio..."
                            class="w-full bg-black/50 border border-street-border rounded-lg px-3.5 py-2.5 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-street-purple">
                    </div>

                    <div class="md:col-span-2">
                        <button type="button" @click="addLevel2Category()"
                            title="Confirmar subcategoria"
                            class="w-full bg-street-purple/20 text-street-purple border border-street-purple/40 hover:bg-street-purple hover:text-white font-mono font-bold py-2.5 rounded-lg transition-all">
                            +
                        </button>
                    </div>
                </div>

                <!-- Nível 3: Abre assim que Nível 2 é selecionado/criado (limite de 3 camadas) -->
                <div x-show="selectedLevel2" x-transition class="pt-4 border-t border-street-border/70 grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                    <div class="md:col-span-5">
                        <label class="block text-xs font-mono uppercase text-gray-400 mb-1.5">Especialização (Nível 3 — Limite)</label>
                        <select x-model="selectedLevel3"
                            class="w-full bg-black/50 border border-street-border rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-street-green">
                            <option value="">Opcional / Manter Nível 2</option>
                            <template x-for="cat in level3Categories" :key="cat.id">
                                <option :value="cat.id" x-text="cat.name"></option>
                            </template>
                        </select>
                    </div>

                    <div class="md:col-span-5">
                        <label class="block text-xs font-mono uppercase text-gray-400 mb-1.5">Nova Subcategoria (Nível 3)</label>
                        <input type="text" x-model="newLevel3Name" @keydown.enter.prevent="addLevel3Category()"
                            placeholder="Ex: Algodão Egípcio, Couro, Digital..."
                            class="w-full bg-black/50 border border-street-border rounded-lg px-3.5 py-2.5 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-street-purple">
                    </div>

                    <div class="md:col-span-2">
                        <button type="button" @click="addLevel3Category()"
                            title="Confirmar Nível 3"
                            class="w-full bg-street-purple/20 text-street-purple border border-street-purple/40 hover:bg-street-purple hover:text-white font-mono font-bold py-2.5 rounded-lg transition-all">
                            +
                        </button>
                    </div>
                </div>

                <input type="hidden" name="category_id" :value="finalCategoryId">
            </div>

            <!-- ETAPA 2: MENU / BLOCO GENÉRICO DE INFORMAÇÕES DO ITEM (aparece após escolher/criar categoria) -->
            <div x-show="hasCategorySelected" x-transition class="space-y-8">

                <!-- 02. Dados Principais do Item (products) -->
                <div class="bg-street-card border border-street-border rounded-xl p-6 shadow-2xl relative overflow-hidden space-y-5">
                    <div class="absolute top-0 left-0 w-1 h-full bg-street-green"></div>

                    <h2 class="text-sm font-mono uppercase tracking-wider text-street-green font-bold">
                        02. Informações Gerais do Item
                    </h2>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="lg:col-span-2">
                            <label for="name" class="block text-xs font-mono uppercase text-gray-400 mb-1.5">Nome do Item *</label>
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required
                                placeholder="Nome do item..."
                                class="w-full bg-black/50 border border-street-border rounded-lg px-4 py-2.5 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-street-green">
                        </div>

                        <div>
                            <label for="brand_id" class="block text-xs font-mono uppercase text-gray-400 mb-1.5">Marca *</label>
                            <select id="brand_id" name="brand_id" required
                                class="w-full bg-black/50 border border-street-border rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-street-green">
                                <option value="" disabled {{ old('brand_id') ? '' : 'selected' }}>Selecione...</option>
                                <template x-for="brand in brands" :key="brand.id">
                                    <option :value="brand.id" x-text="brand.name" :selected="brand.id == '{{ old('brand_id') }}'"></option>
                                </template>
                            </select>
                        </div>

                        <div>
                            <label for="collection_id" class="block text-xs font-mono uppercase text-gray-400 mb-1.5">Coleção / Linha</label>
                            <select id="collection_id" name="collection_id"
                                class="w-full bg-black/50 border border-street-border rounded-lg px-3.5 py-2.5 text-sm text-white focus:outline-none focus:border-street-green">
                                <option value="">Nenhuma</option>
                                <template x-for="col in collections" :key="col.id">
                                    <option :value="col.id" x-text="col.name" :selected="col.id == '{{ old('collection_id') }}'"></option>
                                </template>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="md:col-span-2">
                            <label for="description" class="block text-xs font-mono uppercase text-gray-400 mb-1.5">Descrição / Especificações</label>
                            <textarea id="description" name="description" rows="2"
                                placeholder="Material, numeração, volume, medidas, detalhes..."
                                class="w-full bg-black/50 border border-street-border rounded-lg px-4 py-2.5 text-sm text-white placeholder-gray-600 focus:outline-none focus:border-street-green">{{ old('description') }}</textarea>
                        </div>

                        <div>
                            <label for="status" class="block text-xs font-mono uppercase text-gray-400 mb-1.5">Status do Item *</label>
                            <select id="status" name="status"
                                class="w-full bg-black/50 border border-street-border rounded-lg px-3.5 py-2.5 text-sm font-mono text-white focus:outline-none focus:border-street-green">
                                <option value="active" {{ old('status', 'active') === 'active' ? 'selected' : '' }}>Ativo</option>
                                <option value="inactive" {{ old('status') === 'inactive' ? 'selected' : '' }}>Inativo</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- 03. Variações Genéricas (product_variations + atributos) -->
                <div class="bg-street-card border border-street-border rounded-xl p-6 shadow-2xl relative overflow-hidden space-y-5">
                    <div class="absolute top-0 left-0 w-1 h-full bg-street-purple"></div>

                    <div class="flex flex-wrap items-center justify-between gap-2">
                        <h2 class="text-sm font-mono uppercase tracking-wider text-street-purple font-bold">
                            03. Variações (SKU, Preços, Estoque e Atributos)
                        </h2>
                        <button type="button" @click="addVariation()"
                            class="text-xs font-mono bg-street-green/15 text-street-green border border-street-green/30 hover:bg-street-green hover:text-black font-bold px-3.5 py-2 rounded-lg transition-all">
                            + Nova Variação
                        </button>
                    </div>

                    <div class="space-y-4">
                        <template x-for="(v, index) in variations" :key="v._key">
                            <div class="p-4 bg-black/45 border border-street-border rounded-xl space-y-4">
                                <div class="flex items-center justify-between">
                                    <span class="text-xs font-mono uppercase text-street-green font-bold">
                                        Variação #<span x-text="index + 1"></span>
                                    </span>
                                    <button type="button" x-show="variations.length > 1" @click="removeVariation(index)"
                                        class="text-xs font-mono text-red-400 hover:text-red-300">
                                        Remover
                                    </button>
                                </div>

                                <!-- Campos diretos de product_variations -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-6 gap-3">
                                    <div>
                                        <label class="block text-[10px] font-mono uppercase text-gray-500 mb-1">SKU *</label>
                                        <input type="text" required x-model="v.sku" :name="`variations[${index}][sku]`"
                                            placeholder="COD-001"
                                            class="w-full bg-street-card border border-street-border rounded-lg px-3 py-2 text-xs font-mono text-white focus:outline-none focus:border-street-green">
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-mono uppercase text-gray-500 mb-1">Código de Barras</label>
                                        <input type="text" x-model="v.barcode" :name="`variations[${index}][barcode]`"
                                            placeholder="EAN / Código"
                                            class="w-full bg-street-card border border-street-border rounded-lg px-3 py-2 text-xs font-mono text-white focus:outline-none focus:border-street-green">
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-mono uppercase text-gray-500 mb-1">Preço Custo (R$) *</label>
                                        <input type="number" step="0.01" min="0" required x-model="v.cost_price" :name="`variations[${index}][cost_price]`"
                                            placeholder="0.00"
                                            class="w-full bg-street-card border border-street-border rounded-lg px-3 py-2 text-xs font-mono text-white focus:outline-none focus:border-street-green">
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-mono uppercase text-gray-500 mb-1">Preço Venda (R$) *</label>
                                        <input type="number" step="0.01" min="0" required x-model="v.selling_price" :name="`variations[${index}][selling_price]`"
                                            placeholder="0.00"
                                            class="w-full bg-street-card border border-street-border rounded-lg px-3 py-2 text-xs font-mono text-white focus:outline-none focus:border-street-green">
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-mono uppercase text-gray-500 mb-1">Estoque *</label>
                                        <input type="number" step="0.001" min="0" required x-model="v.stock_quantity" :name="`variations[${index}][stock_quantity]`"
                                            placeholder="0"
                                            class="w-full bg-street-card border border-street-border rounded-lg px-3 py-2 text-xs font-mono text-white focus:outline-none focus:border-street-green">
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-mono uppercase text-gray-500 mb-1">Estoque Mínimo</label>
                                        <input type="number" step="0.001" min="0" x-model="v.min_stock" :name="`variations[${index}][min_stock]`"
                                            placeholder="0"
                                            class="w-full bg-street-card border border-street-border rounded-lg px-3 py-2 text-xs font-mono text-white focus:outline-none focus:border-street-green">
                                    </div>
                                </div>

                                <!-- Atributos genéricos da variação (serve para qualquer tipo de item) -->
                                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 pt-2 border-t border-street-border/60">
                                    <div>
                                        <label class="block text-[10px] font-mono uppercase text-gray-500 mb-1">Tamanho / Numeração / Vol.</label>
                                        <input type="text" x-model="v.size" :name="`variations[${index}][size]`"
                                            placeholder="Ex: M, 42, 100ml, Único"
                                            class="w-full bg-street-card border border-street-border rounded-lg px-3 py-2 text-xs font-mono text-white focus:outline-none focus:border-street-purple">
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-mono uppercase text-gray-500 mb-1">Cor / Acabamento</label>
                                        <input type="text" x-model="v.color" :name="`variations[${index}][color]`"
                                            placeholder="Ex: Preto, Prata, Fosco"
                                            class="w-full bg-street-card border border-street-border rounded-lg px-3 py-2 text-xs font-mono text-white focus:outline-none focus:border-street-purple">
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-mono uppercase text-gray-500 mb-1">Detalhe Extra (Opcional)</label>
                                        <input type="text" x-model="v.extra_attribute" :name="`variations[${index}][extra_attribute]`"
                                            placeholder="Ex: Material, Modelo, Fixação"
                                            class="w-full bg-street-card border border-street-border rounded-lg px-3 py-2 text-xs font-mono text-white focus:outline-none focus:border-street-purple">
                                    </div>

                                    <div>
                                        <label class="block text-[10px] font-mono uppercase text-gray-500 mb-1">Status da Variação *</label>
                                        <select x-model="v.status" :name="`variations[${index}][status]`"
                                            class="w-full bg-street-card border border-street-border rounded-lg px-3 py-2 text-xs font-mono text-white focus:outline-none focus:border-street-green">
                                            <option value="active">Ativa</option>
                                            <option value="inactive">Inativa</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- 04. Imagens (product_images) + Salvar -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-start">
                    <div class="lg:col-span-2 bg-street-card border border-street-border rounded-xl p-6 shadow-2xl">
                        <h2 class="text-sm font-mono uppercase tracking-wider text-street-purple mb-4 font-bold">
                            04. Imagens do Item
                        </h2>

                        <div class="border-2 border-dashed border-street-border rounded-xl p-5 text-center hover:border-street-green transition-all relative group cursor-pointer bg-black/30">
                            <input type="file" name="images[]" multiple @change="previewImages"
                                class="absolute inset-0 opacity-0 cursor-pointer z-10" accept="image/*">

                            <div class="space-y-1.5" x-show="imagePreviews.length === 0">
                                <div class="text-xs font-mono text-gray-400">
                                    <span class="text-street-green font-bold">Clique para escolher</span> ou arraste as imagens
                                </div>
                                <p class="text-[10px] text-gray-600 font-mono">JPG, PNG ou WEBP</p>
                            </div>

                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-3 relative z-20" x-show="imagePreviews.length > 0">
                                <template x-for="(img, idx) in imagePreviews" :key="idx">
                                    <div class="relative rounded-lg overflow-hidden border"
                                        :class="primaryImageIndex === idx ? 'border-street-green ring-2 ring-street-green/40' : 'border-street-border'">
                                        <img :src="img.url" class="h-28 w-full object-cover">
                                        <button type="button" @click.stop="primaryImageIndex = idx"
                                            class="w-full py-1 text-[10px] font-mono uppercase transition-colors"
                                            :class="primaryImageIndex === idx ? 'bg-street-green text-black font-bold' : 'bg-black/80 text-gray-300 hover:text-white'">
                                            <span x-text="primaryImageIndex === idx ? '★ Capa' : 'Definir Capa'"></span>
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>

                        <input type="hidden" name="primary_image_index" :value="primaryImageIndex">
                    </div>

                    <div class="bg-street-card border border-street-border rounded-xl p-6 shadow-2xl space-y-4">
                        <p class="text-xs font-mono text-gray-400">
                            Tudo pronto para gravar em <span class="text-white">products</span>, <span class="text-white">product_variations</span> e <span class="text-white">product_images</span>.
                        </p>
                        <button type="submit"
                            class="w-full bg-street-green text-black font-syne font-extrabold uppercase tracking-wider py-4 rounded-xl hover:bg-street-greenHover shadow-[0_0_25px_rgba(0,255,102,0.25)] transition-all transform active:scale-95">
                            Salvar Item ⚡
                        </button>
                    </div>
                </div>

            </div>
        </form>
    </div>
@endsection