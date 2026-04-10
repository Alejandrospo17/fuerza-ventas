<template>
    <section class="vendor-section">
        <div class="vendor-section__header">
            <div>
                <h3>Gestión de vendedores</h3>
                <p>Consulta, registra, edita, elimina e importa vendedores.</p>
            </div>

            <div class="vendor-section__actions">
                <button type="button" class="btn btn-primary" @click="openCreateModal">
                    Nuevo vendedor
                </button>

                <button type="button" class="btn btn-secondary" @click="loadData" :disabled="loading">
                    {{ loading ? 'Cargando...' : 'Recargar' }}
                </button>
            </div>
        </div>

        <div class="import-box">
            <div class="import-box__content">
                <div>
                    <h4>Importar vendedores desde API</h4>
                    <p>Selecciona un lote y ejecuta la importación de vendedores.</p>
                </div>

                <div class="import-box__actions">
                    <select v-model="selectedImportLotId" class="form-select form-select--grow">
                        <option value="">Selecciona un lote</option>
                        <option v-for="lot in lots" :key="lot.id" :value="lot.id">
                            {{ lot.name }}
                        </option>
                    </select>

                    <button type="button" class="btn btn-import btn-fixed" @click="importVendors"
                        :disabled="importing || !selectedImportLotId">
                        {{ importing ? 'Importando...' : 'Importar' }}
                    </button>
                </div>
            </div>
        </div>

        <div class="filters-box">
            <div class="filters-box__header">
                <div>
                    <h4>Buscador y filtros</h4>
                    <p>Filtra vendedores por texto o por lote.</p>
                </div>

                <button v-if="hasActiveFilters" type="button" class="btn btn-light btn-fixed" @click="clearFilters">
                    Limpiar filtros
                </button>
            </div>

            <div class="filters-grid">
                <div class="form-group">
                    <label for="vendor-search">Buscar</label>
                    <input id="vendor-search" v-model="searchTerm" type="text" class="form-input"
                        placeholder="Nombre, username, correo, teléfono, sitio..." />
                </div>

                <div class="form-group">
                    <label for="vendor-filter-lot">Lote</label>
                    <select id="vendor-filter-lot" v-model="selectedFilterLotId" class="form-select">
                        <option value="">Todos los lotes</option>
                        <option v-for="lot in lots" :key="lot.id" :value="String(lot.id)">
                            {{ lot.name }}
                        </option>
                    </select>
                </div>
            </div>

            <div class="filters-summary">
                Mostrando <strong>{{ filteredVendors.length }}</strong> de <strong>{{ vendors.length }}</strong>
                vendedores.
            </div>
        </div>

        <div v-if="errorMessage" class="alert alert-error">
            {{ errorMessage }}
        </div>

        <VendorList v-if="loading || filteredVendors.length > 0" :vendors="filteredVendors" :loading="loading"
            @edit="openEditModal" @delete="deleteVendor" />

        <div v-else class="empty-state">
            No se encontraron vendedores con los filtros aplicados.
        </div>

        <VendorFormModal :show="showModal" :vendor="selectedVendor" :lots="lots" :saving="saving" :errors="formErrors"
            @close="closeModal" @submit="saveVendor" />
    </section>
</template>

<script setup>
import { computed, onMounted, ref } from 'vue';
import Swal from 'sweetalert2';
import VendorList from './VendorList.vue';
import VendorFormModal from './VendorFormModal.vue';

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
        default: '',
    },
});

const vendors = ref([]);
const lots = ref([]);
const loading = ref(false);
const saving = ref(false);
const importing = ref(false);
const showModal = ref(false);
const selectedVendor = ref(null);
const selectedImportLotId = ref('');
const selectedFilterLotId = ref('');
const searchTerm = ref('');
const formErrors = ref({});
const errorMessage = ref('');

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
    return searchTerm.value.trim() !== '' || selectedFilterLotId.value !== '';
});

const filteredVendors = computed(() => {
    const normalizedSearch = normalizeSearchValue(searchTerm.value);

    return vendors.value.filter((vendor) => {
        const matchesSearch = normalizedSearch === '' || [
            vendor.name,
            vendor.username,
            vendor.email,
            vendor.phone,
            vendor.website,
            vendor.external_id,
            vendor.lot?.name,
        ]
            .some((field) => normalizeSearchValue(field).includes(normalizedSearch));

        const matchesLot = selectedFilterLotId.value === ''
            || String(vendor.lot_id) === String(selectedFilterLotId.value);

        return matchesSearch && matchesLot;
    });
});

const clearFilters = () => {
    searchTerm.value = '';
    selectedFilterLotId.value = '';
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
};

const loadVendors = async () => {
    const response = await fetch(props.vendorsUrl, {
        headers: {
            Accept: 'application/json',
        },
    });

    const data = await parseJsonResponse(response);

    if (!response.ok) {
        throw new Error(data.message || 'No se pudieron cargar los vendedores.');
    }

    vendors.value = Array.isArray(data) ? data : (data.data ?? []);
};

const loadData = async () => {
    loading.value = true;
    resetMessages();

    try {
        await Promise.all([
            loadVendors(),
            loadLots(),
        ]);
    } catch (error) {
        errorMessage.value = error.message || 'Ocurrió un error al cargar la información.';
    } finally {
        loading.value = false;
    }
};

