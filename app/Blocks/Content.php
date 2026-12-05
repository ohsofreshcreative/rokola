<?php

namespace App\Blocks;

use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;
use App\Support\SectionBackgrounds;
use App\Support\SectionClasses;

class Content extends Block
{
	public $name = 'Tekst oraz zdjęcie';
	public $description = 'content';
	public $slug = 'content';
	public $category = 'formatting';
	public $icon = 'align-pull-left';
	public $keywords = ['tresc', 'zdjecie'];
	public $mode = 'edit';
public $supports = [
    'align' => false,
    'mode' => true,
    'jsx' => true,
    'anchor' => true,
    'customClassName' => true,
];

	public function fields()
	{
		$content = new FieldsBuilder('content');

		$content
			->setLocation('block', '==', 'acf/content') // ważne!
			/*--- GROUP ---*/
			->addTab('Elementy', ['placement' => 'top'])
			->addGroup('g_content', ['label' => ''])
			->addImage('image', [
				'label' => 'Obraz',
				'return_format' => 'array',
				'preview_size' => 'thumbnail',
			])
			->addImage('image2', [
				'label' => 'Obraz dodatkowy',
				'instructions' => 'Opcjonalne mniejsze zdjęcie nachodzące na obraz główny.',
				'return_format' => 'array',
				'preview_size' => 'thumbnail',
			])
			->addText('label', [
				'label' => 'Etykieta',
				'instructions' => 'Opcjonalny krótki napis w osobnej kolumnie obok obrazu.',
			])
			->addText('label_caption', [
				'label' => 'Podpis etykiety',
				'instructions' => 'Opcjonalny mniejszy tekst nad etykietą (np. „Rok założenia”). Wyświetlany w układzie „Nagłówek i przycisk w osobnej kolumnie”.',
			])
			->addText('header', ['label' => 'Nagłówek'])
			->addWysiwyg('text', [
				'label' => 'Treść',
				'tabs' => 'all',
				'toolbar' => 'full',
				'media_upload' => true,
			])
			->addLink('button1', [
				'label' => 'Przycisk #1',
				'return_format' => 'array',
			])
			->addLink('button2', [
				'label' => 'Przycisk #2',
				'return_format' => 'array',
			])
			->endGroup()

			/*--- USTAWIENIA BLOKU ---*/

			->addTab('Ustawienia bloku', ['placement' => 'top'])
			->addText('section_id', [
				'label' => 'ID',
			])
			->addText('section_class', [
				'label' => 'Dodatkowe klasy CSS',
			])
			->addTrueFalse('bgshape', [
				'label' => 'Kształt w tle',
				'instructions' => 'Z etykietą: ilustracja talerza pod etykietą. Bez etykiety: ornament na całą szerokość sekcji.',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('headtop', [
				'label' => 'Nagłówek nad obrazem',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('split', [
				'label' => 'Nagłówek i przycisk w osobnej kolumnie',
				'instructions' => 'Nagłówek z przyciskami po lewej, obraz z pionową etykietą i tekst wyrównany do dołu po prawej.',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('nolist', [
				'label' => 'Brak punktatorów',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('flip', [
				'label' => 'Odwrotna kolejność',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('wide', [
				'label' => 'Szeroka kolumna',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('nomt', [
				'label' => 'Usunięcie marginesu górnego',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addTrueFalse('gap', [
				'label' => 'Większy odstęp',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addSelect('background', [
				'label' => 'Kolor tła',
				'choices' => SectionBackgrounds::choices(['section-gray']),
				'default_value' => 'none',
				'ui' => 0, // Ulepszony interfejs
				'allow_null' => 0,
			]);

		return $content;
	}

	public function with(): array
	{
		$fields = [
			'g_content' => get_field('g_content'),

			'section_id' => get_field('section_id'),
			'section_class' => get_field('section_class'),

			'bgshape' => (bool) get_field('bgshape'),
			'headtop' => (bool) get_field('headtop'),
			'split' => (bool) get_field('split'),
			'flip' => (bool) get_field('flip'),
			'wide' => (bool) get_field('wide'),
			'nomt' => (bool) get_field('nomt'),
			'gap' => (bool) get_field('gap'),
			'nolist' => (bool) get_field('nolist'),

			'background' => get_field('background') ?: 'none',
		];

		if (!empty($fields['g_content']['text'])) {
			$fields['g_content']['text'] = preg_replace('/<br\s*\/?>/i', ' ', $fields['g_content']['text']);
		}

		$fields['sectionClass'] = SectionClasses::fromMap($fields, [
			'flip' => 'order-flip',
			'wide' => 'wide',
			'nomt' => '!mt-0',
			'gap' => 'wider-gap',
			'nolist' => 'no-list',
			'headtop' => 'header-top',
			'split' => 'is-split',
		]);

		return $fields;
	}
}
