const { expect, test } = require( '@playwright/test' );
const { default: AxeBuilder } = require( '@axe-core/playwright' );

const wcagTags = [ 'wcag2a', 'wcag2aa', 'wcag21a', 'wcag21aa', 'wcag22aa' ];

const pageContent = `
<!-- wp:pattern {"slug":"qelvo/intro-with-action"} /-->

<!-- wp:paragraph -->
<p>A paragraph with <a href="#qelvo-a11y-link">a link</a>.</p>
<!-- /wp:paragraph -->
`;

/**
 * Scan the current page with axe and fail with a readable report.
 *
 * @param {import('@playwright/test').Page} page  Page to scan.
 * @param {string}                          label Name of the view, for the report.
 */
async function expectNoViolations( page, label ) {
	const { violations } = await new AxeBuilder( { page } )
		.withTags( wcagTags )
		.analyze();
	const report = violations
		.map( ( violation ) =>
			[
				`${ violation.id } (${ violation.impact }): ${ violation.help }`,
				`  ${ violation.helpUrl }`,
				...violation.nodes.map(
					( node ) => `  - ${ node.target.join( ' ' ) }`
				),
			].join( '\n' )
		)
		.join( '\n' );
	expect( violations, `axe violations on ${ label }:\n${ report }` ).toEqual(
		[]
	);
}

/**
 * Describe the focused element and how its focus is shown.
 *
 * @param {import('@playwright/test').Page} page Page to inspect.
 */
function describeFocus( page ) {
	return page.evaluate( () => {
		const element = document.querySelector( ':focus' );
		if ( ! element ) {
			return null;
		}
		const style = window.getComputedStyle( element );
		const box = element.getBoundingClientRect();
		return {
			tag: element.tagName.toLowerCase(),
			id: element.id,
			className: element.className,
			text: element.textContent.trim(),
			outlineStyle: style.outlineStyle,
			outlineWidth: parseFloat( style.outlineWidth ),
			boxShadow: style.boxShadow,
			box: {
				x: box.x,
				y: box.y,
				width: box.width,
				height: box.height,
			},
			viewport: {
				width: window.innerWidth,
				height: window.innerHeight,
			},
		};
	} );
}

