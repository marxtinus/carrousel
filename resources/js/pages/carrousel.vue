<script setup lang="ts">
import { computed, onBeforeUnmount, onMounted, reactive, ref } from 'vue';
import { Carousel, Slide, Navigation } from 'vue3-carousel';
import 'vue3-carousel/dist/carousel.css';

const currentSlide = ref(0);
const slideTo = (nextSlide: number) => (currentSlide.value = nextSlide);

const BASE_WIDTH = 480;
const BASE_HEIGHT = 450;

const k = ref(determineScale());
const stageStyle = computed(() => ({ '--k': String(k.value) }));

const galleryConfig = reactive({
    itemsToShow: 1,
    wrapAround: true,

    mouseDrag: false,
    touchDrag: false,
    height: 260 * k.value,
});
const thumbnailsConfig = reactive({
    height: 80 * k.value,
    itemsToShow: 6,
    wrapAround: true,
    touchDrag: false,
    gap: 10 * k.value,
});

function determineScale(): number {
    if (typeof window === 'undefined') {
        return 1.87;
    }

    return Math.min(
        (window.innerWidth * 0.92) / BASE_WIDTH,
        (window.innerHeight * 0.88) / BASE_HEIGHT,
    );
}

function applyScale(): void {
    k.value = determineScale();
    galleryConfig.height = 260 * k.value;
    thumbnailsConfig.height = 80 * k.value;
    thumbnailsConfig.gap = 10 * k.value;
}

onMounted(() => {
    applyScale();
    window.addEventListener('resize', applyScale);
});

onBeforeUnmount(() => window.removeEventListener('resize', applyScale));

const images = [
    {
        src: '/storage/img/1.png',
        description:
            'Page dynamique où les usagers voient leur tâche classées par priorité avec un indicateur sur la carte selectionnable',
    },
    {
        src: '/storage/img/2.png',
        description:
            "Différents graphiques des status dans des employées dans l'application.",
    },
    {
        src: '/storage/img/3.png',
        description:
            "Authentification de l'usager un utilisant son numero corporatif tiré du GAL Entra ID (obtenus par graph API).",
    },
    {
        src: '/storage/img/4.png',
        description: "Exemple de tableau de board à l'usage de décideurs",
    },
    {
        src: '/storage/img/5.png',
        description: 'Interface Mass mailing pour créer le couriel',
    },
    {
        src: '/storage/img/6.png',
        description: 'Exemple de couriel formatté entreprise.',
    },
];
</script>

<template>
    <div class="flex min-h-screen items-center justify-center bg-[#404040]">
        <div class="stage-outer" :style="stageStyle">
            <div class="stage">
                <p class="text-center text-white">
                    {{ images[currentSlide]?.description }}
                </p>
                <Carousel
                    id="gallery"
                    v-bind="galleryConfig"
                    v-model="currentSlide"
                >
                    <Slide v-for="(image, index) in images" :key="index">
                        <img
                            :src="image.src"
                            alt="Gallery Image"
                            class="gallery-image"
                        />
                    </Slide>
                </Carousel>

                <Carousel
                    id="thumbnails"
                    v-bind="thumbnailsConfig"
                    v-model="currentSlide"
                >
                    <Slide v-for="(image, index) in images" :key="index">
                        <template #default="{ currentIndex, isActive }">
                            <div
                                :class="[
                                    'thumbnail',
                                    { 'is-active': isActive },
                                ]"
                                @click="slideTo(currentIndex)"
                            >
                                <img
                                    :src="image.src"
                                    alt="Thumbnail Image"
                                    class="thumbnail-image"
                                />
                            </div>
                        </template>
                    </Slide>

                    <template #addons>
                        <Navigation />
                    </template>
                </Carousel>
            </div>
        </div>
    </div>
</template>

<style>
:root {
    background-color: #242424;
}

.stage-outer {
    margin-top: calc(4px * var(--k));
}

.stage {
    display: flex;
    flex: none;
    flex-direction: column;
    gap: calc(20px * var(--k));
    width: calc(480px * var(--k));
}

.stage p {
    height: calc(40px * var(--k));
    margin-bottom: calc(16px * var(--k));
    font-size: calc(18px * var(--k));
    line-height: calc(28px * var(--k));
}

img {
    border-radius: calc(8px * var(--k, 1));
    width: 100%;
    height: 100%;
    object-fit: cover;
}

.gallery-image {
    border-radius: calc(16px * var(--k));
}

#thumbnails {
    margin-top: calc(10px * var(--k));
}

.carousel__next,
.carousel__prev {
    --vc-nav-width: calc(30px * var(--k));
    --vc-nav-height: calc(30px * var(--k));
}

.thumbnail {
    height: 100%;
    width: 100%;
    cursor: pointer;
    opacity: 0.6;
    transition: opacity 0.3s ease-in-out;
}

.thumbnail:hover {
    opacity: 1;
}
</style>
