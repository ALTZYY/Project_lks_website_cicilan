import "./bootstrap";
import { createApp } from "vue";
import HelloVue from "./Pages/Loginmember.vue";
import Dashboard from "./Pages/Dashboardsociety.vue";
import Validatesociety from "./Pages/validatesociety.vue";
import ListCars from "./Pages/listcars.vue";
import InstalmentCars from "./Pages/instalmentcars.vue";

const app = document.querySelector("#app");
const dashboard = document.querySelector("#dashboard");
const validatesociety = document.querySelector("#validatesociety");
const listcars = document.querySelector("#listcars");
const instalmentcars = document.querySelector("#instalmentcars");

if (app) {
    createApp(HelloVue).mount(app);
}

if (dashboard) {
    createApp(Dashboard).mount(dashboard);
}

if (validatesociety) {
    createApp(Validatesociety).mount(validatesociety);
}

if (listcars) {
    createApp(ListCars).mount(listcars);
}

if (instalmentcars) {
    createApp(InstalmentCars).mount(instalmentcars);
}
