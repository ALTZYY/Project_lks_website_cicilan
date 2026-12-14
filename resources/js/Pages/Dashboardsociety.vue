<script setup>
import { onMounted, ref } from "vue";
import { router } from "@inertiajs/vue3";
import axios from "axios";
const datavalidasisociety = ref([]);
const datainstalmentsociety = ref([]);
const isValidationRequested = ref(false);
const isInstallmentRequested = ref(false);
const validationLoading = ref(false);
const installmentLoading = ref(false);
const installmentError = ref("");
const validationError = ref("");

const handleRequestValidation = async () => {
    validationLoading.value = true;
    validationError.value = "";

    try {
        const response = await axios.get("/society/validations");
        datavalidasisociety.value = response.data.data;
        isValidationRequested.value = true;
    } catch (error) {
        console.error("Gagal mengambil data validation:", error);
        validationError.value =
            "Data validation gagal dimuat. Silakan coba lagi.";
    } finally {
        validationLoading.value = false;
    }
};

onMounted(async () => {
    try {
        const response = await axios.get("/society/instalments");
        datainstalmentsociety.value = response.data.data;
        isInstallmentRequested.value = true;
    } catch (error) {
        console.error("Gagal mengambil data instalment:", error);
        installmentError.value =
            "Data instalment gagal dimuat. Silakan coba lagi.";
    } finally {
        installmentLoading.value = false;
    }
});

async function logout() {
    try {
        await axios.post("/logout");
        window.location.assign("/vue");
    } catch (error) {
        console.error("Logout society gagal:", error);
    }
}

const addinstalment = () => {
    window.location.assign("/list-cars");
};

