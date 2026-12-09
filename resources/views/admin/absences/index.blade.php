<x-layouts::admin title="Staff Absences">
    <div class="mx-auto w-full max-w-[1600px] space-y-8 py-6 sm:py-10">
        <!-- Header -->
        <div class="space-y-1">
            <h1 class="font-headline text-2xl font-semibold tracking-tight text-gray-900 dark:text-[#f7f8f8] sm:text-3xl">Staff Absences</h1>
            <p class="text-gray-500 dark:text-gray-400">View and track staff absences.</p>
        </div>

        {{-- `staff_id` resolves to the `staff` relation on its own, so the chip
             lists real staff names instead of ids. The start and end dates are
             offered as ranges, which is what a reader actually wants. --}}
        <livewire:admin.record-table
            model="App\Models\StaffAbsence"
            view="admin.absences.table"
            ability="manage absences"
            noun="absences"
            search-placeholder="Search reason..."
            default-sort="starts_at"
            default-direction="desc"
            :per-page="15"
            :searchable="['reason']"
            :labels="[
                'staff_id' => 'Staff',
                'starts_at' => 'Starts',
                'ends_at' => 'Ends',
            ]"
            :selects="['staff_id' => 'staff']"
            :optional="['staff_id']"
            :eager-load="['staff']"
        />
    </div>
</x-layouts::admin>
