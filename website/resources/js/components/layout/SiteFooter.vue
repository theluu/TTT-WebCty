<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useT } from '../../lib/i18n';
import { useLinks } from '../../lib/links';

const page = usePage();
const t = useT();
const { href } = useLinks();
const columns = computed(() => page.props.menus?.footer ?? []);
const settings = computed(() => page.props.settings ?? {});
const offices = computed(() => page.props.footer?.offices ?? []);
const products = computed(() => page.props.footer?.products ?? []);
const year = new Date().getFullYear();
const tel = (n) => 'tel:' + String(n).replace(/[^+\d]/g, '');

const socials = computed(() =>
    [
        ['LinkedIn', settings.value.linkedin_url, 'M4.98 3.5a2.5 2.5 0 1 1 0 5 2.5 2.5 0 0 1 0-5ZM3 9h4v12H3V9Zm7 0h3.8v1.7h.06c.53-1 1.83-2.06 3.77-2.06C21.6 8.64 22 11.2 22 14.5V21h-4v-5.8c0-1.38-.03-3.16-1.93-3.16-1.93 0-2.22 1.5-2.22 3.06V21h-4V9Z'],
        ['Facebook', settings.value.facebook_url, 'M13.5 21v-8h2.7l.4-3.2h-3.1V7.8c0-.93.26-1.56 1.6-1.56H16.8V3.4A22 22 0 0 0 14.3 3.3c-2.47 0-4.16 1.5-4.16 4.27V9.8H7.4V13h2.74v8h3.36Z'],
        ['YouTube', settings.value.youtube_url, 'M21.6 7.2a2.5 2.5 0 0 0-1.77-1.77C18.27 5 12 5 12 5s-6.27 0-7.83.43A2.5 2.5 0 0 0 2.4 7.2 26 26 0 0 0 2 12a26 26 0 0 0 .4 4.8 2.5 2.5 0 0 0 1.77 1.77C5.73 19 12 19 12 19s6.27 0 7.83-.43a2.5 2.5 0 0 0 1.77-1.77A26 26 0 0 0 22 12a26 26 0 0 0-.4-4.8ZM10 15V9l5.2 3L10 15Z'],
    ].filter(([, url]) => url),
);
</script>

<template>
    <footer class="ft">
        <div class="w ft-grid">
            <div class="ft-brand">
                <Link :href="href('home')" :aria-label="t('Thuan Thanh Tech home')">
                    <img src="/images/logo-3t.png" alt="Thuan Thanh Tech" width="165" height="48" loading="lazy" />
                </Link>
                <p class="ft-tag">{{ t('Software development partner in Vietnam: staff augmentation, dedicated teams and project-based delivery.') }}</p>
                <div v-if="socials.length" class="ft-social" :aria-label="t('Follow us')">
                    <a v-for="[name, url, path] in socials" :key="name" :href="url" target="_blank" rel="noopener" :aria-label="name" :title="name">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path :d="path" /></svg>
                    </a>
                </div>
            </div>

            <nav v-for="col in columns" :key="col.label" class="ft-col" :aria-label="col.label">
                <b>{{ col.label }}</b>
                <component :is="item.external ? 'a' : Link" v-for="item in col.items" :key="item.href" :href="item.href">{{ item.label }}</component>
            </nav>

            <nav v-if="products.length" class="ft-col" :aria-label="t('Products')">
                <b>{{ t('Products') }}</b>
                <Link v-for="p in products" :key="p.url" :href="p.url">{{ p.title }}</Link>
            </nav>

            <div class="ft-col ft-contact">
                <b>{{ t('Contact') }}</b>
                <ul>
                    <li v-for="o in offices" :key="o.city">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M12 21s-7-6.1-7-11.2A7 7 0 0 1 19 9.8C19 14.9 12 21 12 21Z" /><circle cx="12" cy="10" r="2.5" /></svg>
                        <span><strong>{{ o.name }}</strong>{{ o.address }}</span>
                    </li>
                    <li v-if="settings.phone || settings.hotline">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><path d="M5 4h4l2 5-2.5 1.5a11 11 0 0 0 5 5L15 13l5 2v4a2 2 0 0 1-2 2A16 16 0 0 1 3 6a2 2 0 0 1 2-2Z" /></svg>
                        <span>
                            <a v-if="settings.phone" :href="tel(settings.phone)">{{ settings.phone }}</a>
                            <a v-if="settings.hotline" :href="tel(settings.hotline)">{{ t('Hotline') }}: {{ settings.hotline }}</a>
                        </span>
                    </li>
                    <li v-if="settings.email">
                        <svg viewBox="0 0 24 24" aria-hidden="true"><rect x="3" y="5" width="18" height="14" rx="2" /><path d="m3 7 9 6 9-6" /></svg>
                        <a :href="'mailto:' + settings.email">{{ settings.email }}</a>
                    </li>
                </ul>
            </div>
        </div>
        <div class="w ft-bottom">
            <span>© {{ year }} {{ settings.legal_name || 'Thuan Thanh Tech Co., Ltd.' }} {{ t('All rights reserved.') }}</span>
            <span class="ft-links">
                <Link v-if="page.props.routes?.privacy_published" :href="page.props.routes.privacy">{{ t('Privacy Policy') }}</Link>
                <a href="/sitemap.xml">Sitemap</a>
                <a href="#top">{{ t('Back to top') }} ↑</a>
            </span>
        </div>
    </footer>
</template>
