<template>
    <div v-if="show" class="modal-overlay" @click.self="$emit('close')">
        <div class="modal-box">
            <div class="modal-head">
                <div>
                    <h3>{{ lot ? 'Editar lote' : 'Nuevo lote' }}</h3>
                    <p>Captura la información principal del lote.</p>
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
                    <label for="identifier">Identificador</label>
                    <input id="identifier" v-model="form.identifier" type="text" />
                    <small v-if="errors.identifier">{{ errors.identifier[0] }}</small>
                </div>

                <div class="form-group form-group--full">
                    <label for="address">Dirección</label>
                    <textarea id="address" v-model="form.address" rows="3"></textarea>
                    <small v-if="errors.address">{{ errors.address[0] }}</small>
                </div>

                <div class="form-check">
                    <input id="is_active" v-model="form.is_active" type="checkbox" />
                    <label for="is_active">Lote activo</label>
                </div>

                <div class="modal-actions">
                    <button type="button" class="btn btn-light" @click="$emit('close')">
                        Cancelar
                    </button>

                    <button type="submit" class="btn btn-primary" :disabled="saving">
                        {{ saving ? 'Guardando...' : 'Guardar lote' }}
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
    lot: {
        type: Object,
        default: null,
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
    identifier: '',
    address: '',
    is_active: true,
});

const fillForm = () => {
    form.name = props.lot?.name ?? '';
    form.identifier = props.lot?.identifier ?? '';
    form.address = props.lot?.address ?? '';
    form.is_active = props.lot?.is_active ?? true;
};

watch(
    () => [props.show, props.lot],
    () => {
        if (props.show) {
            fillForm();
        }
    },
    { immediate: true }
);

const submitForm = () => {
    emit('submit', {
        name: form.name,
        identifier: form.identifier,
        address: form.address,
        is_active: form.is_active,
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
    max-width: 700px;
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

.form-group label,
.form-check label {
    font-size: 14px;
    font-weight: 700;
    color: #334155;
}

.form-group input,
.form-group textarea {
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
.form-group textarea:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.1);
}

.form-group small {
    color: #dc2626;
    font-size: 12px;
    font-weight: 600;
}

.form-check {
    grid-column: 1 / -1;
    display: flex;
    align-items: center;
    gap: 10px;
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