{{-- Pojedyncza uroczystość (CPT offer) — Figma 83406:21212.
     Sekcje z pól ACF „Sekcje uroczystości” (app/Fields/OfferFields.php); puste sekcje są pomijane.
     Na końcu treść wpisu — tam dodaje się bloki CTA (rezerwacja) i Kontakt. --}}
@php
	$hero = get_field('g_offer_hero') ?: [];
	$intro = get_field('g_offer_intro') ?: [];
	$values = get_field('g_offer_values') ?: [];
	$process = get_field('g_offer_process') ?: [];
	$gallery = get_field('g_offer_gallery') ?: [];

	$valueItems = array_values(array_filter($values['r_values'] ?? [], fn ($item) => !empty($item['title'])));
	$steps = array_values(array_filter($process['r_steps'] ?? [], fn ($step) => !empty($step['title'])));
	$photos = array_slice($gallery['gallery'] ?? [], 0, 5);

	$heroText = ($hero['text'] ?? '') ?: (has_excerpt() ? get_the_excerpt() : '');
	$introLabel = ($intro['label'] ?? '') ?: get_the_title();
	$valuesFallback = $valueItems[0] ?? [];
@endphp

{{-- Nagłówek: istniejący widok bloku Banner (tytuł wpisu, obrazek wyróżniający, opis, przycisk) --}}
@include('blocks.banner', [
	'block' => (object) ['preview' => false],
	'g_banner' => [
		'title' => ($hero['title'] ?? '') ?: get_the_title(),
		'text' => $heroText ? '<p>' . esc_html($heroText) . '</p>' : '',
		'image' => has_post_thumbnail() ? ['ID' => get_post_thumbnail_id()] : [],
		'button' => $hero['button'] ?? null,
	],
	'section_id' => '',
	'section_class' => '',
	'sectionClass' => '',
	'background' => 'section-dark',
])

{{-- WSTĘP — Figma 83406:21238 --}}
@if (!empty($intro['header']) || !empty($intro['text']) || !empty($intro['image']['ID']))
<section data-gsap-anim="section" class="s-offer-intro relative overflow-hidden bg-secondary-100">
	<img class="__shape absolute -top-20 right-0 translate-x-1/2 max-w-none pointer-events-none" src="{{ get_template_directory_uri() }}/resources/images/celebrations-shape.svg" alt="" aria-hidden="true">

	<div class="__wrapper c-main relative flex flex-col gap-8 py-16 lg:flex-row lg:items-center lg:py-30">
		@if (!empty($intro['image']['ID']))
		<figure data-gsap-element="img" class="__img relative m-0 w-full aspect-672/696 lg:flex-1 lg:aspect-auto lg:h-174">
			{!! wp_get_attachment_image($intro['image']['ID'], 'large', false, ['class' => 'absolute inset-0 w-full h-full object-cover', 'loading' => 'lazy']) !!}

			{{-- Figma: pionowy napis na lewej krawędzi zdjęcia --}}
			<span class="__label hidden lg:block absolute top-1/2 left-0 -translate-x-1/2 -translate-y-1/2 -rotate-90 w-max font-header text-7xl leading-none uppercase text-primary-400 pointer-events-none" aria-hidden="true">{{ $introLabel }}</span>
		</figure>
		@endif

		<div class="__content flex flex-col gap-8 lg:flex-1 lg:max-w-168">
			@if (!empty($intro['header']) || !empty($intro['text']))
			<div class="flex flex-col gap-8">
				@if (!empty($intro['header']))
				<h2 data-gsap-element="header" class="text-h1 text-main">{{ $intro['header'] }}</h2>
				@endif
				@if (!empty($intro['text']))
				<div data-gsap-element="txt" class="__txt flex flex-col gap-4 text-main">{!! $intro['text'] !!}</div>
				@endif
			</div>
			@endif

			@if (!empty($intro['image2']['ID']))
			<figure data-gsap-element="img" class="relative m-0 w-full h-62">
				{!! wp_get_attachment_image($intro['image2']['ID'], 'large', false, ['class' => 'absolute inset-0 w-full h-full object-cover', 'loading' => 'lazy']) !!}
			</figure>
			@endif
		</div>
	</div>
