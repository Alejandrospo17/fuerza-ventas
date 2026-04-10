<template>
    <div class="vendor-list">
        <div v-if="loading" class="empty-state">
            Cargando vendedores...
        </div>

        <div v-else-if="vendors.length === 0" class="empty-state">
            No hay vendedores registrados.
        </div>

        <div v-else class="vendor-list__grid">
            <article v-for="vendor in vendors" :key="vendor.id" class="vendor-card">
                <div class="vendor-card__top">
                    <div>
                        <h4>{{ vendor.name }}</h4>
                        <p>{{ vendor.username || 'Sin username' }}</p>
                    </div>

                    <span class="vendor-lot">
                        {{ vendor.lot?.name ?? 'Sin lote' }}
                    </span>
                </div>

                <div class="vendor-card__body">
                    <p>
                        <strong>Correo:</strong>
                        {{ vendor.email || 'Sin correo' }}
                    </p>

                    <p>
                        <strong>Teléfono:</strong>
                        {{ vendor.phone || 'Sin teléfono' }}
                    </p>

                    <p>
                        <strong>Sitio web:</strong>
                        {{ vendor.website || 'Sin sitio web' }}
                    </p>

                    <p v-if="vendor.external_id">
                        <strong>ID externo:</strong>
                        {{ vendor.external_id }}
                    </p>

                    <p v-if="vendor.imported_at">
                        <strong>Importado:</strong>
                        {{ vendor.imported_at }}
                    </p>
                </div>

                <div class="vendor-card__actions">
                    <button type="button" class="action-btn edit" @click="$emit('edit', vendor)">
                        Editar
                    </button>

                    <button type="button" class="action-btn delete" @click="$emit('delete', vendor)">
                        Eliminar
                    </button>
                </div>
            </article>
        </div>
    </div>
</template>

<script setup>
defineProps({
    vendors: {
        type: Array,
        default: () => [],
    },
    loading: {
        type: Boolean,
        default: false,
    },
});

defineEmits(['edit', 'delete']);
</script>

<style scoped>
.vendor-list__grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.vendor-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 18px;
    box-shadow: 0 8px 28px rgba(15, 23, 42, 0.06);
    display: grid;
    gap: 16px;
}

.vendor-card__top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px;
}

.vendor-card__top h4 {
    font-size: 18px;
    color: #0f172a;
    margin-bottom: 4px;
}

.vendor-card__top p {
    color: #64748b;
    font-size: 13px;
    word-break: break-word;
}

.vendor-card__body {
    display: grid;
    gap: 8px;
}

.vendor-card__body p {
    color: #475569;
    font-size: 14px;
    line-height: 1.7;
    word-break: break-word;
}

.vendor-lot {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 34px;
    padding: 0 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
    background: #eff6ff;
    color: #1d4ed8;
}

.vendor-card__actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.action-btn {
    min-height: 40px;
    padding: 0 14px;
    border: none;
    border-radius: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s ease;
}

.action-btn:hover {
    transform: translateY(-1px);
}

.action-btn.edit {
    background: #eff6ff;
    color: #1d4ed8;
}

.action-btn.delete {
    background: #fee2e2;
    color: #991b1b;
}

.empty-state {
    padding: 24px;
    border-radius: 16px;
    background: #f8fafc;
    border: 1px dashed #cbd5e1;
    text-align: center;
    color: #64748b;
}

@media (max-width: 900px) {
    .vendor-list__grid {
        grid-template-columns: 1fr;
    }
}
</style>