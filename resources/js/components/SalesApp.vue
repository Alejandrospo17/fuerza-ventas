<template>
    <div class="sales-app">
        <div class="sales-app__top">
            <div>
                <h2>Centro de gestión</h2>
                <p>Administra lotes y vendedores desde módulos separados.</p>
            </div>
        </div>

        <div class="sales-tabs">
            <button type="button" class="sales-tab" :class="{ 'is-active': activeTab === 'lots' }"
                @click="activeTab = 'lots'">
                Lotes
            </button>

            <button type="button" class="sales-tab" :class="{ 'is-active': activeTab === 'vendors' }"
                @click="activeTab = 'vendors'">
                Vendedores
            </button>
        </div>

        <div class="sales-app__body">
            <LotSection v-if="activeTab === 'lots'" :lots-url="lotsUrl" />

            <VendorSection v-else :lots-url="lotsUrl" :vendors-url="vendorsUrl" :import-url="importUrl" />
        </div>
    </div>
</template>

<script setup>
import { ref } from 'vue';
import LotSection from './lots/LotSection.vue';
import VendorSection from './vendors/VendorSection.vue';

defineProps({
    lotsUrl: {
        type: String,
        required: true,
    },
    vendorsUrl: {
        type: String,
        required: true,
    },
    importUrl: {
        type: String,
        default: '',
    },
});

const activeTab = ref('lots');
</script>

<style scoped>
.sales-app {
    display: grid;
    gap: 18px;
}

.sales-app__top h2 {
    font-size: 26px;
    color: #0f172a;
    margin-bottom: 6px;
}

.sales-app__top p {
    color: #64748b;
    font-size: 14px;
}

.sales-tabs {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.sales-tab {
    min-height: 42px;
    padding: 0 16px;
    border: 1px solid #dbe3ee;
    border-radius: 12px;
    background: #f8fafc;
    color: #334155;
    font-weight: 700;
    cursor: pointer;
    transition: .2s ease;
}

.sales-tab:hover {
    transform: translateY(-1px);
}

.sales-tab.is-active {
    background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
    color: #ffffff;
    border-color: #2563eb;
}

.sales-app__body {
    display: block;
}
</style>