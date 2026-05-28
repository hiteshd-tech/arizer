<?php


include_once('functions.php');


/**
 * @property false|string page
 */
class JEM_export_pro {
	

	private $objects = array();
	private $my_errors = "";
	private $settings;

    private $message =  "";
    /**
     * JEM_export_pro constructor.
     */
    public function __construct(){
		add_action( 'admin_menu', array( $this, 'add_to_menu' ) );

		//handles the post form for the labels
		add_action('admin_post_update_labels', array( &$this, 'update_labels'));
		add_action('admin_enqueue_scripts', array( &$this, 'load_scripts'));
		add_action('admin_post_export_data', array( &$this, 'export_data'));
		add_action('admin_post_save_defaults', array( &$this, 'save_defaults'));
		add_action('admin_post_update_schedule', array( &$this, 'update_schedule'));
		add_action('admin_post_update_meta', array( &$this, 'update_meta'));

		//handles the form post for the SETTINGS
		add_action('admin_post_save_settings', array( &$this, 'save_settings'));

        global $jem_export_pro_globals;

        //load the entities
        $entities = $jem_export_pro_globals['entities'];

        foreach($entities as $entity){
            //create the object
            $ent = new $entity;
            //stick it in an array
            $this->objects[$ent->id] = $ent;
        }


		
		//get the settings
		$this->settings = jemxp_get_settings();
		
		//create the error object
		$this->my_errors = new WP_Error();
	}
	
	
	/**
	 * Load up the stuff we need!
	 */
	public function load_scripts(){
		wp_enqueue_script('jquery-ui-datepicker');
		wp_enqueue_style('jquery-ui-datepicker');
		
	}
	

	/**
	 * This puts us on the woo menu
	 */
	public function add_to_menu() {

        //instantiate all the objects - we do it here as this gets called AFTER
        //woocommerce is loaded.


		
		$this->page = add_submenu_page(
			'woocommerce',
			__( 'WooCommerce Order Export and More', JEM_XPRO_DOMAIN ),
			__( 'Order Export + PRO', JEM_XPRO_DOMAIN ),
			'manage_woocommerce',
			'JEM_EXPORT_MENU',
			array( $this, 'render_settings' )
		);

		//****************************************************
		// Used to be in construct - moved here so it ONLY 
		// gets called if Pro version not loaded
		//*****************************************************
		

	}


	/**
	 * This renders the main page for the plugin - all the front-end fun happens here!!
	 */
	public function render_settings(){

		


		//get the main tab
		$tab = isset($_REQUEST['tab']) ? $_REQUEST['tab'] : "export";
		
		//get the sub-tab
		$subTab = isset($_REQUEST['sub-tab']) ? $_REQUEST['sub-tab'] : "fields";
		
		//are we editing an entity? if not default to Product
		$entity = isset($_REQUEST['entity']) ? $_REQUEST['entity'] : "Product";
		
		//set the active tabs to blank
		$export_active = "";
		$settings_active = "";
		$archive_active = "";
		$meta_active = "";
		
		
		//get the tab data for this tab
		switch($tab) {
			case 'settings':
				$content = $this->generate_settings_tab($subTab);
				$settings_active = "nav-tab-active";
				break;
		
			case 'archive':
				$content = $this->generate_archive_tab($subTab);
				$archive_active = "nav-tab-active";
				break;

			//shows the meta tabe
			case 'meta':
				$content = $this->generate_meta_tab($subTab);
				$meta_active = "nav-tab-active";
				break;

				//default to export
			default:
				$content = $this->generate_export_tab($subTab);
				$export_active = 'nav-tab-active';
				break;
					
		
		}
		
		
		//The basic html for our page
		
		
		//check if we have a message

		
		$html = '<div class="wrap">
					<h2>WooCommerce Order Export and More PRO </h2>' . $this->print_admin_messages() . '


					<div id="jem-content">
					<h2 class="nav-tab-wrapper">
						<a data-tab-id="export" class="nav-tab ' . $export_active . '" href="admin.php?page=JEM_EXPORT_MENU&amp;tab=export-data"">Export Data</a>
						<a data-tab-id="archive" class="nav-tab ' . $archive_active . '" href="admin.php?page=JEM_EXPORT_MENU&amp;tab=archive">Archives</a>
						<a data-tab-id="setting" class="nav-tab ' . $settings_active . '" href="admin.php?page=JEM_EXPORT_MENU&amp;tab=settings">Settings</a>
						<a data-tab-id="meta" class="nav-tab ' . $meta_active . '" href="admin.php?page=JEM_EXPORT_MENU&amp;tab=meta">Meta Viewer</a>
					</h2>
					</div>
			
				</div>';
		
		
		//add on the content for this specific tab and voila we are off to the races...
		$html = $html .  $content;
		echo $html;
		
		
		//now add in the jscript to select the approriate entity, tab & sub-tab & entity
		$html =  '
			<div class="hidden" style="display: none;" id="current-tab">' . $tab . '</div>
			<div class="hidden" style="display: none;" id="current-sub-tab">' . $subTab . '</div>
			<div class="hidden" style="display: none;" id="current-entity">' . $entity . '</div>
					<script>
				tab = "' . $tab . '";
				subTab = "' . $subTab . '";
			</script>
		';
		
		echo $html;
	}
	
