<script setup>
import { ref } from "vue";
import { router } from "@inertiajs/vue3";

function logout() {
    router.post(route("logout"));
}

const validationData = ref({
    status: "Pending",
    price: "Rp. 6.000.000",
    instalment: "24Month",
    apply_date: "November",
    notes: "-",
});

const instalmentdata = ref({
    description: "Mobil keluarga",
    job: "Teacher",
    income: "Rp. 6.000.000",
    validator: "-",
    notes: "-",
});

const Errormassage = ref("instalment cars belum tersedia");

const validationLabels = {
    status: "Status",
    job: "Job",
    income: "Income/Month",
    validator: "Validator",
    notes: "Validator Notes",
};

const instalmentlabel = {
    description: "Description",
    job: "Job",
    income: "Income/Month",
    validator: "Validator",
    notes: "Validator Notes",
};
const user = ref("contoh");
const isRequested = ref(false);
const currentYear = new Date().getFullYear();

const handleRequestValidation = () => {
    isRequested.value = true;
};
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
                        v-if="!isRequested"
                        type="button"
                        @click="handleRequestValidation"
                        class="m-4 w-[calc(100%-2rem)] bg-[#144169] px-4 py-3 text-center font-medium text-white transition hover:bg-[#0f3252] focus:outline-none focus:ring-2 focus:ring-[#144169] focus:ring-offset-2"
                    >
                        + Request validation
                    </button>

                    <dl v-else class="divide-y divide-gray-200">
                        <div
                            v-for="(value, label, index) in validationData"
                            :key="label"
                            class="flex justify-between gap-4 px-2 py-2"
                            :class="
                                index % 2 === 0 ? 'bg-gray-100' : 'bg-white'
                            "
                        >
                            <dt class="font-semibold text-gray-900">
                                {{ validationLabels[label] }}
                            </dt>
                            <dt></dt>
                            <dd class="text-gray-500">
                                <span
                                    v-if="label === 'status'"
                                    class="rounded-md bg-cyan-500 px-2 py-1 text-sm font-semibold text-white"
                                >
                                    {{ value }}
                                </span>
                                <template v-else>{{ value }}</template>
                            </dd>
                        </div>
                    </dl>
                </section>
                <div class="flex items-center justify-between">
                    <h2 class="text-2xl font-semibold text-slate-600">
                        Instalment Cars
                    </h2>
                    <button
                        v-if="validationLabels"
                        type="button"
                        @click="handleRequestValidation"
                        class="m-4 w-auto bg-[#144169] px-4 py-3 text-center font-medium text-white transition hover:bg-[#0f3252] focus:outline-none focus:ring-2 focus:ring-[#144169] focus:ring-offset-2"
                    >
                        + Request validation
                    </button>
                </div>
                <section
                    class="w-full max-w-2xl overflow-hidden rounded-md border border-gray-300 bg-white"
                    aria-labelledby="validation-title"
                >
                    <h3
                        id="validation-title"
                        class="border-b border-gray-300 bg-slate-50 px-4 py-3 text-xl font-medium text-gray-800"
                    >
                        installmet cars
                    </h3>

                    <dl class="divide-y divide-gray-200">
                        <div
                            v-for="(value, label, index) in instalmentdata"
                            :key="label"
                            class="flex justify-between gap-4 px-2 py-2"
                            :class="
                                index % 2 === 0 ? 'bg-gray-100' : 'bg-white'
                            "
                        >
                            <dt class="font-semibold text-gray-900">
                                {{ instalmentlabel[label] }}
                            </dt>
                            <dt></dt>
                            <dd class="text-gray-500">
                                <span
                                    v-if="label === 'status'"
                                    class="rounded-md bg-cyan-500 px-2 py-1 text-sm font-semibold text-white"
                                >
                                    {{ value }}
                                </span>
                                <template v-else>{{ value }}</template>
                            </dd>
                        </div>
                    </dl>
                </section>
                <div
                    v-if="!instalmentdata"
                    class="bg-yellow-100 p-5 rounded-lg text-yellow-800"
                >
                    {{ Errormassage }}
                </div>
            </section>
        </main>
        <footer
            class="mt-auto bg-[#144169] px-4 py-4 text-center text-sm text-white"
        >
            &copy; {{ currentYear }} Instalment Cars. All rights reserved.
        </footer>
    </div>
</template>

<!-- bg-[#fafafa] -->
