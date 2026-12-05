{{-- charsi:block slug=menu version=1 schema=1 sha=73623ff9206eb91d --}}

@if ($block->preview)
	@include('blocks.preview-menu')
@else
<section
	data-gsap-anim="section"
	@if (!empty($section_id)) id="{{ $section_id }}" @endif
	@class([
		'b-menu relative overflow-hidden -smt',
		$sectionClass => filled($sectionClass),
		$section_class => filled($section_class),
	])>

	<div class="__wrapper c-main">
		<div class="__inside relative flex flex-col lg:flex-row lg:items-stretch gap-8">
			@if (!empty($g_menu['label']))
			{{-- Figma 83406:20342: duży pionowy napis wychodzący w lewo poza panel (dekoracja, tylko na szerokich ekranach) --}}
			<p class="__label hidden 2xl:block absolute top-0 -left-18 z-10 m-0 font-header text-big leading-normal text-white uppercase whitespace-nowrap rotate-180 pointer-events-none" aria-hidden="true">{{ $g_menu['label'] }}</p>
			@endif

			<div class="__panel relative flex flex-col items-start gap-10 bg-secondary text-main px-6 py-10 md:px-16 md:py-14 lg:flex-1 lg:max-w-168">
				@if (!empty($g_menu['header']))
				<h2 data-gsap-element="header" class="text-h1 text-primary-800">{{ $g_menu['header'] }}</h2>
				@endif

				@if (!empty($r_menu) || !empty($g_menu['button']['url']))
				<div class="__list flex flex-col items-start gap-8 w-full">
					@if (!empty($r_menu))
					<ul class="__items flex flex-col gap-2 w-full">
						@foreach ($r_menu as $item)
						<li data-gsap-element="stagger" class="__item flex flex-col gap-2 border-b first:border-t border-main py-4">
							<div class="flex items-start justify-between gap-6 font-header text-main">
								@if (!empty($item['name']))
								<p class="__name font-header text-base leading-5">{{ $item['name'] }}</p>
								@endif
								@if (!empty($item['price']))
								<p class="__name font-header text-base leading-5 shrink-0">{{ $item['price'] }}</p>
								@endif
							</div>
							@if (!empty($item['text']))
							<p class="__desc text-sm text-main">{{ $item['text'] }}</p>
							@endif
						</li>
						@endforeach
					</ul>
					@endif

					@if (!empty($g_menu['button']['url']))
					<x-button
						:href="$g_menu['button']['url']"
						:target="$g_menu['button']['target'] ?: null"
						variant="primary"
						data-gsap-element="btn">
						{{ $g_menu['button']['title'] ?: $g_menu['button']['url'] }}
					</x-button>
					@endif
				</div>
				@endif
			</div>

			@if (!empty($g_menu['image']['ID']))
			<figure data-gsap-element="img" class="__img relative m-0 min-h-80 lg:flex-1">
				{!! wp_get_attachment_image($g_menu['image']['ID'], 'large', false, ['class' => 'absolute inset-0 w-full h-full object-cover', 'loading' => 'lazy']) !!}
			</figure>
			@endif
		</div>
	</div>

</section>
@endif