	/**
	 * This generates the screen for the export tab
	 */
	function generate_export_tab($subTab){

		//the wrapper
		$ret = '<div id="jem-export-post" class="wrap">';
		
		//First create the list of entities you can export....
		
		$ret .= $this->generate_entity_list();
				
				
				
		//create the vertical tabs
		$ret .= '
<div id="export-tabs" class="postbox">

	<div class="jem-vert-header">
		<h3 class="hndle" id="entity-type-title">Title goes Here</h3>
	</div>

  <div class="vert-tabs-container">
				

	<div class="jemex-panel-wrap">			
		<ul class="jemex-vert-tabs">
		  <li><a href="#field-tab" id="vert-field-tab" class="dashicons-before dashicons-media-spreadsheet">Fields</a></li>
		  <li><a href="#filters-tab" id="vert-filter-tab"  class="dashicons-before dashicons-filter">Filters</a></li>
		  <li><a href="#labels-tab" id="vert-label-tab" class="dashicons-before dashicons-tag">Labels</a></li>
		  <li><a href="#scheduled-tab" id="vert-scheduled-tab" class="dashicons-before dashicons-clock">Scheduled</a></li>
				</ul>
		<div id="field-tab" class="jemex-panel">
		<div class="jemex-inner-panel">
		' . $this->generate_fields_tab() . '
		</div>
		</div>
				<div id="filters-tab" class="jemex-panel">
		<div class="jemex-inner-panel">
		' . $this->generate_filters_tab() . '
		</div>
		</div>
		<div id="labels-tab" class="jemex-panel">
		<div class="jemex-inner-panel">
				' . $this->generate_labels_tab() . '
		</div>
		</div>
		<div id="scheduled-tab" class="jemex-panel">
		<div class="jemex-inner-panel">
				' . $this->generate_scheduled_tab() . '
		</div>
		</div>
						</div>
			
  </div>				

			</div>
</div> <!-- end wrap -->
				';
		
		return $ret;
	}
	

	/**
	 * This generates the screen for the settings - HORIZONTAL tabs
	 */
	function generate_settings_tab($subTab){
		
		
		//Trying out output buffering
		ob_start();
				
		include_once('templates/tab-settings.php');
		
		$html = ob_get_clean();
		
		
		return $html;

		
	}
	
	/**
	 * This generates the screen for the ARCHIVE - HORIZONTAL tabs
	 */
	function generate_archive_tab($subTab){
		
		
		//Trying out output buffering
		ob_start();
				
		include_once('templates/archive.php');
		
		$html = ob_get_clean();
		
		
		return $html;

		
	}

