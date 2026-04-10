<template>
    <div class="sales-module">
        <div class="sales-module__header">
            <div>
                <h2>Módulo de gestión</h2>
                <p>Panel inicial conectado con lotes y vendedores.</p>
            </div>

            <button class="sales-module__btn" @click="loadData" :disabled="loading">
                {{ loading ? 'Cargando...' : 'Recargar datos' }}
            </button>
        </div>

        <div class="sales-module__grid">
            <section class="sales-box">
                <div class="sales-box__head">
                    <h3>Lotes</h3>
                    <span>{{ lots.length }}</span>
                </div>

                <div v-if="loading" class="sales-empty">
                    Cargando lotes...
                </div>

                <div v-else-if="lots.length === 0" class="sales-empty">
                    No hay lotes disponibles.
                </div>

                <div v-else class="sales-list">
                    <article
                        v-for="lot in lots"
                        :key="lot.id"
                        class="sales-item"
                    >
                        <div>
                            <strong>{{ lot.name }}</strong>
                            <p>{{ lot.identifier }}</p>
                        </div>

                        <span
                            class="sales-badge"
                            :class="lot.is_active ? 'is-active' : 'is-inactive'"
                        >
                            {{ lot.is_active ? 'Activo' : 'Inactivo' }}
                        </span>
                    </article>
                </div>
            </section>

            <section class="sales-box">
                <div class="sales-box__head">
                    <h3>Vendedores</h3>
                    <span>{{ vendors.length }}</span>
                </div>

                <div v-if="loading" class="sales-empty">
                    Cargando vendedores...
                </div>

                <div v-else-if="vendors.length === 0" class="sales-empty">
                    No hay vendedores disponibles.
                </div>

                <div v-else class="sales-list">
                    <article
                        v-for="vendor in vendors"
                        :key="vendor.id"
                        class="sales-item"
                    >
                        <div>
                            <strong>{{ vendor.name }}</strong>
                            <p>{{ vendor.lot?.name ?? 'Sin lote' }}</p>
                        </div>

                        <span class="sales-email">
                            {{ vendor.email || 'Sin correo' }}
                        </span>
                    </article>
                </div>
            </section>
        </div>

        <div v-if="error" class="sales-error">
            {{ error }}
        </div>
    </div>
</template>

<script setup>
import { onMounted, ref } from 'vue';

const props = defineProps({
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
        required: false,
        default: '',
    },
});

const lots = ref([]);
const vendors = ref([]);
const loading = ref(false);
const error = ref('');

const loadData = async () => {
    loading.value = true;
    error.value = '';

    try {
        const [lotsResponse, vendorsResponse] = await Promise.all([
            fetch(props.lotsUrl, {
                headers: {
                    Accept: 'application/json',
                },
            }),
            fetch(props.vendorsUrl, {
                headers: {
                    Accept: 'application/json',
                },
            }),
        ]);

        if (!lotsResponse.ok) {
            throw new Error('No se pudieron obtener los lotes.');
        }

        if (!vendorsResponse.ok) {
            throw new Error('No se pudieron obtener los vendedores.');
        }

        const lotsData = await lotsResponse.json();
        const vendorsData = await vendorsResponse.json();

        lots.value = Array.isArray(lotsData) ? lotsData : (lotsData.data ?? []);
        vendors.value = Array.isArray(vendorsData) ? vendorsData : (vendorsData.data ?? []);
    } catch (err) {
        error.value = err.message || 'Ocurrió un error al cargar la información.';
    } finally {
        loading.value = false;
    }
};

onMounted(() => {
    loadData();
});
</script>

<style scoped>
.sales-module {
    display: grid;
    gap: 18px;
}

.sales-module__header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}

.sales-module__header h2 {
    font-size: 24px;
    margin-bottom: 6px;
    color: #0f172a;
}

.sales-module__header p {
    color: #64748b;
    font-size: 14px;
}

.sales-module__btn {
    height: 44px;
    padding: 0 16px;
    border: none;
    border-radius: 12px;
    background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
    color: #fff;
    font-weight: 700;
    cursor: pointer;
}

.sales-module__btn:disabled {
    opacity: 0.7;
    cursor: not-allowed;
}

.sales-module__grid {
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
}

.sales-box {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 18px;
    padding: 18px;
}

.sales-box__head {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 16px;
    padding-bottom: 14px;
    border-bottom: 1px solid #e2e8f0;
}

.sales-box__head h3 {
    font-size: 18px;
    color: #0f172a;
}

.sales-box__head span {
    min-width: 36px;
    height: 36px;
    padding: 0 10px;
    border-radius: 12px;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    background: #eff6ff;
    color: #1d4ed8;
    font-weight: 800;
}

.sales-list {
    display: grid;
    gap: 12px;
}

.sales-item {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    padding: 14px;
    border-radius: 14px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
}

.sales-item strong {
    display: block;
    margin-bottom: 4px;
    color: #0f172a;
}

.sales-item p {
    font-size: 13px;
    color: #64748b;
}

.sales-badge,
.sales-email {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 34px;
    padding: 0 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    text-align: center;
}

.sales-badge.is-active {
    background: #dcfce7;
    color: #166534;
}

.sales-badge.is-inactive {
    background: #fee2e2;
    color: #991b1b;
}

.sales-email {
    background: #eff6ff;
    color: #1d4ed8;
    max-width: 220px;
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.sales-empty {
    padding: 20px;
    border-radius: 14px;
    background: #f8fafc;
    border: 1px dashed #cbd5e1;
    text-align: center;
    color: #64748b;
}

.sales-error {
    padding: 14px 16px;
    border-radius: 14px;
    background: #fee2e2;
    color: #991b1b;
    font-weight: 600;
}

@media (max-width: 900px) {
    .sales-module__grid {
        grid-template-columns: 1fr;
    }
}
</style>