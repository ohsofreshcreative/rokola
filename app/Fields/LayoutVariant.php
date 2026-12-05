<?php
// charsi:block slug=layout version=1 schema=1 sha=1f4caf25799f56ca

namespace App\Fields;

use App\Support\Layout;
use Log1x\AcfComposer\Field;
use StoutLogic\AcfBuilder\FieldsBuilder;

/**
 * Wariant nagłówka i stopki przypisany stronie (pusty = domyślny). Zmiana dotyczy tylko tej strony.
 */
class LayoutVariant extends Field
{
	public function fields(): array
	{
		$choices = fn (string $part) => ['' => 'Domyślny'] + array_combine(Layout::variants($part), array_map('ucfirst', Layout::variants($part)) ?: []);

		$variant = new FieldsBuilder('layout_variant', ['title' => 'Nagłówek i stopka strony', 'position' => 'side']);

		$variant
			->setLocation('post_type', '==', 'page')
			->addSelect('layout_header', ['label' => 'Wariant nagłówka', 'choices' => $choices('header'), 'default_value' => '', 'return_format' => 'value'])
			->addSelect('layout_footer', ['label' => 'Wariant stopki', 'choices' => $choices('footer'), 'default_value' => '', 'return_format' => 'value']);

		return [$variant];
	}
}
