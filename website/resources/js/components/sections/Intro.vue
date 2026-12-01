<script setup>
import Cover from '../ui/Cover.vue';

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
                <div class="cv" style="border-radius: 18px"><Cover :variant="Number(data.illustration ?? 1)" /></div>
            </div>
        </div>
    </section>
</template>
