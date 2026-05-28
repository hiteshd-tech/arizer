<?php
	$geo = get_post_meta( $post->ID, "geo", true );

	$regions = array(
		array(
			"value" => "",
			"label" => "Any"
		),
		array(
			"value" => "CA",
			"label" => "Canada"
		),
		array(
			"value" => "US",
			"label" => "United States"
		),
		array(
			"value" => "REST",
			"label" => "Rest of the World"
		)
	);
?>
<table class="form-table" >
	<tbody>
		<tr>
			<th>
				<label for="bogo-geo" >Select Region to apply BOGO</label>
			</th>
			<td>
				<select name="geo" id="bogo-geo" >
				<?php 
					foreach( $regions as $region ) : 
						printf( 
							"<option value='%s' %s>%s</option>",
							$region["value"],
							selected( $geo, $region["value"], false ),
							$region["label"]
						);
					endforeach; 
				?>
				</select>
				<?php if( !class_exists( "Aelia\WC\IP2Location" ) ) : echo "<br><span class='description' >Geolocations Class is missing ( Aelia\WC\IP2Location )</span>"; endif;?>
			</td>
		</tr>
	</tbody>
</table>
<input type="hidden" name="bogo_metabox" value="yes" />