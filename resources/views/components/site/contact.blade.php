@props(['business'])
@php
    $tel = \App\Support\Phone::tel($business->phone);
    $whatsapp = \App\Support\Phone::whatsappChat($business->whatsapp_number, $business->phone, 'Hello, I would like a quote.');
    $address = trim((string) $business->address);
    $showAddress = $address !== '' && ! preg_match('/^\[.*\]$/', $address);
@endphp
<section id="contact" aria-labelledby="contact-heading">
  <div class="wrap contact">
    <div class="contact-copy">
      <h2 id="contact-heading">Book a site measure</h2>
      <p class="lead">Tell us what you're thinking of and roughly where. We'll come out, measure and send a written, itemised quote.</p>
      <div class="quick">
        <a class="btn btn-secondary" href="{{ $tel }}">Call {{ $business->phone }}</a>
        @if ($whatsapp)
        <a class="btn" href="{{ $whatsapp }}" target="_blank" rel="noopener noreferrer">WhatsApp us</a>
        @endif
      </div>
      <dl>
        <div>
          <dt>Email</dt>
          <dd><a href="mailto:{{ $business->email }}">{{ $business->email }}</a></dd>
        </div>
        @if ($showAddress)
        <div>
          <dt>Workshop</dt>
          <dd>{{ $address }}</dd>
        </div>
        @endif
        <div>
          <dt>Hours</dt>
          <dd>{{ $business->hours }}</dd>
        </div>
        <div>
          <dt>Areas</dt>
          <dd>{{ $business->service_area }}</dd>
        </div>
      </dl>
      <p class="helpful">Helpful to have: rough measurements, the finish you like and an idea of budget and timing.</p>
    </div>
    <livewire:quote-form />
  </div>
</section>
