{{-- charsi:block slug=lunch version=1 schema=1 sha=a4421b18137a37d8 --}}

@if ($block->preview)
	@include('blocks.preview-lunch')
@else
<section
	data-gsap-anim="section"
	@if (!empty($section_id)) id="{{ $section_id }}" @endif
	@class([
		'b-lunch relative overflow-hidden -smt',
		$sectionClass => filled($sectionClass),
		$section_class => filled($section_class),
	])>

	<img class="__shape absolute pointer-events-none" src="{{ get_template_directory_uri() }}/resources/images/lunch-shape.svg" alt="" aria-hidden="true">

	<div class="__wrapper c-main relative z-10 flex flex-col gap-12">
		@if (!empty($g_lunch['header']) || !empty($g_lunch['date']))
		<div class="__header flex flex-col gap-6">
			@if (!empty($g_lunch['header']))
			<h2 data-gsap-element="header" class="text-h2 text-main">{{ $g_lunch['header'] }}</h2>
			@endif
			@if (!empty($g_lunch['date']))
			<p data-gsap-element="txt" class="text-h6 font-header text-primary">{{ $g_lunch['date'] }}</p>
			@endif
		</div>
		@endif

		@if (!empty($r_lunch))
		{{-- Mobile: przewijany slider (scroll-snap) ze strzałkami, dzisiejsza karta wyśrodkowana w resources/js/blocks/lunch.js; od sm siatka --}}
		<div class="__slider flex flex-col gap-6">
		<div class="__cards relative flex overflow-x-auto overflow-y-hidden snap-x snap-mandatory sm:grid sm:grid-cols-2 lg:grid-cols-5 sm:!overflow-visible gap-6">
			@foreach ($r_lunch as $item)
			@php($isToday = $loop->iteration === $today)
			<div data-gsap-element="stagger" @class([
				'__card flex flex-col gap-6 bg-white p-6 border-2 w-4/5 shrink-0 snap-center sm:w-auto',
				'border-primary is-today' => $isToday,
				'border-transparent' => !$isToday,
			])>
				@if (!empty($item['day']))
				<p @class(['text-h6 font-header', 'text-primary' => $isToday, 'text-main' => !$isToday])>{{ $item['day'] }}</p>
				@endif
				@if (!empty($item['soup']) || !empty($item['dish']))
				<ul class="__dishes flex flex-col gap-4 pl-5 list-disc">
					@if (!empty($item['soup']))
					<li class="text-base leading-6">{{ $item['soup'] }}</li>
					@endif
					@if (!empty($item['dish']))
					<li class="text-base leading-6">{!! nl2br(e($item['dish'])) !!}</li>
					@endif
				</ul>
				@endif
			</div>
			@endforeach
		</div>

		<div class="__arrows flex sm:hidden items-center justify-start gap-4">
			<button type="button" class="__prev flex items-center justify-center w-12 h-12 rounded-full border border-primary-800 text-primary-800 cursor-pointer transition-opacity duration-300 disabled:opacity-30 disabled:cursor-default focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary" aria-label="{{ __('Poprzedni dzień', 'sage') }}">
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="10" viewBox="0 0 20 10" fill="none" aria-hidden="true">
					<path d="M0.132 4.681L4.678 0.158C4.841 -0.032 5.128 -0.054 5.318 0.109C5.509 0.271 5.531 0.557 5.368 0.747C5.353 0.764 5.336 0.781 5.318 0.796L1.550 4.550H19.545C19.797 4.550 20 4.752 20 5.002C20 5.252 19.797 5.455 19.545 5.455H1.550L5.318 9.204C5.509 9.367 5.531 9.652 5.368 9.842C5.205 10.032 4.918 10.054 4.727 9.891C4.709 9.876 4.693 9.860 4.678 9.842L0.132 5.319C-0.044 5.143 -0.044 4.858 0.132 4.681Z" fill="currentColor" />
				</svg>
			</button>
			<button type="button" class="__next flex items-center justify-center w-12 h-12 rounded-full border border-primary-800 text-primary-800 cursor-pointer transition-opacity duration-300 disabled:opacity-30 disabled:cursor-default focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary" aria-label="{{ __('Następny dzień', 'sage') }}">
				<svg xmlns="http://www.w3.org/2000/svg" width="20" height="10" viewBox="0 0 20 10" fill="none" aria-hidden="true">
					<path d="M19.868 4.681L15.323 0.158C15.159 -0.032 14.872 -0.054 14.682 0.109C14.491 0.271 14.469 0.557 14.632 0.747C14.647 0.764 14.664 0.781 14.682 0.796L18.450 4.550H0.455C0.204 4.550 0 4.752 0 5.002C0 5.252 0.204 5.455 0.455 5.455H18.450L14.682 9.204C14.491 9.367 14.469 9.652 14.632 9.842C14.795 10.032 15.082 10.054 15.273 9.891C15.291 9.876 15.307 9.860 15.323 9.842L19.868 5.319C20.044 5.143 20.044 4.858 19.868 4.681Z" fill="currentColor" />
				</svg>
			</button>
		</div>
		</div>
		@endif

		@if (!empty($g_lunch['price']) || !empty($g_lunch['price_note']) || !empty($g_lunch['info']))
		<div class="__bottom flex flex-col md:flex-row md:items-center md:justify-between gap-6 border-t border-primary-100 pt-4">
			@if (!empty($g_lunch['price']) || !empty($g_lunch['price_note']))
			<div class="__prices flex flex-col gap-2">
				@if (!empty($g_lunch['price']))
				<p class="__price text-xl text-primary">{{ $g_lunch['price'] }}</p>
				@endif
				@if (!empty($g_lunch['price_note']))
				<p class="__small text-sm text-main opacity-75">{{ $g_lunch['price_note'] }}</p>
				@endif
			</div>
			@endif

			@if (!empty($g_lunch['info']))
			<div class="__info flex items-center gap-4 md:w-104">
				<img class="w-6 h-auto shrink-0" src="{{ get_template_directory_uri() }}/resources/images/lunch-takeaway.svg" alt="" aria-hidden="true">
				<p class="__small text-sm text-main opacity-75">{{ $g_lunch['info'] }}</p>
			</div>
			@endif
		</div>
		@endif
	</div>

</section>
@endif
