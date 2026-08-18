<!DOCTYPE html>
<html lang="pt-br" class="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cadastro de Peça | Sans Company Admin</title>
    <!-- Fontes do Google -->
    <link href="https://fonts.googleapis.com/css2?family=Syne:wght@700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    
    <!-- Carrega CSS e JS via Vite do Laravel -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-street-black text-gray-100 font-sans min-h-screen selection:bg-street-green selection:text-black">

    <div class="max-w-6xl mx-auto px-4 py-12" x-data="productForm()">
        
        <!-- Header da Página -->
        <div class="mb-10 flex flex-col md:flex-row md:items-end justify-between border-b border-street-border pb-6 gap-4">
            <div>
                <span class="text-street-purple font-mono text-xs tracking-widest uppercase font-bold px-2 py-1 bg-street-purple/10 rounded border border-street-purple/25">Sans Company // ERP Core</span>
                <h1 class="text-4xl md:text-5xl font-syne font-extrabold tracking-tight mt-2 text-white">
                    NOVO <span class="text-street-green">PRODUTO & VARIAÇÕES</span>
                </h1>
            </div>
            <a href="#" class="text-xs font-mono text-gray-400 hover:text-street-green transition-colors flex items-center gap-2">
                ← Voltar para o Catálogo
            </a>
        </div>

        <!-- Formulário Principal -->
        <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            @csrf

            <!-- Coluna Esquerda -->
            <div class="lg:col-span-2 space-y-6">
                
                <!-- 01. Informações Básicas -->
                <div class="bg-street-card border border-street-border rounded-xl p-6 shadow-2xl relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-1 h-full bg-street-purple"></div>
                    <h2 class="text-sm font-mono uppercase tracking-wider text-street-purple mb-4 font-bold">01. Dados Gerais do Produto</h2>
                    
                    <div class="space-y-4">
                        <div>
                            <label class="block text-xs font-mono uppercase tracking-wider text-gray-400 mb-2">Nome do Produto</label>
                            <input type="text" name="name" required placeholder="Ex: Oversized Cyberpunk Hoodie"
                                class="w-full bg-black/50 border border-street-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-street-green transition-all">
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-xs font-mono uppercase tracking-wider text-gray-400 mb-2">Marca</label>
                                <select name="brand_id" required class="w-full bg-black/50 border border-street-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-street-green transition-all">
                                    <option value="" disabled selected>Selecione a Marca</option>
                                    <option value="1">Sans Streetwear</option>
                                    <option value="2">Collab Lab</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-mono uppercase tracking-wider text-gray-400 mb-2">Categoria Principal</label>
                                <select name="category_id" required class="w-full bg-black/50 border border-street-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-street-green transition-all">
                                    <option value="" disabled selected>Selecione a Categoria</option>
                                    <option value="1">Moletons & Hoodies</option>
                                    <option value="2">Camisetas</option>
                                    <option value="3">Calças & Bermudas</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-xs font-mono uppercase tracking-wider text-gray-400 mb-2">Coleção / Drop</label>
                                <select name="collection_id" class="w-full bg-black/50 border border-street-border rounded-lg px-4 py-3 text-white focus:outline-none focus:border-street-green transition-all">
                                    <option value="">Nenhuma / Linha Contínua</option>
                                    <option value="1">Drop 01 - Neo Tokyo</option>
                                </select>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- 02. Precificação & Custos -->
                <div class="bg-street-card border border-street-border rounded-xl p-6 shadow-2xl relative overflow-hidden">
                    <div class="absolute top-0 left-0 w-1 h-full bg-street-green"></div>
                    <h2 class="text-sm font-mono uppercase tracking-wider text-street-green mb-4 font-bold">02. Precificação & Custos</h2>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                        <div>
                            <label class="block text-xs font-mono uppercase tracking-wider text-gray-400 mb-2">Preço de Custo (R$)</label>
                            <input type="number" step="0.01" name="cost_price" required placeholder="75.00"
                                class="w-full bg-black/50 border border-street-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-street-green transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-mono uppercase tracking-wider text-gray-400 mb-2">Preço de Venda (R$)</label>
                            <input type="number" step="0.01" name="selling_price" required placeholder="199.90"
                                class="w-full bg-black/50 border border-street-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-street-green transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-mono uppercase tracking-wider text-gray-400 mb-2">Estoque Inicial</label>
                            <input type="number" step="0.001" name="stock_quantity" required placeholder="30"
                                class="w-full bg-black/50 border border-street-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-street-green transition-all">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-xs font-mono uppercase tracking-wider text-gray-400 mb-2">SKU (Código Interno)</label>
                            <input type="text" name="sku" required placeholder="HOODIE-NEO-BLK-G"
                                class="w-full bg-black/50 border border-street-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-street-green transition-all">
                        </div>
                        <div>
                            <label class="block text-xs font-mono uppercase tracking-wider text-gray-400 mb-2">Código de Barras</label>
                            <input type="text" name="barcode" placeholder="7890000000001"
                                class="w-full bg-black/50 border border-street-border rounded-lg px-4 py-3 text-white placeholder-gray-600 focus:outline-none focus:border-street-green transition-all">
                        </div>
                    </div>
                </div>

                <!-- 03. Grade de Tamanhos -->
                <div class="bg-street-card border border-street-border rounded-xl p-6 shadow-2xl">
                    <h2 class="text-sm font-mono uppercase tracking-wider text-gray-400 mb-4 font-bold">03. Atributos Dinâmicos (Grade)</h2>
                    <div class="flex flex-wrap gap-3">
                        <template x-for="size in ['P', 'M', 'G', 'GG', 'XG', 'Oversized']" :key="size">
                            <button type="button" 
                                @click="toggleSize(size)"
                                :class="sizes.includes(size) ? 'bg-street-green text-black font-bold border-street-green shadow-[0_0_15px_rgba(0,255,102,0.4)]' : 'bg-black/50 text-gray-300 border-street-border hover:border-gray-500'"
                                class="px-4 py-2 rounded-lg border text-sm font-mono transition-all uppercase"
                                x-text="size">
                            </button>
                        </template>
                    </div>
                    <input type="hidden" name="attributes[sizes]" :value="JSON.stringify(sizes)">
                </div>

                <!-- 04. Storytelling -->
                <div class="bg-street-card border border-street-border rounded-xl p-6 shadow-2xl">
                    <h2 class="text-sm font-mono uppercase tracking-wider text-gray-400 mb-4 font-bold">04. Descrição / Storytelling</h2>
                    <textarea name="description" rows="3" placeholder="Detalhes de tecido, gramatura..."
                        class="w-full bg-black/50 border border-street-border rounded-lg p-4 text-white placeholder-gray-600 focus:outline-none focus:border-street-green transition-all"></textarea>
                </div>
            </div>

            <!-- Coluna Direita -->
            <div class="space-y-6">
                
                <!-- 05. Upload de Imagem -->
                <div class="bg-street-card border border-street-border rounded-xl p-6 shadow-2xl relative overflow-hidden">
                    <h2 class="text-sm font-mono uppercase tracking-wider text-street-purple mb-4 font-bold">05. Mídia do Lookbook</h2>
                    
                    <div class="border-2 border-dashed border-street-border rounded-xl p-6 text-center hover:border-street-green transition-all relative group cursor-pointer bg-black/30">
                        <input type="file" name="images[]" multiple @change="previewImages" class="absolute inset-0 opacity-0 cursor-pointer z-10" accept="image/*">
                        
                        <div class="space-y-3" x-show="imageUrls.length === 0">
                            <div class="w-12 h-12 mx-auto rounded-full bg-street-purple/10 flex items-center justify-center text-street-purple group-hover:scale-110 transition-transform">
                                📸
                            </div>
                            <div class="text-xs font-mono text-gray-400">
                                <span class="text-street-green font-bold">Clique para upload</span> ou arraste
                            </div>
                            <p class="text-[10px] text-gray-600">PNG, JPG ou WEBP</p>
                        </div>

                        <div class="grid grid-cols-2 gap-2" x-show="imageUrls.length > 0">
                            <template x-for="url in imageUrls">
                                <img :src="url" class="h-28 w-full rounded-lg object-cover border border-street-border">
                            </template>
                        </div>
                    </div>
                </div>

                <!-- 06. Ações -->
                <div class="bg-street-card border border-street-border rounded-xl p-6 shadow-2xl space-y-4">
                    <h2 class="text-sm font-mono uppercase tracking-wider text-gray-400 mb-2 font-bold">06. Status do Produto</h2>
                    
                    <div class="flex items-center justify-between p-3 bg-black/40 rounded-lg border border-street-border">
                        <span class="text-xs font-mono uppercase text-gray-300">Status Ativo</span>
                        <input type="checkbox" name="status" value="active" checked class="w-5 h-5 accent-[#00ff66] bg-black border-street-border rounded cursor-pointer">
                    </div>

                    <button type="submit" 
                        class="w-full bg-street-green text-black font-syne font-extrabold uppercase tracking-wider py-4 rounded-xl hover:bg-street-greenHover shadow-[0_0_25px_rgba(0,255,102,0.25)] transition-all transform active:scale-95">
                        Salvar⚡
                    </button>
                </div>

            </div>

        </form>
    </div>

</body>
</html>