<script setup>
import Header from "../components/header.vue";
import TextInput from "../components/TextInput.vue";
import { ref } from "vue";
import { useForm } from "@inertiajs/vue3";
import Awalan from "../components/awalan.vue";

const submit = () => {
    form.post(route("login"), {
        onFinish: () => form.reset("password"),
    });
};

const incomeOptions = [
    { id: 1, label: "Yes", value: true },
    {
        id: 2,
        label: "No",
        value: false,
    },
];

const sukses = ref("berhasil");

const form = useForm({
    are_you_working: "",
    job: "",
    job_descirption: "",
    income: "",
    explaint: "",
});
</script>
<template>
    <div class="flex min-h-screen flex-col">
        <Header />
        <main class="flex flex-1 flex-col gap-5">
            <Awalan Title="Request data validation" />

            <!-- Samakan px-10 agar rata kiri dengan Dashboard, dan gunakan -mt-2 agar menempel tepat di bawahnya -->

            <form
                @submit.prevent="submit"
                class="px-10 flex flex-col gap-4 -mt-2"
            >
                <div class="flex gap-10">
                    <h2 class="mb-4 text-2xl font-semibold text-slate-600">
                        Are you working
                    </h2>
                    <select
                        id="income"
                        v-model="form.are_you_working"
                        required
                        class="w-auto px-3.5 py-2.5 bg-white border border-gray-300 rounded-lg text-sm text-gray-700 focus:outline-none focus:ring-2 focus:ring-[#144169] focus:border-transparent transition cursor-pointer"
                    >
                        <option value="" disabled>-- Are You Working --</option>

                        <option
                            v-for="item in incomeOptions"
                            :key="item.id"
                            :value="item.value"
                        >
                            {{ item.label }}
                        </option>
                    </select>
                </div>
                <TextInput
                    id="job"
                    name="job"
                    type="job"
                    v-model="form.job"
                    placeholder="Your Job"
                    autocomplete="job"
                    required
                    class="block w-1/2 rounded-lg border border-black bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-emerald-600 focus:outline-none focus:ring-4 focus:ring-emerald-600/10"
                />
                <textarea
                    id="job_descirption"
                    name="job_descirption"
                    v-model="form.job_descirption"
                    placeholder="Description your job"
                    required
                    rows="5"
                    class="block w-1/2 resize-y rounded-lg border border-black bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-emerald-600 focus:outline-none focus:ring-4 focus:ring-emerald-600/10"
                ></textarea>
                <TextInput
                    id="income"
                    name="income"
                    type="income"
                    v-model="form.income"
                    placeholder="Your income"
                    autocomplete="income"
                    required
                    class="block w-1/2 rounded-lg border border-black bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-emerald-600 focus:outline-none focus:ring-4 focus:ring-emerald-600/10"
                />
                <h2 class="mb-4 text-2xl font-semibold text-slate-600">
                    Reason
                </h2>
                <textarea
                    id="explaint"
                    name="explaint"
                    v-model="form.explaint"
                    placeholder="Description"
                    required
                    rows="5"
                    class="mb-5 block w-1/2 resize-y rounded-lg border border-black bg-white px-4 py-3 text-sm text-slate-900 placeholder:text-slate-400 transition focus:border-emerald-600 focus:outline-none focus:ring-4 focus:ring-emerald-600/10"
                ></textarea>
                <button
                    type="submit"
                    class="bg-[#144169] text-white font-semibold py-2.5 rounded-lg hover:bg-[#0f3252] active:scale-[0.99] transition cursor-pointer"
                >
                    SEND REQUEST
                </button>
            </form>
            <h1 v-if="!sukses" class="bg-emerald-400 p-2 rounded-lg">
                {{ sukses }}
            </h1>
        </main>
        <footer
            class="mt-auto bg-[#144169] px-4 py-4 text-center text-sm text-white"
        >
            &copy; {{ currentYear }} Instalment Cars. All rights reserved.
        </footer>
    </div>
</template>
