<?php

class ph_canadapost_store_manifest_table extends WP_List_Table {
	var $data		        = array();
	var $displayed_columns	= array();
	
	/**
	 * Rules per page to be displayed.
	 */
	public static $rules_per_page = 100;

	function __construct( $args = array() ) {

		parent::__construct($args);
		$this->data 				= $args['data'];
		$this->displayed_columns	= $args['displayed_columns'];
	}
	
	function get_columns() {

		$all = array(
			'order_id' 	     => 'Order',
			'order_date'	 => 'Order Date',
			'order_status' 	 => 'Order Status',
			'cp_manifest'	 => 'Print Manifest',			
		);

		foreach($all as $key=>$val){
			if( in_array($key,$this->displayed_columns) ){
				$columns[$key]=$val;
			}
		}

		return $columns;
	}

	function prepare_items() {

		$rules_per_page 		= self::$rules_per_page;		// Items / rules to be displayed per page
		$columns 				= $this->get_columns();
		$hidden 				= array();
		$sortable 				= array();
		$current_page 			= !empty($_GET['paged']) ? $_GET['paged'] : 1;
		$this->_column_headers 	= array( $columns, $hidden, $sortable );
		$total_items 			= count($this->data);			// Total number of items / rules
		// For pagination
		$this->set_pagination_args(
			array(
				'total_items' => $total_items,
				'per_page'    => $rules_per_page
			)
		);
		$this->items 		  = array_slice( $this->data, ( ( $current_page - 1 ) * $rules_per_page ), $rules_per_page );	// Current page rules only

	}

	/**
	 * Get the current Page number for navigation.
	 * @return int
	 */
	public function get_pagenum(){
		return ! empty($_GET['paged']) ? $_GET['paged'] : 1;
	}
	
	function column_default( $item, $column_name ) {
		switch( $column_name ) { 
			case 'order_id':
			$order_id = !empty($item[ $column_name ]) ? $item[ $column_name ] : '';
			$order_url 		= admin_url( '/post.php?post='.$order_id.'&action=edit' );
			return "<a href='".$order_url."' >#".$order_id."</a>";
			break;

			case 'order_date':
			$tmpval = !empty($item[ $column_name ]) ? $item[ $column_name ] : '';
			return "<input readonly class='xa_sp_label typetext' type='text'  value='".$tmpval."' />";
			break;

			case 'order_status':
			$tmpval = !empty($item[ $column_name ]) ? $item[ $column_name ] : '';
			return "<input readonly class='xa_sp_label typetext' type='text' value='".$tmpval."' />";
			break;

			case 'cp_manifest':
			$tmpval = !empty($item[ $column_name ]) ? $item[ $column_name ] : '';
			return "".$tmpval."";
			break;	

			default:
				return print_r( $item, true ) ; //Show the whole array for troubleshooting purposes
			}
		}
	}