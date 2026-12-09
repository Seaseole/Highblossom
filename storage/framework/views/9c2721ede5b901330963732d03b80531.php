

<div
    x-show="$store.adminConfirm.open"
    x-cloak
    class="hb-modal"
>
    <div
        x-dialog="$store.adminConfirm.open"
        data-dialog-close="$store.adminConfirm.settle(false)"
        x-show="$store.adminConfirm.open"
        role="alertdialog"
        aria-modal="true"
        aria-labelledby="admin-confirm-title"
        aria-describedby="admin-confirm-lede"
        class="hb-modal__panel"
        @click.outside="$store.adminConfirm.settle(false)"
    >
        <h3 id="admin-confirm-title" class="hb-modal__title" x-text="$store.adminConfirm.title"></h3>

        <p id="admin-confirm-lede" class="hb-modal__body" x-text="$store.adminConfirm.message"></p>

        <div class="hb-modal__foot">
            
            <button
                type="button"
                data-dialog-initial
                @click="$store.adminConfirm.settle(false)"
                class="hb-btn"
                x-text="$store.adminConfirm.cancelLabel || 'Cancel'"
            ></button>

            <button
                type="button"
                @click="$store.adminConfirm.settle(true)"
                :class="$store.adminConfirm.danger ? 'hb-btn hb-btn--danger' : 'hb-btn hb-btn--primary'"
                x-text="$store.adminConfirm.confirmLabel || 'Continue'"
            ></button>
        </div>
    </div>
</div>
<?php /**PATH C:\laragon\www\Highblossom\resources\views/components/admin/confirm-dialog.blade.php ENDPATH**/ ?>