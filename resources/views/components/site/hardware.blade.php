@props(['tiles' => []])
@php
    $tiles = $tiles !== [] ? $tiles : \App\Models\SiteAsset::HARDWARE_CAPTIONS;
    $normalized = [];
    foreach ($tiles as $index => $tile) {
        if (is_string($tile)) {
            $normalized[] = ['url' => null, 'caption' => $tile];
        } else {
            $normalized[] = [
                'url' => $tile['url'] ?? null,
                'caption' => $tile['caption'] ?? (\App\Models\SiteAsset::HARDWARE_CAPTIONS[$index] ?? 'Detail'),
            ];
        }
    }
    while (count($normalized) < 4) {
        $normalized[] = [
            'url' => null,
            'caption' => \App\Models\SiteAsset::HARDWARE_CAPTIONS[count($normalized)] ?? 'Detail',
        ];
    }
@endphp
<section id="hardware" aria-labelledby="hardware-heading">
  <div class="wrap hw">
    <div>
      <h2 id="hardware-heading">What's inside matters more than the door</h2>
      <p>Most kitchens look good on the day they go in. The difference shows in year five, when the drawers still close soft and the doors still line up.</p>
      <p>We fit [hinge brand] hinges and soft-close, [runner brand] drawer runners and handles from [handle supplier]. They cost more than the standard stuff. We don't offer a cheaper option, because we'd be the ones coming back to fix it.</p>
      <p>Our boards are cut and edged by [cutting supplier]. We tried several before settling on them, because their cutting is accurate and their edging holds. We assemble and fit everything ourselves.</p>
    </div>
    <div class="hw-tiles">
      @foreach (array_slice($normalized, 0, 4) as $tile)
      <div class="hw-tile">
        @if (filled($tile['url']))
        <img src="{{ $tile['url'] }}" alt="{{ $tile['caption'] }}" width="600" height="600" loading="lazy" decoding="async">
        @else
        <div class="ph">Close-up</div>
        @endif
        <span>{{ $tile['caption'] }}</span>
      </div>
      @endforeach
    </div>
  </div>
</section>
