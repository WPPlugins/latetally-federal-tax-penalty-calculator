/* Block editor UI: a tax-year picker in the sidebar and a server-rendered preview. No build step needed. */
( function ( wp ) {
	var el = wp.element.createElement;
	var __ = wp.i18n.__;
	var InspectorControls = wp.blockEditor.InspectorControls;
	var useBlockProps = wp.blockEditor.useBlockProps;
	var PanelBody = wp.components.PanelBody;
	var SelectControl = wp.components.SelectControl;
	var ServerSideRender = wp.serverSideRender;

	wp.blocks.registerBlockType( 'latetally-federal-tax-penalty-calculator/calculator', {
		edit: function ( props ) {
			var options = [ { label: __( 'Use the setting (Settings > LateTally)', 'latetally-federal-tax-penalty-calculator' ), value: '' } ];
			[ '2025', '2024', '2023', '2022', '2021' ].forEach( function ( y ) { options.push( { label: y, value: y } ); } );
			return el( 'div', useBlockProps(),
				el( InspectorControls, {},
					el( PanelBody, { title: __( 'Calculator', 'latetally-federal-tax-penalty-calculator' ) },
						el( SelectControl, {
							label: __( 'Tax year shown first', 'latetally-federal-tax-penalty-calculator' ),
							value: props.attributes.year,
							options: options,
							onChange: function ( v ) { props.setAttributes( { year: v } ); }
						} )
					)
				),
				el( ServerSideRender, { block: 'latetally-federal-tax-penalty-calculator/calculator', attributes: props.attributes } )
			);
		},
		save: function () { return null; }
	} );
} )( window.wp );
