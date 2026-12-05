{{-- charsi:block slug=layout version=1 schema=1 sha=6a9d96adc91061d6 --}}
{{-- Nawigacja desktop: dropdown jako przycisk rozwijania (disclosure), Escape zamyka i wraca do przycisku. --}}
<nav class="l-nav" aria-label="{{ $label }}">
	<ul class="l-nav__list flex flex-wrap items-center gap-x-6 gap-y-2">
		@foreach ($items as $item)
			@if ($item['children'])
				<li @class(['l-nav__item relative', 'is-active' => $item['active']]) x-data="{ open: false }" @mouseenter="open = true" @mouseleave="open = false" @focusout="if (! $el.contains($event.relatedTarget)) open = false" @keydown.escape.stop="if (open) { open = false; $refs.toggle.focus() }">
					<span class="flex items-center gap-1">
						<a class="l-nav__link break-words" href="{{ $item['url'] }}" @if ($item['target']) target="{{ $item['target'] }}" rel="noopener" @endif @if ($item['current']) aria-current="page" @endif>{{ $item['title'] }}</a>
						<button type="button" class="l-nav__toggle p-1" x-ref="toggle" aria-expanded="false" :aria-expanded="open.toString()" aria-controls="{{ $id }}-{{ $item['id'] }}" @click="open = ! open">
							<span class="sr-only">{{ sprintf(__('Rozwiń podmenu: %s', 'sage'), $item['title']) }}</span>
							<svg class="size-4" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true"><path fill-rule="evenodd" d="M5.23 7.21a.75.75 0 0 1 1.06.02L10 11.17l3.71-3.94a.75.75 0 1 1 1.08 1.04l-4.25 4.5a.75.75 0 0 1-1.08 0l-4.25-4.5a.75.75 0 0 1 .02-1.06Z" clip-rule="evenodd" /></svg>
						</button>
					</span>
					<ul id="{{ $id }}-{{ $item['id'] }}" class="l-nav__sub section-white absolute left-0 top-full z-50 min-w-56 max-w-xs py-2 shadow-lg" x-show="open" x-cloak>
						@foreach ($item['children'] as $child)
							<li @class(['l-nav__subitem', 'is-active' => $child['active']])>
								<a class="block break-words px-4 py-2" href="{{ $child['url'] }}" @if ($child['target']) target="{{ $child['target'] }}" rel="noopener" @endif @if ($child['current']) aria-current="page" @endif>{{ $child['title'] }}</a>
							</li>
						@endforeach
					</ul>
				</li>
			@else
				<li @class(['l-nav__item', 'is-active' => $item['active']])>
					<a class="l-nav__link break-words" href="{{ $item['url'] }}" @if ($item['target']) target="{{ $item['target'] }}" rel="noopener" @endif @if ($item['current']) aria-current="page" @endif>{{ $item['title'] }}</a>
				</li>
			@endif
		@endforeach
	</ul>
</nav>
