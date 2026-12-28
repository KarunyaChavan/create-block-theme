<?php

require_once __DIR__ . '/base.php';

/**
 * Test the update method of the CBT_Theme_Readme class.
 *
 * @package Create_Block_Theme
 * @covers CBT_Theme_Readme::update
 * @group readme
 */
class CBT_ThemeReadme_Update extends CBT_Theme_Readme_UnitTestCase {

	/**
	 * @dataProvider data_test_update
	 */
	public function test_update( $data ) {
		$readme_content = CBT_Theme_Readme::get_content();
		$readme         = CBT_Theme_Readme::update( $data, $readme_content );

		// Check sanitazion before altering the content.
		$this->assertStringNotContainsString( "\r\n", $readme, 'The readme content contains DOS newlines.' );

		// Removes the newlines from the readme content to make it easier to search for strings.
		$readme_without_newlines = $this->remove_newlines( $readme );

		$expected_author              = 'Contributors: ' . $data['author'];
		$expected_wp_version          = 'Tested up to: ' . $data['wp_version'] ?? CBT_Theme_Utils::get_current_wordpress_version();
		$expected_image_credits       = '== Images ==' . $this->remove_newlines( $data['image_credits'] );
		$expected_recommended_plugins = '== Recommended Plugins ==' . $this->remove_newlines( $data['recommended_plugins'] );

		$this->assertStringContainsString( $expected_author, $readme_without_newlines, 'The expected author is missing.' );
		$this->assertStringContainsString( $expected_wp_version, $readme_without_newlines, 'The expected WP version is missing.' );
		$this->assertStringContainsString( $expected_image_credits, $readme_without_newlines, 'The expected image credits are missing.' );
		$this->assertStringContainsString( $expected_recommended_plugins, $readme_without_newlines, 'The expected recommended plugins are missing.' );

		// Assertion specific to font credits.
		if ( isset( $data['font_credits'] ) ) {
			$expected_font_credits = '== Fonts ==' . $this->remove_newlines( $data['font_credits'] );
			$this->assertStringContainsString( $expected_font_credits, $readme_without_newlines, 'The expected font credits are missing.' );
		}
	}

	/**
	 * @dataProvider data_optional_sections
	 */
	public function test_update_removes_section_when_value_is_empty( $key, $section_title ) {
		$theme  = $this->get_theme_data();
		$readme = CBT_Theme_Readme::update( $theme, CBT_Theme_Readme::get_content() );
		$this->assertStringContainsString( "== $section_title ==", $readme, 'The section should exist before clearing it.' );

		$cleared_value = $theme[ $key ];
		$theme[ $key ] = '';
		$readme        = CBT_Theme_Readme::update( $theme, $readme );

		$this->assertStringNotContainsString( "== $section_title ==", $readme, 'The cleared section title is still present.' );
		$this->assertStringNotContainsString( $cleared_value, $readme, 'The cleared section content is still present.' );

		// The remaining sections should be untouched.
		foreach ( $this->data_optional_sections() as list( $other_key, $other_title ) ) {
			if ( $other_key !== $key ) {
				$this->assertStringContainsString( "== $other_title ==\n\n{$theme[ $other_key ]}", $readme, "The $other_title section is missing." );
			}
		}
		$this->assertStringContainsString( '== Changelog ==', $readme, 'The changelog is missing.' );
		$this->assertStringContainsString( '== Copyright ==', $readme, 'The copyright is missing.' );
	}

	/**
	 * @dataProvider data_optional_sections
	 */
	public function test_update_keeps_section_when_value_is_omitted( $key, $section_title ) {
		$theme  = $this->get_theme_data();
		$readme = CBT_Theme_Readme::update( $theme, CBT_Theme_Readme::get_content() );

		$expected_section = "== $section_title ==\n\n{$theme[ $key ]}";
		unset( $theme[ $key ] );
		$readme = CBT_Theme_Readme::update( $theme, $readme );

		$this->assertStringContainsString( $expected_section, $readme, 'The omitted section should be left unchanged.' );
	}

	public function data_optional_sections() {
		return array(
			'recommended plugins' => array( 'recommended_plugins', 'Recommended Plugins' ),
			'font credits'        => array( 'font_credits', 'Fonts' ),
			'image credits'       => array( 'image_credits', 'Images' ),
		);
	}

	private function get_theme_data() {
		return array(
			'description'         => 'New theme description',
			'author'              => 'New theme author',
			'wp_version'          => '12.12',
			'requires_wp'         => '',
			'image_credits'       => 'New image credits',
			'recommended_plugins' => 'New recommended plugins',
			'font_credits'        => 'New font credits',
		);
	}

	public function data_test_update() {
		return array(
			'complete data'        => array(
				'data' => array(
					'description'         => 'New theme description',
					'author'              => 'New theme author',
					'wp_version'          => '12.12',
					'requires_wp'         => '',
					'image_credits'       => 'New image credits',
					'recommended_plugins' => 'New recommended plugins',
					'font_credits'        => 'Example font credits text',
				),
			),
			'missing font credits' => array(
				'data' => array(
					'description'         => 'New theme description',
					'author'              => 'New theme author',
					'wp_version'          => '12.12',
					'requires_wp'         => '',
					'image_credits'       => 'New image credits',
					'recommended_plugins' => 'New recommended plugins',
				),
			),
			/*
			 * This string contains DOS newlines.
			 * It uses double quotes to make PHP interpret the newlines as newlines and not as string literals.
			 */
			'Remove DOS newlines'  => array(
				'data' => array(
					'description'         => 'New theme description',
					'author'              => 'New theme author',
					'wp_version'          => '12.12',
					'requires_wp'         => '',
					'image_credits'       => "New image credits \r\n New image credits 2",
					'recommended_plugins' => "Plugin1 \r\n Plugin2 \r\n Plugin3",
					'font_credits'        => "Font1 \r\n Font2 \r\n Font3",
				),
			),
		);
	}
}