	/**
	 * This generates the screen for the META VIEWER- HORIZONTAL tabs
	 */
	function generate_meta_tab($subTab){

        //ok so lets get the meta data for this id
        $meta_id = isset($_REQUEST['meta-id']) ? $_REQUEST['meta-id'] : "";
        $meta_type = isset($_REQUEST['meta-type']) ? $_REQUEST['meta-type'] : "";


        $meta_data = get_post_meta($meta_id);

        //if it's empty then set a message
        if(count($meta_data) == 0){
            $this->message = __("No meta data found for this item", JEM_XPRO_DOMAIN);
        }

        $html = "";
        $line_item_html = "";
		//*******************
        //Is it a product?
        //*******************
        if($meta_type== "product"){
            //loop thru and display
            $html .= "<h2>Product Meta</h2>";

            foreach($meta_data as $meta_name => $val){

                if( count( maybe_unserialize( $val ) ) == 1 ){
                    $val = $val[0];

                }

                $val = maybe_unserialize( $val );

                //is the val an array?
                if(is_array($val)){
                    $html .= "<TR><TD style='width: 20%;'>{$meta_name}</TD><TD></TD></TR>";

                    foreach($val as $child_name => $child_val){
                        $html .= "<TR><TD>{$child_name}</TD><TD></TD></TR>";
                        //get it in a nice format
                        if(is_array(maybe_unserialize($child_val)) && count(maybe_unserialize($child_val)) == 1){
                            $child_val = $child_val[0];
                        }

                        maybe_unserialize($child_val);

                        //possible for children to be arrays as well!!!
                        if(is_array($child_val)){
                            foreach($child_val as $grandchild_name => $grandchild_val){
                                $html .= "<TR><TD>---{$grandchild_name}</TD><TD>{$grandchild_val}</TD></TR>";
                            }
                        } else {
                            $html .= "<TR><TD>---{$child_name}</TD><TD>{$child_val}</TD></TR>";

                        }

                    }
                } else {
                    $html .= "<TR><TD style='width: 20%;'>{$meta_name}</TD><TD>{$val}</TD></TR>";

                }

            }
        }

        //Is it an order?
        if($meta_type == "order"){
            //we need to get the meta and item meta

            //first Order Meta
            $html .= "<h2>Order Meta</h2>";

            $html .= jemxp_explode_meta_to_html($meta_data);

            //now we need to iterate thru the line items
            global $wpdb;

            $line_item_html = "<h2>Order Line Item Meta</h2>";
            $order_items_sql = $wpdb->prepare( "SELECT `order_item_id` as id, `order_item_name` as name, `order_item_type` as type FROM `" . $wpdb->prefix . "woocommerce_order_items` WHERE `order_id` = %d", $meta_id );
            if( $order_items = $wpdb->get_results( $order_items_sql ) ) {
                foreach( $order_items as $key => $order_item ) {
                    $order_itemmeta_sql = $wpdb->prepare( "SELECT `meta_key`, `meta_value` FROM `" . $wpdb->prefix . "woocommerce_order_itemmeta` AS order_itemmeta WHERE `order_item_id` = %d ORDER BY `order_itemmeta`.`meta_key` ASC", $order_item->id );
                    $order_items[$key]->meta =  $wpdb->get_results( $order_itemmeta_sql );
                }


                //ok we should now have a nice set of items/meta, meta
                foreach($order_items as $item){
                    $line_item_html .= "<TR><TD style='width: 20%;'>{$item->name}</TD><TD>{$item->type}</TD></TR>";

                    //if we have meta for item
                    if( $item->meta ){
                        foreach( $item->meta as $meta_val ){
                            $line_item_html .= "<TR><TD>---{$meta_val->meta_key}</TD><TD>{$meta_val->meta_value}</TD></TR>";

                        }
                    }
                }
            }


        }

		//Trying out output buffering
		ob_start();

		include_once('templates/meta.php');

		$html = ob_get_clean();


		return $html;


	}	/**
	 * This generates the fields screen - VERTICAL tab
	 */
	function generate_fields_tab(){
		//we create a set of divs for each entity
		
		$html = "<p class='instructions'>" . __('Select the fields you would like to export.', JEM_XPRO_DOMAIN) ."</p>";
		$html .= '<a href="javascript:void(0);" id="export-select-all">select all</a>  |';
		$html .= '<a href="javascript:void(0);" id="export-select-none">select none</a>';
		$html .= '<form method="post" id="postform"  action="' . admin_url( "admin-post.php" ) . '?tab=export&sub-tab=fields">';
		
		foreach($this->objects as $object){
			$html .= '<div class="export-fields" id="' . $object->id . '-div" style="display: none;">';
			$html .= '<table><tbody>';
			
			//now loop thru the entities fields
			
			$checkbox_name = 'name="' . $object->id . '_fields[';
			
			
			foreach ($object->fields as $field){
				
				$checked = '';
				//determine if this field should be checked....
				if(isset($this->settings['field_defaults'][$object->id])){
					//OK we have some defaults for this entity, is our field in it?
					if( isset($this->settings['field_defaults'][$object->id][$field['name']]) ) {
						$checked = ' checked';			
					}
				} else {
					//no defaults for this entity so always check
					$checked = ' checked';
				}
				
				//product specific add "ITEM INFO: " to the start of the field name if it is an item field
				if($object->id =="Order" && $field['itemfield'] ==true){
					$name =  "ITEM INFO: " . $field['placeholder'];
				} else {
					$name =  $field['placeholder'];
				}
				
				$html .= '<tr><td><input type="checkbox" ' . $checkbox_name . $field['name'] . ']"' . $checked .' >' . $name . '</input></td></tr>';
			}
			
			$html .= '</tbody></table>';
			
			//if applicable add the meta/attribute boxes
			if($object->id == 'Product' || $object->id == 'Order'){
				
				//if no meta create an empty one
				if(!isset($this->settings['meta'][$object->id])){
					$this->settings['meta'][$object->id] = '';
				}

				if(!isset($this->settings['item_meta'][$object->id])){
					$this->settings['item_meta'][$object->id] = '';
				}

                if(!isset($this->settings['item_product'][$object->id])){
                    $this->settings['item_product'][$object->id] = '';
                }

				if(!isset($this->settings['product'][$object->id])){
					$this->settings['product'][$object->id] = '';
				}


				//Now the custom attributes
				
				if($object->id == "Product"){

					$html .= '<BR><div>';
					$html .= '<h2>Post Meta</h2>';
					$html .= "<p class='instructions'>" . __('Add additional Product Meta data you would like included. ', JEM_XPRO_DOMAIN);
					$html .= "<p><a href='http://jem-products.com/blog/knowledgebase/using-meta-data-viewer/' target='_blank'>" . __('See the documentation for more details', JEM_XPRO_DOMAIN) . "</a></p>";
					$html .= '<textarea name="' . $object->id . '_meta" rows="5" cols="70">' . $this->settings['meta'][$object->id] . '</textarea>';
					$html .= '</div>';

					//if no meta create an empty one
					if(!isset($this->settings['custom'][$object->id])){
						$this->settings['custom'][$object->id] = '';
					}
					
					$html .= '<BR><div>';
					$html .= "<p class='instructions'>" . __('Add custom attributes you would like included. ', JEM_XPRO_DOMAIN) ."</p>";
					$html .= "<p><a href='http://jem-products.com/blog/knowledgebase/using-meta-data-viewer/' target='_blank'>" . __('See the documentation for more details', JEM_XPRO_DOMAIN) . "</a></p>";
					$html .= '<textarea name="Product_custom" rows="5" cols="70">' . $this->settings['custom'][$object->id] . '</textarea>';
					$html .= '</div>';
						
				}

				//If an order add the product and line item meta
				if($object->id == "Order") {
					$html .= '<BR><div>';
					$html .= '<h2>Order Meta Data</h2>';
					$html .= "<p class='instructions'>" . __('Add additional Order meta data you would like included. ', JEM_XPRO_DOMAIN) ."</p>";
					$html .= "<p><a href='http://jem-products.com/blog/knowledgebase/using-meta-data-viewer/' target='_blank'>" . __('See the documentation for more details', JEM_XPRO_DOMAIN) . "</a></p>";
					$html .= '<textarea name="' . $object->id . '_meta" rows="5" cols="70">' . $this->settings['meta'][$object->id] . '</textarea>';
					$html .= '</div>';

					$html .= '<BR><div>';
					$html .= '<h2>Product Meta Data</h2>';
					$html .= "<p class='instructions'>" . __('Add additional Product meta data you would like included. ', JEM_XPRO_DOMAIN) ."</p>";
					$html .= "<p><a href='http://jem-products.com/blog/knowledgebase/using-meta-data-viewer/' target='_blank'>" . __('See the documentation for more details', JEM_XPRO_DOMAIN) . "</a></p>";
					$html .= '<textarea name="' . $object->id . '_product" rows="5" cols="70">' . $this->settings['product'][$object->id] . '</textarea>';
					$html .= '</div>';

					$html .= '<BR><div>';
					$html .= '<h2>Line Item Meta</h2>';
					$html .= "<p class='instructions'>" . __('Add additional Line item meta data you would like included for each line item. ', JEM_XPRO_DOMAIN) ."</p>";
					$html .= "<p><a href='http://jem-products.com/blog/knowledgebase/using-meta-data-viewer/' target='_blank'>" . __('See the documentation for more details', JEM_XPRO_DOMAIN) . "</a></p>";
					$html .= '<textarea name="' . $object->id . '_item_meta" rows="5" cols="70">' . $this->settings['item_meta'][$object->id] . '</textarea>';
					$html .= '</div>';

				}
					
			}
			
			$html .= '</div>';
		}
		
		//now add the submit button
		$html .= '
			<p class="submit">
				<input type="hidden" name="action" value="export_data">
		        <input type="hidden" name="_wp_http_referer" value="' . urlencode( $_SERVER['REQUEST_URI'] ) . '">
				<input type="hidden" id="entity-to-export" name="entity-to-export" value="export_data">
				<input type="hidden" name="filter-override" value="">
		        <input type="submit" class="button-primary"  id="submit-export" value="Export ">
				<input type="submit" class="button-primary jemxp_save_defaults"  id="submit-' . $object->id . '-defaults" value="Save as Deafult">
			</p>
				
		';
		
		
		return $html;
		
		
	}
	
	
	/**
	 * This generates the LABELS screen - VERTICAL tab
	 */
	function generate_labels_tab(){
		//we create a set of divs for each entity
	
		$html = '<form method="post" id="postform" action="' . admin_url( "admin-post.php" ) . '">';
		
		foreach($this->objects as $object){
			$html .= '<div class="export-labels" id="' . $object->id . '-labels-div" style="display: block;">';
			$html .= '<table><tbody>';

			
			//lets get the options for these labels
			$labels = get_option( JEM_XPRO_DOMAIN . '_' . $object->id . '_labels');
			
			//now loop thru the entities fields
				
			$labelbox_name = 'name="' . $object->id . '_labels[';
				
			foreach ($object->fields as $field){

				//do we have a custum label for this one?
				$val = ( isset($labels[ $field['name'] ] ) ) ? $labels[ $field['name'] ] : '';
				
				$html .= '<tr><th><label>' . $field['name'] . '</label><td><input type="text" size="50"' . $labelbox_name . $field['name'] . ']" placeholder="' . $field['placeholder'] . '" value="' . $val .'"></td></tr>';
			}
				
			$html .= '</tbody></table></div>';
				
		}

		$html .= '<input type="hidden" name="entity-being-edited" id="entity-being-edited" value="">';
		$html .= ' <input type="hidden" name="_wp_http_referer" value="' . urlencode( $_SERVER['REQUEST_URI'] ) . '">';
		$html .= '  <input type="hidden" name="action" value="update_labels"> <input type="hidden" name="data" value="update_labels">';
		$html .= '<p class="submit"><input type="submit" value="Save Changes " class="button-primary"></p>';
		$html .= '</form>';
		return $html;
	
	
	}
	

