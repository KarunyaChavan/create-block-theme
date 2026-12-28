<?php

require_once __DIR__ . '/base.php';

/**
 * Test the remove_section method of the CBT_Theme_Readme class.
 *
 * @package Create_Block_Theme
 * @covers CBT_Theme_Readme::remove_section
 * @group readme
 */
class CBT_ThemeReadme_RemoveSection extends CBT_Theme_Readme_UnitTestCase {

	/**
	 * @dataProvider data_test_remove_section
	 */
	public function test_remove_section( $readme_content, $expected ) {
		$this->assertSame( $expected, CBT_Theme_Readme::remove_section( 'Images', $readme_content ) );
	}

	public function data_test_remove_section() {
		return array(
			'section between others'        => array(
				'readme_content' => "== Fonts ==\n\nFont\n\n\n== Images ==\n\nphoto.jpg\n\n== Copyright ==\n\nText\n",
				'expected'       => "== Fonts ==\n\nFont\n\n\n== Copyright ==\n\nText\n",
			),
			'last section'                  => array(
				'readme_content' => "== Fonts ==\n\nFont\n\n\n== Images ==\n\nphoto.jpg\n\n",
				'expected'       => "== Fonts ==\n\nFont\n",
			),
			'three equals signs title'      => array(
				'readme_content' => "== Fonts ==\n\nFont\n\n\n=== Images ===\n\nphoto.jpg\n",
				'expected'       => "== Fonts ==\n\nFont\n",
			),
			'different title case'          => array(
				'readme_content' => "== Fonts ==\n\nFont\n\n\n== IMAGES ==\n\nphoto.jpg\n",
				'expected'       => "== Fonts ==\n\nFont\n",
			),
			'content with equals signs'     => array(
				'readme_content' => "== Images ==\n\nhttps://example.org/?id=abc==\n= Subtitle =\nCC0\n\n== Copyright ==\n\nText\n",
				'expected'       => "== Copyright ==\n\nText\n",
			),
			'DOS newlines'                  => array(
				'readme_content' => "== Images ==\r\n\r\nphoto.jpg\r\n\r\n== Copyright ==\r\n\r\nText\n",
				'expected'       => "== Copyright ==\r\n\r\nText\n",
			),
			'missing section'               => array(
				'readme_content' => "== Fonts ==\n\nFont\n\n",
				'expected'       => "== Fonts ==\n\nFont\n\n",
			),
			'section with subsections only' => array(
				'readme_content' => "== Images ==\n\n=== Photo 1 ===\n\nCC0\n",
				'expected'       => "== Images ==\n\n=== Photo 1 ===\n\nCC0\n",
			),
			'readme header with same title' => array(
				'readme_content' => "=== Images ===\nContributors: me\n\n== Images ==\n\nphoto.jpg\n",
				'expected'       => "=== Images ===\nContributors: me\n",
			),
			'title only partially matches'  => array(
				'readme_content' => "== Images and Icons ==\n\nphoto.jpg\n\n",
				'expected'       => "== Images and Icons ==\n\nphoto.jpg\n\n",
			),
		);
	}
}
