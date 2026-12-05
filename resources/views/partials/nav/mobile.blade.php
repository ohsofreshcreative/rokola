{{-- charsi:block slug=layout version=1 schema=1 sha=8e8e25d159a58993 --}}
{{-- Nawigacja mobile: przycisk z aria-expanded, fokus na pierwszym linku po otwarciu, Escape zamyka i wraca do przycisku. --}}
<div class="l-mobile lg:hidden" x-data="{ open: false }" @click.outside="open = false" @keydown.escape.window="if (open) { open = false; $refs.burger.focus() }">
	<button type="button" class="l-mobile__toggle p-2" x-ref="burger" aria-expanded="false" :aria-expanded="open.toString()" aria-controls="{{ $id }}" @click="open = ! open; if (open) $nextTick(() => $refs.panel.querySelector('a, button')?.focus())">
		<span class="sr-only" x-text="open ? @js(__('Zamknij menu', 'sage')) : @js(__('Otwórz menu', 'sage'))">{{ __('Otwórz menu', 'sage') }}</span>
		<svg x-show="! open" class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" /></svg>
		<svg x-show="open" x-cloak class="size-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
	</button>
	<div id="{{ $id }}" x-ref="panel" class="l-mobile__panel section-white absolute inset-x-0 top-full z-50 shadow-lg" x-show="open" x-cloak>
		<nav class="c-main py-4" aria-label="{{ $label }}">
			@if ($items)
				<ul class="flex flex-col gap-1">
					@foreach ($items as $item)
						<li @class(['l-mobile__item', 'is-active' => $item['active']]) @if ($item['children']) x-data="{ sub: {{ $item['active'] ? 'true' : 'false' }} }" @endif>
							<div class="flex items-center justify-between gap-2">
								<a class="block min-w-0 break-words py-2" href="{{ $item['url'] }}" @if ($item['target']) target="{{ $item['target'] }}" rel="noopener" @endif @if ($item['current']) aria-current="page" @endif>{{ $item['title'] }}</a>
								@if ($item['children'])
									<button type="button" class="p-2" aria-expanded="{{ $item['active'] ? 'true' : 'false' }}" :aria-expanded="sub.toString()" aria-controls="{{ $id }}-{{ $item['id'] }}" @click="sub = ! sub">
										<span class="sr-only">{{ sprintf(__('Rozwiń podmenu: %s', 'sage'), $item['title']) }}</span>
										<svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" /></svg>
									</button>
								@endif
							</div>
							@if ($item['children'])
								<ul id="{{ $id }}-{{ $item['id'] }}" class="flex flex-col gap-1 pl-4" x-show="sub" @if (! $item['active']) x-cloak @endif>
									@foreach ($item['children'] as $child)
										<li @class(['is-active' => $child['active']])>
											<a class="block break-words py-2" href="{{ $child['url'] }}" @if ($child['target']) target="{{ $child['target'] }}" rel="noopener" @endif @if ($child['current']) aria-current="page" @endif>{{ $child['title'] }}</a>
										</li>
									@endforeach
								</ul>
							@endif
						</li>
					@endforeach
				</ul>
			@endif
			@if (! empty($cta['url']))
				<x-button class="mt-4" :href="$cta['url']" :target="$cta['target'] ?: null">{{ $cta['title'] ?: __('Kontakt', 'sage') }}</x-button>
			@endif
		</nav>
	</div>
</div>
