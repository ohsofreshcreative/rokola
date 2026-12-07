<!--- catering --->

@if (!empty($block->preview))
@include('blocks.previews.preview-catering')
@else

{{-- Konfigurator cateringu: krok 1 — kategorie z pozycjami i podsumowanie, krok 2 — formularz CF7.
     Karta, ornamenty i dane kontaktowe jak w wariancie formularza bloku Kontakt (Figma 83498:11623).
     Stan w Alpine (resources/js/blocks/catering.js); wybrane ilości trafiają do ukrytego pola CF7 catering-order. --}}
<section
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class(['b-catering relative bg-main -menu-pt', $section_class => filled($section_class)])
	x-data="cateringConfigurator(@js($categories))"
	x-on:wpcf7mailsent="reset()">

	<div x-ref="top" class="__card relative overflow-clip mx-auto w-full max-w-356 bg-primary-800 text-white px-6 py-16 md:pt-26 md:pb-18 mt-20">
		<img class="__ornament absolute top-20 left-16 w-122 max-w-none h-auto -translate-1/2 -rotate-45 pointer-events-none" src="{{ get_template_directory_uri() }}/resources/images/contact-ornament.svg" alt="" aria-hidden="true">
		<img class="__ornament absolute top-20 right-16 w-122 max-w-none h-auto translate-x-1/2 -translate-y-1/2 rotate-45 pointer-events-none" src="{{ get_template_directory_uri() }}/resources/images/contact-ornament.svg" alt="" aria-hidden="true">

		<div class="relative z-10 flex flex-col items-center gap-16">
			@if (!empty($g_catering['header']))
			<h1 class="text-h1 text-white text-center">{{ $g_catering['header'] }}</h1>
			@endif

			<div class="flex flex-col gap-12 w-full max-w-259">

				{{-- KROK 1: wybór pozycji --}}
				<div x-show="step === 1" class="__step flex flex-col lg:flex-row lg:items-start gap-8">
					<div class="__categories flex-1 flex flex-col gap-6">
						@forelse ($categories as $c => $category)
						<div class="__category border border-white/70 scroll-mt-28">
							<button
								type="button"
								class="__toggle w-full flex items-center justify-between gap-4 p-6 text-xl text-left text-white cursor-pointer"
								x-on:click="toggle({{ $c }}, $el.closest('.__category'))"
								x-bind:aria-expanded="(open === {{ $c }}).toString()"
								aria-controls="catering-category-{{ $c }}">
								<span>{{ $category['name'] }}</span>
								<svg class="shrink-0 w-6 h-6 transition-transform duration-300" x-bind:class="open === {{ $c }} && 'rotate-180'" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true">
									<path stroke-linecap="round" stroke-linejoin="round" d="m6 9 6 6 6-6" />
								</svg>
							</button>

							<div id="catering-category-{{ $c }}" x-show="open === {{ $c }}" x-cloak class="__panel border-t border-white/70 px-6 pb-6">
								@if (!empty($category['info']))
								<p class="__info flex items-center gap-4 py-6 text-secondary-200">
									<svg class="shrink-0 w-8 h-8" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.25" stroke="currentColor" aria-hidden="true">
										<circle cx="12" cy="12" r="10" />
										<path stroke-linecap="round" d="M12 11v6M12 7.5v.01" />
									</svg>
									<span>{{ $category['info'] }}</span>
								</p>
								@endif

								<ul class="__items flex flex-col">
									@foreach ($category['items'] as $item)
									<li class="__item flex items-center justify-between gap-6 py-4 border-b border-white/50 last:border-b-0 text-white">
										<div class="flex flex-col gap-1">
											<p class="font-header text-h6 text-white">{{ $item['name'] }}</p>
											<p class="text-secondary-200">{{ \App\Support\Catering::price($item['price']) }}zł / {{ $item['unit'] }}</p>
										</div>

										<div class="__qty shrink-0 flex items-center gap-2 rounded-full border border-primary px-2 py-1">
											<button type="button" class="__step-btn flex items-center justify-center w-8 h-8 text-white cursor-pointer disabled:opacity-40 disabled:cursor-not-allowed" x-on:click="dec('{{ $item['id'] }}')" x-bind:disabled="!qty['{{ $item['id'] }}']" aria-label="{{ sprintf(__('Zmniejsz ilość: %s', 'sage'), $item['name']) }}">
												<svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" d="M5 12h14" /></svg>
											</button>
											<output class="w-8 text-center text-white" x-text="qty['{{ $item['id'] }}']" aria-live="polite">0</output>
											<button type="button" class="__step-btn flex items-center justify-center w-8 h-8 text-white cursor-pointer" x-on:click="inc('{{ $item['id'] }}')" aria-label="{{ sprintf(__('Zwiększ ilość: %s', 'sage'), $item['name']) }}">
												<svg class="w-4 h-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" aria-hidden="true"><path stroke-linecap="round" d="M12 5v14M5 12h14" /></svg>
											</button>
										</div>
									</li>
									@endforeach
								</ul>
							</div>
						</div>
						@empty
						<p class="text-white">{{ __('Oferta cateringu jest w przygotowaniu.', 'sage') }}</p>
						@endforelse
					</div>

					<aside class="__summary shrink-0 flex flex-col gap-6 w-full lg:w-80 lg:sticky lg:top-28 bg-white text-main p-6" aria-live="polite">
						<h2 class="text-h4 text-main">{{ __('Podsumowanie', 'sage') }}</h2>

						<p x-show="!lines.length" class="text-main">{{ __('Nie wybrano jeszcze żadnych pozycji.', 'sage') }}</p>

						<ul x-show="lines.length" x-cloak class="flex flex-col gap-1">
							<template x-for="line in lines" :key="line.id">
								<li class="flex flex-col">
									<span class="font-header text-main" x-text="line.qty + 'x ' + line.name"></span>
									<span class="text-sm text-primary-400" x-text="price(line.price) + 'zł / ' + line.unit"></span>
								</li>
							</template>
						</ul>

						<div class="grid grid-cols-2 gap-4 pt-6 border-t border-main">
							<div class="flex flex-col gap-1">
								<p class="font-header text-primary-400">{{ __('Wybrane pozycje', 'sage') }}</p>
								<p class="font-header text-h5 text-main" x-text="lines.length">0</p>
							</div>
							<div class="flex flex-col gap-1">
								<p class="font-header text-primary-400">{{ __('Łączna kwota', 'sage') }}</p>
								<p class="font-header text-h5 text-main" x-text="price(total) + ' zł'">0 zł</p>
							</div>
						</div>

						<x-button tag="button" type="button" variant="primary" class="__next self-start disabled:opacity-50 disabled:cursor-not-allowed" x-on:click="next()" x-bind:disabled="!lines.length">
							{{ __('Przejdź dalej', 'sage') }}
						</x-button>
					</aside>
				</div>

				{{-- KROK 2: formularz CF7 (przycisk „Powrót” jest w szablonie formularza: data-catering-back) --}}
				@if (!empty($g_catering['shortcode']))
				<div x-show="step === 2" x-cloak class="__form relative w-full text-left">
					{!! do_shortcode($g_catering['shortcode']) !!}
				</div>
				@endif

				{{-- Dane kontaktowe z Ustawień motywu → Sekcja Kontakt --}}
				<div class="__info grid grid-cols-1 md:grid-cols-3 gap-6 pt-6 border-t border-dotted border-white font-header text-h6 text-white">
					@if (!empty($contact['phone2']) || !empty($contact['mail']))
					<div class="flex flex-col">
						@if (!empty($contact['phone2']))
						<a href="tel:{{ preg_replace('/[^0-9+]/', '', $contact['phone2']) }}">{{ $contact['phone2'] }}</a>
						@endif
						@if (!empty($contact['mail']))
						<a href="mailto:{{ $contact['mail'] }}">{{ $contact['mail'] }}</a>
						@endif
					</div>
					@endif
					@if (!empty($contact['hours']))
					<p class="whitespace-pre-line">{{ $contact['hours'] }}</p>
					@endif
					@if (!empty($contact['address']))
					<p>{{ $contact['address'] }}</p>
					@endif
				</div>
			</div>
		</div>
	</div>
</section>

@endif
