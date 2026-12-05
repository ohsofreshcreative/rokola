<!--- menu-tabs --->

@if (!empty($block->preview))
@include('blocks.previews.preview-menu-tabs')
@else

@if (!empty($tabs))
@php($uid = 'menu-tabs-' . ($block->id ?? uniqid()))

{{-- Figma 83406:20502: zdjęcie 437 × 640 px obok zakładek i listy dań --}}
<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-menu-tabs relative -smt -smb' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])
	{{-- Bez znaków < i > w atrybutach Alpine: blok przechodzi przez the_content, a wptexturize traktuje „>” jako koniec tagu i psuje znacznik --}}
	x-data="{ tab: 0, count: {{ count($tabs) }}, go(step) { this.tab = (this.tab + step + this.count) % this.count; this.$refs['tab' + this.tab].focus(); } }">

	<div class="__wrapper c-main flex flex-col lg:flex-row items-start gap-8">

		{{-- Zdjęcie: jedno wspólne albo osobne dla każdej zakładki --}}
		<figure data-gsap-element="img" class="__img relative m-0 w-full h-96 lg:w-109 lg:h-160 shrink-0 overflow-hidden">
			@if ($sharedImage)
			{!! wp_get_attachment_image($sharedImage['ID'], 'large', false, ['class' => 'absolute inset-0 w-full h-full object-cover', 'loading' => 'lazy']) !!}
			@else
			@foreach ($tabs as $i => $item)
			@if (!empty($item['image']['ID']))
			<div x-show="tab === {{ $i }}" @if ($i > 0) x-cloak @endif class="absolute inset-0">
				{!! wp_get_attachment_image($item['image']['ID'], 'large', false, ['class' => 'absolute inset-0 w-full h-full object-cover', 'loading' => 'lazy']) !!}
			</div>
			@endif
			@endforeach
			@endif
		</figure>

		<div class="__content flex flex-col gap-12 w-full lg:flex-1 min-w-0">

			{{-- Zakładki --}}
			<div data-gsap-element="txt" class="__tabs flex flex-wrap items-center gap-4" role="tablist" aria-label="{{ __('Kategorie menu', 'sage') }}"
				@keydown.right.prevent="go(1)"
				@keydown.left.prevent="go(-1)">
				@foreach ($tabs as $i => $item)
				<button
					type="button"
					role="tab"
					id="{{ $uid }}-tab-{{ $i }}"
					x-ref="tab{{ $i }}"
					aria-controls="{{ $uid }}-panel-{{ $i }}"
					{{-- Stan startowy z serwera, potem aktualizowany przez Alpine; wygląd aktywnej zakładki z wariantu aria-selected --}}
					aria-selected="{{ $i === 0 ? 'true' : 'false' }}"
					tabindex="{{ $i === 0 ? 0 : -1 }}"
					:aria-selected="(tab === {{ $i }}).toString()"
					:tabindex="tab === {{ $i }} ? 0 : -1"
					@click="tab = {{ $i }}"
					class="__tab inline-flex items-center justify-center px-8 py-3 rounded-3xl border border-primary-100 bg-white text-primary text-base leading-6 font-medium whitespace-nowrap cursor-pointer transition-colors duration-300 hover:border-primary aria-selected:bg-primary aria-selected:border-primary aria-selected:text-white focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
					{{ $item['tab'] }}
				</button>
				@endforeach
			</div>

			{{-- Panele --}}
			@foreach ($tabs as $i => $item)
			<div
				id="{{ $uid }}-panel-{{ $i }}"
				role="tabpanel"
				aria-labelledby="{{ $uid }}-tab-{{ $i }}"
				x-show="tab === {{ $i }}"
				@if ($i > 0) x-cloak @endif
				class="__panel flex flex-col gap-12">
				@foreach ($item['r_groups'] as $group)
				<div class="__group flex flex-col gap-8">
					@if (!empty($group['header']))
					<h2 class="text-h4 text-main">{{ $group['header'] }}</h2>
					@endif

					@if (!empty($group['r_items']))
					<ul class="__items flex flex-col gap-2">
						@foreach ($group['r_items'] as $dish)
						@if (!empty($dish['name']))
						<li class="__item flex flex-col gap-2 py-4 border-b first:border-t border-primary-100">
							<div class="flex items-start justify-between gap-6 text-main">
								<p class="__name font-header text-base leading-5">{{ $dish['name'] }}</p>
								@if (!empty($dish['price']))
								<p class="__price font-header text-base leading-5 shrink-0 whitespace-nowrap">{{ $dish['price'] }}</p>
								@endif
							</div>
							@if (!empty($dish['text']))
							<p class="__desc text-sm text-main">{{ $dish['text'] }}</p>
							@endif
						</li>
						@endif
						@endforeach
					</ul>
					@endif
				</div>
				@endforeach
			</div>
			@endforeach
		</div>
	</div>
</section>
@endif

@endif
