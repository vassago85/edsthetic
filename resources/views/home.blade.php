@extends('layouts.site')

@section('content')
@php
    $includeGallery = $showGallery || auth()->check();
@endphp
<main id="main">
<x-site.hero :content="$content" :business="$business" :heroImage="$ogImage" :show-gallery="$showGallery" />
<x-site.hardware :tiles="$hardwareTiles" />
    <x-site.services :has-gallery="$showGallery" />
<x-site.owner :content="$content" :ownerImage="$ownerImage" />
@if ($includeGallery)
<livewire:gallery-grid />
@endif
<x-site.process :content="$content" />
<x-site.aftercare :content="$content" :business="$business" />
<x-site.terms :content="$content" />
<x-site.contact :business="$business" />
</main>
@endsection
