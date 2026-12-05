{{-- /installation-fees: the installation fee per package, on the website itself; staff only (404 for everyone else), not indexed. --}}
<x-site-layout title="Installation fees (staff only)" path="/installation-fees" :noindex="true" :reviews-above-footer="false">
    <x-container class="py-10 sm:py-14">
        <p class="text-sm font-semibold tracking-wide text-danger-700 uppercase">Staff only</p>
        <h1 class="mt-1 text-3xl font-extrabold text-steel-950 sm:text-4xl">Installation fees</h1>
        <p class="mt-2 mb-8 max-w-3xl text-steel-700">Installation, testing and commissioning fee for each complete hybrid PV system package, VAT exclusive. Only signed-in JFL Solar staff can open this page.</p>
        @include('partials.installation-fees-body')
    </x-container>
</x-site-layout>
