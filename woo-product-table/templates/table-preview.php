<?php
$wpt_preview_post_id = get_queried_object_id();
if ( empty( $wpt_preview_post_id ) && ! empty( $_GET['wpt_table_id'] ) ) {
    $wpt_preview_post_id = absint( $_GET['wpt_table_id'] );
}
$is_embed_preview    = ! empty( $_GET['wpt_embed_preview'] ) && is_user_logged_in() && ( $wpt_preview_post_id ? current_user_can( 'edit_post', $wpt_preview_post_id ) : current_user_can( 'edit_wpt_product_tables' ) );
if ( $is_embed_preview ) {
    show_admin_bar( false );
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
        <style id="wpt-wpt-page">
            body.wpt-table-preview-body div#page {
                padding: 20px;
            }
            .wpt-preview-title h2.wpt-preview-heading {
                font-size: 38px;
                
            }            
            .wpt-preview-title{
                border-bottom: 2px solid #ddd;
                padding-bottom: 15px;
                margin-bottom: 17px;
            }
            .wpt-preview-shortcode-input{
                width: 500px;
                max-width: 100%;
            }
            <?php if ( $is_embed_preview ) : ?>
            html { margin-top: 0 !important; }
            body.wpt-table-preview-body { background: #ffffff !important; margin: 0 !important; }
            body.wpt-table-preview-body div#page { padding: 16px 20px !important; }
            body.wpt-table-embed-preview .wpt_edit_table { display: none !important; }
            <?php endif; ?>
        </style>
	<?php wp_head(); ?>
</head>

<body <?php body_class( $is_embed_preview ? 'wpt-table-preview-body wpt-table-embed-preview' : 'wpt-table-preview-body' ); ?>>
<?php wp_body_open(); ?>

    <a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( 'Skip to content', 'woo-product-table' ); ?></a>
<div id="page" class="hfeed site wpt-fullwidth">
<?php
    $id = ! empty( $wpt_preview_post_id ) ? absint( $wpt_preview_post_id ) : get_the_ID();
    $title = $id ? get_the_title( $id ) : '';

    if ( ! $is_embed_preview ) :
    ?>
    <div class="wpt-preview-title">
        <h2 class="wpt-preview-heading"><?php echo esc_html( $title ); ?></h2>

        <?php if( is_user_logged_in() ){ ?>
            <b><?php echo esc_html__( 'Shortcode', 'woo-product-table' ); ?></b><br>
            <input 
            class="wpt-preview-shortcode-input" 
            type="text" 
            value="<?php echo esc_attr( "[Product_Table id='{$id}'  name='{$title}']" ); ?>"
            readonly="readonly"
            >    
            
        <?php } ?>
        <span class="preview_info">
            <?php echo esc_html__('For perfect view paste shortcode on a page.', 'woo-product-table');?>
        </span>
        </div>  

    <?php
    endif;

    if ( $id ) {
        $preview_attr = ! empty( $_GET['wpt_live_preview'] ) ? " preview_mode='1'" : '';
        echo do_shortcode( "[Product_Table id='{$id}'{$preview_attr}]" );
    }

    if ( $is_embed_preview && $id ) :
    ?>
    <script>
    if ( window.parent && window.parent !== window ) {
        try {
            window.parent.postMessage( { type: 'wptLivePreviewReady', tableId: <?php echo (int) $id; ?> }, window.location.origin );
        } catch (err) {}
    }
    </script>
    <?php
    endif;

wp_footer(); 
?>
    </div><!-- #page -->
</body>
</html>
