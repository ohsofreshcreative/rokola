<!--- reviews -->

@if (!empty($block->preview))
@include('blocks.previews.preview-reviews')
@else

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-reviews relative -smt' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>
	<div class="__wrapper c-main">
		<div class="__content flex flex-col gap-10">
			<div class="flex flex-col gap-8">
				<div class="__top flex flex-col md:flex-row md:items-center md:justify-between gap-8">
					@if(!empty($header) || !empty($g_reviews['text']))
					<div class="__txts flex flex-col gap-6 w-full md:w-136">
						@if(!empty($header))
						<h2 data-gsap-element="header" class="text-h2 text-main">{{ $header }}</h2>
						@endif
						@if(!empty($g_reviews['text']))
						<div data-gsap-element="txt" class="__txt text-main">{!! $g_reviews['text'] !!}</div>
						@endif
					</div>
					@endif

					@if(!empty($g_reviews['score']) || !empty($g_reviews['score_label']))
					<div data-gsap-element="txt" class="__score flex items-center gap-4">
						@if(!empty($g_reviews['score']))
						<p class="text-h1 font-header text-primary">{{ $g_reviews['score'] }}</p>
						@endif
						<div class="flex items-center gap-2">
							@if(!empty($g_reviews['score_label']))
							<p class="__lead text-xl text-main">{{ $g_reviews['score_label'] }}</p>
							@endif
							<img src="{{ get_template_directory_uri() }}/resources/images/google-color.svg" alt="Google" class="w-6 h-6" />
						</div>
					</div>
					@endif
				</div>

				{{-- Animacja GSAP na kontenerze, nie na .swiper-wrapper — wrapper przesuwa Swiper przez transform.
				     w-full: CSS Swipera daje .swiper marginesy auto, które w kolumnowym flexie wyłączają rozciąganie —
				     bez stałej szerokości kontener rósł razem ze slajdami w pętli aż do 33 554 432 px. --}}
				<div data-gsap-element="swiper" class="swiper reviews-swiper w-full">
					<div class="swiper-wrapper">
						@foreach($r_reviews as $card)
						<div class="swiper-slide">
							<div class="__card flex flex-col items-start gap-4 bg-white h-full px-8 pt-12 pb-6">
								<div class="review-content-wrapper flex flex-col gap-4 w-full">
									<div class="__user flex items-center gap-4">
										@if(!empty($card['image']['ID']))
										{!! wp_get_attachment_image($card['image']['ID'], 'thumbnail', false, ['class' => '__avatar w-10 h-10 rounded-full object-cover shrink-0', 'loading' => 'lazy']) !!}
										@elseif(!empty($card['name']))
										<span class="__avatar flex items-center justify-center w-10 h-10 rounded-full bg-primary-800 text-lg leading-6 text-white shrink-0" aria-hidden="true">{{ mb_substr($card['name'], 0, 1) }}</span>
										@endif
										@if(!empty($card['name']))
										<b class="__name text-xl text-main">{{ $card['name'] }}</b>
										@endif
									</div>

									<div class="flex items-center gap-4">
										<img src="{{ get_template_directory_uri() }}/resources/images/review-stars.svg" alt="{{ __('Ocena 5 na 5', 'sage') }}" class="h-5 w-auto" />
										@if(!empty($card['position']))
										<p class="__date text-sm leading-6 text-main">{{ $card['position'] }}</p>
										@endif
									</div>

									@if(!empty($card['header']))
									<p class="text-h6 font-header text-main">{!! wp_kses_post($card['header']) !!}</p>
									@endif

									@if(!empty($card['txt']))
									<div class="__txt leading-6 text-main line-clamp-7">{!! wp_kses_post($card['txt']) !!}</div>
									@endif
								</div>
								<button type="button" class="btn-more hidden text-secondary-700 cursor-pointer">{{ __('Czytaj więcej', 'sage') }}</button>
							</div>
						</div>
						@endforeach
					</div>

					<div data-gsap-element="arrows" class="__nav w-full z-10 flex flex-col md:flex-row items-center pointer-events-none gap-4 mt-16">
						<div class="flex items-center pointer-events-none gap-4 order-2 md:order-1">
							<button type="button" class="__prev rounded-full bg-secondary text-white h-14 w-14 flex items-center justify-center pointer-events-auto cursor-pointer transition-all duration-300 shrink-0" aria-label="{{ __('Poprzednia opinia', 'sage') }}">
								<svg xmlns="http://www.w3.org/2000/svg" width="13" height="12" viewBox="0 0 13 12" fill="none" aria-hidden="true">
									<path d="M0.270429 5.31498C0.270706 5.31469 0.270937 5.31435 0.27126 5.31406L5.08882 0.281803C5.44973 -0.0951806 6.03348 -0.0937777 6.39273 0.285093C6.75194 0.663916 6.75055 1.27664 6.38964 1.65367L3.15514 5.03226L12.078 5.03226C12.5872 5.03226 13 5.46552 13 6C13 6.53448 12.5872 6.96774 12.078 6.96774L3.15518 6.96774L6.3896 10.3463C6.75051 10.7234 6.75189 11.3361 6.39269 11.7149C6.03344 12.0938 5.44963 12.0951 5.08877 11.7182L0.271213 6.68594C0.270936 6.68565 0.270706 6.68531 0.270383 6.68502C-0.0907122 6.30673 -0.08956 5.69202 0.270429 5.31498Z" fill="currentColor" />
								</svg>
							</button>
							<button type="button" class="__next rounded-full bg-secondary text-white h-14 w-14 flex items-center justify-center pointer-events-auto cursor-pointer transition-all duration-300 shrink-0" aria-label="{{ __('Następna opinia', 'sage') }}">
								<svg xmlns="http://www.w3.org/2000/svg" width="13" height="12" viewBox="0 0 13 12" fill="none" aria-hidden="true">
									<path d="M12.7296 5.31498C12.7293 5.31469 12.7291 5.31435 12.7287 5.31406L7.91118 0.281803C7.55027 -0.0951806 6.96652 -0.0937777 6.60727 0.285093C6.24806 0.663916 6.24945 1.27664 6.61036 1.65367L9.84486 5.03226L0.921985 5.03226C0.412773 5.03226 0 5.46552 0 6C0 6.53448 0.412773 6.96774 0.921985 6.96774L9.84482 6.96774L6.6104 10.3463C6.24949 10.7234 6.24811 11.3361 6.60731 11.7149C6.96657 12.0938 7.55037 12.0951 7.91123 11.7182L12.7288 6.68594C12.7291 6.68565 12.7293 6.68531 12.7296 6.68502C13.0907 6.30673 13.0896 5.69202 12.7296 5.31498Z" fill="currentColor" />
								</svg>
							</button>
						</div>

						{{-- Pasek postępu --}}
						<div class="__progress w-full md:flex-1 h-1 bg-white rounded-full overflow-hidden md:ml-10 order-1 md:order-2">
							<div class="__progress-fill w-0 h-full bg-secondary rounded-full transition-all duration-300"></div>
						</div>
					</div>
				</div>
			</div>

			@if(!empty($g_reviews['button']['url']))
			<div data-gsap-element="btn">
				<a class="__more group inline-flex items-center gap-2 py-1 text-main" href="{{ $g_reviews['button']['url'] }}" @if (!empty($g_reviews['button']['target'])) target="{{ $g_reviews['button']['target'] }}" rel="noopener" @endif>
					<span>{{ $g_reviews['button']['title'] ?: $g_reviews['button']['url'] }}</span>
					<img class="w-5 h-auto transition-transform duration-200 ease-out group-hover:translate-x-1 group-focus-visible:translate-x-1 motion-reduce:transition-none"src="{{ get_template_directory_uri() }}/resources/images/arrow-more.svg" alt="" aria-hidden="true">
				</a>
			</div>
			@endif
		</div>
	</div>
	<div id="review-popup" class="review-popup fixed inset-0 bg-black/50 z-50 flex items-center justify-center p-4 hidden">
		<div class="review-popup__content bg-white rounded-lg shadow-xl p-8 md:p-12 max-w-3xl w-full relative" role="dialog" aria-modal="true">
			<button type="button" class="review-popup__close absolute top-4 right-4 text-gray-500 hover:text-gray-800 transition-colors" aria-label="{{ __('Zamknij', 'sage') }}">
				<svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true">
					<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
				</svg>
			</button>
			<div id="review-popup-text" class="prose max-w-none mb-4">
			</div>
			<div class="flex items-center gap-4">
				<img src="{{ get_template_directory_uri() }}/resources/images/review-stars.svg" class="h-5" alt="" />
				<b id="review-popup-author" class="font-header text-h7">
				</b>
			</div>
		</div>
	</div>
</section>

@endif
