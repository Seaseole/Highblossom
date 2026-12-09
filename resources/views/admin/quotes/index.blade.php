<x-layouts::admin title="Quotes">
    <div class="mx-auto w-full max-w-[1600px] space-y-8 py-6 sm:py-10">
        <!-- Header -->
        <div class="flex flex-col justify-between gap-6 md:flex-row md:items-center">
            <div class="space-y-1">
                <h1 class="font-headline text-2xl font-semibold tracking-tight text-gray-900 dark:text-[#f7f8f8] sm:text-3xl">Quote Requests</h1>
                <p class="text-gray-500 dark:text-gray-400">Monitor and manage incoming requests for solutions.</p>
            </div>
        </div>

        {{-- The bar, the table and the pager are one Livewire component, so a
             filter narrows the rows in place. Only what the schema cannot know
             is declared here: the status vocabulary, the two relations behind
             the foreign keys, and the columns the search box covers. --}}
        <livewire:admin.record-table
            model="App\Models\Quote"
            view="admin.quotes.table"
            ability="view bookings"
            noun="quotes"
            search-placeholder="Search customer or vehicle details..."
            :per-page="20"
            :searchable="['name', 'email', 'phone', 'vehicle_type', 'make_model', 'reg_number']"
            :labels="[
                'glass_type_id' => 'Glass type',
                'service_type_id' => 'Service type',
                'make_model' => 'Make and model',
                'reg_number' => 'Registration',
                'vehicle_type' => 'Vehicle type',
                'mobile_service' => 'Mobile service',
                'created_at' => 'Received',
            ]"
            :selects="[
                'status' => [
                    'pending' => 'Pending',
                    'contacted' => 'Contacted',
                    'completed' => 'Completed',
                    'cancelled' => 'Cancelled',
                ],
                'glass_type_id' => 'glassType',
                'service_type_id' => 'serviceType',
            ]"
            :optional="['glass_type_id', 'service_type_id']"
            :eager-load="['glassType', 'serviceType']"
        />
    </div>
</x-layouts::admin>
