<script setup>
import { Link } from '@inertiajs/vue3';
import { computed } from 'vue';
import { useLinks } from '../../lib/links';

const props = defineProps({ target: String, label: String, outline: Boolean });
const { href, isExternal } = useLinks();
const url = computed(() => href(props.target));
const plain = computed(() => isExternal(props.target) || props.target?.startsWith('#'));
</script>

<template>
    <component
        :is="plain ? 'a' : Link"
        v-if="label"
        class="btn"
        :class="{ o: outline }"
        :href="url"
        :target="isExternal(target) ? '_blank' : undefined"
        :rel="isExternal(target) ? 'noopener' : undefined"
        >{{ label }}</component
    >
</template>
