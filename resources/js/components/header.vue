<script setup>
import { ref } from "vue";
import { router } from "@inertiajs/vue3";
defineProps({
    user: { type: String, default: "SocietyUser" },
});

function logout() {
    router.post(route("logout"));
}
</script>
<template>
    <header
        class="bg-[#144169] w-screen mr-4 flex items-center justify-between p-3"
    >
        <!-- Sisi Kiri -->
        <p class="font-medium text-white">instalment cars</p>

        <!-- Sisi Kanan (User & Tombol Keluar) -->
        <div class="flex items-center gap-8">
            <p class="text-sm text-white">{{ user }}</p>
            <button
                type="button"
                @click="logout"
                class="rounded-xl px-3 py-2 text-sm font-medium text-red-600 transition hover:bg-red-100"
            >
                Keluar
            </button>
        </div>
    </header>
</template>
