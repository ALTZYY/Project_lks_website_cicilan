// --- login society --- \\
<script setup>
import { useForm } from "@inertiajs/vue3";
import InputLabel from "../components/InputLabel.vue";
import TextInput from "../components/TextInput.vue";
import { ref } from "vue";
import axios from "axios";
import InputError from "../components/InputError.vue";

defineProps({
    canResetPassword: {
        type: Boolean,
    },
    status: {
        type: String,
    },
});

const form = useForm({
    id_card_number: "",
    password: "",
});

const errors = ref({});
const serverError = ref("");
const loading = ref(false);
const showPassword = ref(false);

const submit = async () => {
    errors.value = {};
    serverError.value = "";
    loading.value = true;

    try {
        const response = await axios.post("/society/login", form);
        window.location.assign(response.data.redirect);
    } catch (error) {
        if (error.response?.status === 422) {
            errors.value = error.response.data.errors || {};
        } else if (error.response?.status === 401) {
            serverError.value =
                error.response.data.message ||
                "ID Card Number atau password salah.";
        } else {
            console.error("Login society gagal:", error);
            serverError.value =
                "Terjadi kesalahan saat login. Silakan coba lagi.";
        }
    } finally {
        loading.value = false;
    }
};
</script>
<template>
    <header>
        <div
            class="bg-[#144169] flex gap-4 py-3 px-10 md:px-12 items-center justify-between text-white font-sans"
        >
            <p>instalment cars</p>
            <button class="">LOGIN</button>
        </div>
    </header>
    <main
        class="min-h-screen flex items-center justify-center bg-slate-100 p-4"
    >
        <!-- Kartu Login -->
        <div
            class="w-full max-w-md bg-white/90 p-8 rounded-2xl shadow-lg border border-gray-100"
        >
            <form @submit.prevent="submit" class="flex flex-col gap-5">
                <!-- Header Form -->
                <div class="flex flex-col gap-1 text-center items-center">
                    <h1 class="font-bold text-3xl text-[#144169]">
                        Society Login
                    </h1>
                    <p class="text-sm italic text-gray-500 leading-relaxed">
                        Login dulu sebelum melanjutkan
                    </p>
                </div>

                <!-- Input Email / Username -->
                <div class="flex flex-col gap-1.5">
                    <InputLabel
                        for="id_card_number"
                        value="ID Card Number"
                        class="pt-3 block text-sm font-medium text-slate-700"
                    >
                        id card number
                    </InputLabel>
                    <TextInput
                        id="id_card_number"
                        name="id_card_number"
                        type="id_card_number"
                        v-model="form.id_card_number"
                        placeholder="masukan id card number"
                        autocomplete="id_card_number"
                        required
                        class="block w-full rounded-lg border border-slate-300 shadow-[0_8px_32px_0_rgba(31,38,135,0.15),inset_0_1px_1px_rgba(255,255,255,0.8)] border-white/60 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-emerald-600 focus:outline-none focus:ring-4 focus:ring-emerald-600/10"
                    />
                    <InputError
                        class="mt-2"
                        :message="
                            errors.id_card_number
                                ? errors.id_card_number[0]
                                : ''
                        "
                    />
                </div>

                <!-- Input Password -->
                <div class="flex flex-col gap-1.5">
                    <InputLabel
                        for="password"
                        value="Password"
                        class="pt-3 block text-sm font-medium text-slate-700"
                    >
                        Password
                    </InputLabel>
                    <div class="relative">
                        <TextInput
                            id="password"
                            name="password"
                            :type="showPassword ? 'text' : 'password'"
                            v-model="form.password"
                            placeholder="Masukan password"
                            autocomplete="new-password"
                            required
                            class="block w-full rounded-lg border border-slate-300 shadow-[0_8px_32px_0_rgba(31,38,135,0.15),inset_0_1px_1px_rgba(255,255,255,0.8)] border-white/60 bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-emerald-600 focus:outline-none focus:ring-4 focus:ring-emerald-600/10"
                        />
                        <button
                            type="button"
                            @click="showPassword = !showPassword"
                            class="absolute inset-y-0 right-3 flex items-center text-slate-500 hover:text-emerald-600"
                        >
                            <svg
                                v-if="!showPassword"
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                class="w-5 h-5"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M2.036 12.322a1.012 1.012 0 010-.639C3.423 7.51 7.36 4.5 12 4.5c4.638 0 8.573 3.007 9.963 7.178.07.207.07.431 0 .639C20.577 16.49 16.64 19.5 12 19.5c-4.638 0-8.573-3.007-9.963-7.178z"
                                />
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"
                                />
                            </svg>

                            <svg
                                v-else
                                xmlns="http://www.w3.org/2000/svg"
                                fill="none"
                                viewBox="0 0 24 24"
                                stroke-width="1.5"
                                stroke="currentColor"
                                class="w-5 h-5"
                            >
                                <path
                                    stroke-linecap="round"
                                    stroke-linejoin="round"
                                    d="M3.98 8.223A10.477 10.477 0 001.934 12C3.226 15.338 7.21 18.5 12 18.5c1.6 0 3.1-.36 4.42-.99M6.23 6.23A10.45 10.45 0 0112 4.5c4.79 0 8.774 3.162 10.066 7.5a10.477 10.477 0 01-3.043 4.317M3 3l18 18"
                                />
                            </svg>
                        </button>
                    </div>

                    <InputError
                        class="mt-2"
                        :message="errors.password ? errors.password[0] : ''"
                    />
                </div>

                <!-- Tombol Submit -->
                <button
                    type="submit"
                    class="mt-2 w-full bg-[#144169] text-white font-semibold py-2.5 px-4 rounded-lg hover:bg-[#0f3252] active:scale-[0.99] transition cursor-pointer"
                >
                    MASUK
                </button>
                <p v-if="serverError" class="text-sm text-red-600">
                    {{ serverError }}
                </p>
            </form>
        </div>
    </main>
</template>
