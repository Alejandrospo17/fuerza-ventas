<template>
    <Teleport to="body">
        <div v-if="show" class="modal-overlay" @click.self="handleClose">
            <div ref="modalRef" class="modal-box" role="dialog" aria-modal="true" aria-labelledby="vendor-modal-title">
                <div class="modal-head">
                    <div class="modal-head__content">
                        <div class="modal-badge">
                            {{ vendor ? 'Edición' : 'Nuevo registro' }}
                        </div>

                        <h3 id="vendor-modal-title">
                            {{ vendor ? 'Editar vendedor' : 'Nuevo vendedor' }}
                        </h3>

                        <p>Captura la información principal del vendedor.</p>
                    </div>

                    <button type="button" class="modal-close" @click="handleClose" :disabled="saving"
                        aria-label="Cerrar modal">
                        ✕
                    </button>
                </div>

                <form class="modal-form" @submit.prevent="submitForm">
                    <div class="form-group">
                        <label for="name">Nombre</label>
                        <input id="name" ref="nameInputRef" v-model="form.name" type="text" :disabled="saving"
                            maxlength="150" placeholder="Ej. Alejandro Sevilla" />
                        <small v-if="errors.name">{{ errors.name[0] }}</small>
                    </div>

                    <div class="form-group">
                        <label for="username">Username</label>
                        <input id="username" v-model="form.username" type="text" :disabled="saving" maxlength="150"
                            placeholder="Ej. alejandrosevilla" />
                        <small v-if="errors.username">{{ errors.username[0] }}</small>
                    </div>

                    <div class="form-group">
                        <label for="email">Correo</label>
                        <input id="email" v-model="form.email" type="email" :disabled="saving" maxlength="150"
                            placeholder="Ej. correo@dominio.com" />
                        <small v-if="errors.email">{{ errors.email[0] }}</small>
                    </div>

                    <div class="form-group">
                        <label for="phone">Teléfono</label>
                        <input id="phone" v-model="form.phone" type="text" :disabled="saving" maxlength="100"
                            placeholder="Ej. 5512345678" />
                        <small v-if="errors.phone">{{ errors.phone[0] }}</small>
                    </div>

                    <div class="form-group form-group--full">
                        <label for="website">Sitio web</label>
                        <input id="website" v-model="form.website" type="text" :disabled="saving" maxlength="150"
                            placeholder="Ej. midominio.com" />
                        <small v-if="errors.website">{{ errors.website[0] }}</small>
                    </div>

                    <div class="form-group form-group--full">
                        <label for="lot_id">Lote</label>
                        <select id="lot_id" v-model="form.lot_id" :disabled="saving">
                            <option value="">Selecciona un lote</option>
                            <option v-for="lot in lots" :key="lot.id" :value="lot.id">
                                {{ lot.name }}
                            </option>
                        </select>
                        <small v-if="errors.lot_id">{{ errors.lot_id[0] }}</small>
                    </div>

                    <div class="info-card">
                        <div>
                            <span class="info-card__label">Información del registro</span>
                            <p class="info-card__text">
                                <!-- Los campos username, correo, teléfono y sitio web son opcionales.
                                El lote sí es obligatorio para guardar el vendedor. -->
                            </p>
                        </div>
                    </div>

                    <div class="modal-actions">
                        <button type="button" class="btn btn-light" @click="handleClose" :disabled="saving">
                            Cancelar
                        </button>

                        <button type="submit" class="btn btn-primary" :disabled="saving">
                            <span v-if="saving" class="btn-spinner"></span>
                            {{ saving ? 'Guardando...' : 'Guardar vendedor' }}
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </Teleport>
</template>

<script setup>
import { nextTick, onBeforeUnmount, reactive, ref, watch } from 'vue';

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

const modalRef = ref(null);
const nameInputRef = ref(null);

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

const focusFirstInput = async () => {
    await nextTick();
    nameInputRef.value?.focus();
};

const handleClose = () => {
    if (props.saving) {
        return;
    }

    emit('close');
};

const handleKeydown = (event) => {
    if (event.key === 'Escape' && props.show && !props.saving) {
        emit('close');
    }
};

watch(
    () => [props.show, props.vendor],
    async () => {
        if (props.show) {
            fillForm();
            await focusFirstInput();
            document.addEventListener('keydown', handleKeydown);
            document.body.style.overflow = 'hidden';
        } else {
            document.removeEventListener('keydown', handleKeydown);
            document.body.style.overflow = '';
        }
    },
    { immediate: true }
);

