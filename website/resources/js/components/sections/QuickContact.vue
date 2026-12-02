<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import { onMounted, ref } from 'vue';
import { useT } from '../../lib/i18n';
import { useLinks } from '../../lib/links';

defineProps({ data: { type: Object, required: true } });
const page = usePage();
const t = useT();
const { href } = useLinks();
const done = ref(false);
const clientError = ref('');

const form = useForm({ full_name: '', email: '', service_interest: 'not_sure', message: '', consent: false, website: '', source_page: '' });

let startedAt = 0;
onMounted(() => {
    startedAt = Date.now();
    form.source_page = window.location.href.slice(0, 500);
});

function submit() {
    clientError.value = '';
    if (!form.full_name.trim() || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(form.email.trim()) || !form.consent) {
        clientError.value = t('Please add your name, a valid work email and accept the Privacy Policy.');
        return;
    }
    form.transform((d) => ({ ...d, elapsed_ms: Date.now() - startedAt })).post(page.props.routes['forms.contact'], {
        preserveScroll: true,
        onSuccess: () => {
            done.value = true;
            form.reset();
        },
    });
}
</script>

<template>
    <section :class="data.theme || 'wh'">
        <div class="w">
            <div id="quick-form" class="formcard" style="max-width: 760px; margin: 0 auto">
                <template v-if="!done">
                    <h2 style="font-size: 26px">{{ data.heading }}</h2>
                    <p v-if="data.lead" class="fine" style="margin: 0 0 18px">{{ data.lead }}</p>
                    <form novalidate @submit.prevent="submit">
                        <div class="hp" aria-hidden="true">
                            <label for="q-website">Website</label>
                            <input id="q-website" v-model="form.website" type="text" tabindex="-1" autocomplete="off" />
                        </div>
                        <div class="row">
                            <div class="f">
                                <label class="l" for="q-name">{{ t('Your full name') }} *</label>
                                <input id="q-name" v-model="form.full_name" type="text" autocomplete="name" required :aria-invalid="!!form.errors.full_name" />
                                <span v-if="form.errors.full_name" class="fe">{{ form.errors.full_name }}</span>
                            </div>
                            <div class="f">
                                <label class="l" for="q-email">{{ t('Your work email') }} *</label>
                                <input id="q-email" v-model="form.email" type="email" autocomplete="email" required :aria-invalid="!!form.errors.email" />
                                <span v-if="form.errors.email" class="fe">{{ form.errors.email }}</span>
                            </div>
                        </div>
                        <div class="f">
                            <label class="l" for="q-svc">{{ t('Service interest') }}</label>
                            <select id="q-svc" v-model="form.service_interest">
                                <option v-for="s in data.services" :key="s.slug" :value="s.slug">{{ s.title }}</option>
                                <option value="not_sure">{{ t('Not Sure Yet') }}</option>
                            </select>
                        </div>
                        <div class="f">
                            <label class="l" for="q-msg">{{ t('Project details') }} <em>({{ t('optional') }})</em></label>
                            <textarea id="q-msg" v-model="form.message" rows="3" maxlength="5000" :placeholder="t('Tell us about your goals, scope, challenges and relevant context.')" />
                        </div>
                        <label class="ck"
                            ><input v-model="form.consent" type="checkbox" required /><span
                                >{{ t('I agree to the processing of my information in accordance with the') }}
                                <a :href="href('privacy')" style="text-decoration: underline">{{ t('Privacy Policy') }}</a>.</span
                            ></label
                        >
                        <span v-if="form.errors.consent" class="fe">{{ form.errors.consent }}</span>
                        <button class="btn o submit" type="submit" :disabled="form.processing">{{ t('Get a Proposal') }}</button>
                        <p v-if="data.helper_link" class="fine" style="margin-top: 12px">
                            {{ data.helper }} <a :href="href('booking')" style="text-decoration: underline; font-weight: 600">{{ data.helper_link }}</a>
                        </p>
                        <p class="err" role="alert">{{ clientError || form.errors.form || (form.hasErrors ? t('Please check the highlighted fields.') : '') }}</p>
                    </form>
                </template>
                <div v-else class="done show" role="status">
                    <p class="lead" style="margin: 0 auto">{{ data.success || t('Thank you for contacting Thuan Thanh Tech. Your enquiry has been submitted.') }}</p>
                </div>
            </div>
        </div>
    </section>
</template>
