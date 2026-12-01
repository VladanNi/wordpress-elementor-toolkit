<?php
namespace DeveloperToolkit;
defined('ABSPATH') || exit;

class CTA_Widget extends \Elementor\Widget_Base {
    public function get_name() { return 'developer_toolkit_cta'; }
    public function get_title() { return __('Toolkit CTA', 'developer-elementor-toolkit'); }
    public function get_icon() { return 'eicon-button'; }
    public function get_categories() { return ['general']; }

    protected function register_controls() {
        $this->start_controls_section('content', ['label' => __('Content', 'developer-elementor-toolkit')]);
        $this->add_control('heading', [
            'label' => __('Heading', 'developer-elementor-toolkit'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Ready to get started?',
            'dynamic' => ['active' => true],
        ]);
        $this->add_control('description', [
            'label' => __('Description', 'developer-elementor-toolkit'),
            'type' => \Elementor\Controls_Manager::TEXTAREA,
            'dynamic' => ['active' => true],
        ]);
        $this->add_control('button_text', [
            'label' => __('Button text', 'developer-elementor-toolkit'),
            'type' => \Elementor\Controls_Manager::TEXT,
            'default' => 'Learn more',
        ]);
        $this->add_control('link', [
            'label' => __('Link', 'developer-elementor-toolkit'),
            'type' => \Elementor\Controls_Manager::URL,
            'dynamic' => ['active' => true],
        ]);
        $this->end_controls_section();
        $this->start_controls_section('style', [
            'label' => __('Style', 'developer-elementor-toolkit'),
            'tab' => \Elementor\Controls_Manager::TAB_STYLE,
        ]);
        $this->add_control('heading_color', [
            'label' => __('Heading color', 'developer-elementor-toolkit'),
            'type' => \Elementor\Controls_Manager::COLOR,
            'selectors' => ['{{WRAPPER}} .dt-heading' => 'color: {{VALUE}};'],
        ]);
        $this->end_controls_section();
    }

    protected function render() {
        $s = $this->get_settings_for_display();
        echo '<div class="dt-cta">';
        if (!empty($s['heading'])) {
            echo '<h2 class="dt-heading">' . esc_html($s['heading']) . '</h2>';
        }
        if (!empty($s['description'])) {
            echo '<p>' . nl2br(esc_html($s['description'])) . '</p>';
        }
        if (!empty($s['link']['url']) && !empty($s['button_text'])) {
            $url = esc_url($s['link']['url']);
            if ($url !== '') {
                $target = !empty($s['link']['is_external']) ? ' target="_blank"' : '';
                $rel = !empty($s['link']['is_external']) ? 'noopener noreferrer' : '';
                if (!empty($s['link']['nofollow'])) { $rel .= ' nofollow'; }
                echo '<a href="' . $url . '"' . $target . ' rel="' . esc_attr(trim($rel)) . '">' . esc_html($s['button_text']) . '</a>';
            }
        }
        echo '</div>';
    }
}
