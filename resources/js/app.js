import './bootstrap';

document.addEventListener("DOMContentLoaded", () => {
    const header = document.querySelector("header.header");

    document.addEventListener("scroll", () => {
        if (header) {
            header.classList.toggle("shadow-sm", document.documentElement.scrollTop > 0);
        }
    });
});

import.meta.glob([
    '../assets/img/avatars/**',
]);



import { createApp } from 'vue';
import ExampleComponent from './components/ExampleComponent.vue';

const app = createApp({
    data() {
        return {
            menu: 0
        }
    }
});

app.component('example-component', ExampleComponent);
app.mount('#app');
