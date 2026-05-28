/**
 * External dependencies
 */
import { registerCheckoutBlock } from '@woocommerce/blocks-checkout';
/**
 * Internal dependencies
 */
import WcapBlock from './block';
import metadata from './block.json';
registerCheckoutBlock({
	metadata,
	component: WcapBlock,
});
