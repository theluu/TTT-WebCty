<script setup>
import { useForm, usePage } from '@inertiajs/vue3';
import { computed, onMounted, ref } from 'vue';
import { useT } from '../../lib/i18n';
import { useLinks } from '../../lib/links';
import { tick } from '../../data/svgs';

const props = defineProps({ data: { type: Object, required: true } });
const page = usePage();
const t = useT();
const { href } = useLinks();
const settings = computed(() => page.props.settings ?? {});
const more = ref(false);
const done = ref(false);
const who = ref('');
const clientError = ref('');

const form = useForm({
    full_name: '',
    email: '',
    service_interest: 'not_sure',
    technologies: [],
    message: '',
    company: '',
    country: '',
    team_size: 'not_sure',
    timeline: 'planning',
    consent: false,
    website: '',
    source_page: '',
    utm: {},
});

let startedAt = 0;
onMounted(() => {
    startedAt = Date.now();
    form.source_page = window.location.href.slice(0, 500);
    const q = new URLSearchParams(window.location.search);
    const utm = {};
    for (const k of ['utm_source', 'utm_medium', 'utm_campaign', 'utm_term', 'utm_content']) if (q.get(k)) utm[k] = q.get(k).slice(0, 150);
    form.utm = utm;
    const svc = q.get('service');
    if (svc && (props.data.services ?? []).some((s) => s.slug === svc)) form.service_interest = svc;
});

const teamSizes = [['1-2', '1–2'], ['3-5', '3–5'], ['6+', '6+'], ['not_sure', 'Not Sure Yet']];
const timelines = [['asap', 'As Soon as Possible'], ['1-3_months', '1–3 Months'], ['planning', 'Planning Stage']];

function submit() {
    clientError.value = '';
    if (!form.full_name.trim() || !/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(form.email.trim()) || !form.consent) {
        clientError.value = t('Please add your name, a valid work email and accept the Privacy Policy.');
        return;
    }
    form.transform((d) => ({ ...d, elapsed_ms: Date.now() - startedAt })).post(page.props.routes['forms.contact'], {
        preserveScroll: true,
        onSuccess: () => {
            who.value = form.full_name.trim().split(' ')[0];
            done.value = true;
            form.reset();
        },
    });
}
</script>