	/**
	 * This generates the FILTERS for the VERTICAL tab
	 */
	function generate_filters_tab(){
		$html = "";

		//we generate a div for each entity

		foreach($this->objects as $object){
			$html .= '<div class="export-filters jemex-order-filters-holder" id="' . $object->id . '-filters-div" style="display: block;">';
			
			
// 			$html .= '
// 				<div class="filter-dates">
// 					<label>
// 				 	' . __('From Date', JEM_XPRO_DOMAIN) . '
// 				 	</label>
// 				 	<input id="order-filter-start-date"  class="jemexp-datepicker">
// 				</div>
// 			';
			

			
			
			$html .= $object->generate_filters();
				
			$html .= '</div>';
			
		}
		

		//now add the submit button
		$html .= '
			<p class="submit">
				<input type="submit" class="button-primary jemex-filter-submit"  id="submit2-export" value="Export ' . $object->id .'">
			</p>';
		
		//we close the form from that is obened in labels
		$html .= '</form>';
		
		return $html;
	}

	
	/**
	 * This generates the SCHEDULED screen - VERTICAL tab
	 */
	function generate_scheduled_tab(){
		
		//we create a set of divs for each entity
	
		$html = '';
		
		foreach($this->objects as $object){
			
			$html .= '<div class="jemex-scheduled export-scheduled" id="' . $object->id . '-scheduled-div" style="display: block;">';
				
			//Is there an export scheduled to run?
			$next = wp_next_scheduled( 'jemexp_run_scheduled_event', array($object->id));
			
			//
			if($next){
				$html .= '<p class="jemex-info-text">Next query will run on: ' . date("Y-m-d H:i:s", $next) . '</p>';
				$html .= '<p class="jemex-info-text">Current time is: ' . date("Y-m-d H:i:s") . '</p>';
				
			} else {
				$html .= "<p class='jemex-info-text'>No {$object->id} queries currently scheduled</p>";	
			}
			
			
			//get the sttengs for this entity
			$settings = get_option(JEM_XPRO_DOMAIN . '_' . $object->id . '_schedule');
			
			//If we don't have any settings, set the defaults
			
			$enabled = isset($settings['enabled'] ) ? $settings['enabled'] : '0';
			$freq = isset($settings['freq']) ? $settings['freq'] : 'daily'; 
			$fields = isset($settings['fields'])  ? $settings['fields'] : 'all';
			$start = isset($settings['start']) ? $settings['start'] : 'now'; 
			$customFreq =isset($settings['custom_time']) ? $settings['custom_time'] : '1440';  
			$when = isset($settings['when']) ? $settings['when'] : date('Y-m-d H:i:s'); 
			$delivery = isset($settings['delivery']) ? $settings['delivery'] : 'archive'; 
			$email = isset($settings['email']) ? $settings['email'] : ''; 
			
			
			$html .= '<form method="post" id="postform" action="' . admin_url( "admin-post.php" ) . '">';
			//lets get any scheduled items
			$event = get_option( JEM_XPRO_DOMAIN . '_' . $object->id . '_scheduled');
			
			//handle nothing schedule
			if(!$event){
				$event = array();
			}
			
			$html .= '<table class="form-table">';
			
			$html .='<tr><td colspan="2" style="padding-left: 0px;"><h3><div class="dashicons dashicons-admin-tools"></div>Basic Settings</h3></td></tr>';
			
			//enabled
			$html .= '<tr><th><label for="enabled">Schedule this export?</label></th>';
			$html .= '<td><select id="enabled" name="enabled">';
			$html .= '<option value="1" ' . $this->isselected($enabled, '1') . '>Yes</option>';
			$html .= '<option value="0" ' . $this->isselected($enabled, '0') .  '>No</option>';
			$html .= '</td</tr>';
			
			//fields
			$html .= '<tr><th><label for="fields">Fields to export</label></th>';
			$html .= '<td>';
			$html .= '<input type="radio" name="fields" value="all" '. $this->ischecked($fields, 'all') . '>All fields<br>';
			$html .= '<input type="radio" name="fields" value="default" '. $this->ischecked($fields, 'default') . '>Saved default fields<br>';
			$html .= '</td</tr>';
			
			//frequency
			$html .= '<tr><th><label for="freq">Frequency</label></th>';
			$html .= '<td>';
			$html .= '<input type="radio" name="freq" value="custom" '. $this->ischecked($freq, 'custom') . ' class="jemxp-every">Every <input type="text" size="6" name="custom_time" value="' . $customFreq .'"> minutes<br>';
			$html .= '<input type="radio" name="freq" value="daily" '. $this->ischecked($freq, 'daily') . ' class="jemxp-not-every">Daily<br>';
			$html .= '<input type="radio" name="freq" value="weekly" '. $this->ischecked($freq, 'weekly') . ' class="jemxp-not-every">Weekly<br>';
			$html .= '<input type="radio" name="freq" value="monthly" '. $this->ischecked($freq, 'monthly') . ' class="jemxp-not-every">Monthly<br>';
			$html .= '</td</tr>';
				
			//Start time
			$html .= '<tr><th><label for="start">Export Start Time</label></th>';
			$html .= '<td>';
			$html .= '<input type="radio" name="start" value="custom" '. $this->ischecked($start, 'custom') . ' class="jemxp-start-time">Starting at <input type="text" size="30" name="when" class="jem-datetimepicker" value="' . $when .'"><br>';
			$html .= '<input type="radio" name="start" value="now" '. $this->ischecked($start, 'now') . ' class="jemxp-not-start-time">Now<br>';
			$html .= '</td</tr>';
			
			//Delivery method
			$html .= '<tr><th><label for="delivery">Delivery Method</label></th>';
			$html .= '<td>';
			$html .= '<input type="radio" name="delivery" value="email" '. $this->ischecked($delivery, 'email') . ' class="jemxp-email">Send via email to <input type="text" size="30" name="email" value="' . $email .'"><br>';
			$html .= '<input type="radio" name="delivery" value="archive" '. $this->ischecked($delivery, 'archive') . ' class="jemxp-not-email">Save in archive<br>';
			$html .= '</td</tr>';
				
			//****************
			// FILTERS
			//****************
			$html .='<tr><td colspan="2" style="padding-left: 0px;"><h3><div class="dashicons dashicons-filter"></div>Filters</h3></td></tr>';
			$html .= '<tr><td colspan="2">';
			$html .= '<div class="jemex-order-filters-holder">';
			
			//Load the scheduled filters into the object
			$object->filters = $settings['filters'];
			//Some items (like datepicker) need a unique ID so we add he entitl
			$prefix = $object->id . '_';
			$html .= $object->generate_filters($prefix);
				
			$html .= '</div></td></tr>';
				
			$html .="</table>";

			$html .= '<input type="hidden" name="entity-being-edited" id="entity-being-edited" value="' . $object->id . '">';
			$html .= ' <input type="hidden" name="_wp_http_referer" value="' . urlencode( $_SERVER['REQUEST_URI'] ) . '">';
			$html .= '  <input type="hidden" name="action" value="update_schedule"> <input type="hidden" name="data" value="update_schedule">';
			$html .= '<p class="submit"><input type="submit" value="Save Schedule " class="button-primary schedule-submit"></p>';
				
			
			$html .= '</form>';
			$html .= '</div>';
				
		}

		
		return $html;
			
	}


