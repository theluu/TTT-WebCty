<script setup>
import { computed, onBeforeUnmount, onMounted, ref } from 'vue';
import { usePage } from '@inertiajs/vue3';
import { useT } from '../../lib/i18n';

const page = usePage();
const t = useT();
const open = ref(false);
const root = ref(null);
const button = ref(null);
const items = ref([]);

const options = computed(() => page.props.locales ?? []);
const current = computed(() => page.props.locale);
const hrefFor = (code) => page.props.alternates?.[code] ?? '/' + code;

function toggle(force) {
    open.value = force ?? !open.value;
}
function onKeydown(e) {
    if (!open.value) {
        if (e.key === 'ArrowDown' && e.target === button.value) {
            e.preventDefault();
            toggle(true);
            requestAnimationFrame(() => items.value[0]?.focus());
        }
        return;
    }
    const links = items.value;
    const i = links.indexOf(document.activeElement);
    if (e.key === 'Escape') {
        toggle(false);
        button.value?.focus();
    } else if (e.key === 'ArrowDown') {
        e.preventDefault();
        links[(i + 1) % links.length]?.focus();
    } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        links[(i - 1 + links.length) % links.length]?.focus();
    } else if (e.key === 'Tab') {
        toggle(false);
    }
}
function onDocClick(e) {
    if (open.value && root.value && !root.value.contains(e.target)) toggle(false);
}
onMounted(() => document.addEventListener('click', onDocClick));
onBeforeUnmount(() => document.removeEventListener('click', onDocClick));
</script>

<template>
    <div ref="root" class="lsw" :class="{ open }" @keydown="onKeydown">
        <button
            ref="button"
            type="button"
            aria-haspopup="true"
            :aria-expanded="open"
            :aria-label="t('Language') + ': ' + (options.find((o) => o.code === current)?.native ?? current)"
            @click="toggle()"
        >
            <svg viewBox="0 0 24 24" aria-hidden="true"><circle cx="12" cy="12" r="9" /><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18" /></svg>
            {{ current.toUpperCase() }}
            <svg class="caret" viewBox="0 0 10 10" aria-hidden="true"><path d="M2 3.5 5 6.5 8 3.5" /></svg>
        </button>
        <ul role="list">
            <li v-for="o in options" :key="o.code">
                <a
                    :ref="(el) => el && (items[options.indexOf(o)] = el)"
                    :href="hrefFor(o.code)"
                    :hreflang="o.hreflang"
                    :lang="o.code"
                    :aria-current="o.code === current ? 'true' : undefined"
                    :tabindex="open ? 0 : -1"
                >
                    {{ o.native }} <small>{{ o.code.toUpperCase() }}</small>
                </a>
            </li>
        </ul>
    </div>
</template>
