<div class="wrap">
<h1>BOGO Settings page</h1>
<?php 
if($_POST){
	$keys = array('bogo_popup_msg', 'bogo_cart_msg');
	foreach($keys as $id=>$value){

	$option_name = $value;

	$new_value = $_POST[$value];

	if ( get_option( $option_name ) !== false ) {

	// The option already exists, so we just update it.
	update_option( $option_name, $new_value );

	} else {

	// The option hasn't been added yet. We'll add it with $autoload set to 'no'.
	$deprecated = null;
	$autoload = 'no';
	add_option( $option_name, $new_value, $deprecated, $autoload );
	}
}
echo '<div class="notice notice-success"><p>Successfully saved BOGO settings.</p></div>';
}
?>
<form method="post" action="">
    <?php settings_fields( 'bogo_settings_options' ); ?>
    <?php do_settings_sections( 'bogo_settings_options' ); ?>
    <table class="form-table">
        <tr valign="top">
        <th scope="row">Popup Message</th>
        <td><input type="text" name="bogo_popup_msg" value="<?php echo esc_attr( get_option('bogo_popup_msg') ); ?>" placeholder="Please enter bogo popup message.." style="min-width:300px;" /></td>
        </tr>
         
        <tr valign="top">
        <th scope="row">Bogo Cart Message</th>
        <td><input type="text" name="bogo_cart_msg" value="<?php echo esc_attr( get_option('bogo_cart_msg') ); ?>" placeholder="Please enter cart message.."/ style="min-width:300px;" /></td>
        </tr>
        
        <!-- <tr valign="top">
        <th scope="row">Options, Etc.</th>
        <td><input type="text" name="option_etc" value="<?php echo esc_attr( get_option('option_etc') ); ?>" /></td>
        </tr> -->
    </table>
    
    <?php submit_button(); ?>

</form>
</div>