<div
    wire:key="dashboard-clock"
    wire:poll.1s.visible
>
    {{-- The seconds are the same in both hour preferences, so they hang off the
         formatted minute rather than joining the format rule. --}}
    <time class="hb-clock" datetime="{{ $iso }}">{{ $clock }}<span class="hb-clock__seconds">:{{ $seconds }}</span></time>
</div>