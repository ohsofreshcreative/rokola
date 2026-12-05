{{-- charsi:block slug=menu version=1 schema=1 sha=5ed42beb10eb70e3 --}}

<div class="acf-preview" @if (!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Karta dań</div>
			<span class="acf-preview__slug">acf/menu</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@if (!empty($g_menu['label']))
		<p>{{ $g_menu['label'] }}</p>
		@endif
		@if (!empty($g_menu['header']))
		<p class="text-h5">{{ $g_menu['header'] }}</p>
		@endif
		@if (!empty($g_menu['button']['title']))
		<div class="acf-preview-actions"><span class="acf-preview-button">{{ $g_menu['button']['title'] }}</span></div>
		@endif
		@if (!empty($g_menu['image']['ID']))
		<figure class="acf-preview__media m-0">
			{!! wp_get_attachment_image($g_menu['image']['ID'], 'thumbnail', false, ['class' => 'h-20 w-32 object-cover']) !!}
		</figure>
		@endif
		<div class="acf-preview__grid grid grid-cols-1 sm:grid-cols-2">
			@foreach (array_slice((array) ($r_menu ?? []), 0, 6) as $item)
			<div class="acf-preview__card flex flex-col gap-2">
				@if (!empty($item['name']))
				<p class="text-h6">{{ $item['name'] }}</p>
				@endif
				@if (!empty($item['price']))
				<p class="text-h6">{{ $item['price'] }}</p>
				@endif
				@if (!empty($item['text']))
				<p class="text-h6">{{ $item['text'] }}</p>
				@endif
			</div>
			@endforeach
		</div>
	</div>
</div>
