<!--- cta -->

@if (!empty($block->preview))
@include('blocks.previews.preview-cta')
@else

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-cta relative bg-main overflow-hidden -smt' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	@if ($card)
	{{-- Wariant karty (Figma 83406:20434 „Rezerwacja wydarzeń”): biała karta 1254 px na ciemnym tle --}}
	<div class="__wrapper c-main relative">
		<div class="__card relative mx-auto flex flex-col items-center gap-8 w-full max-w-314 bg-white text-main text-center px-6 pt-16 pb-18">
			<img
				src="{{ get_template_directory_uri() }}/resources/images/cta-ornament.svg"
				alt=""
				aria-hidden="true"
				class="__ornament w-82 h-auto" />

			@if (!empty($g_octa['header']) || !empty($g_octa['txt']))
			<div class="flex flex-col items-center gap-6 w-full">
				@if (!empty($g_octa['header']))
				<p data-gsap-element="header" class="text-h1 font-header text-main">{{ $g_octa['header'] }}</p>
				@endif
				@if (!empty($g_octa['txt']))
				<div data-gsap-element="txt" class="__txt w-full max-w-140">{!! $g_octa['txt'] !!}</div>
				@endif
			</div>
			@endif

			@if (!empty($g_octa['button1']))
			<x-button
				:href="$g_octa['button1']['url']"
				:target="$g_octa['button1']['target'] ?: null"
				variant="secondary"
				data-gsap-element="btn">
				{{ $g_octa['button1']['title'] }}
			</x-button>
			@endif
		</div>
	</div>
	@else
	<div class="__wrapper relative overflow-hidden">

		<img
			src="{{ get_template_directory_uri() }}/resources/images/cta-shape.svg"
			alt=""
			class="__shape hidden md:block absolute inset-y-0 right-0 h-full max-h-50 w-auto z-0" />

		@if (!empty($g_octa['image']['url']))
		<img
			src="{{ $g_octa['image']['url'] }}"
			alt=""
			class="__image hidden md:block absolute inset-y-0 right-0 h-full aspect-918/954 scale-105 object-cover z-10" />
		@endif

		<div class="__inside c-main grid grid-cols-1 md:grid-cols-2 items-center gap-6 relative z-20">
			<div class="__content w-full py-52">
				@if (!empty($g_octa['header']))
				<p data-gsap-element="header" class="block text-h3 text-white !m-header">{{ $g_octa['header'] }}</p>
				@endif
				@if (!empty($g_octa['txt']))
				<div data-gsap-element="txt" class="text-white">{!! $g_octa['txt'] !!}</div>
				@endif

				<div class="inline-buttons m-btn">
					@if (!empty($g_octa['button1']))
					<x-button
						:href="$g_octa['button1']['url']"
						variant="primary"
						data-gsap-element="btn">
						{{ $g_octa['button1']['title'] }}
					</x-button>
					@endif

					@if (!empty($g_octa['button2']))
					<x-button
						:href="$g_octa['button2']['url']"
						variant="outline"
						class="text-white! hover:text-main!"
						data-gsap-element="btn">
						{{ $g_octa['button2']['title'] }}
					</x-button>
					@endif
				</div>
			</div>

			@if ($form)
			<div data-gsap-element="form" class="bg-white radius p-10 -mt-20 md:-mt-0 mb-30 md:mb-0">
				<h4 class="!text-primary mb-4">{!! $g_octa['title'] !!}</h4>
				{!! do_shortcode($g_octa['shortcode']) !!}
			</div>
			@endif
		</div>

	</div>
	@endif

</section>

@endif
