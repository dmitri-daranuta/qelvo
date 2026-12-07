/**
 * Hide the blocks and variations listed in config/blocks.php.
 *
 * Qelvo\Blocks\Exclusions prints the configuration before this script and
 * queues the script ahead of the block scripts. The editor registers core
 * blocks once the DOM is ready, so this filter sees every block.
 */
import { addFilter } from '@wordpress/hooks';

type Exclusions = {
	blocks: string[];
	variations: Record< string, string[] >;
};

type BlockSettings = {
	supports?: Record< string, unknown >;
	variations?: Array< { name: string } >;
};

declare global {
	interface Window {
		qelvoBlockExclusions?: Exclusions;
	}
}

const { blocks = [], variations = {} } = window.qelvoBlockExclusions ?? {};

addFilter(
	'blocks.registerBlockType',
	'qelvo/exclusions',
	( settings: BlockSettings, name: string, deprecation: unknown ) => {
		// The filter also runs for each deprecated version of a block.
		if ( deprecation ) {
			return settings;
		}

		const hiddenVariations = variations[ name ];

		return {
			...settings,
			// Hidden from the inserter, but saved content stays editable.
			...( blocks.includes( name ) && {
				supports: { ...settings.supports, inserter: false },
			} ),
			...( hiddenVariations &&
				settings.variations && {
					variations: settings.variations.filter(
						( variation ) =>
							! hiddenVariations.includes( variation.name )
					),
				} ),
		};
	}
);
