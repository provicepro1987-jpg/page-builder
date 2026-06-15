<?php
/**
 * Provice Page Builder - Advanced Forms Module
 * Enterprise-grade form builder with all Elementor features
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Class Provice_PB_Advanced_Forms
 *
 * Handles advanced form creation and management
 *
 * @since 1.0.0
 */
class Provice_PB_Advanced_Forms {

    /**
     * Form fields types
     *
     * @var array
     */
    private static $field_types = array();

    /**
     * Initialize forms module
     */
    public static function init() {
        self::register_field_types();
        self::register_hooks();
    }

    /**
     * Register available field types
     */
    private static function register_field_types() {
        self::$field_types = array(
            'text' => array(
                'name' => 'Text',
                'icon' => 'dashicons-edit',
                'category' => 'basic',
            ),
            'email' => array(
                'name' => 'Email',
                'icon' => 'dashicons-email',
                'category' => 'basic',
            ),
            'password' => array(
                'name' => 'Password',
                'icon' => 'dashicons-lock',
                'category' => 'basic',
            ),
            'textarea' => array(
                'name' => 'Textarea',
                'icon' => 'dashicons-editor-alignleft',
                'category' => 'basic',
            ),
            'select' => array(
                'name' => 'Select',
                'icon' => 'dashicons-menu',
                'category' => 'basic',
            ),
            'checkbox' => array(
                'name' => 'Checkbox',
                'icon' => 'dashicons-yes',
                'category' => 'basic',
            ),
            'radio' => array(
                'name' => 'Radio',
                'icon' => 'dashicons-button',
                'category' => 'basic',
            ),
            'date' => array(
                'name' => 'Date',
                'icon' => 'dashicons-calendar',
                'category' => 'advanced',
            ),
            'time' => array(
                'name' => 'Time',
                'icon' => 'dashicons-clock',
                'category' => 'advanced',
            ),
            'number' => array(
                'name' => 'Number',
                'icon' => 'dashicons-plus',
                'category' => 'advanced',
            ),
            'phone' => array(
                'name' => 'Phone',
                'icon' => 'dashicons-phone',
                'category' => 'advanced',
            ),
            'url' => array(
                'name' => 'URL',
                'icon' => 'dashicons-admin-links',
                'category' => 'advanced',
            ),
            'file' => array(
                'name' => 'File Upload',
                'icon' => 'dashicons-upload',
                'category' => 'advanced',
            ),
            'hidden' => array(
                'name' => 'Hidden',
                'icon' => 'dashicons-hidden',
                'category' => 'advanced',
            ),
            'html' => array(
                'name' => 'HTML',
                'icon' => 'dashicons-code-standards',
                'category' => 'advanced',
            ),
            'recaptcha' => array(
                'name' => 'reCAPTCHA',
                'icon' => 'dashicons-shield',
                'category' => 'security',
            ),
            'submit' => array(
                'name' => 'Submit Button',
                'icon' => 'dashicons-admin-generic',
                'category' => 'action',
            ),
        );

        /**
         * Filter available form field types
         *
         * @param array $field_types The available field types
         */
        self::$field_types = apply_filters( 'provice_pb_form_field_types', self::$field_types );
    }

    /**
     * Register action hooks
     */
    private static function register_hooks() {
        add_action( 'rest_api_init', array( __CLASS__, 'register_rest_routes' ) );
        add_action( 'wp_ajax_provice_pb_submit_form', array( __CLASS__, 'handle_form_submission' ) );
    }

    /**
     * Register REST API routes
     */
    public static function register_rest_routes() {
        register_rest_route( 'provice-pb/v1', '/forms/submit', array(
            'methods'             => 'POST',
            'callback'            => array( __CLASS__, 'rest_submit_form' ),
            'permission_callback' => '__return_true',
        ) );

        register_rest_route( 'provice-pb/v1', '/forms/field-types', array(
            'methods'             => 'GET',
            'callback'            => array( __CLASS__, 'get_field_types' ),
            'permission_callback' => function() {
                return current_user_can( 'edit_posts' );
            },
        ) );
    }

    /**
     * Get available field types
     *
     * @param WP_REST_Request $request The request object
     * @return WP_REST_Response
     */
    public static function get_field_types( $request ) {
        return rest_ensure_response( array(
            'success'      => true,
            'field_types'  => self::$field_types,
            'count'        => count( self::$field_types ),
        ) );
    }

