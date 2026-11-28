@extends('layouts.app')
@section('title', 'Services')
@section('content')
<section class="section">
    <div class="wrap">
        <h2>Services</h2>
        <p class="lede">Facetline designs custom rings, repairs fine jewelry, offers resizing and polishing, and supports appraisal documentation across metro Austin.</p>
        <div class="grid-3">
            @foreach([
                ['custom-design','Custom Design','https://images.unsplash.com/photo-1605100804763-247f67b3557e?auto=format&fit=crop&w=1600&q=80'],
                ['jewelry-repair','Jewelry Repair','https://images.unsplash.com/photo-1599643478518-a784e5dc4c8f?auto=format&fit=crop&w=1600&q=80'],
                ['resizing','Ring Resizing','https://images.unsplash.com/photo-1617038260897-41a1f14a8ca0?auto=format&fit=crop&w=1600&q=80'],
                ['polish-rhodium','Polish & Rhodium','https://images.unsplash.com/photo-1601121141461-9d6644217108?auto=format&fit=crop&w=1600&q=80'],
                ['appraisal-docs','Appraisal Documentation','https://images.unsplash.com/photo-1535632066927-ab7c9ab60908?auto=format&fit=crop&w=1600&q=80'],
                ['heirloom-restyle','Heirloom Restyle','https://images.unsplash.com/photo-1611591437281-460bfbe1220a?auto=format&fit=crop&w=1600&q=80'],
            ] as [$slug,$title,$img])
                <a class="service-tile" href="{{ route('services.show', $slug) }}">
                    <img src="{{ $img }}" alt="{{ $title }}">
                    <div class="pad"><h3>{{ $title }}</h3></div>
                </a>
            @endforeach
        </div>
    </div>
</section>
@endsection
