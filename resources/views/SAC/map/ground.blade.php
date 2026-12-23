@extends('layouts.app')
@section('content')
<style>
    .ground-map-frame {
        display: block; width: 100%; border: 0; border-radius: 12px; background: #0b0f14;
        height: calc(100vh - 145px); min-height: 460px;
    }
</style>
{{-- Next.js app: public/ground-map, source next/ground-map --}}
<iframe class="ground-map-frame" src="{{ $src }}" title="Sabasaba ground map" allow="fullscreen" allowfullscreen></iframe>
@endsection
