{{-- charsi:block slug=layout version=1 schema=1 sha=5248d69cc37d8587 --}}
{{-- Menu w stopce: prosta lista (bez rozwijania), aktywna pozycja z aria-current. --}}
<nav class="l-footer__nav min-w-0" aria-label="{{ $label }}">
	<ul class="flex flex-col gap-2">
		@foreach ($items as $item)
			<li @class(['is-active' => $item['active']])>
				<a class="break-words" href="{{ $item['url'] }}" @if ($item['target']) target="{{ $item['target'] }}" rel="noopener" @endif @if ($item['current']) aria-current="page" @endif>{{ $item['title'] }}</a>
				@if ($item['children'])
					<ul class="mt-2 flex flex-col gap-2 pl-4">
						@foreach ($item['children'] as $child)
							<li><a class="break-words" href="{{ $child['url'] }}" @if ($child['current']) aria-current="page" @endif>{{ $child['title'] }}</a></li>
						@endforeach
					</ul>
				@endif
			</li>
		@endforeach
	</ul>
</nav>
