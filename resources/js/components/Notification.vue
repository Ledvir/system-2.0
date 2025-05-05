<template>
    <li class="nav-item dropdown"><a class="nav-link" data-coreui-toggle="dropdown" href="#" role="button"
            aria-haspopup="true" aria-expanded="false">
            <i class="cil-bell icon icon-lg">

            </i> <span class="badge badge-sm bg-danger">{{ notifications.length }}</span></a>
        <div class="dropdown-menu dropdown-menu-end pt-0">
            <div class="dropdown-header bg-body-tertiary text-body-secondary fw-semibold rounded-top mb-2">Notifications
            </div>
            <div v-if="notifications.length">
    <li v-for="notification in list" :key="notification.id">
        <a class="dropdown-item" href="#">
            <i class="cil-bell icon icon-lg">

            </i> {{ notification.purchases.msj }}<span class="badge badge-sm bg-info ms-2">{{
                notification.purchases.number }}</span></a><a class="dropdown-item" href="#">
            <i class="cil-bell icon icon-lg">

            </i> {{ notification.sales.msj }}<span class="badge badge-sm bg-success ms-2">{{
                notification.sales.number }}</span></a>
    </li>
    </div>
    <div v-else>
        <p><span>Does not have notifications.</span></p>
    </div>
    </div>
    </li>
</template>

<script>
export default {
    props: ['notifications'],
    data() {
        return {
            notificationsArray: [],
        }
    },
    computed: {
        list: function () {
            // return this.notifications[0];
            this.notificationsArray = Object.values(this.notifications[0]);            

            if (this.notifications == '') {
                return this.notificationsArray = [];
            } else {
                this.notificationsArray = Object.values(this.notifications[0]);

                if (this.notificationsArray.length > 3) {
                    return Object.values(this.notificationsArray[4]);
                } else {
                    return Object.values(this.notificationsArray[0]);
                }
            }
        }
    }
}
</script>