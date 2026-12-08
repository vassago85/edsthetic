@props(['business'])
<footer>
  <div class="wrap">
    <div>
      <h4>{{ $business->business_name }}</h4>
      <p class="muted">Kitchens, cupboards and carpentry. Gauteng.</p>
    </div>
    <div>
      <h4>Contact</h4>
      <p class="muted">
        <a href="{{ \App\Support\Phone::tel($business->phone) }}">{{ $business->phone }}</a><br>
        <a href="mailto:{{ $business->email }}">{{ $business->email }}</a>
      </p>
    </div>
    <div>
      <h4>Hours</h4>
      <p class="muted">{{ $business->hours }}</p>
      @if (filled($business->registration_number) && $business->registration_number !== '[Registration number]')
      <p class="muted" style="margin-top:12px">{{ $business->registration_number }}</p>
      @endif
      <p class="muted" style="margin-top:12px"><a href="#terms">Terms</a></p>
    </div>
  </div>
</footer>