    /**
     * Helper function checks if a radio field should be checked or not
     * @return string
     */
	function ischecked($field, $value){
		if($field == $value){
			return 'checked';
		}
	}


    /**
     * Helper function checks if a option field should be checked or not
     * @param string $field
     * @param string $value
     * @return string
     */
	function isselected($field, $value){
		if($field == $value){
			return 'selected';
		}
	}
	
	
	/**
	 * This generates the box with the entity list
	 */
	function generate_entity_list(){

		
		//first lets build the table of entities
		
		//loop thru the entities & build the table rows
 		$html = "";
		foreach($this->objects as $object){
			$id = $object->id;
			
			$html .= '<tr><td width="300px"><input type="radio" id="' . $id . '" value="' . $id . '" name="datatype">';
			$html .= '<label for="' . $id .'">' . $id . '</label></td></tr>';
		}
		
		
		$table = '<table><tbody>' . $html . '</tbody></table>';
		
		$html = '
<div id="export-type" class="postbox">
	<h3 class="hndle">Export Type</h3>
	<div class="inside">
		<p class="instructions">' . __('Select the data type you would like to export.', JEM_XPRO_DOMAIN) . '</p>' . $table . '
		<p class="instructions">Would you like additional Data Types? let us now what you need here: <a href="http://jem-products.com/contact-us/?utm_source=wordpress&utm_medium=moretypes&utm_campaign=wordpress" target="_blank"> CONTACT US</a></p>
	</div>
				
</div>				
		';
		
		
		return $html;
		
	}