</section>
@endif

{{-- DLACZEGO WARTO — Figma 83406:21250; wyróżniki działają jak zakładki (Alpine) --}}
@if (!empty($valueItems))
<section data-gsap-anim="section" class="s-offer-values relative overflow-hidden bg-primary-900 text-white" x-data="{ active: 0 }">
	<img class="__deco hidden xl:block absolute -left-48 -bottom-20 w-115 h-auto opacity-20 pointer-events-none" src="{{ get_template_directory_uri() }}/resources/images/offer-deco-values.png" alt="" aria-hidden="true" loading="lazy">

	<div class="__wrapper c-main relative flex flex-col gap-8 py-16 lg:pt-30 lg:pb-36">
		@if (!empty($values['header']))
		<h2 data-gsap-element="header" class="text-h2 text-white">{{ $values['header'] }}</h2>
		@endif

		<div class="relative flex flex-col gap-10 xl:flex-row xl:items-center xl:justify-between">
			<div class="__list flex flex-col items-start gap-6 lg:gap-10 xl:w-101 xl:pb-36" role="tablist" aria-orientation="vertical"
				x-on:keydown.down.prevent="active = (active + 1) % {{ count($valueItems) }}; $nextTick(() => $el.querySelectorAll('[role=tab]')[active].focus())"
				x-on:keydown.up.prevent="active = (active + {{ count($valueItems) - 1 }}) % {{ count($valueItems) }}; $nextTick(() => $el.querySelectorAll('[role=tab]')[active].focus())">
				@foreach ($valueItems as $i => $item)
				<button
					type="button"
					role="tab"
					id="offer-value-tab-{{ $i }}"
					aria-controls="offer-value-panel-{{ $i }}"
					aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
					tabindex="{{ $i === 0 ? '0' : '-1' }}"
					x-bind:aria-selected="active === {{ $i }} ? 'true' : 'false'"
					x-bind:tabindex="active === {{ $i }} ? 0 : -1"
					x-on:click="active = {{ $i }}"
					class="group flex items-center gap-4 text-left cursor-pointer">
					<span class="hidden size-4 shrink-0 rounded-full bg-secondary group-aria-selected:block" aria-hidden="true"></span>
					<span class="font-header text-h4 text-primary-400 transition-colors group-hover:text-secondary group-aria-selected:text-secondary">{{ $item['title'] }}</span>
				</button>
				@endforeach
			</div>

			@foreach ($valueItems as $i => $item)
			@php
				$image = !empty($item['image']['ID']) ? $item['image'] : ($valuesFallback['image'] ?? []);
				$image2 = $item['image2'] ?? [];
			@endphp
			<div
				id="offer-value-panel-{{ $i }}"
				role="tabpanel"
				aria-labelledby="offer-value-tab-{{ $i }}"
				class="__panel flex flex-col items-end gap-10 xl:w-168"
				@if ($i > 0) x-cloak @endif
				x-show="active === {{ $i }}">
				@if (!empty($image['ID']))
				<figure data-gsap-element="img" class="relative m-0 w-full aspect-672/463">
					{!! wp_get_attachment_image($image['ID'], 'large', false, ['class' => 'absolute inset-0 w-full h-full object-cover', 'loading' => 'lazy']) !!}
				</figure>
				@endif

				{{-- Figma: zdjęcie nakładane na dolną lewą krawędź zdjęcia głównego --}}
				@if (!empty($image2['ID']))
				<figure class="hidden xl:block absolute left-129 top-65 m-0 w-94 h-84 z-10">
					{!! wp_get_attachment_image($image2['ID'], 'medium_large', false, ['class' => 'absolute inset-0 w-full h-full object-cover', 'loading' => 'lazy']) !!}
				</figure>
				@endif

				@if (!empty($item['caption']))
				<p class="__caption w-64 text-lg text-secondary">{{ $item['caption'] }}</p>
				@endif
			</div>
			@endforeach
		</div>
	</div>
