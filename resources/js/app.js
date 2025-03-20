import './bootstrap';
import {createApp} from 'vue/dist/vue.esm-bundler';
import RoleFilter from "./components/RoleFilter.vue";

createApp({
    components: {
        RoleFilter,
    },
}).mount('#body');