onBeforeUnmount(() => {
    document.removeEventListener('keydown', handleKeydown);
    document.body.style.overflow = '';
});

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
    background: rgba(15, 23, 42, 0.52);
    backdrop-filter: blur(6px);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 24px;
    z-index: 999;
}

.modal-box {
    width: 100%;
    max-width: 760px;
    max-height: calc(100vh - 48px);
    overflow: auto;
    background: linear-gradient(180deg, #ffffff 0%, #fbfdff 100%);
    border: 1px solid #dbe6f3;
    border-radius: 24px;
    box-shadow: 0 24px 60px rgba(15, 23, 42, 0.18);
}

.modal-head {
    padding: 24px 24px 18px;
    border-bottom: 1px solid #e2e8f0;
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    gap: 16px;
}

.modal-head__content {
    display: grid;
    gap: 8px;
}

.modal-badge {
    width: fit-content;
    min-height: 30px;
    padding: 0 12px;
    border-radius: 999px;
    background: #eff6ff;
    color: #1d4ed8;
    border: 1px solid #bfdbfe;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    font-size: 12px;
    font-weight: 800;
}

.modal-head h3 {
    font-size: 28px;
    color: #0f172a;
    line-height: 1.1;
}

.modal-head p {
    font-size: 14px;
    color: #64748b;
    line-height: 1.7;
}

.modal-close {
    width: 42px;
    height: 42px;
    border: none;
    border-radius: 14px;
    background: #f8fafc;
    color: #334155;
    cursor: pointer;
    font-size: 16px;
    flex-shrink: 0;
    transition: .2s ease;
}

.modal-close:hover:not(:disabled) {
    background: #eef2f7;
    transform: translateY(-1px);
}

.modal-close:disabled {
    opacity: .6;
    cursor: not-allowed;
}

.modal-form {
    padding: 22px 24px 24px;
    display: grid;
    grid-template-columns: 1fr 1fr;
    gap: 18px;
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
    font-weight: 800;
    color: #334155;
}

.form-group input,
.form-group select {
    width: 100%;
    border: 1px solid #dbe3ee;
    border-radius: 14px;
    padding: 13px 14px;
    font-size: 14px;
    outline: none;
    transition: .2s ease;
    background: #ffffff;
    color: #0f172a;
}

.form-group input:focus,
.form-group select:focus {
    border-color: #2563eb;
    box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.10);
}

.form-group input:disabled,
.form-group select:disabled {
    background: #f8fafc;
    cursor: not-allowed;
}

.form-group small {
    color: #dc2626;
    font-size: 12px;
    font-weight: 700;
}

.info-card {
    grid-column: 1 / -1;
    padding: 16px 18px;
    border-radius: 18px;
    background: #f8fbff;
    border: 1px solid #dbeafe;
}

.info-card__label {
    display: block;
    font-size: 14px;
    font-weight: 800;
    color: #0f172a;
    margin-bottom: 4px;
}

.info-card__text {
    font-size: 13px;
    color: #64748b;
    line-height: 1.6;
}

.modal-actions {
    grid-column: 1 / -1;
    display: flex;
    justify-content: flex-end;
    gap: 10px;
    margin-top: 4px;
    padding-top: 4px;
}

.btn {
    min-height: 46px;
    padding: 0 18px;
    border: none;
    border-radius: 14px;
    font-weight: 800;
    cursor: pointer;
    transition: .2s ease;
    display: inline-flex;
    align-items: center;
    justify-content: center;
    gap: 10px;
}

.btn:hover:not(:disabled) {
    transform: translateY(-1px);
}

.btn:disabled {
    opacity: .7;
    cursor: not-allowed;
}

.btn-light {
    background: #f1f5f9;
    color: #0f172a;
    border: 1px solid #e2e8f0;
}

.btn-primary {
    background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);
    color: #ffffff;
}

.btn-spinner {
    width: 16px;
    height: 16px;
    border: 2px solid rgba(255, 255, 255, 0.35);
    border-top-color: #ffffff;
    border-radius: 999px;
    animation: spin .7s linear infinite;
}

@keyframes spin {
    to {
        transform: rotate(360deg);
    }
}

@media (max-width: 700px) {
    .modal-overlay {
        padding: 14px;
    }

    .modal-head,
    .modal-form {
        padding-left: 18px;
        padding-right: 18px;
    }

    .modal-head h3 {
        font-size: 24px;
    }

    .modal-form {
        grid-template-columns: 1fr;
    }

    .form-group--full {
        grid-column: auto;
    }

    .modal-actions {
        flex-direction: column-reverse;
    }

    .btn {
        width: 100%;
    }
}
</style>