	/**
	 * This handles the updates to the labels
	 * It is called automagically from the form post
	 */
	function update_labels(){
		
		//lets update any of the labels!
		//first get the entity we are edting
		$ent = ( isset($_POST['entity-being-edited']) ) ? $_POST['entity-being-edited'] : '';

		if( $ent === '' ){
			//no entity being edited
			wp_redirect( urldecode($_POST['_wp_http_referer']));
		}
		
	
		//the name of the labels
		$nm = $ent . "_labels";
		$labels = ( isset( $_POST[$nm] ) ) ? array_filter( $_POST[$nm] ) : array();
		
		//And update we go
		update_option( JEM_XPRO_DOMAIN . '_' . $ent . '_labels', $labels);
		
		//save the location on the page into the url
		
		$url = add_query_arg(array('tab'=> 'export', 'sub-tab'=>'labels', 'entity'=>$ent), urldecode($_POST['_wp_http_referer']));
		
		
		wp_redirect( $url );
	}
	
	/**
	 * This handles the form post from the settings tab
	 * Called automagically from the admin_post action
	 */
	function save_settings(){
		//ok lets take each field, sanitize it and off we go!
		
		$settings = array();
		$settings['filename'] = sanitize_text_field( $_POST['jemex_export_filename'] );
		
		$settings['encoding'] = sanitize_text_field( $_POST['jemex_encoding'] );
		
		$settings['date_format'] = sanitize_text_field( $_POST['jemex_date_format'] );
		
		$settings['delimiter'] = sanitize_text_field( $_POST['jemex_field_delimiter'] );

		$settings['time_limit'] = sanitize_text_field( $_POST['jemex_time_limit'] );

		$settings['mime_version'] = sanitize_text_field( $_POST['jemex_export_mime_version'] );

		$settings['email_from'] = sanitize_text_field( $_POST['jemex_export_email_from'] );

		$settings['content_type'] = sanitize_text_field( stripcslashes($_POST['jemex_export_content_type'] ) );

		$settings['line_break'] =  stripslashes( $_POST['jemex_export_line_break'] );


		//keep the field defaults if we have any
		if(isset($this->settings['field_defaults'])){
			$settings['field_defaults'] = $this->settings['field_defaults'];
		}
		
		//save them
		update_option(JEM_XPRO_DOMAIN, $settings);
		
		//set the transient
		$this->save_admin_messages(__('Settings Saved.', JEM_XPRO_DOMAIN), 'updated');
		
		//now just goback to settings!
		wp_redirect( urldecode($_POST['_wp_http_referer']));
		return;
		
		
	}

