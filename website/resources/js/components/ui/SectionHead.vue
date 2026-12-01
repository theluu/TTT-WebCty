<script setup>
defineProps({ heading: String, lead: String });
</script>

<template>
    <div v-if="heading || lead" class="head">
        <h2 v-if="heading">{{ heading }}</h2>
        <p v-if="lead" class="lead">{{ lead }}</p>
    </div>
</template>
