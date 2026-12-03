{{-- PHP/Rust tabs, driven by language_controller.js. Every set of tabs on the page follows one choice. --}}
@props(['tabs' => ['php' => 'PHP', 'rust' => 'Rust']])

<div role="group" aria-label="Language" {{ $attributes->class('flex shrink-0 gap-1') }}>
  @foreach ($tabs as $language => $label)
    <button type="button" class="lang-tab cursor-pointer rounded-md px-2 py-1 text-code-muted hover:text-code-ink focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-syntax-keyword" data-language-target="tab" data-action="language#select" data-language-language-param="{{ $language }}">{{ $label }}</button>
  @endforeach
</div>
