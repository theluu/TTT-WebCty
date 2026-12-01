<script setup>
import { computed, useId } from 'vue';
import { covers } from '../../data/svgs';

const props = defineProps({
    image: { type: Object, default: null },
    variant: { type: Number, default: 0 },
    wide: Boolean,
    eager: Boolean,
});
const uid = useId().replace(/[^a-zA-Z0-9_-]/g, '');
const svg = computed(() => {
    let s = covers[((props.variant % covers.length) + covers.length) % covers.length].replaceAll('__ID__', 'c' + uid);
    if (props.wide) s = s.replace('viewBox="0 0 400 220"', 'viewBox="0 0 600 330"');
    return s;
});
</script>

<template>
    <img
        v-if="image"
        :src="image.src"
        :alt="image.alt"
        :width="image.width"
        :height="image.height"
        :loading="eager ? 'eager' : 'lazy'"
        decoding="async"
    />
    <span v-else style="display: contents" v-html="svg" />
</template>
