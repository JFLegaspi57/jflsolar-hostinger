<x-site-layout :title="$product->name" :path="'/products/'.$product->slug" :description="$product->summary ?: $product->name" :noindex="$product->is_sample" :reviews-above-footer="false" :share-image="$product->images->firstWhere('is_cover', true) ?? $product->images->first()">
    <x-detail.product :product="$product" :settings="$settings" />
</x-site-layout>
