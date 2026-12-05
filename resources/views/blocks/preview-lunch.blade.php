{{-- charsi:block slug=lunch version=1 schema=1 sha=65d81be8e732f030 --}}

<div class="acf-preview" @if (!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Oferta lunchowa</div>
			<span class="acf-preview__slug">acf/lunch</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@if (!empty($g_lunch['header']))
		<p class="text-h5">{{ $g_lunch['header'] }}</p>
		@endif
		@if (!empty($g_lunch['date']))
		<p>{{ $g_lunch['date'] }}</p>
		@endif
		@if (!empty($g_lunch['price']))
		<p>{{ $g_lunch['price'] }}</p>
		@endif
		@if (!empty($g_lunch['price_note']))
		<p>{{ $g_lunch['price_note'] }}</p>
		@endif
		@if (!empty($g_lunch['info']))
		<p>{{ $g_lunch['info'] }}</p>
		@endif
		<div class="acf-preview__grid grid grid-cols-1 sm:grid-cols-2">
			@foreach (array_slice((array) ($r_lunch ?? []), 0, 6) as $item)
			<div class="acf-preview__card flex flex-col gap-2">
				@if (!empty($item['day']))
				<p class="text-h6">{{ $item['day'] }}</p>
				@endif
				@if (!empty($item['soup']))
				<p class="text-h6">{{ $item['soup'] }}</p>
				@endif
				@if (!empty($item['dish']))
				<p class="text-h6">{{ $item['dish'] }}</p>
				@endif
			</div>
			@endforeach
		</div>
	</div>
</div>
