<script setup>
defineProps({ data: { type: Object, required: true } });
</script>

<template>
<section :class="data.theme || 'wh'">
        <div class="w">
            <div class="g2" style="align-items: center">
                <div>
                    <h2>{{ data.heading }}</h2>
                    <p v-if="data.lead" class="lead">{{ data.lead }}</p>
                </div>
                <ul v-if="data.points?.length" class="tick">
                    <li v-for="p in data.points" :key="p">{{ p }}</li>
                </ul>
            </div>
        </div>
    </section>
</template>
