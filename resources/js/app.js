import './bootstrap';

// import Alpine from 'alpinejs';

// window.Alpine = Alpine;

// Alpine.start();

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
import Category from './components/Category.vue';
import Item from './components/Item.vue';
import Customer from './components/Customer.vue';
import Supplier from './components/Supplier.vue';
import Rol from './components/Rol.vue';
import User from './components/User.vue';
import Purchase from './components/Purchase.vue';
import vSelect from "vue-select";
import 'vue-select/dist/vue-select.css';
import Sale from './components/Sale.vue';
import Dashboard from './components/Dashboard.vue';
import PurchaseConsultation from './components/PurchaseConsultation.vue';
import SalesInquiry from './components/SalesInquiry.vue';
import Notification from './components/Notification.vue';

const app = createApp({
    data() {
        return {
            menu: 0,
            notifications: []
        }
    },
    created() {
        let me = this;

        axios.post('/notification/get')
            .then(function (response) {
                // handle success
                // console.log(response.data);
                me.notifications = response.data;
            })
            .catch(function (error) {
                // handle error
                console.log(error);
            })
            .finally(function () {
                // always executed
            });

            let userId = $('meta[name="userId"]').attr('content');

            Echo.private('App.Models.User.' + userId).notification((notification) => {
                // console.log(notification);
                me.notifications.unbshift(notification);
            })
    }
});

app.component('category', Category);
app.component('item', Item);
app.component('customer', Customer);
app.component('supplier', Supplier);
app.component('rol', Rol);
app.component('user', User);
app.component('purchase', Purchase);
app.component("v-select", vSelect);
app.component('sale', Sale);
app.component('dashboard', Dashboard);
app.component('purchaseconsultation', PurchaseConsultation);
app.component('salesinquiry', SalesInquiry);
app.component('notification', Notification);
app.mount('#app');
