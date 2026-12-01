<script setup>
defineProps({ data: { type: Object, required: true } });
</script>

<template>
<section :class="data.theme || 'wh'">
        <div class="w">
            <h2 v-if="data.heading">{{ data.heading }}</h2>
            <div class="prose" v-html="data.html" />
        </div>
    </section>
</template>
