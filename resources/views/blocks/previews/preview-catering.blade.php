<!--- catering preview --->

<div class="acf-preview">
	<div class="acf-preview__meta">
		<div class="acf-preview__heading">
			<div class="acf-preview__title">Catering — konfigurator</div>
			<span class="acf-preview__slug">acf/catering</span>
		</div>
		@include('partials.block-preview-settings')
	</div>
	<div class="acf-preview__content">
		@include('partials.block-preview-intro', ['preview' => [
			'header' => $g_catering['header'] ?? null,
			'subheader' => empty($g_catering['shortcode']) ? 'Brak formularza CF7 — uzupełnij shortcode.' : null,
			'lines' => array_map(
				fn ($category) => $category['name'] . ' (' . count($category['items']) . ')',
				$categories ?? []
			),
		]])
	</div>
</div>
