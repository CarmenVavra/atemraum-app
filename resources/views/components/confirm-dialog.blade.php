{{-- Globaler, ruhiger Bestätigungsdialog. Aufruf per JS: confirmDialog({ title, message, confirmLabel }) --}}
<div x-data="confirmDialog" x-on:confirm-dialog.window="ask($event.detail)">
    <div x-cloak x-show="open" class="fixed inset-0 z-[60] flex items-end tablet:items-center justify-center" x-on:keydown.escape.window="open && answer(false)">
        <div class="absolute inset-0" style="background: var(--scrim)" x-on:click="answer(false)" aria-hidden="true"></div>
        <div role="alertdialog" aria-modal="true" aria-labelledby="confirm-title" aria-describedby="confirm-message" x-trap="open"
             class="relative w-full tablet:w-[min(92%,460px)] bg-surface border border-line rounded-t-sheet tablet:rounded-sheet p-6 pb-safe" style="box-shadow: var(--shadow)">
            <h2 id="confirm-title" class="text-[21px] font-semibold" x-text="title"></h2>
            <p id="confirm-message" class="mt-2 text-ink2" x-text="message" x-show="message"></p>
            <div class="mt-6 grid grid-cols-2 gap-3">
                <button type="button" x-ref="cancel" class="btn-outline min-h-[52px]" x-on:click="answer(false)" x-text="cancelLabel"></button>
                <button type="button" class="btn-pri min-h-[52px]" x-on:click="answer(true)" x-text="confirmLabel"></button>
            </div>
        </div>
    </div>
</div>
