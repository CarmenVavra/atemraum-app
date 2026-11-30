<div x-data="toaster" x-on:toast.window="show($event.detail)"
     class="pointer-events-none fixed inset-x-0 z-[70] flex justify-center px-4 bottom-[92px] desk:bottom-7">
    <div role="status" aria-live="polite" class="w-full max-w-[440px]">
        <p x-cloak x-show="visible" x-text="message"
           class="pointer-events-auto rounded-chip bg-ink text-bg px-5 py-3.5 text-[16px] font-semibold" style="box-shadow: var(--shadow)"></p>
    </div>
</div>
