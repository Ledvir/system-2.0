<x-app-layout>
@if (Auth::check())
    @if (Auth::user()->role_id == 1)
        <template v-if="menu == 0">
            <dashboard></dashboard>
        </template>
        <template v-if="menu == 1">
            <category></category>
        </template>
        <template v-if="menu == 2">
            <item></item>
        </template>
        <template v-if="menu == 3">
            <purchase></purchase>
        </template>
        <template v-if="menu == 4">
            <supplier></supplier>
        </template>
        <template v-if="menu == 5">
            <customer></customer>
        </template>
        <template v-if="menu == 6">
            <sale></sale>
        </template>
        <template v-if="menu == 7">
            <rol></rol>
        </template>
        <template v-if="menu == 8">
            <user></user>
        </template>
        <template v-if="menu == 9">
            <purchaseconsultation></purchaseconsultation>
        </template>
        <template v-if="menu == 10">
            <salesinquiry></salesinquiry>
        </template>
        <template v-if="menu == 11">
            <h1>Help</h1>
        </template>
        <template v-if="menu == 12">
            <h1>About</h1>
        </template>
    @elseif (Auth::user()->role_id == 2)
        <template v-if="menu == 0">
            <dashboard></dashboard>
        </template>
        <template v-if="menu == 5">
            <customer></customer>
        </template>
        <template v-if="menu == 6">
            <sale></sale>
        </template>
        <template v-if="menu == 10">
        <salesinquiry></salesinquiry>
        </template>
        <template v-if="menu == 11">
            <h1>Help</h1>
        </template>
        <template v-if="menu == 12">
            <h1>About</h1>
        </template>
    @else
        <template v-if="menu == 0">
            <dashboard></dashboard>
        </template>
        <template v-if="menu == 1">
            <category></category>
        </template>
        <template v-if="menu == 2">
            <item></item>
        </template>
        <template v-if="menu == 3">
            <purchase></purchase>
        </template>
        <template v-if="menu == 4">
            <supplier></supplier>
        </template>
        <template v-if="menu == 9">
            <purchaseconsultation></purchaseconsultation>
        </template>
        <template v-if="menu == 11">
            <h1>Help</h1>
        </template>
        <template v-if="menu == 12">
            <h1>About</h1>
        </template>
    @endif
@endif
</x-app-layout>