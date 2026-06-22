<x-filament-panels::page>
    <div class="space-y-6">

        <x-filament::section>
            <x-slot name="heading">Current Configuration</x-slot>

            <div class="space-y-3 text-sm">
                <div class="flex items-center gap-3">
                    <span class="w-32 font-medium text-gray-500 dark:text-gray-400">Site ID</span>
                    <span class="font-mono text-gray-900 dark:text-white">
                        {{ $siteId ?: '— not set' }}
                    </span>
                </div>

                <div class="flex items-center gap-3">
                    <span class="w-32 font-medium text-gray-500 dark:text-gray-400">API URL</span>
                    <span class="font-mono text-gray-900 dark:text-white">
                        {{ $apiUrl ?: '— not set' }}
                    </span>
                </div>
            </div>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Embed Code</x-slot>

            @if ($siteId)
                <p class="mb-3 text-sm text-gray-500 dark:text-gray-400">
                    Add this script to the <code class="font-mono">&lt;head&gt;</code> of your website:
                </p>

                <div
                    x-data="{
                        copied: false,
                        code: `<script src='https://cdn.behavora.com/widget/loader.js' data-site-id='{{ $siteId }}' data-api-url='{{ $apiUrl }}'><\/script>`,
                        copy() {
                            navigator.clipboard.writeText(this.code);
                            this.copied = true;
                            setTimeout(() => this.copied = false, 2000);
                        }
                    }"
                    style="position: relative;"
                >
                    <pre class="rounded-lg bg-gray-100 p-4 text-sm font-mono dark:bg-gray-800" style="overflow-x: auto; padding-right: 5rem;">&lt;script
    src="https://cdn.behavora.com/widget/loader.js"
    data-site-id="{{ $siteId }}"
    data-api-url="{{ $apiUrl }}"&gt;&lt;/script&gt;</pre>
                    <div style="position: absolute; top: 0.75rem; right: 0.75rem;">
                        <x-filament::button @click="copy()" color="gray" size="sm">
                            <span x-text="copied ? 'Copied!' : 'Copy'">Copy</span>
                        </x-filament::button>
                    </div>
                </div>
            @else
                <p class="text-sm text-danger-600 dark:text-danger-400">
                    Set <code class="font-mono">BEHAVORA_SITE_ID</code> in your <code class="font-mono">.env</code> to generate embed code.
                </p>
            @endif
        </x-filament::section>

        @if ($connectionStatus)
            <x-filament::section>
                <x-slot name="heading">Connection Status</x-slot>

                @if ($connectionStatus === 'success')
                    <div class="flex items-center gap-2 text-success-600 dark:text-success-400">
                        <x-heroicon-o-check-circle style="width: 1.25rem; height: 1.25rem; flex-shrink: 0;" />
                        <span>{{ $connectionMessage }}</span>
                    </div>
                @else
                    <div class="flex items-center gap-2 text-danger-600 dark:text-danger-400">
                        <x-heroicon-o-x-circle style="width: 1.25rem; height: 1.25rem; flex-shrink: 0;" />
                        <span>{{ $connectionMessage }}</span>
                    </div>
                @endif
            </x-filament::section>
        @endif

        <x-filament::section>
            <x-slot name="heading">Setup Instructions</x-slot>

            <p class="mb-3 text-sm text-gray-500 dark:text-gray-400">
                Add the following variables to your application's <code class="font-mono">.env</code> file:
            </p>

            <pre class="rounded-lg bg-gray-100 p-4 text-sm font-mono dark:bg-gray-800">BEHAVORA_SITE_ID=your-site-id
BEHAVORA_API_URL=https://api.behavora.com</pre>
        </x-filament::section>

    </div>
</x-filament-panels::page>
