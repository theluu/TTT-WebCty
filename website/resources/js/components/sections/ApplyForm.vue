<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import { useT } from '../../lib/i18n';
import { useLinks } from '../../lib/links';
import { tick } from '../../data/svgs';

const props = defineProps({ data: { type: Object, required: true }, jobId: { type: Number, default: null } });
const page = usePage();
const t = useT();
const { href } = useLinks();
const done = ref(false);
const who = ref('');
const clientError = ref('');
const fileInput = ref(null);

const form = useForm({
    full_name: '',
    email: '',
    job_id: props.jobId ?? '',
    cv: null,
    portfolio_url: '',
    consent: false,
    website: '',
});
let startedAt = 0;
onMounted(() => (startedAt = Date.now()));

function onFile(e) {
    form.cv = e.target.files[0] ?? null;
}
function submit() {
    clientError.value = '';
    if (!form.full_name.trim() || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(form.email.trim()) || !form.consent) {
        clientError.value = t('Please add your name, a valid email and accept the Privacy Policy.');
        return;
    }
    if (form.cv && form.cv.size > 5 * 1024 * 1024) {
        clientError.value = t('The CV must not be larger than 5 MB.');
        return;
    }
    form.transform((d) => ({ ...d, elapsed_ms: Date.now() - startedAt })).post(page.props.routes['forms.apply'], {
        preserveScroll: true,
        forceFormData: true,
        onSuccess: () => {
            who.value = form.full_name.trim().split(' ')[0];
            done.value = true;
            form.reset();
            if (fileInput.value) fileInput.value.value = '';
        },
    });
}
</script>

<template>
<section :class="data.theme || 'bl'" id="apply">
        <div class="w">
            <div class="formcard wh" style="max-width: 760px; margin: 0 auto">
                <form v-if="!done" novalidate @submit.prevent="submit">
                    <h2 style="font-size: 26px">{{ data.heading }}</h2>
                    <p v-if="data.lead" class="fine" style="margin: 0 0 18px">{{ data.lead }}</p>
                    <div class="hp" aria-hidden="true">
                        <label for="a-website">Website</label>
                        <input id="a-website" v-model="form.website" type="text" tabindex="-1" autocomplete="off" />
                    </div>
                    <div class="row">
                        <div class="f">
                            <label class="l" for="a-name">{{ t('Full name') }}</label>
                            <input id="a-name" v-model="form.full_name" type="text" autocomplete="name" required />
                            <span v-if="form.errors.full_name" class="fe">{{ form.errors.full_name }}</span>
                        </div>
                        <div class="f">
                            <label class="l" for="a-email">{{ t('Email') }}</label>
                            <input id="a-email" v-model="form.email" type="email" autocomplete="email" required />
                            <span v-if="form.errors.email" class="fe">{{ form.errors.email }}</span>
                        </div>
                    </div>
                    <div class="f">
                        <label class="l" for="a-role">{{ t('Position') }}</label>
                        <select id="a-role" v-model="form.job_id">
                            <option value="">{{ t('General application') }}</option>
                            <option v-for="j in data.jobs" :key="j.id" :value="j.id">{{ j.title }}</option>
                        </select>
                        <span v-if="form.errors.job_id" class="fe">{{ form.errors.job_id }}</span>
                    </div>
                    <div class="f">
                        <label class="l" for="a-cv">CV <em>({{ t('optional') }} · PDF, DOC, DOCX · ≤ 5 MB)</em></label>
                        <input id="a-cv" ref="fileInput" type="file" accept=".pdf,.doc,.docx" @change="onFile" />
                        <span v-if="form.errors.cv" class="fe">{{ form.errors.cv }}</span>
                    </div>
                    <div class="f">
                        <label class="l" for="a-url">{{ t('LinkedIn or portfolio') }} <em>({{ t('optional') }})</em></label>
                        <input id="a-url" v-model="form.portfolio_url" type="url" placeholder="https://" />
                        <span v-if="form.errors.portfolio_url" class="fe">{{ form.errors.portfolio_url }}</span>
                    </div>
                    <label class="ck"
                        ><input v-model="form.consent" type="checkbox" required /><span
                            >{{ t('I agree to the processing of my information in accordance with the') }}
                            <a :href="href('privacy')" style="text-decoration: underline">{{ t('Privacy Policy') }}</a>.</span
                        ></label
                    >
                    <span v-if="form.errors.consent" class="fe">{{ form.errors.consent }}</span>
                    <button class="btn submit" type="submit" :disabled="form.processing">{{ t('Submit application') }}</button>
                    <p class="err" role="alert">{{ clientError || form.errors.form || (form.hasErrors ? t('Please check the highlighted fields.') : '') }}</p>
                </form>
                <div v-else class="done show" role="status">
                    <div class="tick2"><span style="display: contents" v-html="tick" /></div>
                    <h2>{{ t('Thank you, :name.', { name: who }) }}</h2>
                    <p class="lead" style="margin: 0 auto">{{ data.success || t('We have received your application.') }}</p>
                </div>
            </div>
        </div>
    </section>
</template>
