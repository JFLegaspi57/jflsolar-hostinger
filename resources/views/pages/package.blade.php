<x-site-layout :title="$pkg->name" :path="'/packages/'.$pkg->slug" :description="$pkg->summary ?: $pkg->name" :noindex="$pkg->is_sample" :reviews-above-footer="false" :share-image="$pkg->images->firstWhere('is_cover', true) ?? $pkg->images->first()">
    <x-detail.package :pkg="$pkg" :settings="$settings" />
</x-site-layout>
