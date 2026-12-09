<x-layouts::admin title="Visitor Analytics">
    {{-- The page is one measure, so the wrapper only sets the column: the masthead,
         the range control and every band below belong to the component that owns
         the data. The h1 that used to live here was a Tailwind `text-3xl` in
         `text-gray-900`, a second type system beside the desk's. --}}
    <div class="mx-auto w-full max-w-[86rem]">
        <livewire:analytics-dashboard />
    </div>
</x-layouts::admin>