const user = ref("contoh");
const currentYear = new Date().getFullYear();
</script>
<template>
    <div class="flex min-h-screen flex-col">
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
        <main class="flex flex-1 flex-col gap-5">
            <div class="bg-[#fafafa]">
                <!-- Ubah p-10 menjadi pt-10 px-10 pb-2 agar jarak bawahnya tipis -->
                <h1 class="text-6xl mb-6 font-sans pt-10 px-10 pb-2">
                    Dashboard
                </h1>
            </div>

            <!-- Samakan px-10 agar rata kiri dengan Dashboard, dan gunakan -mt-2 agar menempel tepat di bawahnya -->
            <section class="px-10 flex flex-col gap-4 -mt-2">
                <h2 class="mb-4 text-2xl font-semibold text-slate-600">
                    My Data Validation
                </h2>

                <section
                    class="w-full max-w-2xl overflow-hidden rounded-md border border-gray-300 bg-white"
                    aria-labelledby="validation-title"
                >
                    <h3
                        id="validation-title"
                        class="border-b border-gray-300 bg-slate-50 px-4 py-3 text-xl font-medium text-gray-800"
                    >
                        Data Validation
                    </h3>

                    <button
                        v-if="!isValidationRequested"
                        type="button"
                        :disabled="validationLoading"
                        @click="handleRequestValidation"
                        class="m-4 w-[calc(100%-2rem)] bg-[#144169] px-4 py-3 text-center font-medium text-white transition hover:bg-[#0f3252] disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        + Request validation
                    </button>

                    <p v-if="validationLoading" class="m-4 text-slate-600">
                        Memuat data validation...
                    </p>

                    <p v-else-if="validationError" class="m-4 text-red-600">
                        {{ validationError }}
                    </p>

                    <p
                        v-else-if="
                            isValidationRequested &&
                            datavalidasisociety.length === 0
                        "
                        class="m-4 text-slate-600"
                    >
                        Belum ada data validation untuk akun ini.
                    </p>

                    <template
                        v-else-if="
                            isValidationRequested &&
                            datavalidasisociety.length > 0
                        "
                    >
                        <section
                            v-for="item in datavalidasisociety"
                            :key="item.id"
                            class="border-t border-gray-200"
                        >
                            <dl class="divide-y divide-gray-200">
                                <div
                                    class="flex justify-between gap-4 px-4 py-2"
                                >
                                    <dt class="font-semibold text-gray-900">
                                        Status
                                    </dt>
                                    <dd class="text-gray-500">
                                        <span
                                            class="rounded-md bg-cyan-500 px-2 py-1 text-sm font-semibold text-white"
                                        >
                                            {{ item.status || "Pending" }}
                                        </span>
                                    </dd>
                                </div>
                                <div
                                    class="flex justify-between gap-4 px-4 py-2"
                                >
                                    <dt class="font-semibold text-gray-900">
                                        Job
                                    </dt>
                                    <dd class="text-gray-500">
                                        {{ item.job || "-" }}
                                    </dd>
                                </div>
                                <div
                                    class="flex justify-between gap-4 px-4 py-2"
                                >
                                    <dt class="font-semibold text-gray-900">
                                        Income/Month
                                    </dt>
                                    <dd class="text-gray-500">
                                        {{ item.income ?? "-" }}
                                    </dd>
                                </div>
                                <div
                                    class="flex justify-between gap-4 px-4 py-2"
                                >
                                    <dt class="font-semibold text-gray-900">
                                        Validator Notes
                                    </dt>
                                    <dd class="text-gray-500">
                                        {{ item.validator_notes || "-" }}
                                    </dd>
                                </div>
                            </dl>
                        </section>
                    </template>
                </section>
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-semibold text-slate-600">
                        Instalment Cars
                    </h2>
                    <button
                        type="button"
                        :disabled="installmentLoading"
                        @click="addinstalment"
                        class="m-4 w-auto bg-[#144169] px-4 py-3 text-center font-medium text-white transition hover:bg-[#0f3252] focus:outline-none focus:ring-2 focus:ring-[#144169] focus:ring-offset-2 disabled:cursor-not-allowed disabled:opacity-60"
                    >
                        Lihat pengajuan cicilan
                    </button>
                </div>
                <section
                    class="w-full max-w-2xl overflow-hidden rounded-md border border-gray-300 bg-white"
                    aria-labelledby="installment-title"
                >
                    <h3
                        id="installment-title"
                        class="border-b border-gray-300 bg-slate-50 px-4 py-3 text-xl font-medium text-gray-800"
                    >
                        Pengajuan Cicilan
                    </h3>

                    <p v-if="installmentLoading" class="p-4 text-slate-600">
                        Memuat pengajuan cicilan...
                    </p>
                    <p v-else-if="installmentError" class="p-4 text-red-600">
                        {{ installmentError }}
                    </p>
                    <p
                        v-else-if="
                            isInstallmentRequested &&
                            datainstalmentsociety.length === 0
                        "
                        class="p-4 text-slate-600"
                    >
                        Belum ada pengajuan cicilan untuk akun ini.
                    </p>
                    <div>
                        <article
                            v-for="(
                                application, index
                            ) in datainstalmentsociety"
                            :key="`${application.instalment?.id ?? 'application'}-${application.available_month}-${index}`"
                            class="border-t border-gray-200"
                        >
                            <dl class="divide-y divide-gray-200">
                                <div
                                    class="flex justify-between gap-4 px-4 py-2"
                                >
                                    <dt class="font-semibold text-gray-900">
                                        Mobil
                                    </dt>
                                    <dd class="text-gray-500">
                                        {{
                                            application.instalment?.cars || "-"
                                        }}
                                    </dd>
                                </div>
                                <div
                                    class="flex justify-between gap-4 px-4 py-2"
                                >
                                    <dt class="font-semibold text-gray-900">
                                        Merek
                                    </dt>
                                    <dd class="text-gray-500">
                                        {{
                                            application.instalment?.brand
                                                ?.brand || "-"
                                        }}
                                    </dd>
                                </div>
                                <div
                                    class="flex justify-between gap-4 px-4 py-2"
                                >
                                    <dt class="font-semibold text-gray-900">
                                        Harga
                                    </dt>
                                    <dd class="text-gray-500">
                                        {{
                                            application.instalment?.price ?? "-"
                                        }}
                                    </dd>
                                </div>
                                <div
                                    class="flex justify-between gap-4 px-4 py-2"
                                >
                                    <dt class="font-semibold text-gray-900">
                                        Lama cicilan
                                    </dt>
                                    <dd class="text-gray-500">
                                        {{ application.available_month }} bulan
                                    </dd>
                                </div>
                                <div
                                    class="flex justify-between gap-4 px-4 py-2"
                                >
                                    <dt class="font-semibold text-gray-900">
                                        Status
                                    </dt>
                                    <dd class="text-gray-500">
                                        {{
                                            application
                                                .instalment_apply_status?.[0]
                                                ?.status || "pending"
                                        }}
                                    </dd>
                                </div>
                                <div
                                    class="flex justify-between gap-4 px-4 py-2"
                                >
                                    <dt class="font-semibold text-gray-900">
                                        Catatan
                                    </dt>
                                    <dd class="text-gray-500">
                                        {{ application.notes || "-" }}
                                    </dd>
                                </div>
                            </dl>
                        </article>
                    </div>
                </section>
            </section>
        </main>
        <footer
            class="mt-auto bg-[#144169] px-4 py-4 text-center text-sm text-white"
        >
            &copy; {{ currentYear }} Instalment Cars. All rights reserved.
        </footer>
    </div>
</template>

<!-- // const handleRequestInstallment = async () => { // installmentLoading.value =
true; // installmentError.value = ""; // try { // const response = await
axios.get("/society/instalments"); // datainstalmentsociety.value =
response.data.data; // isInstallmentRequested.value = true; // } catch (error) {
// console.error("Gagal mengambil data instalment:", error); //
installmentError.value = // "Data instalment gagal dimuat. Silakan coba lagi.";
// } finally { // installmentLoading.value = false; // } // }; -->
