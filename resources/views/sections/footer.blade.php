{{-- Stopka — Figma 83406:20475 --}}
@php($footerLogo = !empty($logo_footer['url']) ? $logo_footer : $logo)
{{-- „Brak marginesu footera”: strony, wpisy CPT offer i kategorie offer_category (przy kategorii pole terminu, nie ostatniego wpisu z pętli).
     Archiwum /uroczystosci/ nie ma obiektu z polami — ma ten sam układ co kategoria, więc zawsze bez marginesu. --}}
@php($noFooterMargin = is_post_type_archive('offer') || ((is_singular() || is_tax('offer_category')) && get_field('no_footer_margin', get_queried_object())))

<footer @class([ 'l-footer footer isolate bg-primary-bg shadow-top-lg overflow-hidden relative z-10' , '-smt'=> !$noFooterMargin && !is_singular('post') && !is_category(),
	])>

	{{-- Figma __glow 63352:728: rozmyta elipsa (asset 2197 × 1341 px) w trybie overlay przy dolnej krawędzi stopki --}}
	<img class="__glow absolute top-91 left-1/2 -translate-x-1/2 z-1 max-w-none mix-blend-overlay pointer-events-none" src="{{ get_template_directory_uri() }}/resources/images/footer-glow.svg" alt="" aria-hidden="true">

	<div class="__main relative z-3 flex flex-col gap-16 py-30">

		{{-- Logo i media społecznościowe nad przerywaną linią --}}
		<div class="__top c-main w-full flex flex-wrap items-center justify-between gap-6 pb-6 border-b border-dashed border-white">
			@if (!empty($footerLogo['url']))
			<a href="{{ home_url('/') }}" class="__logo block py-2">
				<img src="{{ $footerLogo['url'] }}" alt="{{ ($footerLogo['alt'] ?? '') ?: $siteName }}" class="w-auto h-20">
			</a>
			@endif

			<div class="flex flex-wrap items-center gap-10">
				{{-- Widget „Footer 1” (Godziny otwarcia) w górnym pasku, po prawej stronie logo --}}
				@if (is_active_sidebar('sidebar-footer-1'))
				<div class="__hours">@php(dynamic_sidebar('sidebar-footer-1'))</div>
				@endif

				@if (!empty($socials))
				<div class="__social flex items-center gap-4">
					@foreach ($socials as $network => $url)
					<a href="{{ $url }}" target="_blank" rel="noopener" class="block transition-opacity duration-300 hover:opacity-70" aria-label="{{ ucfirst($network) }}">
						<img src="{{ get_template_directory_uri() }}/resources/images/footer-{{ $network }}.svg" width="24" height="24" alt="" aria-hidden="true">
					</a>
					@endforeach
				</div>
				@endif
			</div>
		</div>

		<div class="c-main w-full">
			<div class="__content flex flex-col lg:flex-row gap-8">

				{{-- Kolumna kontaktowa (Opcje motywu → Dane kontaktowe) --}}
				@if (!empty($footer_contact))
				<div class="__contact flex flex-col gap-6 w-full lg:flex-1 lg:max-w-109">
					<p class="font-header text-h5 text-white">{{ __('Kontakt', 'sage') }}</p>

					<div class="flex flex-col gap-4">
						@if (!empty($footer_contact['address']))
						<div class="__link flex items-center gap-4">
							<img class="shrink-0" src="{{ get_template_directory_uri() }}/resources/images/footer-pin.svg" width="28" height="28" alt="" aria-hidden="true">
							<div class="__txt text-white">{!! wp_kses_post($footer_contact['address']) !!}</div>
						</div>
						@endif

						@if (!empty($footer_contact['phone']))
						<a href="tel:{{ preg_replace('/[^0-9+]/', '', $footer_contact['phone']) }}" class="__link flex items-center gap-4 text-white">
							<img class="shrink-0" src="{{ get_template_directory_uri() }}/resources/images/footer-phone.svg" width="28" height="28" alt="" aria-hidden="true">
							<span>{{ $footer_contact['phone'] }}</span>
						</a>
						@endif

						@if (!empty($footer_contact['email']))
						<a href="mailto:{{ $footer_contact['email'] }}" class="__link flex items-center gap-4 text-white">
							<img class="shrink-0" src="{{ get_template_directory_uri() }}/resources/images/footer-mail.svg" width="28" height="28" alt="" aria-hidden="true">
							<span>{{ $footer_contact['email'] }}</span>
						</a>
						@endif
					</div>
				</div>
				@endif

				{{-- Kolumny z widgetów „Footer 2–4” (Menu, Uroczystości, Ważne informacje); „Footer 1” jest w górnym pasku --}}
				{{-- lg: trzy kolumny zgrupowane przy prawej krawędzi kontenera (justify-end), przerwa od kolumny Kontakt zostaje po lewej --}}
				<div class="__widgets grid lg:flex lg:flex-1 lg:justify-end gap-8 lg:gap-24">
					@for ($i = 2; $i <= 4; $i++)
						@if (is_active_sidebar('sidebar-footer-' . $i))
						<div class="min-w-0">@php(dynamic_sidebar('sidebar-footer-' . $i))</div>
						@endif
					@endfor
				</div>

			</div>
		</div>
	</div>

	<div class="__bottom relative z-2 border-t border-primary-400">
		<div class="c-main flex flex-wrap items-center justify-center gap-x-8 gap-y-12 py-12">
			<p class="text-sm text-white">Copyright ©{{ date('Y') }} {{ $siteName }}. All rights reserved.</p>

			<span class="hidden md:flex items-center justify-center w-0 h-6" aria-hidden="true">
				<img class="rotate-90 max-w-none" src="{{ get_template_directory_uri() }}/resources/images/footer-line.svg" width="24" height="1" alt="">
			</span>

			<p class="flex items-center gap-2 text-sm text-white">
				Designed &amp; Developed by
				<a target="_blank" rel="nofollow noopener" href="https://www.ohsofresh.pl" title="OhSoFresh"><img class="oh" src="{{ get_template_directory_uri() }}/resources/images/ohsofresh.svg" alt="OhSoFresh"></a>
			</p>
		</div>
	</div>

</footer>
