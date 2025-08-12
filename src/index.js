/**
 * index.js
 *
 * Copyright (c) www.itthinx.com
 *
 * This code is released under the GNU General Public License.
 * See COPYRIGHT.txt and LICENSE.txt.
 *
 * This code is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU General Public License for more details.
 *
 * This header and all notices must be kept intact.
 *
 * @author George Tsiokos
 * @package dummy-comments
 * @since dummy-comments 1.0.0
 */

import { registerBlockType } from '@wordpress/blocks';
import { __ } from '@wordpress/i18n';
import { InspectorControls, InnerBlocks, useBlockProps } from '@wordpress/block-editor';
import { PanelBody, TextControl } from '@wordpress/components';
import './index.css';
import metadata from './block.json';

// Template with explicit placeholders for comment data
const TEMPLATE = [
	['core/heading', { level: 3, className: 'dummy-comments-heading', placeholder: __('Comments Title', 'dummy-comments') }],
	['core/list', { className: 'dummy-comments' }, [
		['core/list-item', { className: 'comment' }, [
			['core/columns', {}, [
				['core/column', { width: '48px' }, [
					['core/image', { className: 'comment-avatar', placeholder: __('Avatar', 'dummy-comments') }],
				]],
				['core/column', { className: 'comment-content' }, [
					['core/paragraph', { className: 'comment-meta', placeholder: __('Author and Date', 'dummy-comments') }],
					['core/paragraph', { className: 'comment-excerpt', placeholder: __('Comment Excerpt', 'dummy-comments') }],
				]],
			]],
		]],
	]],
];

registerBlockType(metadata.name, {
	apiVersion: 3,
	title: __('Dummy Comments', 'dummy-comments'),
	icon: 'admin-comments',
	category: 'widgets',
	attributes: {
		title: { type: 'string', default: '' }
	},
	edit: ({ attributes, setAttributes }) => {
		const blockProps = useBlockProps({ className: 'wp-block-itthinx-dummy-comments' });
		return (
			<>
				<InspectorControls>
					<PanelBody title={__('Comment Settings', 'dummy-comments')}>
						<TextControl
							label={__('Title', 'dummy-comments')}
							value={attributes.title}
							onChange={(value) => setAttributes({ title: value })}
						/>
					</PanelBody>
				</InspectorControls>
				<div {...blockProps}>
					<InnerBlocks template={TEMPLATE} templateLock="all" />
				</div>
			</>
		);
	},
	save: ({ attributes }) => {
		return (
			<div className="wp-block-itthinx-dummy-comments" data-attributes={JSON.stringify(attributes)}>
				<InnerBlocks.Content />
			</div>
		);
	},
});