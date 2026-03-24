<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm uppercase tracking-[0.22em] text-stone-500">Customers</p>
            <h2 class="mt-2 text-3xl font-semibold text-stone-900">Add customer</h2>
        </div>
    </x-slot>

    @include('customers.partials.form', ['action' => route('customers.store'), 'method' => 'POST', 'customer' => null])
</x-app-layout>
