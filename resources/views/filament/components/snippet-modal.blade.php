<div x-data="{ copied: false }">
    <div class="rounded-lg bg-gray-900 p-4 relative">
        <button
            type="button"
            x-on:click="
                navigator.clipboard.writeText($refs.snippetCode.textContent).then(() => {
                    copied = true;
                    setTimeout(() => copied = false, 2000);
                })
            "
            class="absolute top-3 right-3 inline-flex items-center gap-1 rounded-md bg-white/10 px-3 py-1.5 text-xs font-medium text-white hover:bg-white/20 transition"
        >
            <template x-if="!copied">
                <span class="flex items-center gap-1">
                    <x-heroicon-m-clipboard-document class="w-4 h-4" />
                    Copy
                </span>
            </template>
            <template x-if="copied">
                <span class="flex items-center gap-1 text-green-400">
                    <x-heroicon-m-check class="w-4 h-4" />
                    Copied!
                </span>
            </template>
        </button>

        <pre
            x-ref="snippetCode"
            class="text-sm text-gray-200 overflow-x-auto whitespace-pre-wrap break-all max-h-96 overflow-y-auto pr-20"
            style="font-family: 'SF Mono', Monaco, Consolas, monospace; font-size: 12px; line-height: 1.5;"
        >{{ $snippet }}</pre>
    </div>

    <div class="mt-4 text-sm text-gray-500 dark:text-gray-400 space-y-2">
        <p><strong>Instructions:</strong></p>
        <ol class="list-decimal list-inside space-y-1">
            <li>In Shopify Admin, go to <strong>Online Store &rarr; Themes &rarr; Customize</strong></li>
            <li>From the page dropdown at the top, select <strong>Checkout and accounts &rarr; Thank you</strong></li>
            <li>Click <strong>Add section</strong> &rarr; <strong>Custom Liquid</strong></li>
            <li>Paste the code above into the Custom Liquid box</li>
            <li>Click <strong>Save</strong></li>
        </ol>
    </div>
</div>
