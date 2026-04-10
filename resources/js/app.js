import './bootstrap';
import { createApp } from 'vue';
import SalesApp from './components/SalesApp.vue';

const salesAppElement = document.getElementById('salesApp');

if (salesAppElement) {
    createApp(SalesApp, {
        lotsUrl: salesAppElement.dataset.lotsUrl,
        vendorsUrl: salesAppElement.dataset.vendorsUrl,
        importUrl: salesAppElement.dataset.importUrl,
    }).mount('#salesApp');
}