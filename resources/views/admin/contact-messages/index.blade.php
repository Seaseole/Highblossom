<x-layouts::admin title="Contact Messages">
    <div class="mx-auto w-full max-w-[1600px] space-y-8 py-6 sm:py-10">
        <!-- Header -->
        <div class="space-y-1">
            <h1 class="font-headline text-2xl font-semibold tracking-tight text-gray-900 dark:text-[#f7f8f8] sm:text-3xl">Contact Messages</h1>
            <p class="text-gray-500 dark:text-gray-400">Manage incoming contact requests.</p>
        </div>

        <livewire:admin.record-table
            model="App\Models\ContactMessage"
            view="admin.contact-messages.table"
            ability="view contact messages"
            noun="messages"
            search-placeholder="Search name, email, subject or message..."
            :per-page="15"
            :searchable="['name', 'email', 'subject', 'message']"
            :labels="['is_read' => 'Status']"
            :selects="['is_read' => ['0' => 'Unread', '1' => 'Read']]"
        />
    </div>
</x-layouts::admin>