const openCreateModal = () => {
    resetMessages();
    formErrors.value = {};
    selectedVendor.value = null;
    showModal.value = true;
};

const openEditModal = (vendor) => {
    resetMessages();
    formErrors.value = {};
    selectedVendor.value = { ...vendor };
    showModal.value = true;
};

const closeModal = () => {
    showModal.value = false;
    selectedVendor.value = null;
    formErrors.value = {};
};

const saveVendor = async (formData) => {
    saving.value = true;
    formErrors.value = {};
    resetMessages();

    const isEditing = Boolean(selectedVendor.value?.id);
    const url = isEditing
        ? `${props.vendorsUrl}/${selectedVendor.value.id}`
        : props.vendorsUrl;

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
            throw new Error(data.message || 'No se pudo guardar el vendedor.');
        }

        closeModal();
        await loadVendors();

        await showSuccessAlert(
            isEditing ? 'Vendedor actualizado' : 'Vendedor creado',
            data.message || (isEditing
                ? 'El vendedor se actualizó correctamente.'
                : 'El vendedor se creó correctamente.')
        );
    } catch (error) {
        await showErrorAlert(
            'Error',
            error.message || 'Ocurrió un error al guardar el vendedor.'
        );
    } finally {
        saving.value = false;
    }
};

const deleteVendor = async (vendor) => {
    resetMessages();

    const result = await Swal.fire({
        title: '¿Eliminar vendedor?',
        text: `Se eliminará el vendedor "${vendor.name}". Esta acción no se puede deshacer.`,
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
        const response = await fetch(`${props.vendorsUrl}/${vendor.id}`, {
            method: 'DELETE',
            headers: {
                Accept: 'application/json',
            },
        });

        const data = await parseJsonResponse(response);

        if (!response.ok) {
            throw new Error(data.message || 'No se pudo eliminar el vendedor.');
        }

        await loadVendors();

        await showSuccessAlert(
            'Vendedor eliminado',
            data.message || 'El vendedor se eliminó correctamente.'
        );
    } catch (error) {
        await showErrorAlert(
            'Error',
            error.message || 'Ocurrió un error al eliminar el vendedor.'
        );
    }
};

const importVendors = async () => {
    if (!selectedImportLotId.value) {
        await Swal.fire({
            icon: 'warning',
            title: 'Selecciona un lote',
            text: 'Debes seleccionar un lote para importar vendedores.',
            confirmButtonText: 'Aceptar',
            confirmButtonColor: '#2563eb',
        });
        return;
    }

    importing.value = true;
    resetMessages();

    try {
        const response = await fetch(props.importUrl, {
            method: 'POST',
            headers: {
                Accept: 'application/json',
                'Content-Type': 'application/json',
            },
            body: JSON.stringify({
                lot_id: Number(selectedImportLotId.value),
            }),
        });

        const data = await parseJsonResponse(response);

        if (response.status === 422) {
            await showValidationAlert(data.message || 'Revisa la información enviada.', data.errors ?? {});
            return;
        }

        if (!response.ok) {
            throw new Error(data.message || 'No se pudo importar la información.');
        }

        await loadVendors();

        await showSuccessAlert(
            'Importación completada',
            data.message || 'Los vendedores se importaron correctamente.'
        );
    } catch (error) {
        await showErrorAlert(
            'Error',
            error.message || 'Ocurrió un error al importar vendedores.'
        );
    } finally {
        importing.value = false;
    }
};

onMounted(() => {
    loadData();
});
</script>

<style scoped>
.vendor-section {
    display: grid;
    gap: 18px;
}

.vendor-section__header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}

.vendor-section__header h3 {
    font-size: 24px;
    color: #0f172a;
    margin-bottom: 6px;
}

.vendor-section__header p {
    color: #64748b;
    font-size: 14px;
}

.vendor-section__actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
}

.import-box,
.filters-box {
    padding: 18px;
    border-radius: 18px;
    background: #f8fbff;
    border: 1px solid #dbeafe;
}

.import-box__content,
.filters-box__header {
    display: flex;
    align-items: end;
    justify-content: space-between;
    gap: 16px;
    flex-wrap: wrap;
}

.import-box h4,
.filters-box h4 {
    font-size: 18px;
    color: #0f172a;
    margin-bottom: 6px;
}

.import-box p,
.filters-box p {
    color: #64748b;
    font-size: 14px;
}

.import-box__actions {
    display: flex;
    gap: 10px;
    flex-wrap: nowrap;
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

.btn-import {
    color: #ffffff;
    background: linear-gradient(135deg, #0f766e 0%, #0ea5e9 100%);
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

.vendor-section__actions {
    display: flex;
    gap: 10px;
    flex-wrap: wrap;
    justify-content: flex-end;
}

.import-box__actions {
    display: flex;
    gap: 10px;
    flex-wrap: nowrap;
    align-items: center;
}

.form-select--grow {
    flex: 1 1 260px;
    min-width: 220px;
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

    .vendor-section__actions,
    .import-box__actions,
    .filters-box__header {
        width: 100%;
    }

    .vendor-section__actions .btn,
    .import-box__actions .btn,
    .filters-box__header .btn {
        flex: 1 1 100%;
    }

    .form-select--grow {
        flex: 1 1 100%;
        min-width: 100%;
    }
}

@media (max-width: 900px) {
    .filters-grid {
        grid-template-columns: 1fr;
    }
}
</style>