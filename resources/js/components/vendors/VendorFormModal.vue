<template>
    <div v-if="show" class="modal-overlay" @click.self="$emit('close')">
        <div class="modal-box">
            <div class="modal-head">
                <div>
                    <h3>{{ vendor ? 'Editar vendedor' : 'Nuevo vendedor' }}</h3>
                    <p>Captura la información principal del vendedor.</p>
                </div>

                <button type="button" class="modal-close" @click="$emit('close')">
                    ✕
                </button>
            </div>

            <form class="modal-form" @submit.prevent="submitForm">
                <div class="form-group">
                    <label for="name">Nombre</label>
                    <input id="name" v-model="form.name" type="text" />
                    <small v-if="errors.name">{{ errors.name[0] }}</small>
                </div>

                <div class="form-group">
                    <label for="username">Username</label>
                    <input id="username" v-model="form.username" type="text" />
                    <small v-if="errors.username">{{ errors.username[0] }}</small>
                </div>

                <div class="form-group">
                    <label for="email">Correo</label>
                    <input id="email" v-model="form.email" type="email" />
                    <small v-if="errors.email">{{ errors.email[0] }}</small>
                </div>

                <div class="form-group">
                    <label for="phone">Teléfono</label>
                    <input id="phone" v-model="form.phone" type="text" />
                    <small v-if="errors.phone">{{ errors.phone[0] }}</small>
                </div>

                <div class="form-group form-group--full">
                    <label for="website">Sitio web</label>
                    <input id="website" v-model="form.website" type="text" />
                    <small v-if="errors.website">{{ errors.website[0] }}</small>
                </div>

                <div class="form-group form-group--full">
                    <label for="lot_id">Lote</label>
                    <select id="lot_id" v-model="form.lot_id">
                        <option value="">Selecciona un lote</option>
                        <option v-for="lot in lots" :key="lot.id" :value="lot.id">
                            {{ lot.name }}
                        </option>
                    </select>
                    <small v-if="errors.lot_id">{{ errors.lot_id[0] }}</small>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn btn-light" @click="$emit('close')">
                        Cancelar
                    </button>

                    <button type="submit" class="btn btn-primary" :disabled="saving">
                        {{ saving ? 'Guardando...' : 'Guardar vendedor' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</template>

<script setup>
import { reactive, watch } from 'vue';

const props = defineProps({
    show: {
        type: Boolean,
        default: false,
    },
    vendor: {
        type: Object,
        default: null,
    },
    lots: {
        type: Array,
        default: () => [],
    },
    saving: {
        type: Boolean,
        default: false,
    },
    errors: {
        type: Object,
        default: () => ({}),
    },
});

const emit = defineEmits(['close', 'submit']);

const form = reactive({
    name: '',
    username: '',
    email: '',
    phone: '',
    website: '',
    lot_id: '',
});

const fillForm = () => {
    form.name = props.vendor?.name ?? '';
    form.username = props.vendor?.username ?? '';
    form.email = props.vendor?.email ?? '';
    form.phone = props.vendor?.phone ?? '';
    form.website = props.vendor?.website ?? '';
    form.lot_id = props.vendor?.lot_id ?? '';
};

watch(
    () => [props.show, props.vendor],
    () => {
        if (props.show) {
            fillForm();
        }
    },
    { immediate: true }
);

const normalizeText = (value) => {
    if (value === null || value === undefined) {
        return null;
    }

    const cleanValue = String(value).trim();
    return cleanValue === '' ? null : cleanValue;
};

const submitForm = () => {
    emit('submit', {
        name: (form.name ?? '').trim(),
        username: normalizeText(form.username),
        email: normalizeText(form.email),
        phone: normalizeText(form.phone),
        website: normalizeText(form.website),
        lot_id: form.lot_id === '' || form.lot_id === null ? null : Number(form.lot_id),
    });
};
</script>

<style scoped>
.modal-overlay {
    position: fixed;
    inset: 0;
    background: rgba(15, 23, 42, 0.45);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
    z-index: 999;
}

.modal-box {
    width: 100%;
    max-width: 760px;
    background: #ffffff;
    border-radius: 22px;
    box-shadow: 0 20px 60px rgba(15, 23, 42, 0.2);
    overflow: hidden;
}

.modal-head {
    padding: 22px 24px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
}

.modal-head h3 {
    font-size: 24px;
    color: #0f172a;
    margin-bottom: 6px;
}

.modal-head p {
    font-size: 14px;
    color: #64748b;
}

.modal-close {
    width: 40px;
    height: 40px;
    border: none;
    border-radius: 12px;
    background: #f8fafc;
    cursor: pointer;
    font-size: 16px;
}

.modal-form {
    padding: 24px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 16px;
}

.form-group {
    display: grid;
    gap: 8px;
}

.form-group--full {
    grid-column: 1 / -1;
}

.form-group label {
    font-size: 14px;
    font-weight: 700;
    color: #334155;
}

.form-group input,
.form-group select {
    width: 100%;
    border: 1px solid #dbe3ee;
    border-radius: 12px;
    padding: 12px 14px;
    font-size: 14px;
    outline: none;
    transition: .2s ease;
    background: #ffffff;
}

.form-group input:focus,
.form-group select:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.form-group small {
    color: #dc2626;
    font-size: 12px;
    font-weight: 600;
}

.modal-actions {
    grid-column: 1 / -1;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 8px;
}

.btn {
    min-height: 44px;
    padding: 0 16px;
    border: none;
    border-radius: 12px;
    font-weight: 700;
    cursor: pointer;
}

.btn:disabled {
    opacity: .7;
    cursor: not-allowed;
}

.btn-light {
    background: #f1f5f9;
    color: #0f172a;
}

.btn-primary {
    background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
    color: #ffffff;
}

@media (max-width: 640px) {
    .modal-form {
        grid-template-columns: 1fr;
    }
}
</style>