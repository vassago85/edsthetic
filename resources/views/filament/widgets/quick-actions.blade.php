<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">Quick actions</x-slot>

        <ul class="er-quick-grid">
            @foreach ($actions as $action)
                <li>
                    <a href="{{ $action['url'] }}" class="er-quick-action">
                        <span class="er-quick-icon">
                            <x-filament::icon :icon="$action['icon']" />
                        </span>
                        <span class="er-quick-body">
                            <span class="er-quick-label">{{ $action['label'] }}</span>
                            <span class="er-quick-desc">{{ $action['description'] }}</span>
                        </span>
                        <x-filament::icon icon="heroicon-m-chevron-right" class="er-quick-chevron" />
                    </a>
                </li>
            @endforeach
        </ul>
    </x-filament::section>
</x-filament-widgets::widget>
