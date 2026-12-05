{{-- Lista uroczystości (CPT offer) — Figma 83406:21111. Używana przez archive-offer i taxonomy-offer_category.
     Parametry: $title, $text, $image (opcjonalnie, tablica ACF z 'ID'). Pętla działa na głównym zapytaniu. --}}

{{-- Nagłówek strony: istniejący widok bloku Banner (tytuł i opis z szablonu) --}}
@include('blocks.banner', [
	'block' => (object) ['preview' => false],
	'g_banner' => [
		'title' => $title,
		'text' => $text ?? '',
		'image' => $image ?? [],
	],
	'section_id' => '',
	'section_class' => '',
	'sectionClass' => '',
	'background' => 'section-dark',
])

@if (have_posts())
<section data-gsap-anim="section" class="l-celebrations relative overflow-hidden bg-secondary-100 py-16">
	{{-- Figma: dekoracyjny ornament w tle, wyśrodkowany na prawej krawędzi sekcji --}}
	<img class="__shape absolute -top-20 right-0 translate-x-1/2 max-w-none pointer-events-none" src="{{ get_template_directory_uri() }}/resources/images/celebrations-shape.svg" alt="" aria-hidden="true">

	<div class="__wrapper c-main relative flex flex-col gap-14">
		@php($index = 0)
		@while (have_posts()) @php(the_post())
		@php($reverse = $index++ % 2 === 1)

		<article @class([
			'__row relative flex flex-col gap-8 lg:items-center lg:gap-16',
			'lg:flex-row' => !$reverse,
			'lg:flex-row-reverse lg:self-end' => $reverse,
		])>
			<figure data-gsap-element="img" class="__img relative m-0 w-full aspect-528/504 lg:w-132 lg:aspect-auto lg:h-126 shrink-0">
				@if (has_post_thumbnail())
				{!! get_the_post_thumbnail(null, 'large', ['class' => 'absolute inset-0 w-full h-full object-cover', 'loading' => 'lazy']) !!}
				@endif

				{{-- Figma: duży pionowy napis na krawędzi zdjęcia (lewej w wierszach nieparzystych, prawej w parzystych) --}}
				<span @class([
					'__label hidden lg:block absolute top-1/2 -translate-y-1/2 w-max max-w-84 font-header text-7xl leading-none uppercase text-primary-400 pointer-events-none',
					'left-0 -translate-x-1/2 -rotate-90' => !$reverse,
					'right-0 translate-x-1/2 rotate-90' => $reverse,
				]) aria-hidden="true">{{ get_the_title() }}</span>
			</figure>

			<div @class([
				'__content flex flex-col items-start gap-8',
				'lg:w-69' => !$reverse,
				'lg:w-84' => $reverse,
			])>
				<div class="flex flex-col gap-6 text-main">
					<h2 data-gsap-element="header" class="text-h2 text-main">{{ get_the_title() }}</h2>
					@if (has_excerpt())
					<p data-gsap-element="txt" class="__txt text-main">{{ get_the_excerpt() }}</p>
					@endif
				</div>

				<x-button :href="get_permalink()" variant="outline" class="__btn" data-gsap-element="btn">
					{{ __('Sprawdź ofertę', 'sage') }}
				</x-button>
			</div>
		</article>
		@endwhile
	</div>
</section>
@endif
