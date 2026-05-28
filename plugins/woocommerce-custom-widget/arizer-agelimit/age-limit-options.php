<div class="wrap">
	 <div id="agelimit_notice" class="notice" style="display:none;">
      <p><?php _e( 'Record added successfully!', 'agelimit' ); ?></p>
  </div>
    <h1 class="wp-heading-inline">Age Limit Settings</h1>
    <div id="azagelimit" class="tablenav">
    	<form method="post" action="options.php" id="age_limit_form">
    		<input type="hidden" name="action" value="agelimitsave"/>
			<?php 
			$countryall['allcountries'] = 'All Countries';
			$option_name = 'age_limit' ;
			$agelimitObject = get_option($option_name);
			$agelimitObject = @unserialize($agelimitObject);
			$country_arr = array();
			foreach ($agelimitObject as $countrykey => $stateValue) {
			$country_arr[] = $countrykey;

			}
			//print_r($country_arr);
			if(in_array($default_country, $country_arr)){
				$states['reststates'] = 'Rest of the states';
			}else{
				$states['allstates'] = 'All states';
			}
			
			global $woocommerce;
			$countries_obj   = new WC_Countries();
			$countries   = $countries_obj->__get('countries');
			if($countries){$countryall += $countries; }
			$default_country = $countries_obj->get_base_country();
			$default_county_states = $countries_obj->get_states( $default_country );
			if($states){
		        $states ;
		    }
			
			
			?>
			<div id="age_limit_countries_field" class="col-md-4">
				<label><strong>Select country</strong></label>
				<?php woocommerce_form_field('age_limit_country', array('type' => 'select', 'class' => array('chzn-drop', 'select'),
				'options' => $countryall));?>
			</div>
			<div id="age_limit_state_field" class="col-md-4">
				<label><strong>Select state</strong></label>
				<?php woocommerce_form_field('age_limit_state', array('type' => 'select','class' => array('chzn-drop' ,'select'), 
				'options' => $states));?>
			</div>

			<div id="age_limit_age_field" class="col-md-4">
				<label><strong>Age Limit</strong></label>
				<p class="form-row">
					<input type="number" name="age" value="" id="age_limit_age" required="" data-mask="31/12/9999"/>
				</p>
			</div>
			<div class="col-md-4 age_limit_row_add">
				<p class="form-row">
					<input type="submit" class="button-primary" name="submit" value="Add"/>
				</p>
			</div>
		</form>
		<table id="age_limit_table" class="widefat">
			<?php 
			$option_name = 'age_limit' ;
			$data = get_option( $option_name );
			$data = @unserialize("$data");
			
			?>
			<thead>
				<tr>
					<th width="40%">Country</th>
					<th width="40%">State</th>
					<th width="20%">Age</th>
					<th></th>
				</tr>
			</thead>
			<tbody class="age_limit_list">
				<?php if($data) {
						foreach ($data as $key=>$value) { 
							foreach ($value as $skey => $svalue) {
				?>
				<tr>
					<td><?php if($key == 'allcountries'){ echo 'All Countries';}else{ echo WC()->countries->countries[$key];}?></td>
					<td><?php if($skey == 'allstates'){ echo 'All States';}elseif ($skey == 'reststates') {echo 'Rest of the states';}else{echo WC()->countries->states[$key][$skey];}?></td>
					<td><?php echo $svalue['age']; ?></td>
					<td><form id="agelimit<?php echo $key.$skey; ?>"> 
						<input type="hidden" name="action" value="agelimitdelete">
						<input type="hidden" name="country" value="<?php echo $key;?>">
						<input type="hidden" name="state" value="<?php echo $skey;?>">
						<button class="agelimit_delete button" type='button' >Delete</button>
					</form>
				</td>				
				</tr>
			<?php } } }?>
			</tbody>
		</table>
	</div>
