<!--- banner --->

@if (!empty($block->preview))
@include('blocks.previews.preview-banner')
@else

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-banner relative -spt' ,
	'overflow-visible' => empty($g_banner['image']['ID']),
	'overflow-hidden -spb text-white is-image' => !empty($g_banner['image']['ID']),
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	@if (!empty($g_banner['image']['ID']))
	<figure data-gsap-element="img" class="absolute inset-0 z-0 m-0">
		{!! wp_get_attachment_image($g_banner['image']['ID'], 'full', false, ['class' => 'w-full h-full object-cover']) !!}
	</figure>
	{{-- Figma 83406:21086: gradient colors/bg-p-darker → colors/bg-primary 10% na warstwie czerni 40%; #4A090D bez tokenu → --p-900 --}}
	<span class="__overlay absolute inset-0 z-1 bg-black/40 bg-linear-to-b/srgb from-primary-900 to-primary/10 pointer-events-none" aria-hidden="true"></span>
	@endif

	<div class="__wrapper c-main relative z-10 -spt">
		<div class="__content flex flex-col gap-6 max-w-3xl">
			<h1 data-gsap-element="header" class="text-h1">
				{{ $g_banner['title'] }}
			</h1>
			@if (!empty($g_banner['text']))
			<div data-gsap-element="text" class="__txt">
				{!! $g_banner['text'] !!}
			</div>
			@endif
			@if (!empty($g_banner['button']['url']))
			{{-- Figma 83406:21220: odstęp przycisku 32 px (gap-6 + mt-2) --}}
			<x-button
				:href="$g_banner['button']['url']"
				:target="$g_banner['button']['target'] ?: null"
				variant="primary"
				class="mt-2 self-start"
				data-gsap-element="btn">
				{{ $g_banner['button']['title'] }}
			</x-button>
			@endif
		</div>
	</div>
</section>

@endif
