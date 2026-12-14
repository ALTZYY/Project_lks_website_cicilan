<script setup>
defineProps({
    Title: { type: String, default: "" },
    Cars: { type: Boolean, default: false },
    Brand: { type: String, default: "" },
});
</script>
<template>
    <div
        :class="
            Cars
                ? 'bg-[#fafafa] text-slate-900 text-center'
                : 'bg-[#fafafa] text-slate-900'
        "
    >
        <!-- Ubah p-10 menjadi pt-10 px-10 pb-2 agar jarak bawahnya tipis -->
        <h1
            :class="
                Cars
                    ? ' text-6xl font-sans pt-10 px-10 pb-2'
                    : 'text-6xl mb-6 font-sans pt-10 px-10 pb-2'
            "
        >
            {{ Title }}
        </h1>
        <h6 v-if="Brand && Cars">
            {{ "Brand: " + Brand }}
        </h6>
    </div>
</template>

<!-- class="text-6xl mb-6 font-sans pt-10 px-10 pb-2" -->
