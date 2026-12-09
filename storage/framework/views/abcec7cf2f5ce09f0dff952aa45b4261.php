<div
    <?php \Livewire\Features\SupportCompiledWireKeys\SupportCompiledWireKeys::$currentLoop['key'] = 'dashboard-clock'; ?>wire:key="dashboard-clock"
    wire:poll.1s.visible
>
    
    <time class="hb-clock" datetime="<?php echo e($iso); ?>"><?php echo e($clock); ?><span class="hb-clock__seconds">:<?php echo e($seconds); ?></span></time>
</div><?php /**PATH C:\laragon\www\Highblossom\resources\views/livewire/dashboard-clock.blade.php ENDPATH**/ ?>