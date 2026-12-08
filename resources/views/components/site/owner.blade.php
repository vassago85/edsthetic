@props(['content', 'ownerImage' => null])
<section id="owner" aria-labelledby="owner-heading">
  <div class="wrap owner">
    <div class="photo">
      @if ($ownerImage)
      <img src="{{ $ownerImage }}" alt="Edwin Bell in the workshop" width="800" height="1000" loading="lazy" decoding="async">
      @else
      <span>Edwin Bell in the workshop</span>
      @endif
    </div>
    <div>
      <h2 id="owner-heading">{{ $content->owner_heading }}</h2>
      <div class="bio">{!! \App\Support\RichText::html($content->owner_bio) !!}</div>
      @if (filled($content->owner_signoff))
      <p class="sign slab">{{ $content->owner_signoff }}</p>
      @endif
    </div>
  </div>
</section>
