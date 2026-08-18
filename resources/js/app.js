//
import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.data('productForm', () => ({
    // // sizes: ['M', 'G'],
    // imageUrls: [],
    
    toggleSize(size) {
        if (this.sizes.includes(size)) {
            this.sizes = this.sizes.filter(s => s !== size);
        } else {
            this.sizes.push(size);
        }
    },

    previewImages(event) {
        this.imageUrls = [];
        const files = event.target.files;
        for (let i = 0; i < files.length; i++) {
            this.imageUrls.push(URL.createObjectURL(files[i]));
        }
    }
}));

Alpine.start();