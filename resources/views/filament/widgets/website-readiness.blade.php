<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">Website readiness</x-slot>
        <x-slot name="description">{{ $done }} of {{ $total }} items complete</x-slot>
        <x-slot name="headerEnd">
            <span class="er-readiness-count">{{ $percentage }}%</span>
        </x-slot>

        <div class="er-stack">
            <div class="er-readiness-progress" aria-hidden="true">
                <div class="er-readiness-progress-bar" style="width: {{ $percentage }}%"></div>
            </div>

            @if (count($outstanding) === 0)
                <p class="er-readiness-label">Everything on the checklist is done. The website is ready to hand over.</p>
            @else
                <ul class="er-readiness-list">
                    @foreach ($outstanding as $item)
                        <li class="er-readiness-item">
                            <div class="er-readiness-item-head">
                                <x-filament::icon icon="heroicon-o-exclamation-circle" class="er-readiness-icon" />
                                <div>
                                    <p class="er-readiness-label">{{ $item['label'] }}</p>
                                    <p class="er-readiness-hint">{{ $item['hint'] }}</p>
                                </div>
                            </div>
                            <a href="{{ $item['url'] }}" class="er-readiness-fix">Fix &rarr;</a>
                        </li>
                    @endforeach
                </ul>
            @endif

            @if (count($completed) > 0)
                <details class="er-readiness-done">
                    <summary>{{ count($completed) }} completed</summary>
                    <ul>
                        @foreach ($completed as $item)
                            <li>
                                <x-filament::icon icon="heroicon-o-check" />
                                <span>{{ $item['label'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </details>
            @endif
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