    /**
     * Handle form submission via REST API
     *
     * @param WP_REST_Request $request The request object
     * @return WP_REST_Response
     */
    public static function rest_submit_form( $request ) {
        try {
            $params = $request->get_json_params();

            // Validate required parameters
            if ( empty( $params['form_id'] ) || empty( $params['fields'] ) ) {
                return rest_ensure_response( array(
                    'success' => false,
                    'message' => 'Invalid form data',
                ) );
            }

            $form_id = sanitize_text_field( $params['form_id'] );
            $fields  = $params['fields'];

            // Sanitize and validate fields
            $sanitized_fields = self::sanitize_fields( $fields );

            // Run validation
            $validation = self::validate_fields( $sanitized_fields );
            if ( ! $validation['success'] ) {
                return rest_ensure_response( $validation );
            }

            // Save submission
            $submission_id = self::save_submission( $form_id, $sanitized_fields );

            // Send email if configured
            self::send_submission_email( $form_id, $sanitized_fields );

            // Run custom hooks
            do_action( 'provice_pb_form_submitted', $form_id, $sanitized_fields, $submission_id );

            return rest_ensure_response( array(
                'success'        => true,
                'message'        => 'Form submitted successfully',
                'submission_id'  => $submission_id,
            ) );
        } catch ( Exception $e ) {
            return rest_ensure_response( array(
                'success' => false,
                'message' => $e->getMessage(),
            ) );
        }
    }

    /**
     * Sanitize form fields
     *
     * @param array $fields The fields to sanitize
     * @return array
     */
    private static function sanitize_fields( array $fields ) {
        $sanitized = array();

        foreach ( $fields as $field ) {
            $field_name = isset( $field['name'] ) ? sanitize_text_field( $field['name'] ) : '';
            $field_value = isset( $field['value'] ) ? $field['value'] : '';
            $field_type = isset( $field['type'] ) ? sanitize_text_field( $field['type'] ) : 'text';

            // Sanitize based on field type
            $sanitized_value = self::sanitize_field_value( $field_value, $field_type );

            $sanitized[] = array(
                'name'  => $field_name,
                'value' => $sanitized_value,
                'type'  => $field_type,
            );
        }

        return $sanitized;
    }

    /**
     * Sanitize individual field value
     *
     * @param mixed  $value The field value
     * @param string $type The field type
     * @return mixed
     */
    private static function sanitize_field_value( $value, $type ) {
        switch ( $type ) {
            case 'email':
                return sanitize_email( $value );
            case 'url':
                return esc_url_raw( $value );
            case 'number':
                return is_numeric( $value ) ? floatval( $value ) : 0;
            case 'textarea':
                return wp_kses_post( $value );
            default:
                return sanitize_text_field( $value );
        }
    }

    /**
     * Validate form fields
     *
     * @param array $fields The fields to validate
     * @return array
     */
    private static function validate_fields( array $fields ) {
        $errors = array();

        foreach ( $fields as $field ) {
            $name     = $field['name'];
            $value    = $field['value'];
            $type     = $field['type'];

            // Check required fields
            if ( empty( $value ) && 'submit' !== $type ) {
                $errors[] = sprintf( 'Field "%s" is required', $name );
            }

            // Validate by type
            if ( ! empty( $value ) ) {
                $type_validation = self::validate_field_type( $value, $type );
                if ( ! $type_validation ) {
                    $errors[] = sprintf( 'Invalid %s format for "%s"', $type, $name );
                }
            }
        }

        if ( ! empty( $errors ) ) {
            return array(
                'success' => false,
                'message' => 'Form validation failed',
                'errors'  => $errors,
            );
        }

        return array( 'success' => true );
    }

    /**
     * Validate field type
     *
     * @param mixed  $value The value to validate
     * @param string $type The field type
     * @return bool
     */
    private static function validate_field_type( $value, $type ) {
        switch ( $type ) {
            case 'email':
                return is_email( $value );
            case 'url':
                return filter_var( $value, FILTER_VALIDATE_URL );
            case 'number':
                return is_numeric( $value );
            case 'phone':
                return preg_match( '/^[\d\s\-\+\(\)]+$/', $value );
            default:
                return true;
        }
    }

