<template>
    <section class="lot-section">
        <div class="lot-section__header">
            <div>
                <h3>Gestión de lotes</h3>
                <p>Consulta, registra, edita y elimina lotes.</p>
            </div>

            <div class="lot-section__actions">
                <button type="button" class="btn btn-primary" @click="openCreateModal">
                    Nuevo lote
                </button>

                <button type="button" class="btn btn-secondary" @click="loadLots" :disabled="loading">
                    {{ loading ? 'Cargando...' : 'Recargar' }}
                </button>
            </div>
        </div>

        <div class="filters-box">
            <div class="filters-box__header">
                <div>
                    <h4>Buscador y filtros</h4>
                    <p>Filtra lotes por texto o por estatus.</p>
                </div>

                <button v-if="hasActiveFilters" type="button" class="btn btn-light btn-fixed" @click="clearFilters">
                    Limpiar filtros
                </button>
            </div>

            <div class="filters-grid">
                <div class="form-group">
                    <label for="lot-search">Buscar</label>
                    <input id="lot-search" v-model="searchTerm" type="text" class="form-input"
                        placeholder="Nombre, dirección o identificador..." />
                </div>

                <div class="form-group">
                    <label for="lot-status-filter">Estatus</label>
                    <select id="lot-status-filter" v-model="statusFilter" class="form-select">
                        <option value="all">Todos</option>
                        <option value="active">Activos</option>
                        <option value="inactive">Inactivos</option>
                    </select>
                </div>
            </div>

            <div class="filters-summary">
                Mostrando <strong>{{ filteredLots.length }}</strong> de <strong>{{ lots.length }}</strong> lotes.
            </div>
        </div>

        <div v-if="errorMessage" class="alert alert-error">
            {{ errorMessage }}
        </div>

        <LotList v-if="loading || filteredLots.length > 0" :lots="filteredLots" :loading="loading" @edit="openEditModal"
            @delete="deleteLot" />

        <div v-else class="empty-state">
            No se encontraron lotes con los filtros aplicados.
        </div>

        <LotFormModal :show="showModal" :lot="selectedLot" :saving="saving" :errors="formErrors" @close="closeModal"
            @submit="saveLot" />
    </section>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import Swal from 'sweetalert2';
import LotList from './LotList.vue';
import LotFormModal from './LotFormModal.vue';

const props = defineProps({
    lotsUrl: {
        type: String,
        required: true,
    },
});

const lots = ref([]);
const loading = ref(false);
const saving = ref(false);
const showModal = ref(false);
const selectedLot = ref(null);
const formErrors = ref({});
const errorMessage = ref('');
const searchTerm = ref('');
const statusFilter = ref('all');

const resetMessages = () => {
    errorMessage.value = '';
};

const parseJsonResponse = async (response) => {
    const contentType = response.headers.get('content-type') || '';

    if (contentType.includes('application/json')) {
        return await response.json();
    }

    return {};
};

const normalizeSearchValue = (value) => {
    return String(value ?? '')
        .toLowerCase()
        .trim();
};

const hasActiveFilters = computed(() => {
    return searchTerm.value.trim() !== '' || statusFilter.value !== 'all';
});

const filteredLots = computed(() => {
    const normalizedSearch = normalizeSearchValue(searchTerm.value);

    return lots.value.filter((lot) => {
        const matchesSearch = normalizedSearch === '' || [
            lot.name,
            lot.address,
            lot.identifier,
        ]
            .some((field) => normalizeSearchValue(field).includes(normalizedSearch));

        const matchesStatus = statusFilter.value === 'all'
            || (statusFilter.value === 'active' && Boolean(lot.is_active))
            || (statusFilter.value === 'inactive' && !Boolean(lot.is_active));

        return matchesSearch && matchesStatus;
    });
});

const clearFilters = () => {
    searchTerm.value = '';
    statusFilter.value = 'all';
};

const getValidationHtml = (errors = {}) => {
    const messages = Object.values(errors).flat();

    if (!messages.length) {
        return '<p>Revisa los campos del formulario.</p>';
    }

    return `
        <div style="text-align:left;">
            <p style="margin-bottom:10px;">Corrige los siguientes campos:</p>
            <ul style="margin:0; padding-left:18px;">
                ${messages.map(message => `<li>${message}</li>`).join('')}
            </ul>
        </div>
    `;
};

const showSuccessAlert = async (title, text) => {
    await Swal.fire({
        icon: 'success',
        title,
        text,
        confirmButtonText: 'Aceptar',
        confirmButtonColor: '#2563eb',
    });
};

const showErrorAlert = async (title, text) => {
    await Swal.fire({
        icon: 'error',
        title,
        text,
        confirmButtonText: 'Aceptar',
        confirmButtonColor: '#2563eb',
    });
};

const showValidationAlert = async (_message, errors = {}) => {
    await Swal.fire({
        icon: 'warning',
        title: 'Revisa el formulario',
        html: getValidationHtml(errors),
        confirmButtonText: 'Aceptar',
        confirmButtonColor: '#2563eb',
    });
};

const loadLots = async () => {
    loading.value = true;
    resetMessages();

    try {
        const response = await fetch(props.lotsUrl, {
            headers: {
                Accept: 'application/json',
            },
        });

        const data = await parseJsonResponse(response);

        if (!response.ok) {
            throw new Error(data.message || 'No se pudieron cargar los lotes.');
        }

        lots.value = Array.isArray(data) ? data : (data.data ?? []);
    } catch (error) {
        errorMessage.value = error.message || 'Ocurrió un error al obtener los lotes.';
    } finally {
        loading.value = false;
    }
};

