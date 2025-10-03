<?php 
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
global $product;
$url = urlencode( get_permalink() );
$title = urlencode( get_the_title() );
?>
<div class="aypq-share">
    <a href="#" id="aypq-share-label" class="aypq-share__label"><?php esc_html_e( 'Share', THEME_DOMAIN ); ?></a>
    <ul id="aypq-share-list" class="aypq-share__list">
        <li>
            <a href="https://www.facebook.com/sharer/sharer.php?u=<?php echo $url; ?>" class="aypq-share__item aypq-share__item--facebook" aria-label="Facebook" target="_blank"></a>
        </li>
        <li>
            <a href="https://x.com/intent/tweet?url=<?php echo $url; ?>&text=<?php echo $title; ?>" class="aypq-share__item aypq-share__item--x" aria-label="X" target="_blank"></a>
        </li>
        <li>
            <a href="http://pinterest.com/pin/create/button/?url=<?php echo $url; ?>&description=<?php echo $title; ?>" class="aypq-share__item aypq-share__item--pinterest" aria-label="Pinterest" target="_blank"></a>
        </li>
    </ul>
</div>