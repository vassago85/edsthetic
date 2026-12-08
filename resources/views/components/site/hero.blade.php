@props(['content', 'business', 'heroImage' => null, 'showGallery' => false])
<div class="hero" id="top">
  <div class="hero-copy">
    <h1>{{ $content->hero_heading }}</h1>
    <p>{{ $content->hero_text }}</p>
    <div class="cta">
      <a class="btn" href="#contact">Book a site measure</a>
      @if ($showGallery)
      <a class="btn-link" href="#gallery">See the work</a>
      @else
      <a class="btn-link" href="#work">See what we build</a>
      @endif
    </div>
    <p class="note">Gauteng. Outside Gauteng we charge AA rates for travel.</p>
    @auth
      @unless ($heroImage)
      <span class="stand-in">Stand-in. Replace by selecting a hero photo in Site settings.</span>
      @endunless
    @endauth
  </div>
  <div class="hero-photo">
    @if ($heroImage)
      <img src="{{ $heroImage }}" alt="{{ $business->business_name }} recent work" width="1400" height="933" fetchpriority="high">
    @endif
  </div>
</div>
