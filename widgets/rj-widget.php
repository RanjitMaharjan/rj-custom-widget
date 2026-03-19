<?php
use Elementor\Widget_Base;
use Elementor\Controls_Manager;

class Rj_Widget extends Widget_Base {

    public function get_name() {
        return 'rj_widget';
    }

    public function get_title() {
        return 'Rj Widget';
    }

    public function get_icon() {
        return 'eicon-button';
    }

    public function get_categories() {
        return ['general'];
    }

    public function get_script_depends() {
        return ['rj-custom-widget-js'];
    }

    public function get_style_depends() {
        return ['rj-custom-widget-css'];
    }

    // Controls (Editor Panel)
    protected function register_controls() {

    // Content Section
    $this->start_controls_section(
        'content_section',
        [
            'label' => 'Content',
        ]
    );

    $this->add_control(
        'title',
        [
            'label' => 'Title',
            'type' => Controls_Manager::TEXT,
            'default' => 'Hello World',
        ]
    );

    $this->end_controls_section();

    // Style Section
    $this->start_controls_section(
        'style_section',
        [
            'label' => 'Title Style',
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]
    );

    // Color Control
    $this->add_control(
        'title_color',
        [
            'label' => 'Title Color',
            'type' => Controls_Manager::COLOR,
            'selectors' => [
                '{{WRAPPER}} .rj-custom-widget h2' => 'color: {{VALUE}};',
            ],
        ]
    );

    $this->add_control(
    'button_text',
    [
        'label' => 'Button Text',
        'type' => Controls_Manager::TEXT,
        'default' => 'Click Me',
    ]
);

    // Typography Control
    $this->add_group_control(
        \Elementor\Group_Control_Typography::get_type(),
        [
            'name' => 'title_typography',
            'label' => 'Typography',
            'selector' => '{{WRAPPER}} .rj-custom-widget h2',
        ]
    );

    // Alignment Control
    $this->add_control(
        'title_alignment',
        [
            'label' => 'Alignment',
            'type' => Controls_Manager::CHOOSE,
            'options' => [
                'left' => [
                    'title' => 'Left',
                    'icon' => 'eicon-text-align-left',
                ],
                'center' => [
                    'title' => 'Center',
                    'icon' => 'eicon-text-align-center',
                ],
                'right' => [
                    'title' => 'Right',
                    'icon' => 'eicon-text-align-right',
                ],
            ],
            'default' => 'left',
            'selectors' => [
                '{{WRAPPER}} .rj-custom-widget h2' => 'text-align: {{VALUE}};',
            ],
        ]
    );

    $this->end_controls_section();

    // Button Style Section
$this->start_controls_section(
    'button_style_section',
    [
        'label' => 'Button Style',
        'tab' => \Elementor\Controls_Manager::TAB_STYLE,
    ]
);

// Button Text Color
$this->add_control(
    'button_text_color',
    [
        'label' => 'Text Color',
        'type' => Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .rj-custom-widget .click-btn' => 'color: {{VALUE}};',
        ],
    ]
);

// Button Background Color
$this->add_control(
    'button_bg_color',
    [
        'label' => 'Background Color',
        'type' => Controls_Manager::COLOR,
        'selectors' => [
            '{{WRAPPER}} .rj-custom-widget .click-btn' => 'background-color: {{VALUE}};',
        ],
    ]
);

// Button Typography
$this->add_group_control(
    \Elementor\Group_Control_Typography::get_type(),
    [
        'name' => 'button_typography',
        'label' => 'Typography',
        'selector' => '{{WRAPPER}} .rj-custom-widget .click-btn',
    ]
);

$this->end_controls_section();
}

    // Frontend Output
    protected function render() {
        $settings = $this->get_settings_for_display();
        ?>

        <div class="rj-custom-widget">
            <h2 class="rj-title"><?php echo esc_html($settings['title']); ?></h2>
            <button class="rj-click-btn"><?php echo esc_html($settings['button_text']); ?></button>
        </div>

        <?php
    }
}