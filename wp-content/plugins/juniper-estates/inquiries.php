<?php

defined( 'ABSPATH' ) || exit;

add_action( 'template_redirect', function () {
    if ( ! is_page( 'contact' ) ) {
        return;
    }
    nocache_headers();
    if ( 'POST' !== ( $_SERVER['REQUEST_METHOD'] ?? '' ) || ! isset( $_POST['juniper_inquiry'] ) ) {
        return;
    }

    $fields = array( 'name' => '', 'email' => '', 'interest' => '', 'message' => '' );
    $submission = isset( $_POST['juniper_fields'] ) && is_array( $_POST['juniper_fields'] ) ? $_POST['juniper_fields'] : array();
    foreach ( $fields as $key => $unused ) {
        $raw = $submission[ $key ] ?? '';
        if ( is_string( $raw ) ) {
            $raw = wp_unslash( $raw );
            $fields[ $key ] = 'message' === $key ? sanitize_textarea_field( $raw ) : sanitize_text_field( $raw );
        }
    }
    $nonce = $_POST['juniper_nonce'] ?? '';
    $errors = array();
    if ( ! is_string( $nonce ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $nonce ) ), 'juniper_send_inquiry' ) ) {
        $errors['form'] = 'This form expired. Review your information and submit it again.';
    }
    if ( '' === $fields['name'] || mb_strlen( $fields['name'] ) > 100 ) {
        $errors['name'] = 'Enter a name of 100 characters or fewer.';
    }
    if ( ! is_email( $fields['email'] ) || mb_strlen( $fields['email'] ) > 254 ) {
        $errors['email'] = 'Enter a valid email address.';
    }
    if ( mb_strlen( $fields['interest'] ) > 150 ) {
        $errors['interest'] = 'Enter a property or topic of 150 characters or fewer.';
    }
    if ( '' === $fields['message'] || mb_strlen( $fields['message'] ) > 3000 ) {
        $errors['message'] = 'Enter a message of 3,000 characters or fewer.';
    }

    if ( ! $errors && empty( $_POST['juniper_company'] ) ) {
        $inquiry = wp_insert_post( wp_slash( array(
            'post_type' => 'js_inquiry',
            'post_status' => 'private',
            'post_title' => 'Inquiry from ' . $fields['name'],
            'post_content' => "Name: {$fields['name']}\nEmail: {$fields['email']}\nTopic: {$fields['interest']}\n\n{$fields['message']}",
        ) ), true );
        if ( is_wp_error( $inquiry ) ) {
            $errors['form'] = 'Your inquiry could not be saved. Please try again.';
        }
    }
    if ( ! $errors ) {
        wp_safe_redirect( juniper_page_url( 'contact', array( 'sent' => '1' ) ) . '#inquiry', 303 );
        exit;
    }

    $GLOBALS['juniper_contact_response'] = array( 'fields' => $fields, 'errors' => $errors );
} );

add_shortcode( 'juniper_contact', function () {
    $response = $GLOBALS['juniper_contact_response'] ?? array( 'fields' => array(), 'errors' => array() );
    $errors = $response['errors'];
    $interest = $_GET['property'] ?? '';
    $interest = is_string( $interest ) ? sanitize_title( wp_unslash( $interest ) ) : '';
    $property = $interest ? get_page_by_path( $interest, OBJECT, 'js_property' ) : null;
    $property_title = $property && 'publish' === $property->post_status ? get_the_title( $property ) : '';
    $fields = wp_parse_args( $response['fields'], array( 'name' => '', 'email' => '', 'interest' => $property_title, 'message' => '' ) );
    $labels = array( 'name' => 'Full name', 'email' => 'Email address', 'interest' => 'Property or topic', 'message' => 'Message' );
    $limits = array( 'name' => 100, 'email' => 254, 'interest' => 150, 'message' => 3000 );
    $sent = '1' === ( $_GET['sent'] ?? '' );
    ob_start();
    ?>
    <div id="inquiry" class="inquiry"<?php if ( $sent || $errors ) : ?> data-form-feedback tabindex="-1"<?php endif; ?>>
        <?php if ( $sent ) : ?>
            <div class="form-message" role="status">
                <h2>Inquiry received</h2>
                <p>Your message was saved in this demo.</p>
                <a href="<?php echo esc_url( juniper_page_url( 'properties' ) ); ?>">Return to properties</a>
            </div>
        <?php else : ?>
            <?php if ( $errors ) : ?>
                <div class="form-message form-message--error" role="alert">
                    <p><strong>Please review your inquiry.</strong></p>
                    <ul>
                        <?php foreach ( $errors as $key => $error ) : ?>
                            <li><?php
                            if ( isset( $labels[ $key ] ) ) {
                                printf( '<a href="#inquiry-%s">%s</a>', esc_attr( $key ), esc_html( $error ) );
                            } else {
                                echo esc_html( $error );
                            }
                            ?></li>
                        <?php endforeach; ?>
                    </ul>
                </div>
            <?php endif; ?>
            <form class="inquiry-form" method="post" action="<?php echo esc_url( juniper_page_url( 'contact' ) . '#inquiry' ); ?>">
                <?php wp_nonce_field( 'juniper_send_inquiry', 'juniper_nonce', false ); ?>
                <input type="hidden" name="juniper_inquiry" value="1">
                <div class="inquiry-form__guard" aria-hidden="true" hidden>
                    <label for="inquiry-company">Leave blank</label>
                    <input id="inquiry-company" name="juniper_company" type="text" tabindex="-1" autocomplete="off">
                </div>
                <?php foreach ( $labels as $key => $label ) :
                    $required = 'interest' !== $key;
                    $error = $errors[ $key ] ?? '';
                    $attributes = ' id="inquiry-' . esc_attr( $key ) . '" name="juniper_fields[' . esc_attr( $key ) . ']" maxlength="' . esc_attr( $limits[ $key ] ) . '"';
                    $attributes .= $required ? ' required' : '';
                    $attributes .= $error ? ' aria-invalid="true" aria-describedby="inquiry-' . esc_attr( $key ) . '-error"' : '';
                    ?>
                    <div class="inquiry-form__field">
                        <label for="inquiry-<?php echo esc_attr( $key ); ?>"><?php echo esc_html( $label ); ?><?php if ( ! $required ) : ?> <span>(optional)</span><?php endif; ?></label>
                        <?php if ( 'message' === $key ) : ?>
                            <textarea rows="5"<?php echo $attributes; ?>><?php echo esc_textarea( $fields[ $key ] ); ?></textarea>
                        <?php else :
                            $autocomplete = 'interest' === $key ? 'off' : $key;
                            ?>
                            <input type="<?php echo 'email' === $key ? 'email' : 'text'; ?>" value="<?php echo esc_attr( $fields[ $key ] ); ?>" autocomplete="<?php echo esc_attr( $autocomplete ); ?>"<?php echo $attributes; ?>>
                        <?php endif; ?>
                        <?php if ( $error ) : ?>
                            <p class="field-error" id="inquiry-<?php echo esc_attr( $key ); ?>-error"><?php echo esc_html( $error ); ?></p>
                        <?php endif; ?>
                    </div>
                <?php endforeach; ?>
                <p class="inquiry-form__note">This demo stores your inquiry in WordPress. See the <a href="<?php echo esc_url( juniper_page_url( 'privacy' ) ); ?>">privacy notice</a>.</p>
                <button class="js-button js-button--green" type="submit">Send inquiry <span aria-hidden="true">↗</span></button>
            </form>
        <?php endif; ?>
    </div>
    <?php
    return ob_get_clean();
} );
