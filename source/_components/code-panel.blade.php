{{--
  A dark code card. Pass `tabs` (['php' => 'PHP', 'rust' => 'Rust']) to switch between the ports'
  samples, with the slot holding one element per language marked data-lang="php|rust".
  `filename` may be a string or an array keyed by language.
--}}
@props(['accent' => 'wire', 'filename' => null, 'tabs' => null])

@php
  $filenames = is_array($filename) ? $filename : array_filter([$filename]);
@endphp

<div @if ($filenames || $tabs) data-chrome @endif {{ $attributes->class([
  'code-panel overflow-hidden rounded-2xl bg-code-bg text-code-ink',
  'shadow-wire' => $accent === 'wire',
  'shadow-ember' => $accent === 'ember',
]) }}>
  @if ($filenames || $tabs)
    <div class="flex min-h-9 items-center gap-2 bg-code-chrome px-4 py-1.5 font-code text-[12.5px] leading-4 font-medium text-code-muted">
      <span @class(['size-2 shrink-0 rounded-full', 'bg-wire' => $accent === 'wire', 'bg-ember' => $accent === 'ember'])></span>

      @foreach ($filenames as $language => $name)
        <span class="truncate" @if (is_string($language)) data-lang="{{ $language }}" @endif>{{ $name }}</span>
      @endforeach

      @if ($tabs)
        <div role="group" aria-label="Language" class="ml-auto flex shrink-0 gap-1">
          @foreach ($tabs as $language => $label)
            <button type="button" class="lang-tab cursor-pointer rounded-md px-2 py-1 text-code-muted hover:text-code-ink focus-visible:outline-2 focus-visible:outline-offset-1 focus-visible:outline-syntax-keyword" data-language-target="tab" data-action="language#select" data-language-language-param="{{ $language }}">{{ $label }}</button>
          @endforeach
        </div>
      @endif
    </div>
  @endif

  {{ $slot }}
</div>
