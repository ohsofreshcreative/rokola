<!-- hero --->

@if (!empty($block->preview))
@include('blocks.previews.preview-hero')
@else

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-hero relative bg-main -spt overflow-visible' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	@if (!empty($g_hero['video']))
	<video class="absolute inset-0 w-full h-full object-cover z-0" autoplay loop muted playsinline>
		<source src="{{ $g_hero['video'] }}" type="video/mp4">
	</video>

	@elseif(!empty($g_hero['image']['ID']))
	<figure data-gsap-element="img" class="absolute inset-0 w-full h-full z-0 m-0">
		{!! wp_get_attachment_image($g_hero['image']['ID'], 'full', false, ['class' => 'w-full h-full object-cover', 'loading' => 'eager']) !!}
	</figure>
	@endif

	@if (!empty($g_hero['video']) || !empty($g_hero['image']))
	{{-- Nakładka w kolorach marki (Figma 83406:20230) --}}
	<div class="__overlay absolute inset-0 z-1 bg-linear-to-r/srgb from-primary-900/90 via-primary/55 via-55% to-primary/15 pointer-events-none" aria-hidden="true"></div>
	@endif

	<div class="__wrapper c-main relative z-10">
		<div class="__content relative flex flex-col justify-center w-full z-20 pt-46 pb-50">
			<div class="__txts flex flex-col gap-6 w-full lg:w-7/12">
				@if (!empty($g_hero['title']))
				<h1 data-gsap-element="header" class="text-h1 text-white">
					{{ $g_hero['title'] }}
				</h1>
				@endif
				@if (!empty($g_hero['text']))
				<div data-gsap-element="text" class="__txt text-white">
					{!! $g_hero['text'] !!}
				</div>
				@endif
			</div>

			<div class="__actions flex flex-col lg:flex-row lg:items-center lg:justify-between gap-8 mt-8">
				@if (!empty($g_hero['button1']) || !empty($g_hero['button2']))
				<div class="inline-buttons">
					@if (!empty($g_hero['button1']))
					<x-button
						:href="$g_hero['button1']['url']"
						:target="$g_hero['button1']['target'] ?: null"
						variant="primary"
						data-gsap-element="btn">
						{{ $g_hero['button1']['title'] }}
					</x-button>
					@endif

					@if (!empty($g_hero['button2']))
					<x-button
						:href="$g_hero['button2']['url']"
						:target="$g_hero['button2']['target'] ?: null"
						variant="white"
						data-gsap-element="btn">
						{{ $g_hero['button2']['title'] }}
					</x-button>
					@endif
				</div>
				@endif

				@if (!empty($g_hero['rating_avatars']) || !empty($g_hero['rating_image']) || !empty($g_hero['rating_text']))
				<div data-gsap-element="txt" class="__rating flex items-center gap-4 text-white">
					@if (!empty($g_hero['rating_avatars']))
					<div class="__avatars flex items-center -space-x-4">
						@foreach ($g_hero['rating_avatars'] as $avatar)
						@if (!empty($avatar['ID']))
						{!! wp_get_attachment_image($avatar['ID'], 'thumbnail', false, ['class' => '__avatar w-10 h-10 rounded-full object-cover']) !!}
						@endif
						@endforeach
					</div>
					@elseif (!empty($g_hero['rating_image']['ID']))
					{!! wp_get_attachment_image($g_hero['rating_image']['ID'], 'medium', false, ['class' => 'w-auto h-10']) !!}
					@endif
					@if (!empty($g_hero['rating_text']))
					<p class="__rating-txt text-sm text-white">{{ $g_hero['rating_text'] }}</p>
					@endif
				</div>
				@endif
			</div>
		</div>
	</div>

</section>

@endif
