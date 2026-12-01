<script setup>
import { Link, usePage } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useT } from '../../lib/i18n';

const page = usePage();
const t = useT();
const columns = computed(() => page.props.menus?.footer ?? []);
const settings = computed(() => page.props.settings ?? {});
const year = new Date().getFullYear();
</script>

<template>
    <footer>
        <div class="w">
            <div>
                <img src="/images/logo-3t.png" alt="Thuan Thanh Tech" width="165" height="48" loading="lazy" />
                <p v-if="settings.email"><a :href="'mailto:' + settings.email">{{ settings.email }}</a></p>
            </div>
            <div v-for="col in columns" :key="col.label">
                <b>{{ col.label }}</b>
                <component :is="item.external ? 'a' : Link" v-for="item in col.items" :key="item.href" :href="item.href">{{ item.label }}</component>
            </div>
            <div class="copy">
                © {{ year }} {{ settings.legal_name || 'Thuan Thanh Tech Co., Ltd.' }} {{ t('All rights reserved.') }}
                <template v-if="page.props.routes?.privacy_published">
                    · <Link :href="page.props.routes.privacy">{{ t('Privacy Policy') }}</Link>
                </template>
            </div>
        </div>
    </footer>
</template>
