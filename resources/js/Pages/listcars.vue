<script setup>
import Header from "../components/header.vue";
import Awalan from "../components/awalan.vue";
import axios from "axios";
import { ref, onMounted } from "vue";

const Listcars = ref([]);
const loading = ref(true);
const error = ref("");

onMounted(async () => {
    try {
        const response = await axios.get("/api/instalments");
        Listcars.value = Array.isArray(response.data?.data)
            ? response.data.data
            : [];
    } catch (err) {
        error.value =
            err.response?.data?.message ??
            "Data mobil belum dapat dimuat. Silakan coba beberapa saat lagi.";
    } finally {
        loading.value = false;
    }
});
</script>
<template>
    <Header />
    <main class="flex flex-1 gap-4 flex-col">
        <Awalan Title="Cars" />
        <h2
            class="px-10 flex flex-col gap-4 -mt-2 text-2xl font-semibold text-slate-600"
        >
            List Of Cars
        </h2>
        <p v-if="loading" class="px-10 text-slate-600">Memuat data mobil...</p>
        <p v-else-if="error" class="px-10 text-red-600">{{ error }}</p>
        <template v-else>
            <div
                v-for="item in Listcars"
                :key="item.id"
                class="px-10 flex flex-col gap-6"
            >
                <div class="bg-gray-400 p-4 flex justify-between items-center">
                    <div>
                        <h2 class="text-2xl font-semibold text-[#144169]">
                            {{ item.brand?.brand ?? item.brand }}
                        </h2>
                        <h2 class="text-2xl font-semibold text-slate-600">
                            {{ item.car }}
                        </h2>
                    </div>
                    <div>
                        <h2 class="text-2xl font-semibold text-[#144169]">
                            Available month
                        </h2>
                        <h2 class="text-2xl font-semibold text-slate-600">
                            {{ item.available_month?.length ?? 0 }} bulan
                        </h2>
                    </div>
                    <div>
                        <button
                            type="submit"
                            class="bg-[#144169] p-4 w-auto h-auto text-white font-semibold py-2.5 rounded-lg hover:bg-[#0f3252] active:scale-[0.99] transition cursor-pointer"
                        >
                            DETAIL
                        </button>
                    </div>
                </div>
            </div>
        </template>
        <p
            v-if="!loading && !error && Listcars.length === 0"
            class="px-10 text-slate-600"
        >
            Belum ada data mobil.
        </p>
    </main>
</template>
