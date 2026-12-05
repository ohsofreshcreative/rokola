<?php

// charsi:block slug=news version=1 schema=1 sha=db7ab9f0870302d1

namespace App\Blocks;

use App\Support\SectionBackgrounds;
use App\Support\SectionClasses;
use Log1x\AcfComposer\Block;
use StoutLogic\AcfBuilder\FieldsBuilder;

class News extends Block
{
	public $name = 'Aktualności';
	public $description = 'Nagłówek, przycisk do archiwum i trzy najnowsze wpisy';
	public $slug = 'news';
	public $category = 'formatting';
	public $icon = 'admin-post';
	public $keywords = ['news'];
	public $mode = 'preview';
	public $supports = [
		'align' => false,
		'mode' => true,
		'jsx' => true,
		'anchor' => false,
	];

	public function fields()
	{
		$news = new FieldsBuilder('news');

		$news
			->setLocation('block', '==', 'acf/news')

			/*--- TREŚĆ ---*/
			->addTab('Treść', ['placement' => 'top'])
			->addGroup('g_news', ['label' => ''])
				->addText('header', [
					'label' => 'Nagłówek',
				])
				->addLink('button', [
					'label' => 'Przycisk',
					'return_format' => 'array',
				])
				->addNumber('count', [
					'label' => 'Liczba wpisów',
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
			->addTrueFalse('nomt', [
				'label' => 'Usunięcie marginesu górnego',
				'ui' => 1,
				'ui_on_text' => 'Tak',
				'ui_off_text' => 'Nie',
			])
			->addSelect('background', [
				'label' => 'Kolor tła',
				'choices' => SectionBackgrounds::choices(),
				'default_value' => 'section-white',
				'ui' => 0,
				'allow_null' => 0,
			]);

		return $news;
	}

	public function with(): array
	{
		$g_news = get_field('g_news') ?: [];
		$count = !empty($g_news['count']) ? max(1, min(12, absint($g_news['count']))) : 3;

		$fields = [
			'g_news' => $g_news,
			'posts' => $this->posts($count),

			'section_id' => get_field('section_id'),
			'section_class' => get_field('section_class'),

			'nomt' => (bool) get_field('nomt'),

			'background' => get_field('background') ?: 'none',
		];

		$fields['sectionClass'] = SectionClasses::fromMap($fields, [
			'nomt' => '!mt-0',
		]);

		return $fields;
	}

	/**
	 * Najnowsze opublikowane wpisy bloga do kafelków (tytuł, link, miniatura).
	 *
	 * @return array<int, array{title: string, url: string, image_id: int}>
	 */
	protected function posts(int $count): array
	{
		$query = new \WP_Query([
			'post_type' => 'post',
			'post_status' => 'publish',
			'posts_per_page' => $count,
			'ignore_sticky_posts' => true,
			'no_found_rows' => true,
		]);

		$posts = array_map(static fn ($post) => [
			'title' => get_the_title($post),
			'url' => get_permalink($post),
			'image_id' => (int) get_post_thumbnail_id($post),
		], $query->posts);

		wp_reset_postdata();

		return $posts;
	}
}
