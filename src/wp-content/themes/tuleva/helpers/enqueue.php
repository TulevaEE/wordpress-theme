<?php

class ThemeEnqueue
{
    private function init()
    {
        add_action('wp_enqueue_scripts', array($this, 'enqueue_assets'), 12);
    }

    function __construct()
    {
        $this->init();
    }

    public function enqueue_assets()
    {
        include_once 'enqueue_versions.php';
        $css_path = get_template_directory_uri() . '/css/';
        $js_path = get_template_directory_uri() . '/js/';

        $assets = [
            // CSS assets
            [
                'handle' => 'font-style',
                // display=swap shows text in a fallback font until these load,
                // instead of hiding it. The css2 API needs one family= per font,
                // and WordPress keeps only one of them when it adds ?ver=, so
                // this stays on the older API.
                'src' => 'https://fonts.googleapis.com/css?family=Merriweather:400,400i,700,700i|Roboto:400,400i,500,500i,700,700i&amp;subset=latin-ext&amp;display=swap',
                'deps' => 'normalize',
                'ver' => '1.0.2',
                'media' => 'all',
                'enqueue' => true
            ],
            [
                'handle' => 'icon-font-style',
                // Only the icons named in icon_names are in the font (about 1 kB
                // instead of 375 kB for all of them). Page content uses `chair`
                // (pensioni-elustandard); an icon not listed here renders as its
                // name, so add it to the list when content starts using one.
                'src' => 'https://fonts.googleapis.com/css2?family=Material+Symbols+Rounded&amp;icon_names=chair&amp;display=block',
                'deps' => 'normalize',
                'ver' => '1.0.0',
                'media' => 'all',
                'enqueue' => true
            ],
            [
                'handle' => 'main-style',
                'src' => $css_path . 'main.css',
                'deps' => 'normalize',
                'ver' => $CSS_ENQUEUE_VERSION,
                'media' => 'all',
                'enqueue' => true
            ],
            // JS assets
            [
                'handle' => 'jquery',
                'src' => $js_path . 'vendor/jquery-3.7.1.min.js',
                'ver' => '3.7.1',
                'js_in_header' => true,
                'enqueue' => true
            ],
            [
                'handle' => 'bootstrap',
                'src' => $js_path . 'vendor/bootstrap.bundle.min.js',
                'deps' => 'jquery',
                'ver' => '5.3.6',
                'js_in_header' => false,
                'enqueue' => true
            ],
            [
                'handle' => 'jquery.event.move',
                'src' => $js_path . 'vendor/jquery.event.move.js',
                'deps' => 'jquery',
                'ver' => '2.0.0',
                'js_in_header' => false,
                'enqueue' => true
            ],
            [
                'handle' => 'jquery.event.swipe',
                'src' => $js_path . 'vendor/jquery.event.swipe.js',
                'deps' => 'jquery',
                'ver' => '0.5.0',
                'js_in_header' => false,
                'enqueue' => true
            ],
            [
                'handle' => 'unslider',
                'src' => $js_path . 'vendor/unslider.js',
                'deps' => 'jquery',
                'ver' => '2.0.0',
                'js_in_header' => false,
                'enqueue' => true
            ],
            [
                'handle' => 'animatedModal',
                'src' => $js_path . 'vendor/animatedModal.min.js',
                'deps' => 'jquery',
                'ver' => '1.0.1',
                'js_in_header' => false,
                'enqueue' => true
            ],
            [
                'handle' => 'rangeslider',
                'src' => $js_path . 'vendor/rangeslider.min.js',
                'deps' => 'jquery',
                'ver' => '2.3.0',
                'js_in_header' => false,
                'enqueue' => true
            ],
            [
                'handle' => 'slider',
                'src' => $js_path . 'slider.js',
                'deps' => ['jquery', 'rangeslider'],
                'ver' => '20102019',
                'js_in_header' => false,
                'enqueue' => true
            ],
            [
                'handle' => 'countdown',
                'src' => $js_path . 'vendor/countdown.min.js',
                'deps' => 'jquery',
                'ver' => '2.6.1',
                'js_in_header' => false,
                'enqueue' => true
            ],
            [
                'handle' => 'attribution',
                'src' => $js_path . 'attribution.js',
                'ver' => '1.0.0',
                'js_in_header' => false,
                'enqueue' => true
            ],
            [
                'handle' => 'main-script',
                'src' => $js_path . 'main.js',
                'deps' => 'jquery',
                'ver' => $JS_ENQUEUE_VERSION,
                'js_in_header' => false,
                'enqueue' => true
            ],
            [
                'handle' => 'reader-view',
                'src' => $js_path . 'reader-view.js',
                'ver' => $READER_VIEW_JS_ENQUEUE_VERSION,
                'js_in_header' => false,
                'enqueue' => true
            ]
        ];
        array_push(
            $assets,
            [
                'handle' => 'calculator',
                'src' => $js_path . 'calculator.js',
                'deps' => 'jquery',
                'ver' => $CALCULATOR_JS_ENQUEUE_VERSION,
                'js_in_header' => false,
                'enqueue' => true
            ]
        );
        if (is_page_template('page_child-savings.php')) {
            array_push(
                $assets,
                [
                    'handle' => 'child-savings-calculator',
                    'src' => $js_path . 'child-savings-calculator.js',
                    'deps' => 'bootstrap',
                    'ver' => $CHILD_SAVINGS_JS_ENQUEUE_VERSION,
                    'js_in_header' => false,
                    'enqueue' => true
                ]
            );
        }
        if (is_page_template('page_second-pillar-rejoin.php')) {
            array_push(
                $assets,
                [
                    'handle' => 'salary-arrival-focus',
                    'src' => $js_path . 'salary-arrival-focus.js',
                    'ver' => $SALARY_ARRIVAL_FOCUS_JS_ENQUEUE_VERSION,
                    'js_in_header' => false,
                    'enqueue' => true
                ],
                [
                    'handle' => 'second-pillar-rejoin-calculator',
                    'src' => $js_path . 'second-pillar-rejoin-calculator.js',
                    'deps' => ['bootstrap', 'salary-arrival-focus'],
                    'ver' => $SECOND_PILLAR_REJOIN_JS_ENQUEUE_VERSION,
                    'js_in_header' => false,
                    'enqueue' => true
                ]
            );
        }
        if (is_page_template('page_company-savings.php')) {
            array_push(
                $assets,
                [
                    'handle' => 'company-savings-calculator',
                    'src' => $js_path . 'company-savings-calculator.js',
                    'deps' => 'bootstrap',
                    'ver' => $COMPANY_SAVINGS_JS_ENQUEUE_VERSION,
                    'js_in_header' => false,
                    'enqueue' => true
                ]
            );
        }
        // The III pillar hero's income field takes the focus on arrival; main.js wires it
        if (current_page_has_component('third_pillar_hero')) {
            array_push(
                $assets,
                [
                    'handle' => 'salary-arrival-focus',
                    'src' => $js_path . 'salary-arrival-focus.js',
                    'ver' => $SALARY_ARRIVAL_FOCUS_JS_ENQUEUE_VERSION,
                    'js_in_header' => false,
                    'enqueue' => true
                ]
            );
        }
        // The front page shows the 2-4-6 hero through an ACF layout, without the growth
        // calculator and without taking the focus into the salary field on arrival
        if (!is_page_template('page_second-pillar-246.php') && current_page_has_component('second_pillar_payment_rate_hero')) {
            array_push(
                $assets,
                [
                    'handle' => 'second-pillar-246-calculator',
                    'src' => $js_path . 'second-pillar-246-calculator.js',
                    'ver' => $SECOND_PILLAR_246_JS_ENQUEUE_VERSION,
                    'js_in_header' => false,
                    'enqueue' => true
                ]
            );
        }
        if (is_page_template('page_second-pillar-246.php')) {
            array_push(
                $assets,
                [
                    'handle' => 'salary-arrival-focus',
                    'src' => $js_path . 'salary-arrival-focus.js',
                    'ver' => $SALARY_ARRIVAL_FOCUS_JS_ENQUEUE_VERSION,
                    'js_in_header' => false,
                    'enqueue' => true
                ],
                [
                    'handle' => 'second-pillar-246-calculator',
                    'src' => $js_path . 'second-pillar-246-calculator.js',
                    'deps' => ['salary-arrival-focus'],
                    'ver' => $SECOND_PILLAR_246_JS_ENQUEUE_VERSION,
                    'js_in_header' => false,
                    'enqueue' => true
                ]
            );
        }

        /* Get file that contains SimplyEnqueue class */
        require_once(get_template_directory() . '/lib/enqueue.php');

        // Deregisters jquery in case it was registered before
        wp_deregister_script('jquery');

        $enqueue = new SimplyEnqueue;
        $enqueue->register($assets);
        $enqueue->init_instance();
    }
}

new ThemeEnqueue;
