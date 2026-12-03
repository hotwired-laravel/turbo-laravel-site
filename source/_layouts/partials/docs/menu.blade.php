@if ($language ?? null)
  <p class="mb-5 flex items-center gap-2 px-3 font-display text-lg leading-6 font-bold text-ink">
    {{ $language }}
    @if ($badge ?? null)
      <span class="rounded-full bg-ember-soft px-1.5 py-px font-body text-[10px] leading-3 font-semibold tracking-wide text-ember-strong uppercase">{{ $badge }}</span>
    @endif
  </p>
@endif
@foreach ($menu as $heading => $section)
  <p @class(['mb-1.5 px-3 text-[13px] leading-[18px] font-semibold text-ink-subtle', 'mt-6' => ! $loop->first])>{{ $heading }}</p>
  <ul>
    @foreach ($section['children'] as $text => $link)
      <li><a href="{{ $link }}" @if ($path === rtrim($link, '/')) aria-current="page" @endif>{{ $text }}</a></li>
    @endforeach
  </ul>
@endforeach
