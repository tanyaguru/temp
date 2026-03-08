<?php

namespace ALQURANPLUGIN\Element;

use Elementor\Controls_Manager;
use Elementor\Controls_Stack;
use Elementor\Group_Control_Typography;
use Elementor\Scheme_Typography;
use Elementor\Scheme_Color;
use Elementor\Group_Control_Border;
use Elementor\Repeater;
use Elementor\Widget_Base;
use Elementor\Utils;
use Elementor\Group_Control_Text_Shadow;
use \Elementor\Group_Control_Box_Shadow;
use \Elementor\Group_Control_Css_Filter;
use \Elementor\Group_Control_Background;
use \Elementor\Group_Control_Image_Size;
use Elementor\Plugin;

/**
 * Elementor button widget.
 * Elementor widget that displays a button with the ability to control every
 * aspect of the button design.
 *
 * @since 1.0.0
 */
class Course_Grid extends Widget_Base {

	/**
	 * Get widget name.
	 * Retrieve button widget name.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return string Widget name.
	 */
	public function get_name() {
		return 'alquran_course_grid';
	}

	/**
	 * Get widget title.
	 * Retrieve button widget title.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return string Widget title.
	 */
	public function get_title() {
		return esc_html__( 'Courses Grid', 'alquran' );
	}

	/**
	 * Get widget icon.
	 * Retrieve button widget icon.
	 *
	 * @since  1.0.0
	 * @access public
	 * @return string Widget icon.
	 */
	public function get_icon() {
		return 'eicon-post-list';
	}

	/**
	 * Get widget categories.
	 * Retrieve the list of categories the button widget belongs to.
	 * Used to determine where to display the widget in the editor.
	 *
	 * @since  2.0.0
	 * @access public
	 * @return array Widget categories.
	 */
	public function get_categories() {
		return [ 'alquran' ];
	}
	