test( 'passes axe and keyboard checks on the theme views', async ( {
	baseURL,
	browser,
	page,
} ) => {
	const { WP_USERNAME, WP_PASSWORD } = process.env;
	if ( ! baseURL || ! WP_USERNAME || ! WP_PASSWORD ) {
		throw new Error( 'Set WP_BASE_URL, WP_USERNAME and WP_PASSWORD.' );
	}

	await page.goto( 'wp-login.php' );
	await page.locator( '#user_login' ).fill( WP_USERNAME );
	await page.locator( '#user_pass' ).fill( WP_PASSWORD );
	await page.locator( '#wp-submit' ).click();
	await page.waitForURL( '**/wp-admin/**' );

	// The request context shares the login cookies; REST also needs a nonce.
	const nonceResponse = await page.request.get(
		'wp-admin/admin-ajax.php?action=rest-nonce'
	);
	expect( nonceResponse.ok() ).toBe( true );
	const headers = { 'X-WP-Nonce': await nonceResponse.text() };
	const rest = async ( method, route, data ) => {
		const response = await page.request.fetch( '?rest_route=' + route, {
			method,
			headers,
			data,
		} );
		expect( response.ok(), method + ' ' + route ).toBe( true );
		return response.json();
	};

	const stamp = Date.now();
	const created = [];
	const reading = await rest( 'GET', '/wp/v2/settings' );

	try {
		const createItem = async ( type, data ) => {
			const item = await rest( 'POST', '/wp/v2/' + type, {
				status: 'publish',
				...data,
			} );
			created.push( '/wp/v2/' + type + '/' + item.id );
			return item;
		};

		// A menu of its own for the header's Navigation block, which shows the
		// most recently published one. Without any, core falls back to a list
		// of pages that WordPress 7.2 nests as <ul> inside <ul>.
		await createItem( 'navigation', {
			title: 'Qelvo accessibility menu ' + stamp,
			content: `<!-- wp:navigation-link ${ JSON.stringify( {
				label: 'Qelvo accessibility link',
				url: new URL( '?qelvo-a11y-menu', baseURL ).href,
				kind: 'custom',
			} ) } /-->`,
		} );
		const contentPage = await createItem( 'pages', {
			title: 'Qelvo accessibility ' + stamp,
			content: pageContent,
		} );
		const post = await createItem( 'posts', {
			title: 'Qelvo accessibility post ' + stamp,
			content:
				'<!-- wp:paragraph --><p>A post with comments open.</p><!-- /wp:paragraph -->',
			comment_status: 'open',
		} );
		const frontPage = await createItem( 'pages', {
			title: 'Qelvo accessibility front ' + stamp,
			content:
				'<!-- wp:paragraph --><p>A static front page.</p><!-- /wp:paragraph -->',
		} );
		const postsPage = await createItem( 'pages', {
			title: 'Qelvo accessibility blog ' + stamp,
		} );

		// axe needs a page from an explicit browser context.
		const context = await browser.newContext( { baseURL } );
		const visitor = await context.newPage();
		try {
			await test.step( 'axe: content page, post, search and 404', async () => {
				const views = {
					'the content page': '?page_id=' + contentPage.id,
					'the post': '?p=' + post.id,
					'the blog index on the front page': '',
					'search results':
						'?s=' + encodeURIComponent( post.title.raw ),
					'an empty search': '?s=qelvonothing' + stamp,
					'a 404': '?p=' + ( post.id + 100000 ),
				};
				for ( const [ label, url ] of Object.entries( views ) ) {
					await visitor.goto( url );
					await expectNoViolations( visitor, label );
				}
			} );

			await test.step( 'axe: static front page and posts page', async () => {
				await rest( 'POST', '/wp/v2/settings', {
					show_on_front: 'page',
					page_on_front: frontPage.id,
					page_for_posts: postsPage.id,
				} );
				await visitor.goto( '' );
				await expect(
					visitor.getByRole( 'heading', {
						level: 1,
						name: frontPage.title.raw,
					} )
				).toBeVisible();
				await expectNoViolations( visitor, 'the static front page' );

				await visitor.goto( '?page_id=' + postsPage.id );
				await expect(
					visitor.getByRole( 'heading', {
						level: 1,
						name: postsPage.title.raw,
					} )
				).toBeVisible();
				await expectNoViolations( visitor, 'the posts page' );
			} );

			await test.step( 'keyboard: skip link', async () => {
				await visitor.goto( '?page_id=' + contentPage.id );
				await visitor.keyboard.press( 'Tab' );
				const skip = await describeFocus( visitor );
				expect( skip?.className ).toContain( 'skip-link' );
				expect( skip.box.width ).toBeGreaterThan( 1 );
				expect( skip.box.height ).toBeGreaterThan( 1 );
				expect( skip.box.x ).toBeGreaterThanOrEqual( 0 );
				expect( skip.box.y ).toBeGreaterThanOrEqual( 0 );
				expect( skip.box.x + skip.box.width ).toBeLessThanOrEqual(
					skip.viewport.width
				);
				expect( skip.box.y + skip.box.height ).toBeLessThanOrEqual(
					skip.viewport.height
				);

				// The link targets <main>, which is not focusable, so the browser
				// moves the start of the tab order there instead of the focus.
				await visitor.keyboard.press( 'Enter' );
				await expect( visitor ).toHaveURL( /#.+$/ );
				await visitor.keyboard.press( 'Tab' );
				expect(
					await visitor.evaluate(
						() => !! document.querySelector( 'main :focus' )
					),
					'Tab after the skip link focuses an element inside <main>'
				).toBe( true );
			} );

			await test.step( 'keyboard: focus is visible on every stop', async () => {
				await visitor.goto( '?page_id=' + contentPage.id );
				const stops = [];
				for ( let index = 0; index < 60; index++ ) {
					await visitor.keyboard.press( 'Tab' );
					const focus = await describeFocus( visitor );
					if (
						! focus ||
						( stops.length &&
							focus.className.includes( 'skip-link' ) )
					) {
						break;
					}
					stops.push( focus );
				}
				const focusable = stops.filter( ( stop ) =>
					[ 'a', 'button' ].includes( stop.tag )
				);
				expect( focusable.length ).toBeGreaterThan( 3 );
				for ( const stop of focusable ) {
					const outlined =
						stop.outlineStyle !== 'none' && stop.outlineWidth > 0;
					expect(
						outlined || stop.boxShadow !== 'none',
						`no visible focus on <${ stop.tag }> "${ stop.text }"`
					).toBe( true );
				}
			} );
		} finally {
			await context.close();
		}
	} finally {
		await rest( 'POST', '/wp/v2/settings', {
			show_on_front: reading.show_on_front,
			page_on_front: reading.page_on_front,
			page_for_posts: reading.page_for_posts,
		} );
		for ( const route of created ) {
			await rest( 'DELETE', route + '&force=true' );
		}
	}
} );