</section>
@endif

{{-- ORGANIZACJA — Figma 83406:21255 --}}
@if (!empty($steps))
<section data-gsap-anim="section" class="s-offer-process relative bg-secondary-100">
	<div class="__wrapper c-main flex flex-col gap-10 py-16 lg:gap-14 lg:py-30">
		@if (!empty($process['header']))
		<h2 data-gsap-element="header" class="text-h1 text-body">{{ $process['header'] }}</h2>
		@endif

		<ol class="__steps flex flex-col items-center gap-6 lg:flex-row lg:items-stretch lg:gap-8">
			@foreach ($steps as $i => $step)
			@if ($i > 0)
			<li class="__arrow shrink-0 self-center rotate-90 lg:rotate-0" aria-hidden="true">
				<img class="size-18" src="{{ get_template_directory_uri() }}/resources/images/offer-arrow.svg" alt="">
			</li>
			@endif
			<li data-gsap-element="card" class="__step flex flex-col items-center gap-8 w-full p-10 bg-secondary-400 text-center lg:flex-1">
				<span class="flex items-center justify-center size-20 shrink-0 rounded-full border border-primary-800 font-header text-h1 leading-none text-main">{{ $i + 1 }}</span>
				<img class="w-full h-auto" src="{{ get_template_directory_uri() }}/resources/images/offer-ornament.svg" alt="" aria-hidden="true">
				<div class="flex flex-col gap-4">
					<h3 class="text-h6 text-main">{{ $step['title'] }}</h3>
					@if (!empty($step['text']))
					<p class="text-main">{{ $step['text'] }}</p>
					@endif
				</div>
			</li>
			@endforeach
		</ol>
	</div>
</section>
@endif

{{-- GALERIA — Figma 83406:21285: kolaż 5 zdjęć (układ siatki w resources/css/sections/celebrations.scss) --}}
@if (!empty($photos))
<section data-gsap-anim="section" class="s-offer-gallery relative overflow-hidden">
	<div class="__wrapper c-main flex flex-col items-center gap-10 py-16 lg:gap-18 lg:py-30">
		@if (!empty($gallery['header']))
		<h2 data-gsap-element="header" class="text-h1 text-body text-center">{{ $gallery['header'] }}</h2>
		@endif

		<div class="relative w-full">
			<img class="hidden xl:block absolute -left-42 -top-38 w-121 h-auto opacity-30 pointer-events-none" src="{{ get_template_directory_uri() }}/resources/images/offer-deco-1.png" alt="" aria-hidden="true" loading="lazy">
			<img class="hidden xl:block absolute left-170 top-102 w-69 h-auto opacity-30 pointer-events-none" src="{{ get_template_directory_uri() }}/resources/images/offer-deco-2.png" alt="" aria-hidden="true" loading="lazy">
			<img class="hidden xl:block absolute -right-91 -bottom-24 w-146 h-auto opacity-30 pointer-events-none" src="{{ get_template_directory_uri() }}/resources/images/offer-deco-3.png" alt="" aria-hidden="true" loading="lazy">

			<div class="__collage lightbox-gallery relative grid grid-cols-2 gap-4 lg:gap-8">
				@foreach ($photos as $photo)
				<a href="{{ wp_get_attachment_image_url($photo['ID'], 'full') }}" class="__photo relative block overflow-hidden" data-gsap-element="img">
					{!! wp_get_attachment_image($photo['ID'], 'large', false, ['class' => 'absolute inset-0 w-full h-full object-cover', 'loading' => 'lazy']) !!}
				</a>
				@endforeach
			</div>
		</div>
	</div>
</section>
@endif

@if (trim(get_the_content()) !== '')
<div id="tresc" class="__entry">
	{!! apply_filters('the_content', get_the_content()) !!}
</div>
@endif
