<!--- map -->

@if (!empty($block->preview))
@include('blocks.previews.preview-map')
@else

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-map relative -spt -spb' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	<div class="__wrapper c-main relative">
		@if (!empty($cards))
		{{-- Wariant z kartami: pionowy nagłówek, mapa i karty nachodzące na jej prawą krawędź --}}
		<div class="relative flex flex-col lg:flex-row lg:items-center">
			@if (!empty($g_map['header']))
			<h2 data-gsap-element="header" class="__label m-header xl:m-0 xl:absolute xl:right-full xl:top-0 text-h1 uppercase text-primary-400">{{ $g_map['header'] }}</h2>
			@endif

			<div data-gsap-element="img" class="__map relative aspect-video lg:aspect-auto lg:w-3/4 lg:h-154 shrink-0 overflow-hidden">
				@if (!empty($g_map['map']))
				<div class="absolute inset-0">{!! $g_map['map'] !!}</div>
				@elseif (!empty($g_map['image']['ID']))
				{!! wp_get_attachment_image($g_map['image']['ID'], 'large', false, ['class' => 'absolute inset-0 w-full h-full object-cover']) !!}
				@endif
			</div>

			<div class="__cards relative z-10 flex flex-col gap-8 mt-8 lg:mt-0 lg:w-80 lg:-ml-32 shrink-0">
				@foreach ($cards as $card)
				<div data-gsap-element="stagger" class="__card flex flex-col gap-6 bg-white px-10 py-8">
					@if (!empty($card['header']))
					<p class="text-h5">{{ $card['header'] }}</p>
					@endif
					@if (!empty($card['text']))
					<div class="__txt text-h6">{!! $card['text'] !!}</div>
					@endif
				</div>
				@endforeach
			</div>
		</div>
		@else
		@if (!empty($g_map['header']))
		<h2 data-gsap-element="header" class="text-primary">{{ $g_map['header'] }}</h2>
		@endif

		<div>
			<div data-gsap-element="txt" class="__txt radius-img overflow-hidden mt-8">
				{!! $g_map['map'] !!}
			</div>
			@if (!empty($g_map['button']))
			<x-button
				:href="$g_map['button']['url']"
				variant="primary"
				class="mt-6"
				data-gsap-element="btn">
				{{ $g_map['button']['title'] }}
			</x-button>
			@endif
		</div>
		@endif
	</div>

</section>

@endif
