import Alpine from 'alpinejs';
import productForm from './product-form';

window.Alpine = Alpine;

Alpine.data('productForm', productForm);

Alpine.start();