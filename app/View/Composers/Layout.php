<?php
// charsi:block slug=layout version=1 schema=1 sha=29dbdea89915a701

namespace App\View\Composers;

use App\Support\Layout as LayoutData;
use Roots\Acorn\View\Composer;

class Layout extends Composer
{
	protected static $views = [
		'layouts.*',
		'sections.header',
		'sections.header-*',
		'sections.footer',
		'sections.footer-*',
	];

	public function with(): array
	{
		return LayoutData::data();
	}
}
