<?php
// DESCRIPTION: Guards .distignore against patterns that strip runtime files from vendor/ on deploy.
// DESCRIPTION: An unanchored "src" excluded every library's src/ folder from the WordPress.org release.

use PHPUnit\Framework\TestCase;

class DistignoreTest extends TestCase {

	public function test_src_is_excluded_only_at_the_plugin_root() {
		$patterns = array_map( 'trim', file( __DIR__ . '/../../.distignore' ) );

		$this->assertContains( '/src', $patterns );
		$this->assertNotContains( 'src', $patterns );
	}
}
