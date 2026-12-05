<?php
// charsi:block slug=layout version=1 schema=1 sha=0c882dccf13104bb

namespace App\Options;

use Log1x\AcfComposer\Options;
use StoutLogic\AcfBuilder\FieldsBuilder;

/**
 * Dane nagłówka i stopki edytowane w WordPressie (logo, przycisk, kontakt, media społecznościowe).
 */
class Layout extends Options
{
	public $name = 'Nagłówek i stopka';

	public $slug = 'layout';

	public $title = 'Nagłówek i stopka';

	public $capability = 'edit_theme_options';

	public $position = 61;

	public $redirect = false;

	public function fields(): FieldsBuilder
	{
		$layout = new FieldsBuilder('layout');

		$layout
			->addTab('Nagłówek', ['placement' => 'top'])
			->addGroup('g_layout', ['label' => ''])
				->addImage('logo', ['label' => 'Logo', 'return_format' => 'array', 'preview_size' => 'medium'])
				->addLink('cta', ['label' => 'Przycisk w nagłówku', 'return_format' => 'array'])
				->addImage('logo_footer', ['label' => 'Logo w stopce (opcjonalnie)', 'return_format' => 'array', 'preview_size' => 'medium'])
				->addText('phone', ['label' => 'Telefon'])
				->addEmail('email', ['label' => 'E-mail'])
				->addTextarea('address', ['label' => 'Adres', 'rows' => 3, 'new_lines' => ''])
				->addText('copyright', ['label' => 'Tekst praw autorskich (puste = © rok i nazwa strony)'])
				->addRepeater('r_socials', ['label' => 'Media społecznościowe', 'layout' => 'table', 'button_label' => 'Dodaj profil', 'max' => 10])
					->addText('label', ['label' => 'Nazwa'])
					->addUrl('url', ['label' => 'Adres'])
				->endRepeater()
			->endGroup();

		return $layout;
	}
}
