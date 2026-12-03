{{-- PHP/Rust tabs, driven by language_controller.js. Every set of tabs on the page follows one choice. --}}
@props(['tabs' => ['php' => 'PHP', 'rust' => 'Rust'], 'badges' => []])

<div role="group" aria-label="Language" {{ $attributes->class('flex shrink-0 gap-1') }}>
  @foreach ($tabs as $language => $label)
    <button type="button" class="lang-tab cursor-pointer rounded-md px-2 py-1 text-code-muted hover:text-code-ink focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-syntax-keyword" data-language-target="tab" data-action="language#select" data-language-language-param="{{ $language }}">{{ $label }}@isset($badges[$language])<span class="ml-1.5 rounded-full bg-ember-soft px-1.5 py-px font-body text-[10px] leading-3 font-semibold tracking-wide text-ember-strong uppercase">{{ $badges[$language] }}</span>@endisset</button>
  @endforeach
</div>
