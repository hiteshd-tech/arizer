<?php
class BaseEntity{
	
	public $fields;			//The field list
	public $id;				//What entity is this
	public $enabled;		//is it enabled?
	public $fieldsToExport; //What fields does the user want to export
	public $filters;		//Filters for the query
	public $settings;		//The plugin settings for this user
	public $delimiter;		//what delimiter is used

	/**
	 * outputs the HTML for the fields for this entity
	 */
	public function render_fields(){
	
	}
	
	
	/**
	 * gets the overrides from the settings and updates the fields array
	 */
	private function get_label_overrides(){
	
	}

	/**
	 * Generates the HTML for the filter screen for this product. Gets overriden in the appropriate entity class
	 * 
	 */
	public function generate_filters(){
		
	}
	
	/**
	 * This actually runs the query!  Gets overriden in the appropriate entity class
	 */
	public function run_query($file){
		
	}
	
	
	/**
	 * Takes the form POST as input and gets the filter params from it
	 * They are entity specific 
	 * @param unknown $post
	 */
	public function extract_filters($post){
		
	}
	
	
	/**
	 * Creates the header row for the CSV file...
	 * This is common across all entities so is in the base class
	 */
	protected function create_header_row(){
		
		//lets get the options for these labels
		$labels = get_option( JEM_XPRO_DOMAIN . '_' . $this->id . '_labels');
		
		$data = array();
		
		foreach($this->fieldsToExport as $key => $field){
			
			//do we have a custom label for this one?
			$val = ( isset($labels[ $key ] ) ) ? $labels[ $key ] : $this->fields[$key]['placeholder'];
			array_push($data, $val);	
			
				
		}
		
		//Now add any meta
		if(isset($this->meta_array)){
			foreach($this->meta_array as $meta){
				array_push($data, $meta);
			}
		}


		//Now add any CUSTOM fields
		if(isset($this->custom_array)){
			foreach($this->custom_array as $cust){
				array_push($data, $cust);
			}
		}

		return $data;
	}

	
	/**
	 * This extracts the entitiy specific fields from the schedule $_POST
	 */
	public function extract_schedule_settings($post){
	
	}
	
	
	
}

?>