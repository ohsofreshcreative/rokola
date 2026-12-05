<!--- content -->

@if (!empty($block->preview))
@include('blocks.previews.preview-content')
@else

@php
	$hasLabel = !empty($g_content['label']);
	$hasImg2 = !empty($g_content['image2']['ID']);
	/* Kształt w tle: w wariancie z etykietą ilustracja talerza (Figma 83406:20968), w pozostałych ornament na całą szerokość (Figma 83406:20954) */
	$bgSwirl = $bgshape && !$split && !$hasLabel;
@endphp

{{-- Figma 83406:20945: ornament wypełnia sekcję razem z odstępami, więc przy nim odstęp jako padding zamiast marginesu --}}

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-content relative -smt overflow-hidden' ,
	'has-img2' => $hasImg2,
	'has-label' => $hasLabel,
	'-spt -spb !mt-0' => $bgSwirl,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	@if ($bgSwirl)
		<img class="__bg-shape absolute max-w-none pointer-events-none" src="{{ get_template_directory_uri() }}/resources/images/content-shape.svg" width="5870" height="848" alt="" aria-hidden="true">
	@endif

	<div class="__wrapper c-main relative">

		@if ($split)
		{{-- Wariant „O nas” (Figma 83406:20255): nagłówek + przycisk | obraz z pionową etykietą | tekst przy dole --}}
		<div class="__split flex flex-col lg:flex-row lg:items-center gap-12">
			<div class="__content flex flex-col items-start gap-10 lg:flex-1">
				@if (!empty($g_content['header']))
				<h2 data-gsap-element="header" class="text-h2 text-main">{{ $g_content['header'] }}</h2>
				@endif

				@if (!empty($g_content['button1']) || !empty($g_content['button2']))
				<div class="inline-buttons">
					@if (!empty($g_content['button1']))
					<x-button
						:href="$g_content['button1']['url']"
						:target="$g_content['button1']['target'] ?: null"
						variant="primary"
						data-gsap-element="btn">
						{{ $g_content['button1']['title'] }}
					</x-button>
					@endif

					@if (!empty($g_content['button2']))
					<x-button
						:href="$g_content['button2']['url']"
						:target="$g_content['button2']['target'] ?: null"
						variant="outline"
						data-gsap-element="btn">
						{{ $g_content['button2']['title'] }}
					</x-button>
					@endif
				</div>
				@endif
			</div>

			<div class="__media flex flex-col md:flex-row md:items-end gap-12">
				@if (!empty($g_content['image']['ID']))
				<figure data-gsap-element="img" class="__img relative m-0 shrink-0 w-full md:w-110">
					{!! wp_get_attachment_image($g_content['image']['ID'], 'large', false, ['class' => '__photo w-full object-cover relative z-9']) !!}

					@if (!empty($g_content['label']))
					<p data-gsap-element="txt" class="__label flex flex-col mt-4md:mt-0 md:absolute md:top-0 md:left-[92%] whitespace-nowrap font-header text-primary-800 opacity-30" aria-hidden="true">
						@if (!empty($g_content['label_caption']))
						<span class="__caption text-h6">{{ $g_content['label_caption'] }}</span>
						@endif
						<span class="__year text-big font-header leading-none uppercase">{{ $g_content['label'] }}</span>
					</p>
					@endif
				</figure>
				@endif

				@if (!empty($g_content['text']))
				<div data-gsap-element="txt" class="__txt w-full md:w-80">
					{!! $g_content['text'] !!}
				</div>
				@endif
			</div>
		</div>
		@else

		@php
			/* Figma: h2 w sekcjach „O nas” (83406:20949) i „Kuchnia” (83406:30350), h3 w wariancie z etykietą (83406:20975) */
			$headerClass = match (true) {
				$headtop => 'text-h2 mb-10 lg:w-1/2',
				$hasLabel => 'text-h3 mb-6 text-main',
				$hasImg2 => 'text-h2 mb-6 text-main',
				default => 'text-h4 m-header text-primary',
			};
		@endphp

		@if ($bgshape && $hasLabel)
		{{-- Figma 83406:20968: ilustracja talerza pod kolumną etykiety, częściowo przykryta zdjęciem --}}
		<img class="__plate hidden lg:block absolute top-36 left-42 pointer-events-none" src="{{ get_template_directory_uri() }}/resources/images/content-plate.png" width="313" height="238" alt="" aria-hidden="true">
		@endif

		@if ($headtop && !empty($g_content['header']))
		<h2 data-gsap-element="header" class="__head {{ $headerClass }}">{{ $g_content['header'] }}</h2>
		@endif

		<div @class([
			'__col relative grid grid-cols-1 items-center gap-8',
			'lg:grid-cols-2' => !$hasLabel,
			'lg:grid-cols-4' => $hasLabel,
			'lg:gap-20' => !$hasLabel && !$headtop && !$hasImg2,
			'lg:gap-14' => $headtop,
			'lg:gap-36' => $hasImg2 && !$headtop,
		])>
			@if (!empty($g_content['image']))
			<figure data-gsap-element="img" @class(['__img h-full order1', 'relative' => $hasImg2])>
				<picture>
					<img class="__photo w-full object-cover" src="{{ $g_content['image']['url'] }}" alt="{{ $g_content['image']['alt'] ?? '' }}">
				</picture>
				@if ($hasImg2)
				{{-- Figma 83406:20955: 242 × 278 px, wystaje 48 px w prawo i 56 px w dół poza zdjęcie główne --}}
				{!! wp_get_attachment_image($g_content['image2']['ID'], 'medium_large', false, ['class' => '__img2 absolute right-0 bottom-0 translate-x-1/4 translate-y-1/4 w-2/5 h-auto object-cover lg:w-60 lg:h-70 lg:-right-12 lg:-bottom-14 lg:translate-x-0 lg:translate-y-0']) !!}
				@endif
			</figure>
			@endif

			<div @class(['__content order2', 'lg:col-span-2' => $hasLabel])>
				@if (!$headtop && !empty($g_content['header']))
				<h2 data-gsap-element="header" class="__head {{ $headerClass }}">{{ $g_content['header'] }}</h2>
				@endif

				<div data-gsap-element="txt" class="__txt">
					{!! $g_content['text'] !!}
				</div>

				@if (!empty($g_content['button1']) || !empty($g_content['button2']))
				<div class="inline-buttons m-btn">
					@if (!empty($g_content['button1']))
					<x-button
						:href="$g_content['button1']['url']"
						variant="primary"
						class=""
						data-gsap-element="btn">
						{{ $g_content['button1']['title'] }}
					</x-button>
					@endif

					@if (!empty($g_content['button2']))
					<x-button
						:href="$g_content['button2']['url']"
						variant="outline"
						class=""
						data-gsap-element="btn">
						{{ $g_content['button2']['title'] }}
					</x-button>
					@endif
				</div>
				@endif

			</div>

			{{-- Etykieta jako trzecie dziecko, żeby nie psuć reguł .order-flip (nth-child 1/2); na desktopie przesunięta na początek --}}
			@if ($hasLabel)
			{{-- Figma 83406:20970: h6 w kolumnie 320 px, wyrównany do góry z odstępem 56 px --}}
			<p data-gsap-element="txt" class="__label font-header text-h6 uppercase text-primary lg:order-first lg:self-start lg:pt-14">{{ $g_content['label'] }}</p>
			@endif

		</div>
		@endif
	</div>

</section>

@endif
