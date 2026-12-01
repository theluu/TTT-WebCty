<script setup>
import SectionHead from '../ui/SectionHead.vue';
import { avatar } from '../../data/svgs';

defineProps({ data: { type: Object, required: true } });
</script>

<template>
<section :class="data.theme || 'dk2'">
        <div class="w">
            <SectionHead :heading="data.heading" :lead="data.lead" />
            <div class="g3">
                <div v-for="m in data.members" :key="m.name" class="card">
                    <div class="av">
                        <img v-if="m.photo" :src="m.photo.src" :alt="m.photo.alt || m.name" width="96" height="96" loading="lazy" />
                        <span v-else style="display: contents" v-html="avatar" />
                    </div>
                    <h3>{{ m.name }}</h3>
                    <p><template v-if="m.role">{{ m.role }}. </template>{{ m.bio }}</p>
                    <a v-if="m.linkedin" class="link" :href="m.linkedin" target="_blank" rel="noopener">LinkedIn</a>
                </div>
            </div>
        </div>
    </section>
</template>
