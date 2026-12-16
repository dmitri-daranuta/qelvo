const { expect, test } = require( '@playwright/test' );

test( 'inserts the theme pattern in Gutenberg and publishes it', async ( {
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

	await page.goto( 'wp-admin/post-new.php?post_type=page' );
	await page.waitForFunction( () =>
		window.wp?.data?.select( 'core/editor' )?.getCurrentPostId?.()
	);
	const postId = await page.evaluate( () =>
		window.wp.data.select( 'core/editor' ).getCurrentPostId()
	);

	try {
		const title = 'Qelvo smoke ' + Date.now();
		const canvas = page.frameLocator( 'iframe[name="editor-canvas"]' );
		await expect( canvas.locator( 'body' ) ).toBeVisible();
		// Turn the welcome guide off through preferences instead of racing its
		// dialog, which can appear after the canvas on a fresh site or user.
		await page.evaluate( () =>
			window.wp.data
				.dispatch( 'core/preferences' )
				.set( 'core/edit-post', 'welcomeGuide', false )
		);
		await expect(
			page.getByRole( 'dialog', { name: 'Welcome to the block editor' } )
		).toHaveCount( 0 );

		await page.evaluate( async ( postTitle ) => {
			const { blocks, data } = window.wp;
			const patterns = await data
				.resolveSelect( 'core' )
				.getBlockPatterns();
			const pattern = patterns.find(
				( item ) => item.name === 'qelvo/intro-with-action'
			);
			if ( ! pattern ) {
				throw new Error(
					'The theme pattern is missing from the inserter.'
				);
			}
			data.dispatch( 'core/editor' ).editPost( { title: postTitle } );
			data.dispatch( 'core/block-editor' ).insertBlocks(
				blocks.parse( pattern.content )
			);
		}, title );

		await expect(
			canvas.getByText( 'Explore the site', { exact: true } )
		).toBeVisible();
		await page.evaluate( async () => {
			const editor = window.wp.data.dispatch( 'core/editor' );
			editor.editPost( { status: 'publish' } );
			await editor.savePost();
		} );

		const visitor = await browser.newPage( { baseURL } );
		try {
			await visitor.goto( '?page_id=' + postId );
			await expect(
				visitor.getByRole( 'heading', { name: title, exact: true } )
			).toBeVisible();
			await expect(
				visitor.getByRole( 'heading', { name: 'Explore the site' } )
			).toBeVisible();
			await expect(
				visitor.getByRole( 'link', { name: 'Visit the homepage' } )
			).toBeVisible();
		} finally {
			await visitor.close();
		}
	} finally {
		await page.evaluate( async ( id ) => {
			await window.wp.apiFetch( {
				path: '/wp/v2/pages/' + id + '?force=true',
				method: 'DELETE',
			} );
		}, postId );
	}
} );
