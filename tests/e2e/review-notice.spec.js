// DESCRIPTION: The review notice shows a day after install, asks for "a review" (not "5-star"), hides for good
// DESCRIPTION: once "Leave a review" is clicked, and that dismissal belongs to one admin, not the whole site.

const path = require( 'path' );
const { execFileSync } = require( 'child_process' );
const { test, expect } = require( '@wordpress/e2e-test-utils-playwright' );

const PLUGIN = path.resolve( __dirname, '../..' );
const wpcli = ( ...args ) =>
	execFileSync( 'npx', [ 'wp-env', 'run', 'tests-cli', 'wp', ...args ], { cwd: PLUGIN, encoding: 'utf8', stdio: [ 'ignore', 'pipe', 'ignore' ] } ).trim();
// For deletes and reads where "nothing there" is fine: WP-CLI exits non-zero when the option or meta is missing.
const wpcliMaybe = ( ...args ) => {
	try {
		return wpcli( ...args );
	} catch {
		return '';
	}
};

const DISMISSED = 'cforge_review_notice_dismissed';
const SECOND_ADMIN = { username: 'jack.miller', email: 'jack.miller@example.com.au', password: 'cforge-e2e-pass', roles: [ 'administrator' ] };

const notice = ( page ) => page.locator( '.cforge-review-notice' );

let installedAt;

test.describe( 'Review notice', () => {
	test.beforeAll( async ( { requestUtils } ) => {
		installedAt = wpcliMaybe( 'option', 'get', 'cforge_installed_at' );
		wpcli( 'option', 'update', 'cforge_installed_at', '1' );
		wpcliMaybe( 'option', 'delete', DISMISSED );
		wpcliMaybe( 'user', 'meta', 'delete', 'admin', DISMISSED );
		await requestUtils.createUser( SECOND_ADMIN );
	} );

	test.afterAll( async ( { requestUtils } ) => {
		if ( installedAt ) {
			wpcli( 'option', 'update', 'cforge_installed_at', installedAt );
		} else {
			wpcliMaybe( 'option', 'delete', 'cforge_installed_at' );
		}
		wpcliMaybe( 'user', 'meta', 'delete', 'admin', DISMISSED );
		await requestUtils.deleteAllUsers();
	} );

	test( 'shows without "5-star", and "Leave a review" dismisses it for that admin only', async ( { page, admin, browser } ) => {
		await admin.visitAdminPage( 'admin.php', 'page=cforge' );
		await expect( notice( page ) ).toBeVisible();
		await expect( notice( page ) ).not.toContainText( '5-star' );

		const review = notice( page ).getByRole( 'link', { name: 'Leave a review' } );
		await expect( review ).toHaveAttribute( 'href', /wordpress\.org\/support\/plugin\/content-forge\/reviews/ );

		const [ popup, dismissed ] = await Promise.all( [
			page.waitForEvent( 'popup' ),
			page.waitForResponse( ( r ) => r.url().includes( 'admin-ajax.php' ) && r.request().method() === 'POST' ),
			review.click(),
		] );
		await popup.close();
		expect( dismissed.ok() ).toBe( true );
		await expect( notice( page ) ).toHaveCount( 0 );

		await page.reload();
		await expect( notice( page ) ).toHaveCount( 0 );

		// A second admin has not dismissed it, so they still see it.
		const context = await browser.newContext( { storageState: { cookies: [], origins: [] } } );
		const other = await context.newPage();
		await other.goto( '/wp-login.php' );
		await other.locator( '#user_login' ).fill( SECOND_ADMIN.username );
		await other.locator( '#user_pass' ).fill( SECOND_ADMIN.password );
		await other.locator( '#wp-submit' ).click();
		await other.waitForURL( /wp-admin/ );
		await other.goto( '/wp-admin/admin.php?page=cforge' );
		await expect( notice( other ) ).toBeVisible();
		await context.close();
	} );
} );