<template>
<section :class="data.theme || 'wh'">
        <div class="w">
            <div class="two">
                <div id="form" class="formcard">
                    <template v-if="!done">
                        <h2 style="font-size: 26px">{{ data.heading }}</h2>
                        <p v-if="data.lead" class="fine" style="margin: 0 0 18px">{{ data.lead }}</p>
                        <form novalidate @submit.prevent="submit">
                            <div class="hp" aria-hidden="true">
                                <label for="c-website">Website</label>
                                <input id="c-website" v-model="form.website" type="text" tabindex="-1" autocomplete="off" />
                            </div>
                            <div class="row">
                                <div class="f">
                                    <label class="l" for="c-name">{{ t('Your full name') }} *</label>
                                    <input id="c-name" v-model="form.full_name" type="text" autocomplete="name" required :aria-invalid="!!form.errors.full_name" />
                                    <span v-if="form.errors.full_name" class="fe">{{ form.errors.full_name }}</span>
                                </div>
                                <div class="f">
                                    <label class="l" for="c-email">{{ t('Your work email') }} *</label>
                                    <input id="c-email" v-model="form.email" type="email" autocomplete="email" required :aria-invalid="!!form.errors.email" />
                                    <span v-if="form.errors.email" class="fe">{{ form.errors.email }}</span>
                                </div>
                            </div>
                            <div class="f">
                                <label class="l" for="c-svc">{{ t('Service interest') }}</label>
                                <select id="c-svc" v-model="form.service_interest">
                                    <option v-for="s in data.services" :key="s.slug" :value="s.slug">{{ s.title }}</option>
                                    <option value="not_sure">{{ t('Not Sure Yet') }}</option>
                                </select>
                            </div>
                            <fieldset class="f" style="border: 0; padding: 0">
                                <legend class="l" style="margin-bottom: 6px">{{ t('What technologies or engineering skills do you need?') }}</legend>
                                <div class="pk">
                                    <label v-for="tc in data.technologies" :key="tc.slug"><input v-model="form.technologies" type="checkbox" :value="tc.slug" />{{ tc.name }}</label>
                                </div>
                            </fieldset>
                            <div class="f">
                                <label class="l" for="c-msg">{{ t('Project details') }} <em>({{ t('optional') }})</em></label>
                                <textarea id="c-msg" v-model="form.message" rows="3" maxlength="5000" :placeholder="t('Tell us about your goals, scope, challenges and relevant context.')" />
                                <span v-if="form.errors.message" class="fe">{{ form.errors.message }}</span>
                            </div>
                            <button type="button" class="more" :aria-expanded="more" aria-controls="c-extra" @click="more = !more">
                                {{ more ? t('– Hide company, country, team size and timeline') : t('+ Add company, country, team size and timeline') }}
                            </button>
                            <div id="c-extra" class="opt" :class="{ show: more }">
                                <div class="row">
                                    <div class="f">
                                        <label class="l" for="c-co">{{ t('Company name') }}</label>
                                        <input id="c-co" v-model="form.company" type="text" autocomplete="organization" />
                                    </div>
                                    <div class="f">
                                        <label class="l" for="c-ct">{{ t('Country / region') }}</label>
                                        <input id="c-ct" v-model="form.country" type="text" autocomplete="country-name" />
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="f">
                                        <label class="l" for="c-ts">{{ t('Team size') }}</label>
                                        <select id="c-ts" v-model="form.team_size">
                                            <option v-for="[v, l] in teamSizes" :key="v" :value="v">{{ t(l) }}</option>
                                        </select>
                                    </div>
                                    <div class="f">
                                        <label class="l" for="c-tl">{{ t('Project timeline') }}</label>
                                        <select id="c-tl" v-model="form.timeline">
                                            <option v-for="[v, l] in timelines" :key="v" :value="v">{{ t(l) }}</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <label class="ck"
                                ><input v-model="form.consent" type="checkbox" required /><span
                                    >{{ t('I agree to the processing of my information in accordance with the') }}
                                    <a :href="href('privacy')" style="text-decoration: underline">{{ t('Privacy Policy') }}</a>.</span
                                ></label
                            >
                            <span v-if="form.errors.consent" class="fe">{{ form.errors.consent }}</span>
                            <button class="btn submit" type="submit" :disabled="form.processing">{{ t('Get a Proposal') }}</button>
                            <p class="err" role="alert">{{ clientError || form.errors.form || (form.hasErrors ? t('Please check the highlighted fields.') : '') }}</p>
                        </form>
                    </template>
                    <div v-else class="done show" role="status">
                        <div class="tick2"><span style="display: contents" v-html="tick" /></div>
                        <h2>{{ t('Thank you, :name.', { name: who }) }}</h2>
                        <p class="lead" style="margin: 0 auto 20px">{{ data.success || t('Thank you for contacting Thuan Thanh Tech. Your enquiry has been submitted.') }}</p>
                    </div>
                </div>
                <aside class="side">
                    <div v-if="data.call?.heading" id="booking" class="card call">
                        <h2 style="font-size: 22px">{{ data.call.heading }}</h2>
                        <p style="margin-bottom: 16px">{{ data.call.text }}</p>
                        <a class="btn" :href="settings.booking_url || '#form'" :target="settings.booking_url ? '_blank' : undefined" :rel="settings.booking_url ? 'noopener' : undefined">{{ data.call.button || t('Book a 30-Min Call') }}</a>
                        <p v-if="!settings.booking_url" class="fine" style="margin-top: 10px">{{ t('Leave your details in the form and we will send you a time slot.') }}</p>
                    </div>
                    <div v-if="data.after?.heading" class="card">
                        <h2 style="font-size: 22px">{{ data.after.heading }}</h2>
                        <p>{{ data.after.text }}</p>
                    </div>
                    <div class="card">
                        <h2 style="font-size: 22px">{{ data.channels_heading || t('Other Ways to Reach Us') }}</h2>
                        <ul class="ch">
                            <li v-if="settings.email"><b>{{ t('EMAIL') }}</b><a :href="'mailto:' + settings.email">{{ settings.email }}</a></li>
                            <li v-if="settings.phone"><b>{{ t('PHONE') }}</b><a :href="'tel:' + settings.phone.replace(/[^+\d]/g, '')">{{ settings.phone }}</a></li>
                            <li v-if="settings.linkedin_url"><b>LINKEDIN</b><a :href="settings.linkedin_url" target="_blank" rel="noopener">Thuan Thanh Tech</a></li>
                            <li v-if="settings.business_hours"><b>{{ t('BUSINESS HOURS') }}</b>{{ settings.business_hours }}</li>
                        </ul>
                    </div>
                </aside>
            </div>
        </div>
    </section>
</template>
