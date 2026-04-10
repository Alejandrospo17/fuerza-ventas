<template>
    <div class="lot-list">
        <div v-if="loading" class="empty-state">
            Cargando lotes...
        </div>

        <div v-else-if="lots.length === 0" class="empty-state">
            No hay lotes registrados.
        </div>

        <div v-else class="lot-list__grid">
            <article v-for="lot in lots" :key="lot.id" class="lot-card">
                <div class="lot-card__top">
                    <div>
                        <h4>{{ lot.name }}</h4>
                        <p>{{ lot.identifier }}</p>
                    </div>

                    <span class="status-badge" :class="lot.is_active ? 'is-active' : 'is-inactive'">
                        {{ lot.is_active ? 'Activo' : 'Inactivo' }}
                    </span>
                </div>

                <div class="lot-card__body">
                    <p>
                        <strong>Dirección:</strong>
                        {{ lot.address || 'Sin dirección registrada' }}
                    </p>

                    <p>
                        <strong>Vendedores:</strong>
                        {{ lot.vendors_count ?? 0 }}
                    </p>
                </div>

                <div class="lot-card__actions">
                    <button type="button" class="action-btn edit" @click="$emit('edit', lot)">
                        Editar
                    </button>

                    <button type="button" class="action-btn delete" @click="$emit('delete', lot)">
                        Eliminar
                    </button>
                </div>
            </article>
        </div>
    </div>
</template>

<script setup>
defineProps({
    lots: {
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
.lot-list__grid {
    display: grid;
    grid-template-columns: repeat(2, minmax(0, 1fr));
    gap: 16px;
}

.lot-card {
    background: #ffffff;
    border: 1px solid #e2e8f0;
    border-radius: 20px;
    padding: 18px;
    box-shadow: 0 8px 28px rgba(15, 23, 42, 0.06);
    display: grid;
    gap: 16px;
}

.lot-card__top {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 14px;
}

.lot-card__top h4 {
    font-size: 18px;
    color: #0f172a;
    margin-bottom: 4px;
}

.lot-card__top p {
    color: #64748b;
    font-size: 13px;
}

.lot-card__body {
    display: grid;
    gap: 8px;
}

.lot-card__body p {
    color: #475569;
    font-size: 14px;
    line-height: 1.7;
}

.status-badge {
    display: inline-flex;
    align-items: center;
    justify-content: center;
    min-height: 34px;
    padding: 0 12px;
    border-radius: 999px;
    font-size: 12px;
    font-weight: 700;
    white-space: nowrap;
}

.status-badge.is-active {
    background: #dcfce7;
    color: #166534;
}

.status-badge.is-inactive {
    background: #fee2e2;
    color: #991b1b;
}

.lot-card__actions {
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
    .lot-list__grid {
        grid-template-columns: 1fr;
    }
}
</style>