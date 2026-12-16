const { expect, test } = require( '@playwright/test' );

test( 'parses the theme templates, parts and patterns as valid blocks', async ( {
	page,
} ) => {
	const { WP_USERNAME, WP_PASSWORD } = process.env;
	if ( ! WP_USERNAME || ! WP_PASSWORD ) {
		throw new Error( 'Set WP_BASE_URL, WP_USERNAME and WP_PASSWORD.' );
	}

	await page.goto( 'wp-login.php' );
	await page.locator( '#user_login' ).fill( WP_USERNAME );
	await page.locator( '#user_pass' ).fill( WP_PASSWORD );
	await page.locator( '#wp-submit' ).click();
	await page.waitForURL( '**/wp-admin/**' );

	// The post editor registers every core block, so wp.blocks can parse and
	// validate markup the way the Site Editor does.
	await page.goto( 'wp-admin/post-new.php' );
	await page.waitForFunction( () =>
		window.wp?.blocks?.getBlockType?.( 'core/template-part' )
	);

	const result = await page.evaluate( async () => {
		const { apiFetch, blocks, data } = window.wp;
		const fromFiles = async ( route ) =>
			(
				await apiFetch( {
					path: `/wp/v2/${ route }?context=edit&per_page=100`,
				} )
			)
				.filter( ( item ) => item.theme === 'qelvo' )
				.map( ( item ) => ( {
					id: item.id,
					source: item.source,
					content: item.content.raw,
				} ) );
		const patterns = (
			await data.resolveSelect( 'core' ).getBlockPatterns()
		)
			.filter( ( pattern ) => pattern.name.startsWith( 'qelvo/' ) )
			.map( ( pattern ) => ( {
				id: pattern.name,
				source: 'theme',
				content: pattern.content,
			} ) );
		const sources = [
			...( await fromFiles( 'templates' ) ),
			...( await fromFiles( 'template-parts' ) ),
			...patterns,
		];

		const invalid = [];
		const check = ( id, list ) =>
			list.forEach( ( block ) => {
				// parse() repairs some blocks and reports them as valid;
				// validateBlock() compares the markup with what save() makes.
				if ( ! blocks.validateBlock( block )[ 0 ] ) {
					invalid.push( `${ id }: ${ block.name }` );
				}
				check( id, block.innerBlocks );
			} );
		sources.forEach( ( { id, content } ) =>
			check( id, blocks.parse( content ) )
		);

		return {
			ids: sources.map( ( { id } ) => id ).sort(),
			// Saved from the Site Editor: the database copy wins over the file.
			customized: sources
				.filter( ( { source } ) => source !== 'theme' )
				.map( ( { id } ) => id ),
			invalid,
		};
	} );

	expect( result.ids ).toEqual(
		expect.arrayContaining( [
			'qelvo//404',
			'qelvo//footer',
			'qelvo//header',
			'qelvo//index',
			'qelvo//singular',
			'qelvo/footer',
			'qelvo/header',
			'qelvo/hidden-404',
			'qelvo/hidden-no-results',
			'qelvo/intro-with-action',
		] )
	);
	expect(
		result.customized,
		'templates or parts saved in the database hide the theme files'
	).toEqual( [] );
	expect( result.invalid ).toEqual( [] );
} );