    /**
     * Save form submission to database
     *
     * @param string $form_id The form ID
     * @param array  $fields The form fields
     * @return int
     */
    private static function save_submission( $form_id, array $fields ) {
        global $wpdb;

        // Create submissions table if it doesn't exist
        self::create_submissions_table();

        $data = array(
            'form_id'     => $form_id,
            'fields'      => wp_json_encode( $fields ),
            'user_agent'  => sanitize_text_field( $_SERVER['HTTP_USER_AGENT'] ),
            'ip_address'  => sanitize_text_field( self::get_client_ip() ),
            'created_at'  => current_time( 'mysql' ),
        );

        $wpdb->insert(
            $wpdb->prefix . 'provice_pb_submissions',
            $data,
            array( '%s', '%s', '%s', '%s', '%s' )
        );

        return $wpdb->insert_id;
    }

    /**
     * Create submissions table
     */
    private static function create_submissions_table() {
        global $wpdb;

        $table_name = $wpdb->prefix . 'provice_pb_submissions';
        $charset_collate = $wpdb->get_charset_collate();

        if ( $wpdb->get_var( "SHOW TABLES LIKE '$table_name'" ) !== $table_name ) {
            $sql = "CREATE TABLE $table_name (
                id BIGINT(20) NOT NULL AUTO_INCREMENT,
                form_id VARCHAR(255) NOT NULL,
                fields LONGTEXT NOT NULL,
                user_agent VARCHAR(255),
                ip_address VARCHAR(45),
                created_at DATETIME DEFAULT CURRENT_TIMESTAMP,
                PRIMARY KEY (id),
                INDEX (form_id),
                INDEX (created_at)
            ) $charset_collate;";

            require_once ABSPATH . 'wp-admin/includes/upgrade.php';
            dbDelta( $sql );
        }
    }

    /**
     * Send submission email
     *
     * @param string $form_id The form ID
     * @param array  $fields The form fields
     */
    private static function send_submission_email( $form_id, array $fields ) {
        $recipient = apply_filters( 'provice_pb_form_email_recipient', get_option( 'admin_email' ), $form_id );

        if ( ! $recipient ) {
            return;
        }

        $subject = apply_filters( 'provice_pb_form_email_subject', 'New Form Submission', $form_id );

        // Build email body
        $body = "New form submission from: $form_id\n\n";
        foreach ( $fields as $field ) {
            $body .= sprintf( "%s: %s\n", $field['name'], $field['value'] );
        }

        $body = apply_filters( 'provice_pb_form_email_body', $body, $form_id, $fields );

        wp_mail( $recipient, $subject, $body );
    }

    /**
     * Get client IP address
     *
     * @return string
     */
    private static function get_client_ip() {
        if ( ! empty( $_SERVER['HTTP_CLIENT_IP'] ) ) {
            $ip = $_SERVER['HTTP_CLIENT_IP'];
        } elseif ( ! empty( $_SERVER['HTTP_X_FORWARDED_FOR'] ) ) {
            $ip = $_SERVER['HTTP_X_FORWARDED_FOR'];
        } else {
            $ip = $_SERVER['REMOTE_ADDR'];
        }

        return sanitize_text_field( $ip );
    }

    /**
     * Handle form submission via AJAX
     */
    public static function handle_form_submission() {
        check_ajax_referer( 'provice_pb_form_nonce', 'nonce' );

        $form_data = isset( $_POST['form_data'] ) ? wp_kses_post_deep( $_POST['form_data'] ) : array();
        $form_id   = isset( $_POST['form_id'] ) ? sanitize_text_field( $_POST['form_id'] ) : '';

        if ( empty( $form_data ) || empty( $form_id ) ) {
            wp_send_json_error( 'Invalid form data' );
        }

        // Process submission
        $submission_id = self::save_submission( $form_id, $form_data );
        self::send_submission_email( $form_id, $form_data );

        do_action( 'provice_pb_form_submitted', $form_id, $form_data, $submission_id );

        wp_send_json_success( array(
            'submission_id' => $submission_id,
            'message'       => 'Form submitted successfully',
        ) );
    }
}

// Initialize
Provice_PB_Advanced_Forms::init();
