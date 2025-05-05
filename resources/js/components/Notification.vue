<template>
    <li class="nav-item dropdown"><a class="nav-link" data-coreui-toggle="dropdown" href="#" role="button"
            aria-haspopup="true" aria-expanded="false">
            <i class="cil-bell icon icon-lg">

            </i> <span class="badge badge-sm bg-danger">{{ notifications.length }}</span></a>
        <div class="dropdown-menu dropdown-menu-end pt-0">
            <div class="dropdown-header bg-body-tertiary text-body-secondary fw-semibold rounded-top mb-2">Notifications
            </div>
            <div v-if="notifications.length">
    <li v-for="notification in notifications" :key="notification.id">
        <a class="dropdown-item" href="#">
            <i class="cil-bell icon icon-lg">

            </i> {{ notification.data.data.purchases.msj }}<span class="badge badge-sm bg-info ms-2">{{
                notification.data.data.purchases.number }}</span></a><a class="dropdown-item" href="#">
            <i class="cil-bell icon icon-lg">

            </i> {{ notification.data.data.sales.msj }}<span class="badge badge-sm bg-success ms-2">{{
                notification.data.data.sales.number }}</span></a>
    </li>
    </div>
    <div v-else>
        <a href=""><span>Does not have notifications.</span></a>
    </div>
    </div>
    </li>
</template>

<script>
export default {
    props: ['notifications'],
    data() {
        return {

        }
    }
}
</script>