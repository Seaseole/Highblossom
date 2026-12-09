<x-layouts::admin title="{{ __('admin-bookings.title') }}">
    <div class="mx-auto w-full max-w-[1600px] space-y-6 py-6 sm:py-8">
        <!-- Header -->
        <div class="flex flex-col justify-between gap-4 border-b border-gray-200/80 pb-5 dark:border-[#23252a] md:flex-row md:items-center">
            <div class="space-y-1">
                <h1 class="font-headline text-2xl font-semibold tracking-tight text-gray-900 dark:text-[#f7f8f8] sm:text-3xl">
                    {{ __('admin-bookings.title') }}
                </h1>
                <p class="text-sm text-[#62666d] dark:text-[#8a8f98]">Manage and track customer bookings.</p>
            </div>
        </div>

        {{-- `service_type` and `damage_type` are not declared as pickers: both
             columns are cast to a backed enum, so the component reads their
             vocabulary straight off the enum. Only the status list and the
             searchable columns need saying here. --}}
        <livewire:admin.record-table
            model="App\Models\Booking"
            view="admin.bookings.table"
            ability="view bookings"
            noun="bookings"
            search-placeholder="Search client name or email..."
            :per-page="15"
            :searchable="['client_name', 'client_email']"
            :labels="[
                'client_name' => 'Client',
                'client_email' => 'Client email',
                'client_phone' => 'Client phone',
                'scheduled_at' => 'Scheduled',
                'total_price' => 'Price',
                'service_type' => 'Service',
                'damage_type' => 'Damage type',
                'prefers_whatsapp' => 'Prefers WhatsApp',
                'vehicle_details' => 'Vehicle details',
                'client_address' => 'Client address',
            ]"
            :selects="[
                'status' => [
                    'pending' => 'Pending',
                    'confirmed' => 'Confirmed',
                    'completed' => 'Completed',
                    'cancelled' => 'Cancelled',
                ],
            ]"
            :eager-load="['inspection', 'user']"
        />
    </div>
</x-layouts::admin>
