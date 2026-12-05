<!-- accordion -->

@if (!empty($block->preview))
@include('blocks.previews.preview-accordion')
@else

<section
	data-gsap-anim="section"
	@if(!empty($section_id)) id="{{ $section_id }}" @endif
	@class([ 'b-accordion relative -smt' ,
	$sectionClass=> filled($sectionClass),
	$section_class => filled($section_class),
	$background => filled($background) && $background !== 'none',
	])>

	<div class="c-main">
		<div class="__wrapper">
			<div class="grid grid-cols-1 lg:grid-cols-2 items-end gap-8 lg:gap-20 my-10">
				<div class="__col">
					<h4 data-gsap-element="header" class="m-header text-primary">{{ $g_accordion['title'] }}</h4>
					<div data-gsap-element="txt" class="">{!! $g_accordion['text'] !!}</div>
					@if (!empty($g_accordion['image']))
					<figure data-gsap-element="img" class="__img order1 h-full mt-8">
						<picture>
							<img class="object-cover img-md w-full radius-img" src="{{ $g_accordion['image']['url'] }}" alt="{{ $g_accordion['image']['alt'] ?? '' }}">
						</picture>
					</figure>
					@endif

					@if (!empty($g_accordion['button']))
					<a class="main-btn m-btn" href="{{ $g_accordion['button']['url'] }}">{{ $g_accordion['button']['title'] }}</a>
					@endif
				</div>

				<div class="__content order2">
					<div data-gsap-element="accordion" class="accordion-wrapper grid">
						@foreach ($r_accordion as $item)
						<div class="accordion group w-full mb-4 overflow-hidden rounded-2xl bg-white border border-secondary h-max">
							<input class="acc-check peer absolute opacity-0 -z-1" type="radio" name="accordion-radio" id="check{{ $loop->index }}" {{ $loop->first ? 'checked' : '' }}>
							<label class="accordion-label flex items-center justify-between gap-4 p-4 mb-0 cursor-pointer !text-primary text-h7" for="check{{ $loop->index }}">
								{{ $item['title'] }}
								<x-icon.arrow-up class="__arrow text-secondary w-3 h-4 transition-transform duration-300 ease-in-out group-has-checked:rotate-180" />
							</label>
							<div class="accordion-content max-h-0 overflow-hidden p-0 transition-all duration-300 peer-checked:max-h-300 peer-checked:px-4 peer-checked:pb-6">
								{!! $item['text'] !!}
							</div>
						</div>
						@endforeach
					</div>
				</div>
			</div>
		</div>
	</div>
</section>

@endif
