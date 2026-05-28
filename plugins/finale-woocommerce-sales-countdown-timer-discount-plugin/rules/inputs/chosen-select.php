<?php

#[AllowDynamicProperties]
class WCCT_Input_Chosen_Select {

	public function __construct() {
		// vars
		$this->type     = 'Chosen_Select';
		$this->defaults = array(
			'multiple'      => 0,
			'allow_null'    => 0,
			'choices'       => array(),
			'default_value' => array(),
			'class'         => '',
		);
	}

	public function render( $field, $value = null ) {
		$field = array_merge( $this->defaults, $field );
		if ( ! isset( $field['id'] ) ) {
			$field['id'] = sanitize_title( $field['id'] );
		}

		$current = $value ? $value : array();
		$choices = $field['choices'];
		?>

        <select id="<?php echo $field['id']; ?>" name="<?php echo $field['name']; ?>[]" class="chosen_select <?php echo esc_attr( $field['class'] ); ?>" multiple="multiple" data-placeholder="<?php echo( isset( $field['placeholder'] ) ? $field['placeholder'] : __( 'Search...', 'finale-woocommerce-sales-countdown-timer-discount-plugin' ) ); ?>">
			<?php
			foreach ( $choices as $choice => $title ) {
				$selected = in_array( $choice, $current );
				/* Simplior Edit - START
				echo '<option value="' . esc_attr( $choice ) . '" ' . selected( $selected, true, false ) . '>' . esc_html( $title ) . '</option>'; */
				
				$term = get_term_by('id', $choice, 'product_cat', 'ARRAY_A');
				if($term['parent'] > 0)
				{
					$cat_name = get_term_by('id', $term['parent'], 'product_cat', 'ARRAY_A');
					echo '<option value="' . esc_attr( $choice ) . '" ' . selected( $selected, true, false ) . '>  <b>'.$cat_name['name'].'</b>  - ' . esc_html( $title ) .'</option>';
				} else {
					echo '<option value="' . esc_attr( $choice ) . '" ' . selected( $selected, true, false ) . '>' . esc_html( $title ) .'</option>';
				}
				/* CWS Edit - END */

			}
			?>
        </select>

		<?php
	}

}

?>