	/**
	 * Register button widget controls.
	 * Adds different input fields to allow the user to change and customize the widget settings.
	 *
	 * @since  1.0.0
	 * @access protected
	 */
	protected function _register_controls() {
		$this->start_controls_section(
			'course_grid',
			[
				'label' => esc_html__( 'Courses Grid', 'alquran' ),
			]
		);
		$this->add_control(
			'style_two',
			[
				'label'   => esc_html__( 'Choose Different  Style', 'alquran' ),
				'label_block' => true,
				'type'    => Controls_Manager::SELECT,
				'default' => 'one',
				'options' => array(
					'one' => esc_html__( 'Choose Style V1', 'alquran' ),
					'two' => esc_html__( 'Choose Style V2', 'alquran' ),
					'three' => esc_html__( 'Choose Style V3', 'alquran' ),
					'four' => esc_html__( 'Choose Style V4', 'alquran' ),
				),
			]
		);
		$this->add_control(
			'col_grid',
			[
				'label'   => esc_html__( 'Choose Column', 'alquran' ),
				'label_block' => true,
				'type'    => Controls_Manager::SELECT,
				'default' => 'three',
				'options' => array(
					'default'  => esc_html__( 'Default', 'alquran' ),
					'one' => esc_html__( 'One Column Grid ', 'alquran'),
					'two'  => esc_html__( 'Two Column Grid', 'alquran' ),
					'three'  => esc_html__( 'Three Column Grid', 'alquran' ),
					'four'  => esc_html__( 'Four Column Grid', 'alquran' ),
					'five'  => esc_html__( 'Six Column Grid', 'alquran' ),
				),
			]
		);
		$this->add_control(
            'show_level',
            [
                'label'        => esc_html__( 'ON/OFF Level', 'alquran' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'On', 'alquran' ),
                'label_off'    => esc_html__( 'Off', 'alquran' ),
                'return_value' => 'yes',
                'default'      => 'no',
            ]
        );
		$this->add_control(
            'show_author',
            [
                'label'        => esc_html__( 'ON/OFF Author', 'alquran' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'On', 'alquran' ),
                'label_off'    => esc_html__( 'Off', 'alquran' ),
                'return_value' => 'yes',
                'default'      => 'no',
            ]
        );
		$this->add_control(
            'show_rating',
            [
                'label'        => esc_html__( 'ON/OFF Rating', 'alquran' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'On', 'alquran' ),
                'label_off'    => esc_html__( 'Off', 'alquran' ),
                'return_value' => 'yes',
                'default'      => 'no',
				'condition'    => [ 'style_two!' => 'three' ]
            ]
        );
		$this->add_control(
            'show_meta',
            [
                'label'        => esc_html__( 'ON/OFF Meta Info', 'alquran' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'On', 'alquran' ),
                'label_off'    => esc_html__( 'Off', 'alquran' ),
                'return_value' => 'yes',
                'default'      => 'no',
            ]
        );
		$this->add_control(
            'show_duration',
            [
                'label'        => esc_html__( 'ON/OFF Duration', 'alquran' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'On', 'alquran' ),
                'label_off'    => esc_html__( 'Off', 'alquran' ),
                'return_value' => 'yes',
                'default'      => 'no',
				'condition'   => [ 'show_meta' => 'yes' ],
            ]
        );
		$this->add_control(
            'show_cat',
            [
                'label'        => esc_html__( 'ON/OFF Category', 'alquran' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'On', 'alquran' ),
                'label_off'    => esc_html__( 'Off', 'alquran' ),
                'return_value' => 'yes',
                'default'      => 'no',
				'condition'   => [ 'show_meta' => 'yes' ],
            ]
        );
		$this->add_control(
            'show_student',
            [
                'label'        => esc_html__( 'ON/OFF Student', 'alquran' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'On', 'alquran' ),
                'label_off'    => esc_html__( 'Off', 'alquran' ),
                'return_value' => 'yes',
                'default'      => 'no',
				'condition'   => [ 'show_meta' => 'yes' ],
            ]
        );
		$this->add_control(
            'show_price',
            [
                'label'        => esc_html__( 'ON/OFF Price', 'alquran' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'On', 'alquran' ),
                'label_off'    => esc_html__( 'Off', 'alquran' ),
                'return_value' => 'yes',
                'default'      => 'no',
            ]
        );
		$this->add_control(
			'btn_title',
			[
				'label'       => __( 'Button Text', 'alquran' ),
				'type'        => Controls_Manager::TEXT,
				'label_block' => true,
				'dynamic'     => [
					'active' => true,
				],
				'placeholder' => __( 'Enter your Button Text', 'alquran' ),
				'default'     => __( 'Study Now', 'alquran' ),
			]
		);
		$this->add_control(
            'show_content',
            [
                'label'        => esc_html__( 'ON/OFF Content', 'alquran' ),
                'type'         => Controls_Manager::SWITCHER,
                'label_on'     => esc_html__( 'On', 'alquran' ),
                'label_off'    => esc_html__( 'Off', 'alquran' ),
                'return_value' => 'yes',
                'default'      => 'no',
				'condition'    => [ 'style_two!' => 'three' ]
            ]
        );
		$this->add_control(
			'text_limit',
			[
				'label'   => esc_html__( 'Text Limit', 'alquran' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 13,
				'min'     => 1,
				'max'     => 100,
				'step'    => 1,
				'condition'   => [ 'show_content' => 'yes', 'style_two!' => 'three' ],
			]
		);
		$this->add_control(
			'query_number',
			[
				'label'   => esc_html__( 'Number of post', 'alquran' ),
				'type'    => Controls_Manager::NUMBER,
				'default' => 4,
				'min'     => 1,
				'max'     => 100,
				'step'    => 1,
			]
		);
		$this->add_control(
			'query_orderby',
			[
				'label'   => esc_html__( 'Order By', 'alquran' ),
				'label_block' => true,
				'type'    => Controls_Manager::SELECT,
				'default' => 'date',
				'options' => array(
					'date'       => esc_html__( 'Date', 'alquran' ),
					'title'      => esc_html__( 'Title', 'alquran' ),
					'menu_order' => esc_html__( 'Menu Order', 'alquran' ),
					'rand'       => esc_html__( 'Random', 'alquran' ),
				),
			]
		);
		$this->add_control(
			'query_order',
			[
				'label'   => esc_html__( 'Order', 'alquran' ),
				'label_block' => true,
				'type'    => Controls_Manager::SELECT,
				'default' => 'DESC',
				'options' => array(
					'DESC' => esc_html__( 'DESC', 'alquran' ),
					'ASC'  => esc_html__( 'ASC', 'alquran' ),
				),
			]
		);
		$this->add_control(
            'query_category', 
			[
			  'type' => Controls_Manager::SELECT2,
			  'label' => esc_html__('Category', 'alquran'),
			  'label_block' => true,
              'multiple'    => true,
			  'options' => get_course_categories(),
			]
		);
		$this->end_controls_section();
		
		//General Style
		$this->start_controls_section(
			'general_style',
			[
				'label' => esc_html__( 'General Setting', 'alquran' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_responsive_control(
			'general_align',
			[
				'label' => esc_html__( 'Alignment', 'adova' ),
				'type' => Controls_Manager::CHOOSE,
				'options' => [
					'left' => [
						'title' => esc_html__( 'Left', 'adova' ),
						'icon' => 'eicon-text-align-left',
					],
					'center' => [
						'title' => esc_html__( 'Center', 'adova' ),
						'icon' => 'eicon-text-align-center',
					],
					'right' => [
						'title' => esc_html__( 'Right', 'adova' ),
						'icon' => 'eicon-text-align-right',
					],
				],
				'default' => '',
				'selectors' => [
					'{{WRAPPER}} .te-general' => 'text-align: {{VALUE}} !important;',
				],
			]
		);
		$this->add_responsive_control(
            'general_margin',
            [
                'label'      => esc_html__( 'Margin', 'alquran' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .te-general' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator'  => 'before',
            ]
        );
		
        $this->add_responsive_control(
            'general_padding',
            [
                'label'      => esc_html__( 'Padding', 'alquran' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .te-general' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator'  => 'before',
            ]
        );
		
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'general_bgtype',
				'label' => __( 'Background', 'alquran' ),
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .te-general',				
			]
		);	
		
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'general_border_type',
				'selector' => 
					'{{WRAPPER}} .te-general',
				'separator' => 'before',
			]
		);
		
		$this->add_control(
			'general_border_radius',
			[
				'label' => esc_html__('Border Radius', 'alquran'),
				'type' => Controls_Manager::DIMENSIONS,
				'separator' => 'before',
				'size_units' => ['px', '%', 'em', 'rem'],
				'selectors' => [
					'{{WRAPPER}} .te-general' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();
		
		//Image Setting
		$this->start_controls_section(
			'section_style_image',
			[
				'label' => esc_html__( 'Image Setting', 'alquran' ),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		
		$this->add_responsive_control(
			'width',
			[
				'label' => esc_html__( 'Width', 'alquran' ),
				'type' => Controls_Manager::SLIDER,
				'default' => [
					'unit' => '%',
				],
				'tablet_default' => [
					'unit' => '%',
				],
				'mobile_default' => [
					'unit' => '%',
				],
				'size_units' => [ '%', 'px', 'vw' ],
				'range' => [
					'%' => [
						'min' => 1,
						'max' => 100,
					],
					'px' => [
						'min' => 1,
						'max' => 1000,
					],
					'vw' => [
						'min' => 1,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .te-img' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'space',
			[
				'label' => esc_html__( 'Max Width', 'alquran' ),
				'type' => Controls_Manager::SLIDER,
				'default' => [
					'unit' => '%',
				],
				'tablet_default' => [
					'unit' => '%',
				],
				'mobile_default' => [
					'unit' => '%',
				],
				'size_units' => [ '%', 'px', 'vw' ],
				'range' => [
					'%' => [
						'min' => 1,
						'max' => 100,
					],
					'px' => [
						'min' => 1,
						'max' => 1000,
					],
					'vw' => [
						'min' => 1,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .te-img' => 'max-width: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'height',
			[
				'label' => esc_html__( 'Height', 'alquran' ),
				'type' => Controls_Manager::SLIDER,
				'default' => [
					'unit' => 'px',
				],
				'tablet_default' => [
					'unit' => 'px',
				],
				'mobile_default' => [
					'unit' => 'px',
				],
				'size_units' => [ 'px', 'vh' ],
				'range' => [
					'px' => [
						'min' => 1,
						'max' => 500,
					],
					'vh' => [
						'min' => 1,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .te-img' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);

		$this->add_responsive_control(
			'object-fit',
			[
				'label' => esc_html__( 'Object Fit', 'alquran' ),
				'type' => Controls_Manager::SELECT,
				'condition' => [
					'height[size]!' => '',
				],
				'options' => [
					'' => esc_html__( 'Default', 'alquran' ),
					'fill' => esc_html__( 'Fill', 'alquran' ),
					'cover' => esc_html__( 'Cover', 'alquran' ),
					'contain' => esc_html__( 'Contain', 'alquran' ),
				],
				'default' => '',
				'selectors' => [
					'{{WRAPPER}} .te-img' => 'object-fit: {{VALUE}};',
				],
			]
		);

		$this->add_control(
			'separator_panel_style',
			[
				'type' => Controls_Manager::DIVIDER,
				'style' => 'thick',
			]
		);

		$this->start_controls_tabs( 'image_effects' );

		$this->start_controls_tab( 'normal',
			[
				'label' => esc_html__( 'Normal', 'alquran' ),
			]
		);

		$this->add_control(
			'opacity',
			[
				'label' => esc_html__( 'Opacity', 'alquran' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'max' => 1,
						'min' => 0.10,
						'step' => 0.01,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .te-img' => 'opacity: {{SIZE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name' => 'css_filters',
				'selector' => '{{WRAPPER}} .te-img',
			]
		);

		$this->end_controls_tab();

		$this->start_controls_tab( 'hover',
			[
				'label' => esc_html__( 'Hover', 'alquran' ),
			]
		);

		$this->add_control(
			'opacity_hover',
			[
				'label' => esc_html__( 'Opacity', 'alquran' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'max' => 1,
						'min' => 0.10,
						'step' => 0.01,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .course-block_one-inner:hover .course-block_one-image .te-img' => 'opacity: {{SIZE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Css_Filter::get_type(),
			[
				'name' => 'css_filters_hover',
				'selector' => '{{WRAPPER}} .course-block_one-inner:hover .course-block_one-image .te-img',
			]
		);

		$this->add_control(
			'background_hover_transition',
			[
				'label' => esc_html__( 'Transition Duration', 'alquran' ),
				'type' => Controls_Manager::SLIDER,
				'range' => [
					'px' => [
						'max' => 3,
						'step' => 0.1,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .te-img' => 'transition-duration: {{SIZE}}s',
				],
			]
		);

		$this->end_controls_tab();

		$this->end_controls_tabs();

		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'image_border',
				'selector' => '{{WRAPPER}} img',
				'separator' => 'before',
			]
		);

		$this->add_responsive_control(
			'image_border_radius',
			[
				'label' => esc_html__( 'Border Radius', 'alquran' ),
				'type' => Controls_Manager::DIMENSIONS,
				'size_units' => [ 'px', '%', 'em' ],
				'selectors' => [
					'{{WRAPPER}} img' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Box_Shadow::get_type(),
			[
				'name' => 'image_box_shadow',
				'exclude' => [
					'box_shadow_position',
				],
				'selector' => '{{WRAPPER}} img',
			]
		);

		$this->end_controls_section();
		
		/**Button Style**/
		$this->start_controls_section(
			'level_style',
			[
				'label' => esc_html__('Course Level Setting', 'alquran'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->start_controls_tabs( 'alquran_tabs_course_level' );
		
			$this->start_controls_tab(
				'alquran_tab_level_normal',
				[
					'label' => __( 'Normal', 'alquran' ),
				]
			);
				$this->add_group_control(
					Group_Control_Background::get_type(),
					[
						'name' => 'level_bgtype',
						'label' => __( 'Background', 'alquran' ),
						'types' => [ 'classic', 'gradient' ],
						'selector' => 
							'{{WRAPPER}} .te-level',
					]
				);
				$this->add_responsive_control(
					'level_padding',
					[
						'label'              => __( 'Padding', 'alquran' ),
						'type'               => Controls_Manager::DIMENSIONS,
						'size_units'         => [ 'px', 'em', '%' ],
						'selectors'          => [
							'{{WRAPPER}} .te-level' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						],
						
						'frontend_available' => true,
					]
				);
				$this->add_group_control(
					Group_Control_Border::get_type(),
					[
						'name' => 'level_border_type',
						'selector' => 
							'{{WRAPPER}} .te-level',
						'separator' => 'before',
					]
				);
				$this->add_control(
					'level_border_radius',
					[
						'label' => esc_html__('Border Radius', 'alquran'),
						'type' => Controls_Manager::DIMENSIONS,
						'separator' => 'before',
						'size_units' => ['px'],
						'selectors' => [
							'{{WRAPPER}} .te-level' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						],
					]
				);
				$this->add_group_control(
					Group_Control_Typography::get_type(),
					[
						'name' => 'level_title_typography',
						'label' => __('Typography', 'alquran'),
						'selector' => 
							'{{WRAPPER}} .te-level',				
						'separator' => 'before',
					]
				);
				$this->add_control(
					'level_title_color',
					[
						'label' => __('Text Color', 'alquran'),
						'type' => Controls_Manager::COLOR,
						'default' => '',
						'selectors' => [
							'{{WRAPPER}} .te-level' => 'color: {{VALUE}}',
						],
						'separator' => 'before',
					]
				);
			$this->end_controls_tab();
			
			$this->start_controls_tab(
				'alquran_tab_level_hover',
				[
					'label' => __( 'Hover', 'alquran' ),
				]
			);
			
				$this->add_group_control(
					Group_Control_Background::get_type(),
					[
						'name' => 'level_hover_bg_bgtype',
						'label' => __( 'Background', 'alquran' ),
						'types' => [ 'classic', 'gradient' ],
						'selector' => 
							 '{{WRAPPER}} .te-level:hover',				
					]
				);
				
				$this->add_control(
					'level_border_hover_color',
					[
						'label' => __('Border Hover Color', 'alquran'),
						'type' => Controls_Manager::COLOR,
						'default' => '',
						'selectors' => [
							'{{WRAPPER}} .te-level:hover' => 'border-color: {{VALUE}}',
						],
						'separator' => 'before',
					]
				);
				$this->add_control(
					'level_title_hover_color',
					[
						'label' => __(' Hover Color', 'alquran'),
						'type' => Controls_Manager::COLOR,
						'default' => '',
						'selectors' => [
							'{{WRAPPER}} .te-level:hover' => 'color: {{VALUE}}',
						],
						'separator' => 'before',
					]
				);
			
			$this->end_controls_tab();			
		$this->end_controls_tabs();   
		$this->end_controls_section();	
		
		/**Avatar Style**/
		$this->start_controls_section(
			'avatar_style',
			[
				'label' => esc_html__('Avatar Setting', 'alquran'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'avatar_bgtype',
				'label' => __( 'Background', 'alquran' ),
				'types' => [ 'classic', 'gradient' ],
				'selector' => 
					'{{WRAPPER}} .te-icon',
			]
		);
		$this->add_responsive_control(
			'avatar_width_size',
			[
				'label' => __( 'Width', 'alquran' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', '%', 'custom' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 500,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .te-icon' => 'width: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_responsive_control(
			'avatar_height_size',
			[
				'label' => __( 'Height', 'alquran' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px', 'em', '%', 'custom' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 500,
					],
					'%' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .te-icon' => 'height: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'avatar_border_type',
				'selector' => 
					'{{WRAPPER}} .te-icon',
				'separator' => 'before',
			]
		);
		$this->add_control(
			'avatar_border_radius',
			[
				'label' => esc_html__('Border Radius', 'alquran'),
				'type' => Controls_Manager::DIMENSIONS,
				'separator' => 'before',
				'size_units' => ['px'],
				'selectors' => [
					'{{WRAPPER}} .te-icon' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
				],
			]
		);   
		$this->end_controls_section();
		
		$this->start_controls_section(
			'rating_style',
			[
				'label' => esc_html__( 'Rating Setting', 'alquran' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		
		$this->add_responsive_control(
            'rating_space',
            [
                'label'      => esc_html__( 'Margin', 'alquran' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .te-rating' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator'  => 'before',
            ]
        );
		
		$this->add_control(
			'rating_color',
			[
				'label' => esc_html__( 'Color', 'alquran' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .te-rating .tutor-ratings-stars' => 'color: {{VALUE}};',
				],
			]
		);
		
		$this->add_responsive_control(
			'rating_size',
			[
				'label' => __( 'Star Size', 'alquran' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .te-rating .tutor-ratings-stars' => 'font-size: {{SIZE}}{{UNIT}};',
				],
			]
		);
		$this->end_controls_section();
		
		//Title Style
		$this->start_controls_section(
			'title_style',
			[
				'label' => esc_html__( 'Title Setting', 'alquran' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		
		$this->add_responsive_control(
            'title__margin',
            [
                'label'      => esc_html__( 'Margin', 'alquran' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .te-title' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator'  => 'before',
            ]
        );
		
        $this->add_responsive_control(
            'title_padding',
            [
                'label'      => esc_html__( 'Padding', 'alquran' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .te-title' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator'  => 'before',
            ]
        );
		
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'title_bgtype',
				'label' => __( 'Background', 'alquran' ),
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .te-title',				
			]
		);
		
		$this->add_control(
			'title_color',
			[
				'label' => esc_html__( 'Title Color', 'alquran' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .te-title, {{WRAPPER}} .te-title a' => 'color: {{VALUE}}',
				],
			]
		);
		
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'title_typography',
				'label' => __('Typography', 'alquran'),
				'selector' => '{{WRAPPER}} .te-title',
			]
		);
		$this->end_controls_section();
		
		//Meta Style
		$this->start_controls_section(
			'meta_style',
			[
				'label' => esc_html__( 'Meta Setting', 'alquran' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		
		$this->add_responsive_control(
			'meta_gapping',
			[
				'label' => __( 'Space', 'alquran' ),
				'type' => Controls_Manager::SLIDER,
				'size_units' => [ 'px' ],
				'range' => [
					'px' => [
						'min' => 0,
						'max' => 100,
					],
				],
				'selectors' => [
					'{{WRAPPER}} .te-list__custom' => 'gap: {{SIZE}}{{UNIT}};',
				],
			]
		);
		
		$this->add_responsive_control(
            'meta__margin',
            [
                'label'      => esc_html__( 'Margin', 'alquran' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .te-list__custom' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator'  => 'before',
            ]
        );
		
        $this->add_responsive_control(
            'meta_padding',
            [
                'label'      => esc_html__( 'Padding', 'alquran' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .te-list__custom' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator'  => 'before',
            ]
        );
		
		
		$this->add_group_control(
			Group_Control_Border::get_type(),
			[
				'name' => 'meta_border_type',
				'selector' => 
					'{{WRAPPER}} .te-list__custom',
				'separator' => 'before',
			]
		);
		
		$this->add_control(
			'meta_color',
			[
				'label' => esc_html__( 'Color', 'alquran' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .te-list__custom li' => 'color: {{VALUE}}',
				],
			]
		);
		
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'meta_typography',
				'label' => __('Typography', 'alquran'),
				'selector' => '{{WRAPPER}} .te-list__custom li',
			]
		);
		$this->end_controls_section();
		
		//Text Style
		
		$this->start_controls_section(
			'text_style',
			[
				'label' => esc_html__( 'Text Setting', 'alquran' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		
		$this->add_responsive_control(
            'text__margin',
            [
                'label'      => esc_html__( 'Margin', 'alquran' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .te-text' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator'  => 'before',
            ]
        );
		
        $this->add_responsive_control(
            'text_padding',
            [
                'label'      => esc_html__( 'Padding', 'alquran' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .te-text' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator'  => 'before',
            ]
        );
		
		$this->add_control(
			'text_color',
			[
				'label' => esc_html__( 'Text Color', 'alquran' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .te-text' => 'color: {{VALUE}};',
				],
			]
		);

		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'text_typography',
				'label' => __('Typography', 'alquran'),
				'selector' => '{{WRAPPER}} .te-text',
			]
		);
		$this->end_controls_section();
		
		/**Button Style**/
		$this->start_controls_section(
			'button_style',
			[
				'label' => esc_html__('Button Setting', 'alquran'),
				'tab'   => Controls_Manager::TAB_STYLE,
			]
		);
		$this->start_controls_tabs( 'alquran_tabs_btn' );
		
			$this->start_controls_tab(
				'alquran_tab_btn_normal',
				[
					'label' => __( 'Normal', 'alquran' ),
				]
			);
				$this->add_group_control(
					Group_Control_Background::get_type(),
					[
						'name' => 'btn_bgtype',
						'label' => __( 'Button Background', 'alquran' ),
						'types' => [ 'classic', 'gradient' ],
						'selector' => 
							'{{WRAPPER}} .alquran-btn',
					]
				);
				$this->add_responsive_control(
					'btn_width_size',
					[
						'label' => __( 'Width', 'alquran' ),
						'type' => Controls_Manager::SLIDER,
						'size_units' => [ 'px', 'em', '%', 'custom' ],
						'range' => [
							'px' => [
								'min' => 0,
								'max' => 500,
							],
							'%' => [
								'min' => 0,
								'max' => 100,
							],
						],
						'selectors' => [
							'{{WRAPPER}} .alquran-btn' => 'width: {{SIZE}}{{UNIT}};',
						],
					]
				);
				$this->add_responsive_control(
					'btn_height_size',
					[
						'label' => __( 'Height', 'alquran' ),
						'type' => Controls_Manager::SLIDER,
						'size_units' => [ 'px', 'em', '%', 'custom' ],
						'range' => [
							'px' => [
								'min' => 0,
								'max' => 500,
							],
							'%' => [
								'min' => 0,
								'max' => 100,
							],
						],
						'selectors' => [
							'{{WRAPPER}} .alquran-btn' => 'height: {{SIZE}}{{UNIT}};',
						],
					]
				);
				$this->add_responsive_control(
					'btn_margin',
					[
						'label'              => __( 'Margin', 'alquran' ),
						'type'               => Controls_Manager::DIMENSIONS,
						'size_units'         => [ 'px', 'em', '%' ],
						'selectors'          => [
							'{{WRAPPER}} .alquran-btn' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						],
						
						'frontend_available' => true,
					]
				);
				$this->add_responsive_control(
					'btn_padding',
					[
						'label'              => __( 'Padding', 'alquran' ),
						'type'               => Controls_Manager::DIMENSIONS,
						'size_units'         => [ 'px', 'em', '%' ],
						'selectors'          => [
							'{{WRAPPER}} .alquran-btn' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						],
						
						'frontend_available' => true,
					]
				);
				$this->add_group_control(
					Group_Control_Border::get_type(),
					[
						'name' => 'btn_border_type',
						'selector' => 
							'{{WRAPPER}} .alquran-btn',
						'separator' => 'before',
					]
				);
				$this->add_group_control(
					Group_Control_Box_Shadow::get_type(),
					[
						'name' => 'border_box_shadow',
						'selector' => 
							'{{WRAPPER}} .alquran-btn',
						'separator' => 'before',
					]
				);
				$this->add_control(
					'btn_border_radius',
					[
						'label' => esc_html__('Border Radius', 'alquran'),
						'type' => Controls_Manager::DIMENSIONS,
						'separator' => 'before',
						'size_units' => ['px'],
						'selectors' => [
							'{{WRAPPER}} .alquran-btn' => 'border-radius: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
						],
					]
				);
				$this->add_group_control(
					Group_Control_Typography::get_type(),
					[
						'name' => 'btn_title_typography',
						'label' => __('Button Text Typography', 'alquran'),
						'selector' => 
							'{{WRAPPER}} .alquran-btn',				
						'separator' => 'before',
					]
				);
				$this->add_control(
					'btn_title_color',
					[
						'label' => __('Button Text Color', 'alquran'),
						'type' => Controls_Manager::COLOR,
						'default' => '',
						'selectors' => [
							'{{WRAPPER}} .alquran-btn' => 'color: {{VALUE}}',
						],
						'separator' => 'before',
					]
				);
			$this->end_controls_tab();
			
			$this->start_controls_tab(
				'alquran_tab_btn_hover',
				[
					'label' => __( 'Hover', 'alquran' ),
				]
			);
			
				$this->add_group_control(
					Group_Control_Background::get_type(),
					[
						'name' => 'btn_hover_bg_bgtype',
						'label' => __( 'Button Hover Background', 'alquran' ),
						'types' => [ 'classic', 'gradient' ],
						'selector' => 
							 '{{WRAPPER}} .alquran-btn:hover',				
					]
				);
				
				$this->add_control(
					'btn_border_hover_color',
					[
						'label' => __('Button Border Hover Color', 'alquran'),
						'type' => Controls_Manager::COLOR,
						'default' => '',
						'selectors' => [
							'{{WRAPPER}} .alquran-btn:hover' => 'border-color: {{VALUE}}',
						],
						'separator' => 'before',
					]
				);
				$this->add_control(
					'btn_title_hover_color',
					[
						'label' => __('Button Text Hover Color', 'alquran'),
						'type' => Controls_Manager::COLOR,
						'default' => '',
						'selectors' => [
							'{{WRAPPER}} .alquran-btn:hover' => 'color: {{VALUE}}',
						],
						'separator' => 'before',
					]
				);
			
			$this->end_controls_tab();			
		$this->end_controls_tabs();   
		$this->end_controls_section();	
		
		//Price Style
		$this->start_controls_section(
			'price_style',
			[
				'label' => esc_html__( 'Price Setting', 'alquran' ),
				'tab' => Controls_Manager::TAB_STYLE,
			]
		);
		
		$this->add_responsive_control(
            'price_margin',
            [
                'label'      => esc_html__( 'Margin', 'alquran' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .te-price' => 'margin: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator'  => 'before',
            ]
        );
		
        $this->add_responsive_control(
            'price_padding',
            [
                'label'      => esc_html__( 'Padding', 'alquran' ),
                'type'       => Controls_Manager::DIMENSIONS,
                'size_units' => ['px', '%', 'em'],
                'selectors'  => [
                    '{{WRAPPER}} .te-price' => 'padding: {{TOP}}{{UNIT}} {{RIGHT}}{{UNIT}} {{BOTTOM}}{{UNIT}} {{LEFT}}{{UNIT}};',
                ],
                'separator'  => 'before',
            ]
        );
		
		$this->add_group_control(
			Group_Control_Background::get_type(),
			[
				'name' => 'price_bgtype',
				'label' => __( 'Background', 'alquran' ),
				'types' => [ 'classic', 'gradient' ],
				'selector' => '{{WRAPPER}} .te-price',				
			]
		);
		
		$this->add_control(
			'price_color',
			[
				'label' => esc_html__( 'Color', 'alquran' ),
				'type' => Controls_Manager::COLOR,
				'selectors' => [
					'{{WRAPPER}} .te-price' => 'color: {{VALUE}}',
				],
			]
		);
		
		$this->add_group_control(
			Group_Control_Typography::get_type(),
			[
				'name' => 'price_typography',
				'label' => __('Typography', 'alquran'),
				'selector' => '{{WRAPPER}} .te-price',
			]
		);
		$this->end_controls_section();
		
	}

	/**
	 * Render button widget output on the frontend.
	 * Written in PHP and used to generate the final HTML.
	 *
	 * @since  1.0.0
	 * @access protected
	 */
	protected function render() {
		$settings = $this->get_settings_for_display();
        $allowed_tags  = wp_kses_allowed_html('post');
		$grid_col      = $settings['col_grid'];
		$show_level   = $settings['show_level'];
		$show_author   = $settings['show_author'];
		$show_meta     = $settings['show_meta'];
		$show_rating   = $settings['show_rating'];
		$show_duration = $settings['show_duration'];
		$show_cat = $settings['show_cat'];
		$show_student = $settings['show_student'];
		$show_content = $settings['show_content'];
		$show_price = $settings['show_price'];
		$btn_title  = $settings[ 'btn_title' ];
		$layout = $settings[ 'style_two' ];
		
		if( $grid_col == 'one' ){
			$classes = 'col-xl-12 col-lg-12 col-md-12 col-sm-12';
		}elseif( $grid_col == 'two' ){
			$classes = 'col-xl-6 col-lg-6 col-md-6 col-sm-12';
		}elseif( $grid_col == 'three' ){
			$classes = 'col-xl-4 col-lg-4 col-md-6 col-sm-12';
		}elseif( $grid_col == 'four' ){
			$classes = 'col-xl-3 col-lg-4 col-md-6 col-sm-12';
		}elseif( $grid_col == 'five' ){
			$classes = 'col-xl-2 col-lg-6 col-md-6 col-sm-12';
		}else{
			$classes = 'col-xl-3 col-lg-4 col-md-6 col-sm-12';
		}
		
        $paged = alquran_set($_POST, 'paged') ? esc_attr($_POST['paged']) : 1;

		$this->add_render_attribute( 'wrapper', 'class', 'templatepath-alquran' );
		$args = array(
			'post_type'      => 'courses',
			'posts_per_page' => alquran_set( $settings, 'query_number' ),
			'orderby'        => alquran_set( $settings, 'query_orderby' ),
			'order'          => alquran_set( $settings, 'query_order' ),
			'paged'         => $paged
		);
		if( alquran_set( $settings, 'query_category' ) ) $args['course-category'] = alquran_set( $settings, 'query_category' );
		$query = new \WP_Query( $args );

		if ( $query->have_posts() ) 
		{ ?>
		
        <div class="row">
			<?php 
                $i = 0;
				global $post, $authordata;
                $course_id         = get_the_ID();
                while ( $query->have_posts() ) : $query->the_post(); 
                $profile_url       = tutor_utils()->profile_url( $authordata->ID, true );
                $course_categories = get_tutor_course_categories();
				$course_duration   = get_tutor_course_duration_context();
				$course_students   = tutor_utils()->count_enrolled_users_by_course( $course_id );
				
				$show_course_ratings = apply_filters( 'tutor_show_course_ratings', true, get_the_ID() );
				if( $i == 1 ){
					$animation = 'fadeInTop';
				} elseif( $i == 2 ){
					$animation = 'fadeInRight';
				} elseif( $i == 3 ){
					$animation = 'fadeInDown';
				} else {
					$animation = 'fadeInLeft';
				}
	 			$delay = $i * 200;
            ?>
			
			<?php if( $layout == 'four' ):?>
			
			<!-- Service Block Three -->
			<div class="offer-block_two <?php echo esc_attr( $classes );?>">
				<div class="offer-block_two-inner wow <?php echo esc_attr( $animation );?>"  data-wow-delay="<?php echo esc_attr( $delay );?>ms" data-wow-duration="1000ms">
					<?php if( has_post_thumbnail() ){?>
					
						<div class="offer-block_two-image">
							<?php the_post_thumbnail( 'full' );?>
							<div class="content">
								<?php if( $show_price == 'yes' ){?>
								<div class="offer-block_two-fee">
									<div>
										<span class="te-price">
										    <?php
                                                $course_id = get_the_ID();
                                                
                                                if ( tutor_utils()->is_course_free( $course_id ) ) {
                                                    echo '<span class="course-price free">Free</span>';
                                                } else {
                                                    echo '<span class="course-price paid">';
                                                    echo tutor_utils()->get_course_price( $course_id );
                                                    echo '</span>';
                                                }
                                            ?>
										</span>
									</div>
								</div>
								<?php };?>
								
								<?php if( $show_author == 'yes' ){?>
								<div class="offer-block_two-author">
									<div class="offer-block_two-author_inner te-icon">
										<div class="offer-block_two-author_image">
											<a href="<?php echo esc_url( $profile_url ); ?>">
												<?php echo wp_kses( tutor_utils()->get_tutor_avatar( $post->post_author ), tutor_utils()->allowed_avatar_tags() ); ?>
											</a>
										</div>
										<a class="te-author__name" href="<?php echo esc_url( $profile_url ); ?>"><strong><?php echo esc_html( get_the_author() ); ?></strong></a>
										<?php if($show_level == 'yes'){?><div class="feature_level te-level"><?php echo get_tutor_course_level();?></div><?php };?>
									</div>
								</div>
								<?php };?>
							</div>
						</div>
					
					<?php };?>
					
					<div class="offer-block_two-content te-general">
						<?php if( $show_meta == 'yes' ){?>
						<ul class="offer-block_two-list d-flex justify-content-between flex-wrap align-items-center">
							
							<?php if ( $show_duration == 'yes' && ! empty( $course_duration ) ) { ?>
							<li class="te_duration">
								<span>
								<?php
									//phpcs:ignore --data sanitize through helper method
									echo tutor_utils()->clean_html_content( $course_duration );
								?>
								</span>
								<?php esc_html_e( 'Duration', 'alquran' );?>
							</li>
							<?php }?>

							<?php if ( tutor_utils()->get_option( 'enable_course_total_enrolled' ) and $show_student == 'yes' ) { ?>
							<li class="te-enroll">
								<span><?php echo esc_html( $course_students ); ?></span>
								<?php esc_html_e( 'Enroll', 'alquran' );?>
							</li>
							<?php }?>
							
							<?php if ( ! empty( $course_categories ) && is_array( $course_categories ) && count( $course_categories ) && $show_cat == 'yes' ) : ?>
							<li class="te_cat">
								<span>
									<?php
										$category_links = array();
										foreach ( $course_categories as $course_category ) :
										$category_name    = $course_category->name;
										$category_link    = get_term_link( $course_category->term_id );
										$category_links[] = wp_sprintf( '<a href="%1$s">%2$s</a>', esc_url( $category_link ), esc_html( $category_name ) );
										endforeach;
										echo implode( ', ', $category_links ); //phpcs:ignore --contain safe data
									?>

								</span>
								<?php esc_html_e( 'Category', 'alquran' );?>
							</li>
							<?php endif; ?>
							
						</ul>
						<?php };?>
						<h5 class="offer-block_two-title te-title"><a href="<?php echo esc_url( get_the_permalink( get_the_id() ) );?>"><?php the_title();?></a></h5>
						
						<?php if( !empty( $btn_title ) ){?>
						<div class="offer-block_two-btn">
							<a class="offer-block_two-more alquran-btn" href="<?php echo esc_url( get_the_permalink( get_the_id() ) );?>"><?php echo $btn_title ? $btn_title : 'study now'?></a>
						</div>
						<?php };?>
						
					</div>
					
				</div>
			</div>
			
			<?php elseif( $layout == 'three' ):?>
			
			<!-- Service Block Three -->
			<div class="course-block_three <?php echo esc_attr( $classes );?>">
				<div class="course-block_three-inner wow <?php echo esc_attr( $animation );?>"  data-wow-delay="<?php echo esc_attr( $delay );?>ms" data-wow-duration="1000ms">
					<?php if( has_post_thumbnail() ){?>
					<div class="course-block_three-image">
						<a href="<?php echo esc_url( get_the_permalink( get_the_id() ) );?>"><?php the_post_thumbnail();?></a>
					</div>
					<?php };?>
					<div class="course-block_three-content te-general">
						<div class="course-block_three-lower d-flex justify-content-between flex-wrap">

							<?php if( $show_author == 'yes' ){?>
							<div class="course-block_three-author te-icon">
								<div class="course-block_three-author_image">
								<a href="<?php echo esc_url( $profile_url ); ?>">
									<?php echo wp_kses( tutor_utils()->get_tutor_avatar( $post->post_author ), tutor_utils()->allowed_avatar_tags() ); ?>
								</a>
								</div>
								<a class="te-author__name" href="<?php echo esc_url( $profile_url ); ?>"><strong><?php echo esc_html( get_the_author() ); ?></strong></a>
								<?php if($show_level == 'yes'){?><div class="feature_level te-level"><?php echo get_tutor_course_level();?></div><?php };?>
							</div>
							<?php };?>

							<?php if( $show_price == 'yes' ){?>
							<div class="course-block_three-price te-price">
							    <?php
                                    $course_id = get_the_ID();
                                    
                                    if ( tutor_utils()->is_course_free( $course_id ) ) {
                                        echo '<span class="course-price free">Free</span>';
                                    } else {
                                        echo '<span class="course-price paid">';
                                        echo tutor_utils()->get_course_price( $course_id );
                                        echo '</span>';
                                    }
                                ?>
							</div>
							<?php };?>

						</div>
						<h4 class="course-block_three-heading te-title"><a href="<?php echo esc_url( get_the_permalink( get_the_id() ) );?>"><?php the_title();?></a></h4>

						<?php if( $show_meta == 'yes' ){?>
						<ul class="course-block_three-list te-list__custom d-flex justify-content-between flex-wrap align-items-center">
							<?php if ( $show_duration == 'yes' && ! empty( $course_duration ) ) { ?>
							<li class="te_duration">
								<span>
								<?php
									//phpcs:ignore --data sanitize through helper method
									echo tutor_utils()->clean_html_content( $course_duration );
								?>
								</span>
								<?php esc_html_e( 'Duration', 'alquran' );?>
							</li>
							<?php }?>

							<?php if ( ! empty( $course_categories ) && is_array( $course_categories ) && count( $course_categories ) && $show_cat == 'yes' ) : ?>
							<li class="te_cat">
								<span>
									<?php
										$category_links = array();
										foreach ( $course_categories as $course_category ) :
										$category_name    = $course_category->name;
										$category_link    = get_term_link( $course_category->term_id );
										$category_links[] = wp_sprintf( '<a href="%1$s">%2$s</a>', esc_url( $category_link ), esc_html( $category_name ) );
										endforeach;
										echo implode( ', ', $category_links ); //phpcs:ignore --contain safe data
									?>

								</span>
								<?php esc_html_e( 'Category', 'alquran' );?>
							</li>
							<?php endif; ?>

							<?php if ( tutor_utils()->get_option( 'enable_course_total_enrolled' ) and $show_student == 'yes' ) { ?>
							<li class="te-enroll">
								<span><?php echo esc_html( $course_students ); ?></span>
								<?php esc_html_e( 'Enroll', 'alquran' );?>
							</li>
							<?php }?>
						</ul>
						<?php };?>
						
						<?php if( !empty( $btn_title ) ){?>
						<div class="button-box">
							<a class="theme-btn alquran-btn" href="<?php echo esc_url( get_permalink( get_the_id() ) );?>"><?php echo $btn_title ? $btn_title : 'study now'?></a>
						</div>
						<?php };?>
					</div>
				</div>
			</div>
            
            <?php elseif( $layout == 'two' ):?>
            
            <div class="course-block_two <?php echo esc_attr( $classes );?>">
                <div class="course-block_two-inner te-general wow <?php echo esc_attr( $animation );?>"  data-wow-delay="<?php echo esc_attr( $delay );?>ms" data-wow-duration="1000ms">
                    
                    <?php if( has_post_thumbnail() ){?>
                    <div class="course-block_two-image">
                        <a href="<?php echo esc_url( get_the_permalink( get_the_id() ) );?>"><?php the_post_thumbnail( 'alquran_370x205', array( 'class' => 'te-img' ) );?></a>
                        <?php if($show_level == 'yes'){?><div class="feature_level te-level"><?php echo get_tutor_course_level();?></div><?php };?>
                    </div>
                    <?php };?>
                    
                    <div class="course-block_two-content">
                        <?php if( !empty( $btn_title ) ){?>
						<a class="course-block_two-study alquran-btn" href="<?php echo esc_url( get_permalink( get_the_id() ) );?>"><?php echo $btn_title ? $btn_title : 'study now'?></a>
                        <?php };?>
                        
                        <?php if( $show_rating == 'yes' ){?>
                        <div class="rating te-rating">
                            <?php if ( $show_course_ratings ) : ?>
                            <div class="tutor-ratings">
                                <div class="tutor-ratings-stars">
                                    <?php
                                        $course_rating = tutor_utils()->get_course_rating();
                                        tutor_utils()->star_rating_generator_course( $course_rating->rating_avg );
                                    ?>
                                </div>
                        
                                <?php if ( $course_rating->rating_avg > 0 ) : ?>
                                    <div class="tutor-ratings-average">
                                        <?php echo esc_html( apply_filters( 'tutor_course_rating_average', $course_rating->rating_avg ) ); ?>
                                    </div>
                                    <div class="tutor-ratings-count">
                                        (<?php echo esc_html( $course_rating->rating_count > 0 ? $course_rating->rating_count : 0 ); ?>)
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php };?>
                        
                        <h4 class="course-block_two-heading te-title"><a href="<?php echo esc_url( get_permalink( get_the_id() ) );?>"><?php the_title();?></a></h4>
                        
						<?php if( $show_meta == 'yes' ){?>
                        <ul class="course-block_two-list te-list__custom d-flex justify-content-between flex-wrap align-items-center">
                            <?php if ( $show_duration == 'yes' && ! empty( $course_duration ) ) { ?>
                            <li class="te_duration">
                                <span>
                                <?php
									//phpcs:ignore --data sanitize through helper method
									echo tutor_utils()->clean_html_content( $course_duration );
								?>
                                </span>
                                <?php esc_html_e( 'Duration', 'alquran' );?>
                            </li>
                            <?php }?>
                            
                            <?php if ( ! empty( $course_categories ) && is_array( $course_categories ) && count( $course_categories ) && $show_cat == 'yes' ) : ?>
                            <li class="te_cat">
                                <span>
                                	<?php
                                        $category_links = array();
                                        foreach ( $course_categories as $course_category ) :
                                        $category_name    = $course_category->name;
                                        $category_link    = get_term_link( $course_category->term_id );
                                        $category_links[] = wp_sprintf( '<a href="%1$s">%2$s</a>', esc_url( $category_link ), esc_html( $category_name ) );
                                        endforeach;
                                        echo implode( ', ', $category_links ); //phpcs:ignore --contain safe data
                                    ?>
                                
                                </span>
                                <?php esc_html_e( 'Category', 'alquran' );?>
                            </li>
                            <?php endif; ?>
                            
                            <?php if ( tutor_utils()->get_option( 'enable_course_total_enrolled' ) and $show_student == 'yes' ) { ?>
                            <li class="te-enroll">
                            	<span><?php echo esc_html( $course_students ); ?></span>
                                <?php esc_html_e( 'Enroll', 'alquran' );?>
                            </li>
                            <?php }?>
                        </ul>
                        <?php };?>
                        
                        <?php if( $show_content == 'yes' ){?>
                        <div class="course-block_one-text te-text"><?php echo wp_kses( wp_trim_words( get_the_content(), $settings[ 'text_limit' ] ), true );?></div>
                        <?php };?>
                        
                        <div class="course-block_two-lower d-flex justify-content-between flex-wrap align-items-center">
                            <?php if( $show_author == 'yes' ){?>
                            <div class="course-block_two-author te-icon">
                                <div class="course-block_two-author_image">
                                <a href="<?php echo esc_url( $profile_url ); ?>">
                                    <?php echo wp_kses( tutor_utils()->get_tutor_avatar( $post->post_author ), tutor_utils()->allowed_avatar_tags() ); ?>
                                </a>
                                </div>
                                <a class="te-author__name" href="<?php echo esc_url( $profile_url ); ?>"><?php echo esc_html( get_the_author() ); ?></a>
                            </div>
                            <?php };?>
                            <?php if( $show_price == 'yes' ){?>
                            <div class="course-block_two-price te-price">
                                <?php
                                                $course_id = get_the_ID();
                                                
                                                if ( tutor_utils()->is_course_free( $course_id ) ) {
                                                    echo '<span class="course-price free">Free</span>';
                                                } else {
                                                    echo '<span class="course-price paid">';
                                                    echo tutor_utils()->get_course_price( $course_id );
                                                    echo '</span>';
                                                }
                                            ?>
                            </div>
                            <?php };?>
                        </div>
                    </div>
                </div>
            </div>
            
            <?php else:?>
            
            <div class="course-block_one <?php echo esc_attr( $classes );?>">
                <div class="course-block_one-inner te-general wow <?php echo esc_attr( $animation );?>"  data-wow-delay="<?php echo esc_attr( $delay );?>ms" data-wow-duration="1000ms">
                    <?php if( has_post_thumbnail() ){?>
                    <div class="course-block_one-image">
                        <a href="<?php echo esc_url( get_permalink( get_the_id() ) );?>"><?php the_post_thumbnail( 'alquran_370x227', array( 'class' => 'te-img' ) );?></a>
                        <?php if( $show_level == 'yes' ){?>
                        <div class="feature_level te-level"><?php echo get_tutor_course_level();?></div>
                        <?php };?>
                    </div>
                    <?php };?>
                    <div class="course-block_one-content">
                        <?php if( $show_author == 'yes' ){?>
                        <div class="course-block_one-icon te-icon">
                            <a href="<?php echo esc_url( $profile_url ); ?>">
                                <?php echo wp_kses( tutor_utils()->get_tutor_avatar( $post->post_author ), tutor_utils()->allowed_avatar_tags() ); ?>
                            </a>
                        </div>
                        <?php };?>
                        
                        <?php if( $show_rating == 'yes' ){?>
                        <div class="rating te-rating">
                            <?php if ( $show_course_ratings ) : ?>
                            <div class="tutor-ratings">
                                <div class="tutor-ratings-stars">
                                    <?php
                                        $course_rating = tutor_utils()->get_course_rating();
                                        tutor_utils()->star_rating_generator_course( $course_rating->rating_avg );
                                    ?>
                                </div>
                        
                                <?php if ( $course_rating->rating_avg > 0 ) : ?>
                                    <div class="tutor-ratings-average">
                                        <?php echo esc_html( apply_filters( 'tutor_course_rating_average', $course_rating->rating_avg ) ); ?>
                                    </div>
                                    <div class="tutor-ratings-count">
                                        (<?php echo esc_html( $course_rating->rating_count > 0 ? $course_rating->rating_count : 0 ); ?>)
                                    </div>
                                <?php endif; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php };?>
                        
                        <h4 class="course-block_one-heading te-title"><a href="<?php echo esc_url( get_permalink( get_the_id() ) );?>"><?php the_title();?></a></h4>
                        
                        <?php if( $show_meta == 'yes' ){?>
                        <ul class="course-block_one-list te-list__custom d-flex justify-content-between flex-wrap align-items-center">
                            <?php if ( $show_duration == 'yes' && ! empty( $course_duration ) ) { ?>
                            <li class="te_duration">
                                <span>
                                <?php
									//phpcs:ignore --data sanitize through helper method
									echo tutor_utils()->clean_html_content( $course_duration );
								?>
                                </span>
                                <?php esc_html_e( 'Duration', 'alquran' );?>
                            </li>
                            <?php }?>
                            
                            <?php if ( ! empty( $course_categories ) && is_array( $course_categories ) && count( $course_categories ) && $show_cat == 'yes' ) : ?>
                            <li class="te_cat">
                                <span>
                                	<?php
                                        $category_links = array();
                                        foreach ( $course_categories as $course_category ) :
                                        $category_name    = $course_category->name;
                                        $category_link    = get_term_link( $course_category->term_id );
                                        $category_links[] = wp_sprintf( '<a href="%1$s">%2$s</a>', esc_url( $category_link ), esc_html( $category_name ) );
                                        endforeach;
                                        echo implode( ', ', $category_links ); //phpcs:ignore --contain safe data
                                    ?>
                                
                                </span>
                                <?php esc_html_e( 'Category', 'alquran' );?>
                            </li>
                            <?php endif; ?>
                            
                            <?php if ( tutor_utils()->get_option( 'enable_course_total_enrolled' ) and $show_student == 'yes' ) { ?>
                            <li class="te-enroll">
                            	<span><?php echo esc_html( $course_students ); ?></span>
                                <?php esc_html_e( 'Enroll', 'alquran' );?>
                            </li>
                            <?php }?>
                        </ul>
                        <?php };?>
                        
                        <?php if( $show_content == 'yes' ){?>
                        <div class="course-block_one-text te-text"><?php echo wp_kses( wp_trim_words( get_the_content(), $settings[ 'text_limit' ] ), true );?></div>
                        <?php };?>
                        <div class="course-block_one-buttons d-flex justify-content-between flex-wrap">
                            <a class="theme-btn course-block_one-study alquran-btn" href="<?php echo esc_url( get_permalink( get_the_id() ) );?>"><?php echo $btn_title ? $btn_title : 'study now'?></a>
                            <?php if( $show_price == 'yes' ){?>
                            <div class="course-block_one-price te-price">
                                <?php
                                                $course_id = get_the_ID();
                                                
                                                if ( tutor_utils()->is_course_free( $course_id ) ) {
                                                    echo '<span class="course-price free">Free</span>';
                                                } else {
                                                    echo '<span class="course-price paid">';
                                                    echo tutor_utils()->get_course_price( $course_id );
                                                    echo '</span>';
                                                }
                                            ?>
                            </div>
                            <?php };?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endif;?>
            <?php $i++; endwhile; ?>
        </div>
        <?php }
		wp_reset_postdata();
	}

}
