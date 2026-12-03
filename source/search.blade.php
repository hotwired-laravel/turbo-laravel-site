@extends('_layouts.site')

@section('title', 'Search | Docs | Turbo Laravel')

@section('body')
<main class="mx-auto max-w-[768px] px-6 pt-12 pb-24">
  <article class="doc-article">
    <h1 class="doc-title">Search results for <span id="search-term" class="text-wire-strong"></span></h1>

    <div id="search-results"></div>
  </article>
</main>

{{-- The latest docs of both ports. The 1.x docs and the Bootcamp have their own search pages. --}}
<script>
window.store = {
  @foreach (['php' => $docs, 'rust' => $rust] as $port => $collection)
    @foreach ($collection as $docPage)
      "{{ $port }}-{{ $docPage->getFilename() }}": {
        "title": "{{ $docPage->title }}",
        "content": "{{ json_encode(trim(Illuminate\Support\Str::after(strip_tags($docPage->getContent()), "\n")), JSON_HEX_TAG, 512) }}",
        "url": "{{ $docPage->getUrl() }}",
        "port": "{{ $port }}",
      },
    @endforeach
  @endforeach
}
</script>
@endsection
