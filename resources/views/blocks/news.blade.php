{{-- charsi:block slug=news version=1 schema=1 sha=3fbbd0614f98656b --}}

@if ($block->preview)
	@include('blocks.preview-news')
@else
<section
	data-gsap-anim="section"
	@if (!empty($section_id)) id="{{ $section_id }}" @endif
	@class([
		'b-news relative -smt',
		$sectionClass => filled($sectionClass),
		$section_class => filled($section_class),
	])>

	<div class="__wrapper c-main flex flex-col gap-14">
		@if (!empty($g_news['header']) || !empty($g_news['button']['url']))
		<div class="__top flex flex-col md:flex-row md:items-center md:justify-between gap-6">
			@if (!empty($g_news['header']))
			<h2 data-gsap-element="header" class="text-h1 text-main">{{ $g_news['header'] }}</h2>
			@endif
			@if (!empty($g_news['button']['url']))
			<x-button
				:href="$g_news['button']['url']"
				:target="$g_news['button']['target'] ?: null"
				variant="outline"
				class="shrink-0"
				data-gsap-element="btn">
				{{ $g_news['button']['title'] ?: $g_news['button']['url'] }}
			</x-button>
			@endif
		</div>
		@endif

		@if (!empty($posts))
		<div class="__tiles grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
			@foreach ($posts as $post)
			<article data-gsap-element="stagger" @class(['__tile group/tile flex flex-col gap-6', 'md:col-span-2' => $loop->first])>
				<a class="__img block h-64 overflow-hidden" href="{{ $post['url'] }}" tabindex="-1" aria-hidden="true">
					@if (!empty($post['image_id']))
					{!! wp_get_attachment_image($post['image_id'], $loop->first ? 'large' : 'medium_large', false, ['class' => 'w-full h-full object-cover transition-transform duration-400 group-hover/tile:scale-103 motion-reduce:transition-none', 'loading' => 'lazy']) !!}
					@else
					<span class="block w-full h-full bg-secondary-100"></span>
					@endif
				</a>
				<div class="__body flex flex-col items-start gap-4">
					<p class="text-h6 font-header text-main">
						<a href="{{ $post['url'] }}">{{ $post['title'] }}</a>
					</p>
					<a class="__more group/more inline-flex items-center gap-2 py-1 text-main" href="{{ $post['url'] }}">
						<span>{{ __('Czytaj więcej', 'sage') }}</span>
						<span class="sr-only">: {{ $post['title'] }}</span>
						<img class="w-5 h-auto transition-transform duration-200 ease-out group-hover/more:translate-x-1 group-focus-visible/more:translate-x-1 motion-reduce:transition-none"src="{{ get_template_directory_uri() }}/resources/images/arrow-more.svg" alt="" aria-hidden="true">
					</a>
				</div>
			</article>
			@endforeach
		</div>
		@endif
	</div>

</section>
@endif