const openCreateModal = () => {
    resetMessages();
    formErrors.value = {};
    selectedLot.value = null;
    showModal.value = true;
};

const openEditModal = (lot) => {
    resetMessages();
    formErrors.value = {};
    selectedLot.value = { ...lot };
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    selectedLot.value = null;
    formErrors.value = {};
};

const saveLot = async (formData) => {
    saving.value = true;
    formErrors.value = {};
    resetMessages();

    const isEditing = Boolean(selectedLot.value?.id);
    const url = isEditing
        ? `${props.lotsUrl}/${selectedLot.value.id}`
        : props.lotsUrl;

    const method = isEditing ? 'PUT' : 'POST';

    try {
        const response = await fetch(url, {
            method,
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify(formData),
        });

        const data = await parseJsonResponse(response);

        if (response.status === 422) {
            formErrors.value = data.errors ?? {};
            await showValidationAlert(data.message || 'Revisa los campos del formulario.', formErrors.value);
            return;
        }

        if (!response.ok) {
            throw new Error(data.message || 'No se pudo guardar el lote.');
        }

        closeModal();
        await loadLots();

        await showSuccessAlert(
            isEditing ? 'Lote actualizado' : 'Lote creado',
            data.message || (isEditing
                ? 'El lote se actualizó correctamente.'
                : 'El lote se creó correctamente.')
        );
    } catch (error) {
        await showErrorAlert(
            'Error',
            error.message || 'Ocurrió un error al guardar el lote.'
        );
    } finally {
        saving.value = false;
    }
};

const deleteLot = async (lot) => {
    resetMessages();

    const result = await Swal.fire({
        title: '¿Eliminar lote?',
        text: `Se eliminará el lote "${lot.name}". Esta acción no se puede deshacer.`,
        icon: 'warning',
        showCancelButton: true,
        confirmButtonText: 'Sí, eliminar',
        cancelButtonText: 'Cancelar',
        reverseButtons: true,
        focusCancel: true,
        confirmButtonColor: '#dc2626',
        cancelButtonColor: '#64748b',
    });

    if (!result.isConfirmed) {
        return;
    }

    try {
        const response = await fetch(`${props.lotsUrl}/${lot.id}`, {
            method: 'DELETE',
            headers: {
                Accept: 'application/json',
            },
        });

        const data = await parseJsonResponse(response);

        if (!response.ok) {
            throw new Error(data.message || 'No se pudo eliminar el lote.');
        }

        await loadLots();

        await showSuccessAlert(
            'Lote eliminado',
            data.message || 'El lote se eliminó correctamente.'
        );
    } catch (error) {
        await showErrorAlert(
            'Error',
            error.message || 'Ocurrió un error al eliminar el lote.'
        );
    }
};

onMounted(() => {
    loadLots();
});
</script>

<style scoped>
.lot-section {
    display: grid;
    gap: 18px;
}

.lot-section__header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}

.lot-section__header h3 {
    font-size: 24px;
    color: #0f172a;
    margin-bottom: 6px;
}

.lot-section__header p {
    color: #64748b;
    font-size: 14px;
}

.lot-section__actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.filters-box {
    padding: 18px;
    border-radius: 18px;
    background: #f8fbff;
    border: 1px solid #dbeafe;
}

.filters-box__header {
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}

.filters-box h4 {
    font-size: 18px;
    color: #0f172a;
    margin-bottom: 6px;
}

.filters-box p {
    color: #64748b;
    font-size: 14px;
}

.filters-grid {
    display: grid;
    grid-template-columns: 2fr 1fr;
    gap: 16px;
    margin-top: 16px;
}

.form-group {
    display: grid;
    gap: 8px;
}

.form-group label {
    font-size: 14px;
    font-weight: 700;
    color: #334155;
}

.form-input,
.form-select {
    width: 100%;
    min-height: 44px;
    padding: 0 14px;
    border: 1px solid #dbe3ee;
    border-radius: 12px;
    background: #ffffff;
    color: #0f172a;
    outline: none;
    transition: .2s ease;
}

.form-input:focus,
.form-select:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.filters-summary {
    margin-top: 14px;
    color: #475569;
    font-size: 14px;
}

.btn {
    min-height: 44px;
    padding: 0 16px;
    border: none;
    border-radius: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s ease;
}

.btn:hover {
    transform: translateY(-1px);
}

.btn:disabled {
    opacity: .7;
    cursor: not-allowed;
}

.btn-primary {
    color: #fff;
    background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
}

.btn-secondary {
    color: #0f172a;
    background: #eff6ff;
    border: 1px solid #dbeafe;
}

.btn-light {
    color: #0f172a;
    background: #ffffff;
    border: 1px solid #dbeafe;
}

.alert {
    padding: 14px 16px;
    border-radius: 14px;
    font-size: 14px;
    font-weight: 600;
}

.alert-error {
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

.lot-section__actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    justify-content: flex-end;
}

.btn-fixed {
    min-width: 150px;
    justify-content: center;
}

.btn {
    min-height: 44px;
    padding: 0 16px;
    border: none;
    border-radius: 12px;
    font-weight: 700;
    cursor: pointer;
    transition: .2s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    white-space: nowrap;
}

@media (max-width: 900px) {

    .lot-section__actions,
    .filters-box__header {
        width: 100%;
    }

    .lot-section__actions .btn,
    .filters-box__header .btn {
        flex: 1 1 100%;
    }
}

@media (max-width: 900px) {
    .filters-grid {
        grid-template-columns: 1fr;
    }
}
</style>