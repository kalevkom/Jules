<?php
/**
 * Plugin Name:       SEO Calculators
 * Plugin URI:        https://example.com/plugins/the-basics/
 * Description:       A collection of SEO calculators based on the tools from bestseocalculators.com.
 * Version:           1.4.1
 * Author:            Jules
 * Author URI:        https://example.com/
 * License:           GPL v2 or later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       seo-calculators
 * Domain Path:       /languages
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit; // Exit if accessed directly.
}

// Reusable list of calculators
function sc_get_calculators() {
    return [
        'seo-roi' => 'SEO ROI Calculator',
        'ltv' => 'LTV Calculator',
        'aov' => 'AOV Calculator',
        'ppc-roi' => 'PPC/Adwords ROI Calculator',
        'cpa' => 'Cost Per Acquisition Calculator',
        'conversion-rate' => 'Conversion Rate Calculator',
        'words-per-page' => 'Words Per Page Calculator',
        'keyword-density' => 'Keyword Density Calculator',
        'lorem-ipsum' => 'Lorem Ipsum Generator',
        'privacy-policy' => 'Privacy Policy Generator',
        'terms-conditions' => 'Terms and Conditions Generator',
    ];
}

// Add the menu page
function sc_add_admin_menu() {
    add_menu_page(
        'SEO Calculators',
        'SEO Calculators',
        'manage_options',
        'seo-calculators',
        'sc_render_calculator_page',
        'dashicons-calculator',
        20
    );
}
add_action( 'admin_menu', 'sc_add_admin_menu' );

// Render the calculator page
function sc_render_calculator_page() {
    ?>
    <div class="wrap">
        <h1>SEO Calculators</h1>
        <?php
        $calculators = sc_get_calculators();
        $current_calculator = isset($_GET['calculator']) ? sanitize_text_field($_GET['calculator']) : '';

        if ($current_calculator && array_key_exists($current_calculator, $calculators)) {
            echo '<p><a href="?page=seo-calculators">&larr; Back to Calculators List</a></p>';
            echo '<h2>' . esc_html($calculators[$current_calculator]) . '</h2>';

            $render_function_name = 'sc_render_' . str_replace('-', '_', $current_calculator) . '_ui';
            if (function_exists($render_function_name)) {
                call_user_func($render_function_name);
            }
        } else {
            ?>
            <p>Welcome to the SEO Calculators plugin. Please select a calculator from the list below.</p>
            <ul>
                <?php foreach ($calculators as $slug => $name) : ?>
                    <li><a href="?page=seo-calculators&calculator=<?php echo esc_attr($slug); ?>"><?php echo esc_html($name); ?></a></li>
                <?php endforeach; ?>
            </ul>
            <?php
        }
        ?>
    </div>
    <?php
}

function sc_render_seo_roi_ui() {
    ?>
    <div id="sc-seo-roi-calculator">
        <table class="form-table">
            <tr valign="top">
                <th scope="row"><label for="sc-monthly-investment">Monthly Investment in SEO</label></th>
                <td><input type="number" id="sc-monthly-investment" class="regular-text" /></td>
            </tr>
            <tr valign="top">
                <th scope="row"><label for="sc-monthly-revenue">Expected Monthly Revenue from SEO</label></th>
                <td><input type="number" id="sc-monthly-revenue" class="regular-text" /></td>
            </tr>
        </table>
        <button type="button" class="button button-primary" id="sc-calculate-seo-roi">Calculate ROI</button>
        <div id="sc-result-seo-roi" class="sc-result"></div>
    </div>
    <?php
}

function sc_render_ltv_ui() {
    ?>
    <div id="sc-ltv-calculator">
        <h3>Lifetime Value (LTV)</h3>
        <table class="form-table">
            <tr valign="top">
                <th scope="row"><label for="sc-avg-purchase-value">Average Purchase Value</label></th>
                <td><input type="number" id="sc-avg-purchase-value" class="regular-text" /></td>
            </tr>
            <tr valign="top">
                <th scope="row"><label for="sc-purchase-frequency">Purchase Frequency (per year)</label></th>
                <td><input type="number" id="sc-purchase-frequency" class="regular-text" /></td>
            </tr>
            <tr valign="top">
                <th scope="row"><label for="sc-customer-lifespan">Customer Lifespan (years)</label></th>
                <td><input type="number" id="sc-customer-lifespan" class="regular-text" /></td>
            </tr>
        </table>
        <button type="button" class="button button-primary" id="sc-calculate-ltv">Calculate LTV</button>
        <div id="sc-result-ltv" class="sc-result"></div>
    </div>
    <?php
}

function sc_render_aov_ui() {
    ?>
    <div id="sc-aov-calculator">
        <h3>Average Order Value (AOV)</h3>
        <table class="form-table">
            <tr valign="top">
                <th scope="row"><label for="sc-total-revenue-aov">Total Revenue</label></th>
                <td><input type="number" id="sc-total-revenue-aov" class="regular-text" /></td>
            </tr>
            <tr valign="top">
                <th scope="row"><label for="sc-number-of-orders">Number of Orders</label></th>
                <td><input type="number" id="sc-number-of-orders" class="regular-text" /></td>
            </tr>
        </table>
        <button type="button" class="button button-primary" id="sc-calculate-aov">Calculate AOV</button>
        <div id="sc-result-aov" class="sc-result"></div>
    </div>
    <?php
}

function sc_render_ppc_roi_ui() {
    ?>
    <div id="sc-ppc-roi-calculator">
        <table class="form-table">
            <tr valign="top">
                <th scope="row"><label for="sc-total-ad-spend">Total Ad Spend</label></th>
                <td><input type="number" id="sc-total-ad-spend" class="regular-text" /></td>
            </tr>
            <tr valign="top">
                <th scope="row"><label for="sc-total-revenue-from-ads">Total Revenue from Ads</label></th>
                <td><input type="number" id="sc-total-revenue-from-ads" class="regular-text" /></td>
            </tr>
        </table>
        <button type="button" class="button button-primary" id="sc-calculate-ppc-roi">Calculate PPC ROI</button>
        <div id="sc-result-ppc-roi" class="sc-result"></div>
    </div>
    <?php
}

function sc_render_cpa_ui() {
    ?>
    <div id="sc-cpa-calculator">
        <table class="form-table">
            <tr valign="top">
                <th scope="row"><label for="sc-total-marketing-spend">Total Marketing Spend</label></th>
                <td><input type="number" id="sc-total-marketing-spend" class="regular-text" /></td>
            </tr>
            <tr valign="top">
                <th scope="row"><label for="sc-new-customers">Number of New Customers Acquired</label></th>
                <td><input type="number" id="sc-new-customers" class="regular-text" /></td>
            </tr>
        </table>
        <button type="button" class="button button-primary" id="sc-calculate-cpa">Calculate CPA</button>
        <div id="sc-result-cpa" class="sc-result"></div>
    </div>
    <?php
}

function sc_render_conversion_rate_ui() {
    ?>
    <div id="sc-conversion-rate-calculator">
        <table class="form-table">
            <tr valign="top">
                <th scope="row"><label for="sc-number-of-conversions">Number of Conversions</label></th>
                <td><input type="number" id="sc-number-of-conversions" class="regular-text" /></td>
            </tr>
            <tr valign="top">
                <th scope="row"><label for="sc-number-of-visitors">Number of Visitors/Impressions</label></th>
                <td><input type="number" id="sc-number-of-visitors" class="regular-text" /></td>
            </tr>
        </table>
        <button type="button" class="button button-primary" id="sc-calculate-conversion-rate">Calculate Conversion Rate</button>
        <div id="sc-result-conversion-rate" class="sc-result"></div>
    </div>
    <?php
}

function sc_render_words_per_page_ui() {
    ?>
    <div id="sc-words-per-page-calculator">
        <table class="form-table">
            <tr valign="top">
                <th scope="row"><label for="sc-page-text-words">Page Text</label></th>
                <td><textarea id="sc-page-text-words" rows="10" cols="50" class="large-text"></textarea></td>
            </tr>
        </table>
        <button type="button" class="button button-primary" id="sc-calculate-words-per-page">Calculate Words Per Page</button>
        <div id="sc-result-words-per-page" class="sc-result"></div>
    </div>
    <?php
}

function sc_render_keyword_density_ui() {
    ?>
    <div id="sc-keyword-density-calculator">
        <table class="form-table">
            <tr valign="top">
                <th scope="row"><label for="sc-keyword">Keyword</label></th>
                <td><input type="text" id="sc-keyword" class="regular-text" /></td>
            </tr>
            <tr valign="top">
                <th scope="row"><label for="sc-page-text-density">Page Text</label></th>
                <td><textarea id="sc-page-text-density" rows="10" cols="50" class="large-text"></textarea></td>
            </tr>
        </table>
        <button type="button" class="button button-primary" id="sc-calculate-keyword-density">Calculate Keyword Density</button>
        <div id="sc-result-keyword-density" class="sc-result"></div>
    </div>
    <?php
}

function sc_render_lorem_ipsum_ui() {
    ?>
    <div id="sc-lorem-ipsum-generator">
        <table class="form-table">
            <tr valign="top">
                <th scope="row"><label for="sc-num-paragraphs">Number of Paragraphs</label></th>
                <td><input type="number" id="sc-num-paragraphs" value="5" class="regular-text" /></td>
            </tr>
        </table>
        <button type="button" class="button button-primary" id="sc-generate-lorem-ipsum">Generate Lorem Ipsum</button>
        <div id="sc-result-lorem-ipsum" class="sc-result"></div>
    </div>
    <?php
}

function sc_render_privacy_policy_ui() {
    ?>
    <div id="sc-privacy-policy-generator">
        <table class="form-table">
            <tr valign="top">
                <th scope="row"><label for="sc-company-name-privacy">Company Name</label></th>
                <td><input type="text" id="sc-company-name-privacy" class="regular-text" /></td>
            </tr>
            <tr valign="top">
                <th scope="row"><label for="sc-website-name-privacy">Website Name</label></th>
                <td><input type="text" id="sc-website-name-privacy" class="regular-text" /></td>
            </tr>
            <tr valign="top">
                <th scope="row"><label for="sc-website-url-privacy">Website URL</label></th>
                <td><input type="url" id="sc-website-url-privacy" class="regular-text" /></td>
            </tr>
        </table>
        <button type="button" class="button button-primary" id="sc-generate-privacy-policy">Generate Privacy Policy</button>
        <div id="sc-result-privacy-policy" class="sc-result"></div>
    </div>
    <?php
}

function sc_render_terms_conditions_ui() {
    ?>
    <div id="sc-terms-conditions-generator">
        <table class="form-table">
            <tr valign="top">
                <th scope="row"><label for="sc-company-name-terms">Company Name</label></th>
                <td><input type="text" id="sc-company-name-terms" class="regular-text" /></td>
            </tr>
            <tr valign="top">
                <th scope="row"><label for="sc-website-name-terms">Website Name</label></th>
                <td><input type="text" id="sc-website-name-terms" class="regular-text" /></td>
            </tr>
            <tr valign="top">
                <th scope="row"><label for="sc-website-url-terms">Website URL</label></th>
                <td><input type="url" id="sc-website-url-terms" class="regular-text" /></td>
            </tr>
        </table>
        <button type="button" class="button button-primary" id="sc-generate-terms-conditions">Generate Terms & Conditions</button>
        <div id="sc-result-terms-conditions" class="sc-result"></div>
    </div>
    <?php
}


// Enqueue scripts for the admin page
function sc_admin_enqueue_scripts($hook) {
    if ($hook === 'toplevel_page_seo-calculators') {
        wp_enqueue_script(
            'sc-main-js',
            plugins_url('js/main.js', __FILE__),
            [],
            '1.4.1',
            true
        );
        wp_enqueue_style(
            'sc-main-css',
            plugins_url('css/main.css', __FILE__),
            [],
            '1.4.1'
        );
    }
}
add_action('admin_enqueue_scripts', 'sc_admin_enqueue_scripts');

// Register shortcodes
function sc_register_shortcodes() {
    $calculators = sc_get_calculators();
    foreach ($calculators as $slug => $name) {
        $shortcode_tag = 'sc_' . str_replace('-', '_', $slug);
        add_shortcode($shortcode_tag, function() use ($slug) {
            // Enqueue scripts and styles here for the frontend
            wp_enqueue_script(
                'sc-main-js',
                plugins_url('js/main.js', __FILE__),
                [],
                '1.4.1',
                true
            );
            wp_enqueue_style(
                'sc-main-css',
                plugins_url('css/main.css', __FILE__),
                [],
                '1.4.1'
            );

            $render_function_name = 'sc_render_' . str_replace('-', '_', $slug) . '_ui';
            if (function_exists($render_function_name)) {
                ob_start();
                call_user_func($render_function_name);
                return ob_get_clean();
            }
            return '';
        });
    }
}
add_action('init', 'sc_register_shortcodes');
