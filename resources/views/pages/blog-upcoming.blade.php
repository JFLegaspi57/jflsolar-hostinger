{{-- A scheduled blog post opened before its date: its banner photo, title, a very short teaser and the planned date, never the post itself. --}}
@php
    use App\Support\Ui;
    $title = $tagalog ? ($tl['title'] ?? $post->title) : $post->title;
    $date = $tagalog ? \App\Support\Blog::dateTl($post) : \App\Support\Blog::date($post);
    $path = '/blog/'.$post->slug.($tagalog ? '/tagalog' : '');
    // A very short teaser: the excerpt cut to about 25 words.
    $teaser = \Illuminate\Support\Str::words(trim((string) ($tagalog ? ($tl['excerpt'] ?? '') : $post->excerpt)), 25, '…');
    $soon = ($tagalog ? 'Malapit na: ilalathala sa ' : 'Coming soon: to be published on ').$date;
    // Same banner as a published post: "Title: subtitle" shows the subtitle on a smaller second line.
    $heroTitle = str_contains($title, ': ')
        ? new \Illuminate\Support\HtmlString(e(\Illuminate\Support\Str::before($title, ': ')).'<span class="sr-only">:</span><span class="mt-2 block text-lg leading-snug font-semibold text-white/90 sm:text-2xl">'.e(\Illuminate\Support\Str::after($title, ': ')).'</span>')
        : $title;
@endphp
<x-site-layout :title="$title" :path="$path" :noindex="true" :reviews-above-footer="false" :lang="$tagalog ? 'fil' : 'en-PH'">
    @if ($post->cover)
        <x-page-hero :eyebrow="$tagalog ? 'Malapit na' : 'Coming soon'" :title="$heroTitle" :intro="$soon" :image="$post->cover->url($post->cover->bestWidth(1280))" :srcset="$post->cover->srcset()"
            :image-alt="$post->cover->alt" :focus="\App\Support\Blog::focus($post->cover)" :flip="true" protect tall title-class="text-3xl leading-[1.08] font-extrabold sm:text-4xl" />
    @else
        <x-page-header :eyebrow="$tagalog ? 'Malapit na' : 'Coming soon'" :title="$title" :intro="$soon" />
    @endif
    <x-container class="py-10 sm:py-14">
        <div class="mx-auto w-full max-w-3xl text-center">
            @if ($teaser !== '')
                <p class="text-lg text-steel-800">{{ $teaser }}</p>
            @endif
            <p class="mt-6 inline-block rounded-full bg-gold-50 px-4 py-1.5 font-semibold text-gold-800">{{ $soon }}</p>
            <div class="mt-8 flex flex-col justify-center gap-2 sm:flex-row">
                <a href="/blog" class="{{ Ui::button('primary', 'lg') }}">{{ $tagalog ? 'Basahin ang ibang post' : 'Read other posts' }}</a>
            </div>
        </div>
    </x-container>
</x-site-layout>
