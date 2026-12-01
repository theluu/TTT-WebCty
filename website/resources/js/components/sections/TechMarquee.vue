<script setup>
import TechLogo from '../ui/TechLogo.vue';
import { useT } from '../../lib/i18n';

defineProps({ data: { type: Object, required: true } });
const t = useT();
</script>

<template>
<div :class="data.theme || 'dk2'">
        <div class="mq" :aria-label="t('Technologies')">
            <div class="mt">
                <TechLogo v-for="(n, i) in data.items" :key="'a' + i" :name="n" />
                <TechLogo v-for="(n, i) in data.items" :key="'b' + i" :name="n" aria-hidden="true" />
            </div>
        </div>
    </div>
</template>
