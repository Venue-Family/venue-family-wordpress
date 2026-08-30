<?php

if (!defined('ABSPATH')) {
    define('ABSPATH', __DIR__ . '/../');
}

if (!defined('VENUE_FAMILY_VERSION')) {
    define('VENUE_FAMILY_VERSION', '1.0.0');
}
if (!defined('VENUE_FAMILY_FILE')) {
    define('VENUE_FAMILY_FILE', __DIR__ . '/../venue-family.php');
}
if (!defined('VENUE_FAMILY_DIR')) {
    define('VENUE_FAMILY_DIR', dirname(__DIR__) . '/');
}
if (!defined('VENUE_FAMILY_URL')) {
    define('VENUE_FAMILY_URL', 'https://example.com/wp-content/plugins/venue-family/');
}
if (!defined('VENUE_FAMILY_DEFAULT_API_URL')) {
    define('VENUE_FAMILY_DEFAULT_API_URL', 'https://venuefamily.com');
}

// Global stubs for WordPress functions in isolated unit testing
if (!class_exists('WP_Error')) {
    class WP_Error
    {
        private string $code;
        private string $message;
        private mixed $data;

        public function __construct(string $code = '', string $message = '', mixed $data = '')
        {
            $this->code = $code;
            $this->message = $message;
            $this->data = $data;
        }

        public function get_error_code(): string
        {
            return $this->code;
        }

        public function get_error_message(): string
        {
            return $this->message;
        }

        public function get_error_data(): mixed
        {
            return $this->data;
        }
    }
}

if (!class_exists('WP_Widget')) {
    class WP_Widget
    {
        public string $id_base;
        public string $name;
        public array $widget_options;
        public array $control_options;

        public function __construct(string $id_base, string $name, array $widget_options = [], array $control_options = [])
        {
            $this->id_base = $id_base;
            $this->name = $name;
            $this->widget_options = $widget_options;
            $this->control_options = $control_options;
        }

        public function get_field_id(string $field_name): string
        {
            return 'widget-' . $this->id_base . '-' . $field_name;
        }

        public function get_field_name(string $field_name): string
        {
            return 'widget-' . $this->id_base . '[' . $field_name . ']';
        }
    }
}

$GLOBALS['vf_test_options'] = [];
$GLOBALS['vf_test_transients'] = [];

if (!function_exists('is_wp_error')) {
    function is_wp_error(mixed $thing): bool
    {
        return $thing instanceof WP_Error;
    }
}

if (!function_exists('get_option')) {
    function get_option(string $option, mixed $default = false): mixed
    {
        return $GLOBALS['vf_test_options'][$option] ?? $default;
    }
}

if (!function_exists('add_option')) {
    function add_option(string $option, mixed $value): bool
    {
        $GLOBALS['vf_test_options'][$option] = $value;
        return true;
    }
}

if (!function_exists('get_transient')) {
    function get_transient(string $transient): mixed
    {
        return $GLOBALS['vf_test_transients'][$transient] ?? false;
    }
}

if (!function_exists('set_transient')) {
    function set_transient(string $transient, mixed $value, int $expiration = 0): bool
    {
        $GLOBALS['vf_test_transients'][$transient] = $value;
        return true;
    }
}

if (!function_exists('delete_transient')) {
    function delete_transient(string $transient): bool
    {
        unset($GLOBALS['vf_test_transients'][$transient]);
        return true;
    }
}

if (!function_exists('sanitize_title')) {
    function sanitize_title(string $title): string
    {
        return strtolower(preg_replace('/[^a-zA-Z0-9_-]/', '', str_replace(' ', '-', trim($title))));
    }
}

if (!function_exists('sanitize_key')) {
    function sanitize_key(string $key): string
    {
        return strtolower(preg_replace('/[^a-z0-9_-]/', '', $key));
    }
}

if (!function_exists('sanitize_text_field')) {
    function sanitize_text_field(string $str): string
    {
        return trim(strip_tags($str));
    }
}

if (!function_exists('sanitize_hex_color')) {
    function sanitize_hex_color(string $color): ?string
    {
        return preg_match('|^#([A-Fa-f0-9]{3}){1,2}$|', $color) ? $color : null;
    }
}

if (!function_exists('esc_url_raw')) {
    function esc_url_raw(string $url): string
    {
        return filter_var($url, FILTER_SANITIZE_URL) ?: '';
    }
}

