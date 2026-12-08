@props(['business', 'showGallery' => false])
@php
    $whatsapp = \App\Support\Phone::whatsappChat($business->whatsapp_number, $business->phone, 'Hello, I would like a quote.');
@endphp
<header x-data="{ open: false }" @keydown.escape.window="open = false">
  <div class="wrap nav">
    <a class="brand" href="#top">
      <img
        class="brand-logo"
        src="{{ asset('images/brand/logo-black-600.png') }}"
        srcset="{{ asset('images/brand/logo-black-600.png') }} 600w, {{ asset('images/brand/logo-black-1200.png') }} 1200w"
        sizes="180px"
        width="180"
        height="112"
        alt="{{ $business->business_name }}"
        decoding="async"
      >
    </a>
    <button class="menu" type="button" aria-controls="links" :aria-expanded="open ? 'true' : 'false'" @click="open = !open">Menu</button>
    <ul class="links" id="links" :class="{ open: open }" @click="open = false">
      <li><a href="#work">What we build</a></li>
      @if ($showGallery)
      <li><a href="#gallery">Work</a></li>
      @endif
      <li><a href="#aftercare">Aftercare</a></li>
      <li><a href="#contact">Contact</a></li>
      @if ($whatsapp)
      <li><a class="wa" href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer">WhatsApp us</a></li>
      @endif
    </ul>
  </div>
</header>
