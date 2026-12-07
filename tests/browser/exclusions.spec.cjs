const { expect, test } = require( '@playwright/test' );

test( 'hides the blocks and variations listed in config/blocks.php', async ( {
	baseURL,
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

	// The draft is never saved, so WordPress cleans up the auto-draft itself.
	await page.goto( 'wp-admin/post-new.php' );
	await page.waitForFunction( () =>
		window.wp?.data?.select( 'core/editor' )?.getCurrentPostId?.()
	);

	const config = await page.evaluate( () => window.qelvoBlockExclusions );
	test.skip(
		! config,
		'config/blocks.php hides nothing, so the script is not loaded.'
	);

	const result = await page.evaluate( ( { blocks, variations } ) => {
		const { blocks: api, data } = window.wp;
		const editor = data.select( 'core/block-editor' );

		// A hidden block in saved content must still load and stay valid.
		const paragraph = api.createBlock( 'core/paragraph', {
			content: 'Text',
		} );
		const existing = blocks.map( ( name ) => api.createBlock( name ) );
		data.dispatch( 'core/block-editor' ).insertBlocks( [
			paragraph,
			...existing,
		] );

		const inserterNames = editor
			.getInserterItems()
			.map( ( item ) => item.name );
		const transformNames = editor
			.getBlockTransformItems( [ editor.getBlock( paragraph.clientId ) ] )
			.map( ( item ) => item.name );

		return {
			inInserter: blocks.filter( ( name ) =>
				inserterNames.includes( name )
			),
			inTransforms: blocks.filter( ( name ) =>
				transformNames.includes( name )
			),
			// Proves the transform list is not empty for another reason.
			headingTransform: transformNames.includes( 'core/heading' ),
			missing: blocks.filter( ( name ) => ! api.getBlockType( name ) ),
			loaded: editor
				.getBlocks()
				.filter( ( block ) => blocks.includes( block.name ) )
				.map( ( block ) => block.isValid ),
			paragraph: inserterNames.includes( 'core/paragraph' ),
			variations: Object.fromEntries(
				Object.entries( variations ).map( ( [ block, names ] ) => [
					block,
					( api.getBlockVariations( block ) ?? [] )
						.map( ( variation ) => variation.name )
						.filter( ( name ) => names.includes( name ) ),
				] )
			),
			youtube: ( api.getBlockVariations( 'core/embed' ) ?? [] ).some(
				( variation ) => variation.name === 'youtube'
			),
		};
	}, config );

	expect( result.missing ).toEqual( [] );
	expect( result.inInserter ).toEqual( [] );
	expect( result.inTransforms ).toEqual( [] );
	expect( result.headingTransform ).toBe( true );
	expect( result.loaded ).toEqual( config.blocks.map( () => true ) );
	expect( result.paragraph ).toBe( true );
	for ( const names of Object.values( result.variations ) ) {
		expect( names ).toEqual( [] );
	}
	expect( result.youtube ).toBe( true );
} );
