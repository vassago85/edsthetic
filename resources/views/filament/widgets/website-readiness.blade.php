<x-filament-widgets::widget>
    <x-filament::section>
        <x-slot name="heading">Website readiness</x-slot>
        <x-slot name="description">{{ $done }} of {{ $total }} items complete.</x-slot>

        <div style="display:flex;flex-direction:column;gap:1rem;">
            <div style="height:.5rem;width:100%;overflow:hidden;border-radius:.125rem;background:rgba(255,255,255,.08);" aria-hidden="true">
                <div style="height:.5rem;width:{{ $percentage }}%;background:var(--primary-500,#a4532a);"></div>
            </div>

            @if (count($outstanding) === 0)
                <p style="font-size:.875rem;color:rgb(229 231 235);">Everything on the pre-launch checklist is done. Good to hand over.</p>
            @else
                <ul style="list-style:none;padding:0;margin:0;font-size:.875rem;border-top:1px solid rgba(255,255,255,.08);">
                    @foreach ($outstanding as $item)
                        <li style="display:flex;align-items:center;justify-content:space-between;gap:1rem;padding:.75rem 0;border-bottom:1px solid rgba(255,255,255,.08);">
                            <div style="display:flex;align-items:flex-start;gap:.75rem;">
                                <span style="margin-top:.125rem;display:inline-flex;height:1.25rem;width:1.25rem;flex:none;align-items:center;justify-content:center;border-radius:9999px;border:1px dashed #f59e0b;color:#f59e0b;" aria-hidden="true">
                                    <svg xmlns="http://www.w3.org/2000/svg" style="height:.75rem;width:.75rem;" viewBox="0 0 20 20" fill="currentColor"><path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM9 9V5a1 1 0 112 0v4a1 1 0 11-2 0zm1 3a1 1 0 100 2 1 1 0 000-2z" clip-rule="evenodd"/></svg>
                                </span>
                                <div>
                                    <p style="margin:0;font-weight:500;color:rgb(229 231 235);">{{ $item['label'] }}</p>
                                    <p style="margin:0;font-size:.75rem;color:rgb(156 163 175);">{{ $item['hint'] }}</p>
                                </div>
                            </div>
                            <a href="{{ $item['url'] }}" style="font-size:.875rem;font-weight:600;color:var(--primary-500,#a4532a);text-decoration:none;">Fix</a>
                        </li>
                    @endforeach
                </ul>
            @endif

            @if (count($completed) > 0)
                <details style="font-size:.875rem;">
                    <summary style="cursor:pointer;font-weight:500;color:rgb(209 213 219);">{{ count($completed) }} already done</summary>
                    <ul style="list-style:none;padding:0;margin:.5rem 0 0;color:rgb(156 163 175);display:flex;flex-direction:column;gap:.25rem;">
                        @foreach ($completed as $item)
                            <li style="display:flex;align-items:center;gap:.5rem;">
                                <svg xmlns="http://www.w3.org/2000/svg" style="height:1rem;width:1rem;color:#10b981;flex:none;" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-7 7a1 1 0 01-1.414 0l-3-3a1 1 0 011.414-1.414L9 11.586l6.293-6.293a1 1 0 011.414 0z" clip-rule="evenodd"/></svg>
                                <span>{{ $item['label'] }}</span>
                            </li>
                        @endforeach
                    </ul>
                </details>
            @endif
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
