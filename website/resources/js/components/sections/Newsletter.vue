<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import { useT } from '../../lib/i18n';

defineProps({ data: { type: Object, required: true } });
const page = usePage();
const t = useT();
const done = ref(false);
const input = ref(null);
const form = useForm({ email: '', website: '' });
let startedAt = 0;
onMounted(() => (startedAt = Date.now()));

function submit() {
    if (!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(form.email.trim())) {
        input.value?.focus();
        return;
    }
    form.transform((d) => ({ ...d, elapsed_ms: Date.now() - startedAt })).post(page.props.routes['forms.subscribe'], {
        preserveScroll: true,
        onSuccess: () => {
            done.value = true;
            form.reset();
        },
    });
}
</script>

<template>
<section :class="data.theme || 'bl'">
        <div class="w nl">
            <div>
                <h2>{{ data.heading }}</h2>
                <p v-if="data.lead" class="lead">{{ data.lead }}</p>
            </div>
            <div>
                <form v-if="!done" class="nf" novalidate @submit.prevent="submit">
                    <div class="hp" aria-hidden="true"><input v-model="form.website" type="text" tabindex="-1" autocomplete="off" /></div>
                    <input ref="input" v-model="form.email" type="email" :placeholder="t('Work email')" :aria-label="t('Work email')" autocomplete="email" />
                    <button class="btn" style="background: var(--yellow); border-color: var(--yellow); color: #0a1a3a" type="submit" :disabled="form.processing">
                        {{ t('Subscribe') }}
                    </button>
                </form>
                <p v-if="form.errors.email || form.errors.form" class="fe" style="color: var(--wn); margin-top: 8px">{{ form.errors.email || form.errors.form }}</p>
                <p class="nd" :class="{ show: done }" role="status">{{ data.success || t('Thank you. You’re on the list.') }}</p>
            </div>
        </div>
    </section>
</template>
