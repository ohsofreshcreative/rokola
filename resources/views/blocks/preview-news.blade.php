{{-- charsi:block slug=news version=1 schema=1 sha=07417bbf1e61d60a --}}

<div class="acf-preview" @if (!empty($nomt)) data-acf-nomt @endif>
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Aktualności</div>
			<span class="acf-preview__slug">acf/news</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@if (!empty($g_news['header']))
		<p class="text-h5">{{ $g_news['header'] }}</p>
		@endif
		@if (!empty($g_news['button']['title']))
		<div class="acf-preview-actions"><span class="acf-preview-button">{{ $g_news['button']['title'] }}</span></div>
		@endif
		@if (!empty($g_news['count']))
		<p>{{ $g_news['count'] }}</p>
		@endif
	</div>
</div>
