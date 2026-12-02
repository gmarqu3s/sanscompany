export default function productForm(initialCategories = [], initialBrands = [], initialCollections = []) {
    return {
        categories: initialCategories,
        brands: initialBrands.length ? initialBrands : [
            { id: 1, name: 'Sans Company' },
        ],
        collections: initialCollections,

        selectedLevel1: '',
        selectedLevel2: '',
        selectedLevel3: '',

        newLevel1Name: '',
        newLevel2Name: '',
        newLevel3Name: '',

        variations: [
            {
                _key: 1,
                sku: '',
                barcode: '',
                cost_price: '',
                selling_price: '',
                stock_quantity: 0,
                min_stock: 0,
                size: '',
                color: '',
                extra_attribute: '',
                status: 'active',
            },
        ],

        imagePreviews: [],
        primaryImageIndex: 0,

        get level1Categories() {
            return this.categories.filter(c => c.parent_id === null || c.parent_id === '');
        },

        get level2Categories() {
            if (!this.selectedLevel1) return [];
            return this.categories.filter(c => Number(c.parent_id) === Number(this.selectedLevel1));
        },

        get level3Categories() {
            if (!this.selectedLevel2) return [];
            return this.categories.filter(c => Number(c.parent_id) === Number(this.selectedLevel2));
        },

        get finalCategoryId() {
            return this.selectedLevel3 || this.selectedLevel2 || this.selectedLevel1 || '';
        },

        get hasCategorySelected() {
            return Boolean(this.finalCategoryId);
        },

        get breadcrumbText() {
            const names = [];
            const c1 = this.categories.find(c => Number(c.id) === Number(this.selectedLevel1));
            const c2 = this.categories.find(c => Number(c.id) === Number(this.selectedLevel2));
            const c3 = this.categories.find(c => Number(c.id) === Number(this.selectedLevel3));
            if (c1) names.push(c1.name);
            if (c2) names.push(c2.name);
            if (c3) names.push(c3.name);
            return names.length ? names.join(' > ') : 'Nenhuma';
        },

        onLevel1Change() {
            this.selectedLevel2 = '';
            this.selectedLevel3 = '';
        },

        onLevel2Change() {
            this.selectedLevel3 = '';
        },

        addLevel1Category() {
            const name = this.newLevel1Name.trim();
            if (!name) return;

            const id = Date.now();
            this.categories.push({ id, name, parent_id: null, path: `/${id}` });
            this.selectedLevel1 = id;
            this.selectedLevel2 = '';
            this.selectedLevel3 = '';
            this.newLevel1Name = '';
        },

        addLevel2Category() {
            const name = this.newLevel2Name.trim();
            if (!name || !this.selectedLevel1) return;

            const parent = this.categories.find(c => Number(c.id) === Number(this.selectedLevel1));
            const id = Date.now();
            this.categories.push({
                id,
                name,
                parent_id: Number(this.selectedLevel1),
                path: parent ? `${parent.path}/${id}` : `/${id}`,
            });
            this.selectedLevel2 = id;
            this.selectedLevel3 = '';
            this.newLevel2Name = '';
        },

        addLevel3Category() {
            const name = this.newLevel3Name.trim();
            if (!name || !this.selectedLevel2) return;

            const parent = this.categories.find(c => Number(c.id) === Number(this.selectedLevel2));
            const id = Date.now();
            this.categories.push({
                id,
                name,
                parent_id: Number(this.selectedLevel2),
                path: parent ? `${parent.path}/${id}` : `/${id}`,
            });
            this.selectedLevel3 = id;
            this.newLevel3Name = '';
        },

        addVariation() {
            this.variations.push({
                _key: Date.now() + Math.random(),
                sku: '',
                barcode: '',
                cost_price: '',
                selling_price: '',
                stock_quantity: 0,
                min_stock: 0,
                size: '',
                color: '',
                extra_attribute: '',
                status: 'active',
            });
        },

        removeVariation(index) {
            if (this.variations.length > 1) {
                this.variations.splice(index, 1);
            }
        },

        previewImages(event) {
            this.imagePreviews = [];
            this.primaryImageIndex = 0;
            const files = event.target.files || [];
            for (let i = 0; i < files.length; i++) {
                this.imagePreviews.push({
                    url: URL.createObjectURL(files[i]),
                });
            }
        },
    };
}