	/**
	 * This handles the form post from the labels tabe for SAVE DEFAULTS
	 * Called automagically from the admin_post action
	 */
	function save_defaults(){
		
		//First lets find what entity we are saving for.
		$ent = ( isset($_POST['entity-to-export']) ) ? $_POST['entity-to-export'] : '';
		
		if( $ent === '' ){
			//no entity - shouldn't get here, but if we do, go back to where we came from!
			wp_redirect( urldecode($_POST['_wp_http_referer']));
			return;
		}
		
		//lets get the fields that have been selected
		$temp = $ent . "_fields";
		
		$defaultFields = array();
		
		if(isset($_POST[$temp])){
			$defaultFields = $_POST[$temp];
		} else {
			//No fields to export so display an error message and return
				
			$this->save_admin_messages(__('You have not selected any fields to save as default', JEM_XPRO_DOMAIN), 'error');
		
			wp_redirect( urldecode($_POST['_wp_http_referer']));
			return;
		}
		
		//OK lets save it in our options		
		$this->settings['field_defaults'][$ent] = $defaultFields;		
		
		//add any meta if we have them
		if(isset($_POST[$ent . '_meta'])){
			$this->settings['meta'][$ent] = $_POST[$ent . '_meta'];
		}

        //add any product if we have them
        if(isset($_POST[$ent . '_product'])){
            $this->settings['product'][$ent] = $_POST[$ent . '_product'];
        }

        //add any item meta if we have them
        if(isset($_POST[$ent . '_item_meta'])){
            $this->settings['item_meta'][$ent] = $_POST[$ent . '_item_meta'];
        }


        //And any custom options
		if(isset($_POST[$ent . '_custom'])){
			$this->settings['custom'][$ent] = $_POST[$ent . '_custom'];
		}
		
		//save them
		update_option(JEM_XPRO_DOMAIN, $this->settings);
	
		
		//set the transient
		$this->save_admin_messages(__('Defaults Updated.', JEM_XPRO_DOMAIN), 'updated');
		
		//now just goback to where we came from - with the addition of the tab/sub-tab
		$url = add_query_arg(array('tab'=> 'export', 'sub-tab'=>'fields', 'entity'=>$ent), urldecode($_POST['_wp_http_referer']));
		
		wp_redirect( urldecode($url));
		return;
	
	
	}	
	
	
	/**
	 * This handles the form post from the labels tabe for UPDATE SCHEDULE
	 * Called automagically from the admin_post action
	 */
	function update_schedule(){
	
		//First lets find what entity we are updating the schedule fpr
		$ent = ( isset($_POST['entity-being-edited']) ) ? $_POST['entity-being-edited'] : '';
	
		if( $ent === '' ){
			//no entity - shouldn't get here, but if we do, go back to where we came from!
			wp_redirect( urldecode($_POST['_wp_http_referer']));
			return;
		}

		//get the entity
		$object = $this->objects[$ent];

		//create the schedule array of the common schedule fields
		$sched = array();
		
		$sched['enabled'] = isset($_POST['enabled'])? $_POST['enabled'] : '0';
		$sched['freq'] = isset($_POST['freq'])? $_POST['freq'] : 'daily';
		$sched['custom_time'] = isset($_POST['custom_time'])? $_POST['custom_time'] : '15'; 
		$sched['fields'] = isset($_POST['fields'])? $_POST['fields'] : 'all';
		
		
		$sched['start'] = isset($_POST['start'])? $_POST['start'] : 'now';
		if($sched['start'] == 'custom'){
			$sched['when'] = isset($_POST['when'])? $_POST['when'] : '';
				
		} else {
			$sched['when'] = '';
		}
		
		$sched['delivery'] = isset($_POST['delivery'])? $_POST['delivery'] : 'archive';
		if($sched['delivery'] == 'email'){
			$sched['email'] = isset($_POST['email'])? $_POST['email'] : '';
				
		} else {
			$sched['email'] = '';
		}
		
	
		//Now lets let each entity extract the settings from the _POST
		//Remember the scheduled filters have the entity as a prefix, which is used by some elements
		$ret = $object->extract_filters($_POST, $object->id . "_");
		
		//did we get an error?
		if($ret != ''){
			$this->save_admin_messages( $ret, 'error');
			
			wp_redirect( urldecode($_POST['_wp_http_referer']));
			return;
				
		}
		
		
		//OK lets save it in our options
		$sched['filters'] = $object->filters;
	
		//save them
		update_option(JEM_XPRO_DOMAIN .'_' . $ent . '_schedule', $sched);
	
	
		//set the transient
		$this->save_admin_messages(__('Schedule Updated.', JEM_XPRO_DOMAIN), 'updated');
	
		
		//Now the fun stuff!! If we are enabled, lets schedule the event!
		if($sched['enabled'] == 1){

			//Calculate the time to run next....
			
			//Gather the data
			
			//FIRST WHEN to run!
			if($sched['start'] == 'custom'){
				$when = strtotime($sched['when']);
			} else {
				$when = time();
			}
			
			
			
			//unschedule any events
			wp_clear_scheduled_hook('jemexp_run_scheduled_event', array($ent));
			
			//custom interval or standard?
			$int = $sched['freq'];
			if($sched['freq'] == 'custom'){
				//our interval is the same name as the entity!!
				$int = $ent;
			}
			
			wp_schedule_event($when, $int, 'jemexp_run_scheduled_event', array($ent));

		
			
		} else {
			//NOT SCHEDULED SO MAKE SURE WE DON"T HAVE ANY
			wp_clear_scheduled_hook('jemexp_run_scheduled_event', array($ent));
		}
		
		
		
		//now just goback to where we came from - with the addition of the tab/sub-tab
		$url = add_query_arg(array('tab'=> 'export', 'sub-tab'=>'schedule', 'entity'=>$ent), urldecode($_POST['_wp_http_referer']));
		
		wp_redirect( urldecode($url));
		return;
	
	
	}

