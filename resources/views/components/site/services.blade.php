@props(['hasGallery' => false])
<section id="work" aria-labelledby="work-heading">
  <div class="wrap">
    <h2 id="work-heading">What we build</h2>
    <p class="lead">Everything is made to measure for the room it goes into. No flat-pack carcasses squeezed into a space they weren't designed for.</p>
    <div class="service-list">
      @foreach (\App\Support\SiteProfile::services() as $service)
        @php
          $href = ($hasGallery && filled($service['category'] ?? null))
            ? url('/?category='.$service['category']).'#gallery'
            : null;
        @endphp
        @if ($href)
        <a class="service-row" href="{{ $href }}">
          <h3>{{ $service['name'] }}</h3>
          <p>{{ $service['description'] }}</p>
        </a>
        @else
        <div class="service-row">
          <h3>{{ $service['name'] }}</h3>
          <p>{{ $service['description'] }}</p>
        </div>
        @endif
      @endforeach
      {{--
      Cabinet facelifts (restore when needed):
      Refresh existing cabinets with new doors, wraps, handles and practical upgrades.
      --}}
    </div>
  </div>
</section>
