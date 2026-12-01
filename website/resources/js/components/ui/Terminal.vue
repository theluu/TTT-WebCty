<script setup>
import { computed } from 'vue';
import { useT } from '../../lib/i18n';

const props = defineProps({ command: String, highlight: String, checks: { type: Array, default: () => [] } });
const t = useT();
const delay = (i) => (1.1 + i * 0.9).toFixed(1) + 's';
const last = computed(() => delay(props.checks.length));
</script>

<template>
    <div class="term" role="img" :aria-label="t('Animated terminal illustration')">
        <div class="dots"><i /><i /><i /></div>
        <div class="tl"><span class="c">$</span> {{ command }} <span v-if="highlight" class="k">{{ highlight }}</span></div>
        <div v-for="(c, i) in checks" :key="i" class="tl" :style="{ animationDelay: delay(i) }"><span class="ok">✓</span> {{ c }}</div>
        <div class="tl" :style="{ animationDelay: last }"><span class="c">$</span> <span class="cur" /></div>
    </div>
</template>