	/**
	 * This handles the form post from from the META VIEWER tab
	 * Called automagically from the admin_post action
	 */
	function update_meta(){


		//if no meta id then just go straight back
		if( !isset($_POST['meta_id']) || $_POST['meta_id'] =="" ){
			wp_redirect( urldecode($_POST['_wp_http_referer']));
			return;
		}

        $id = $_POST['meta_id'];
        $type = $_POST['meta_type'];

        $url = add_query_arg(array('tab'=> 'meta', 'meta-id'=> $id, 'meta-type'=> $type), urldecode($_POST['_wp_http_referer']));
		wp_redirect( urldecode($url));
        return;


	}
	
	
	/**
	 * 
	 * 
	 * 
	 * 
	 * This handles the export of the data
	 * * gets called automagically by the submit of the form
	 */
	function export_data(){
		
		

		//load settings
		$this->settings = jemxp_get_settings();
		
		
		
		$output_fileName = $this->settings['filename'];

		//first get the entity we are exporting
		$ent = ( isset($_POST['entity-to-export']) ) ? $_POST['entity-to-export'] : '';
		
		if( $ent === '' ){
			//no entity being edited
			wp_redirect( urldecode($_POST['_wp_http_referer']));
			return;
		}
		

		//update the referrer with the entity & sub-tab if approp
		
		//Sub tab depnds on which submit buttion was pressed!
		$subTab = ( isset($_POST['filter-override']) ) ? $_POST['filter-override'] : '' ;
		if($subTab != "filters"){
			$subTab = "fields";
		} 
		
		$url = add_query_arg(array('tab'=> 'export', 'sub-tab'=>$subTab, 'entity'=>$ent), urldecode($_POST['_wp_http_referer']));
		
		//if no object redirects
		if(!isset($this->objects[$ent])){

			//hmmmmm no entity exists - something screwey happened!
			wp_redirect( urldecode($url));
			return;
		}

		

		
		
		//get the entity
		$obj = $this->objects[$ent];
		
		//lets get the field list to display and put it in the entity object
		$temp = $ent . "_fields";
		if(isset($_POST[$temp])){
			$fieldsToExport = $_POST[$temp];
			
		} else {
			//No fields to export so display an error message and return
			
			$this->save_admin_messages(__('You have not selected any fields to export', JEM_XPRO_DOMAIN), 'error');
				
			wp_redirect( urldecode($url));
			return;
		}

		$obj->fieldsToExport = $fieldsToExport;

		//if we have it, add in the meta, order product and order product meta
		if(isset($_POST[$ent . '_meta'])){
			$obj->meta = $_POST[$ent . '_meta'];
		}

        if(isset($_POST[$ent . '_product'])){
            $obj->product = $_POST[$ent . '_product'];
        }
        if(isset($_POST[$ent . '_item_meta'])){
            $obj->item_meta = $_POST[$ent . '_item_meta'];
        }


        //if we have it, add in the custom atributes
		if(isset($_POST[$ent . '_custom'])){
			$obj->custom = $_POST[$ent . '_custom'];
		}
		
		//load the user settings into the object
		$obj->settings = $this->settings;
		
		//lets get the appropriate filters for this entity
		$ret = $obj->extract_filters($_POST);
		
		//did we get an error?
		if($ret != ''){
			$this->save_admin_messages( $ret, 'error');
			
			wp_redirect( urldecode($url));
			return;
				
		}

		//create the file name - this is the name stored on our server
		$dir = wp_upload_dir();
		$fileName = $dir['basedir'] . '/JEM_csv_export.csv';
		$file = fopen( $fileName, 'w+');
		

		//if we have a time limit then lets use it
		if( $this->settings['time_limit'] != ""){
				set_time_limit( $this->settings['time_limit']);
		}


		//ok we have an object - lets execute the darn query!
		$ret = $obj->run_query($file);
		
		if($ret === false){
			$this->save_admin_messages(__('No records were found - please modify the filters and try again', JEM_XPRO_DOMAIN), 'error');

			fclose($file);
			//delete it
			$r = unlink($fileName);
			if(!$r){
				//unlink failed
				$this->save_admin_messages(__('There was a problem deleteing the temporary file - please try again', JEM_XPRO_DOMAIN), 'error');
					
			}
				
			wp_redirect( urldecode($url));
			return;
				
			
		}
		
		//rename the file to the format specified
		//now download the CSV file...
		
		if( file_exists( $fileName ) ){
		
			
			$output_fileName = str_replace('{{date}}', date('Y_m_d'), $output_fileName);
			$output_fileName = str_replace('{{time}}', date('H_i_s'), $output_fileName);
			$output_fileName = str_replace('{{type}}', $obj->id, $output_fileName);
				
			$file = fopen( $fileName, 'r' );
			$contents = fread($file, filesize($fileName));
			fclose($file);
		
			//delete the file
			$r = unlink($fileName);
			if(!$r){
				//unlink failed
				$this->save_admin_messages(__('There was a problem deleteing the temporary file - please try again', JEM_XPRO_DOMAIN), 'error');
					
				wp_redirect( urldecode($url));
				return;
			}
			
				
			//funky headers!
			//TODO - put this in a function - need to work out how to handle non-western characters etc
			//http://www.andrew-kirkpatrick.com/2013/08/output-csv-straight-to-browser-using-php/ with some mods
			header("Expires: 0");
			header("Pragma: no-cache");
			header("Cache-Control: must-revalidate, post-check=0, pre-check=0");
			header("Cache-Control: private",false);
			header("Content-type: text/csv");
			header("Content-Disposition: attachment; filename=$output_fileName.csv");
		
			//now write it out
			$file = @fopen( 'php://output', 'w' );
			fwrite( $file, $contents );
			fclose($file);
		}
		
		
	}
	

	/**
	 * Saves admion messages of a specific type, currently 'updated' or 'error'
	 * @param unknown $message
	 * @param unknown $type
	 */
	function save_admin_messages($message, $type='updated'){
		//add it to the trasnient queue
		
		$html = '
			<div id="message" class="' . $type . '">
			<p>' . $message . '</p>
			</div>
		';
		
		set_transient(JEM_XPRO_DOMAIN . '_messages', $html, MINUTE_IN_SECONDS);
	}
	
	
	/**
	 * Prints any admin messages
	 */
	function print_admin_messages(){
		$html = get_transient(JEM_XPRO_DOMAIN . '_messages');
		if($html != false){
			delete_transient(JEM_XPRO_DOMAIN . '_messages');
			echo $html;
		}
	}
}
?>