if (!function_exists('esc_html')) {
    function esc_html(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('esc_attr')) {
    function esc_attr(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('esc_url')) {
    function esc_url(string $url): string
    {
        return htmlspecialchars($url, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('untrailingslashit')) {
    function untrailingslashit(string $string): string
    {
        return rtrim($string, '/\\');
    }
}

if (!function_exists('wp_strip_all_tags')) {
    function wp_strip_all_tags(string $string): string
    {
        return trim(strip_tags($string));
    }
}

if (!function_exists('wp_json_encode')) {
    function wp_json_encode(mixed $data, int $options = 0): string
    {
        return json_encode($data, $options);
    }
}

if (!function_exists('add_query_arg')) {
    function add_query_arg(array $args, string $url): string
    {
        $parsed = parse_url($url);
        $query = [];
        if (!empty($parsed['query'])) {
            parse_str($parsed['query'], $query);
        }
        $query = array_merge($query, $args);
        $scheme = isset($parsed['scheme']) ? $parsed['scheme'] . '://' : '';
        $host = $parsed['host'] ?? '';
        $port = isset($parsed['port']) ? ':' . $parsed['port'] : '';
        $path = $parsed['path'] ?? '';
        $queryString = !empty($query) ? '?' . http_build_query($query) : '';
        return $scheme . $host . $port . $path . $queryString;
    }
}

if (!function_exists('get_bloginfo')) {
    function get_bloginfo(string $show = ''): string
    {
        return '6.8';
    }
}

if (!function_exists('__')) {
    function __(string $text, string $domain = 'default'): string
    {
        return $text;
    }
}

if (!function_exists('esc_html__')) {
    function esc_html__(string $text, string $domain = 'default'): string
    {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }
}

if (!function_exists('add_action')) {
    function add_action(string $hook, callable|array $callback, int $priority = 10, int $accepted_args = 1): void {}
}

if (!function_exists('add_shortcode')) {
    function add_shortcode(string $tag, callable|array $callback): void {}
}

if (!function_exists('shortcode_atts')) {
    function shortcode_atts(array $pairs, array $atts, string $shortcode = ''): array
    {
        $out = [];
        foreach ($pairs as $name => $default) {
            if (array_key_exists($name, $atts)) {
                $out[$name] = $atts[$name];
            } else {
                $out[$name] = $default;
            }
        }
        return $out;
    }
}

if (!function_exists('wp_enqueue_style')) {
    function wp_enqueue_style(string $handle, string $src = '', array $deps = [], mixed $ver = false, string $media = 'all'): void {}
}

if (!function_exists('wp_enqueue_script')) {
    function wp_enqueue_script(string $handle, string $src = '', array $deps = [], mixed $ver = false, mixed $args = []): void {}
}

if (!function_exists('wp_unique_id')) {
    function wp_unique_id(string $prefix = ''): string
    {
        static $id = 0;
        return $prefix . (++$id);
    }
}

if (!function_exists('locate_template')) {
    function locate_template(array|string $template_names, bool $load = false, bool $require_once = true): string
    {
        return '';
    }
}

if (!function_exists('date_i18n')) {
    function date_i18n(string $format, int|bool $timestamp_with_offset = false): string
    {
        return date($format, $timestamp_with_offset ?: time());
    }
}

if (!function_exists('wp_trim_words')) {
    function wp_trim_words(string $text, int $num_words = 55, string $more = '…'): string
    {
        $words = explode(' ', $text);
        if (count($words) > $num_words) {
            return implode(' ', array_slice($words, 0, $num_words)) . $more;
        }
        return $text;
    }
}

// Bind translator fallback in case Laravel framework is in memory
if (class_exists(\Illuminate\Container\Container::class)) {
    $container = \Illuminate\Container\Container::getInstance();
    $container->bind('translator', function () {
        return new class {
            public function get($key, mixed $replace = [], $locale = null) {
                return $key;
            }
            public function choice($key, $number, mixed $replace = [], $locale = null) {
                return $key;
            }
        };
    });
}

// Load plugin files
require_once __DIR__ . '/../includes/class-vf-api-client.php';
require_once __DIR__ . '/../includes/class-vf-seo.php';
require_once __DIR__ . '/../includes/class-vf-analytics.php';
require_once __DIR__ . '/../includes/class-vf-shortcodes.php';
require_once __DIR__ . '/../includes/class-vf-blocks.php';
require_once __DIR__ . '/../includes/class-vf-widget.php';

if (!function_exists('add_filter')) {
    function add_filter(string $hook, callable|array $callback, int $priority = 10, int $accepted_args = 1): void {}
}

require_once __DIR__ . '/../includes/class-vf-elementor.php';
