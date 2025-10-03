<div class="aypq-consent" id="aypq-consent">
    <div class="aypq-consent__message">
        <?php echo esc_html__( 'This site collects certain personal information related to location, login credentials, and forms. For more details, please consult our ', THEME_DOMAIN ) . lcfirst( get_the_privacy_policy_link() ); ?>.
    </div>
    <div class="aypq-consent__buttons">
        <a href="#" class="aypq-consent__button" data-action="accept"><?php esc_html_e( 'I accept', THEME_DOMAIN ); ?></a>
        <a href="#" class="aypq-consent__button" data-action="deny"><?php esc_html_e( 'I decline', THEME_DOMAIN ); ?></a>
    </div>
</div>