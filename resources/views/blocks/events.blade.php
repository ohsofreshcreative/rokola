<!--- events --->

@if (!empty($block->preview))
@include('blocks.previews.preview-events')
@else

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-events relative overflow-hidden -smt' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	<div class="__wrapper c-main relative">
		@if ($bgshape)
		{{-- Figma 83406:20345: ilustracja talerza, 412 × 312 px, krycie 30% --}}
		<img class="__shape hidden lg:block absolute -top-17 z-0 w-103 max-w-none h-auto pointer-events-none opacity-30"src="{{ get_template_directory_uri() }}/resources/images/values-plate.png" alt="" aria-hidden="true">
		@endif

		<div class="__top flex flex-col md:flex-row md:items-end md:justify-between gap-8 relative z-20">
			@if(!empty($g_events['header']) || !empty($g_events['text']))
			<div class="__content flex flex-col gap-6">
				@if(!empty($g_events['header']))
				<h2 data-gsap-element="header" class="__header text-h1 text-main">{{ $g_events['header'] }}</h2>
				@endif
				@if(!empty($g_events['text']))
				<div data-gsap-element="txt" class="__txt text-main md:w-131">
					{!! $g_events['text'] !!}
				</div>
				@endif
			</div>
			@endif

			<div data-gsap-element="arrows" class="__arrows z-10 flex items-center gap-4 md:gap-6 shrink-0">
				<button type="button" class="__prev __arrow flex items-center justify-center w-12 h-12 md:w-16 md:h-16 rounded-full border border-primary-800 text-primary-800 cursor-pointer transition-opacity duration-300 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary"aria-label="{{ __('Poprzedni slajd', 'sage') }}">
					<svg xmlns="http://www.w3.org/2000/svg" width="20" height="10" viewBox="0 0 20 10" fill="none" aria-hidden="true">
						<path d="M0.132 4.681L4.678 0.158C4.841 -0.032 5.128 -0.054 5.318 0.109C5.509 0.271 5.531 0.557 5.368 0.747C5.353 0.764 5.336 0.781 5.318 0.796L1.550 4.550H19.545C19.797 4.550 20 4.752 20 5.002C20 5.252 19.797 5.455 19.545 5.455H1.550L5.318 9.204C5.509 9.367 5.531 9.652 5.368 9.842C5.205 10.032 4.918 10.054 4.727 9.891C4.709 9.876 4.693 9.860 4.678 9.842L0.132 5.319C-0.044 5.143 -0.044 4.858 0.132 4.681Z" fill="currentColor" />
					</svg>
				</button>

				<button type="button" class="__next __arrow flex items-center justify-center w-12 h-12 md:w-16 md:h-16 rounded-full border border-primary-800 text-primary-800 cursor-pointer transition-opacity duration-300 focus-visible:outline-2 focus-visible:outline-offset-4 focus-visible:outline-primary"aria-label="{{ __('Następny slajd', 'sage') }}">
					<svg xmlns="http://www.w3.org/2000/svg" width="20" height="10" viewBox="0 0 20 10" fill="none" aria-hidden="true">
						<path d="M19.868 4.681L15.323 0.158C15.159 -0.032 14.872 -0.054 14.682 0.109C14.491 0.271 14.469 0.557 14.632 0.747C14.647 0.764 14.664 0.781 14.682 0.796L18.450 4.550H0.455C0.204 4.550 0 4.752 0 5.002C0 5.252 0.204 5.455 0.455 5.455H18.450L14.682 9.204C14.491 9.367 14.469 9.652 14.632 9.842C14.795 10.032 15.082 10.054 15.273 9.891C15.291 9.876 15.307 9.860 15.323 9.842L19.868 5.319C20.044 5.143 20.044 4.858 19.868 4.681Z" fill="currentColor" />
					</svg>
				</button>
			</div>
		</div>

		<div class="swiper events-swiper overflow-visible! relative z-20 mt-14">
			<div class="swiper-wrapper">
				@foreach($events as $slide)
				@php($tileTag = !empty($slide['link']['url']) ? 'a' : 'div')
				<{{ $tileTag }}
					@if ($tileTag === 'a') href="{{ $slide['link']['url'] }}" @if (!empty($slide['link']['target'])) target="{{ $slide['link']['target'] }}" rel="noopener" @endif @endif
					@class([
						'swiper-slide overflow-hidden',
						'__tile relative flex flex-col justify-end' => !empty($slide['image']),
						'__box bg-white p-10 rounded-lg' => empty($slide['image']),
					])>
					@if(!empty($slide['image']['ID']))
					{!! wp_get_attachment_image($slide['image']['ID'], 'large', false, ['class' => 'absolute inset-0 w-full h-full object-cover', 'loading' => 'lazy']) !!}
					{{-- Figma: gradient kafelka od dołu (#4A090D → colors/bg-primary 10% w połowie wysokości); #4A090D bez tokenu → --p-900 --}}
					<span class="__shade absolute inset-0 bg-linear-to-t/srgb from-primary-900 to-primary/10 to-50%" aria-hidden="true"></span>
					@endif
					<div @class(['info', 'relative z-10 flex flex-col gap-4 p-6 text-white' => !empty($slide['image'])])>
						@if(!empty($slide['icon']['ID']))
						<div class="icon mb-4">
							{!! wp_get_attachment_image($slide['icon']['ID'], 'thumbnail', false, ['class' => 'max-w-12 h-auto']) !!}
						</div>
						@endif
						@if(!empty($slide['header']))
						<p class="__header font-header text-h6">{{ $slide['header'] }}</p>
						@endif
						@if(!empty($slide['opis']))
						<div @class(['__txt', 'leading-6' => !empty($slide['image'])])>{!! wp_kses_post($slide['opis']) !!}</div>
						@endif
					</div>
				</{{ $tileTag }}>
				@endforeach
			</div>
		</div>
	</div>
</section>

@endif
