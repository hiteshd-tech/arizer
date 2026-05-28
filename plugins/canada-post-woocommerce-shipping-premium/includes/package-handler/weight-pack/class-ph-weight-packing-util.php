<?php 
if(!class_exists('Ph_CanadaPost_WeightPacketUtil')){
	class Ph_CanadaPost_WeightPacketUtil{		
		public function pack_items_into_weight_box($items, $max_weight){
			$boxes		=	array();
			$unpacked	=	array();
			foreach($items as $item){
				$fitted			=	false;
				$item_weight	=	$item['weight'];
				foreach($boxes as $box_key	=>	$box){
					if(($max_weight-$box['weight'])	>=	$item_weight){
						$boxes[$box_key]['weight']	 = $boxes[$box_key]['weight']+$item_weight;
						$boxes[$box_key]['items'][]	 = $this->ph_fetch_item_details( $item );
						$fitted=true;
						break;
					}
				}
				if(!$fitted){
					$new_box = array(
                        'weight' => $item_weight,
                        'items'  => array( $this->ph_fetch_item_details( $item ) ),
					);

                    if ($item_weight <= $max_weight) {
                        $boxes[] = $new_box;
                    } else {
                        $unpacked[] = $new_box;
                    }					
				}
			}
			$result	=	new Ph_CanadaPost_WeightPackResult();
			$result->set_packed_boxes($boxes);
			$result->set_unpacked_items($unpacked);
			return $result;
		}
		
		public function pack_all_items_into_one_box($items){
			$boxes			=	array();
			$total_weight	=	0;
			$box_items			=	array();
			foreach($items as $item){
				$total_weight	=	$total_weight	+	$item['weight'];
				$box_items[] 	= 	$this->ph_fetch_item_details( $item );
			}
			$boxes[]	=	array(
				'weight'	=>	$total_weight,
				'items'		=>	$box_items
			);
			$result	=	new Ph_CanadaPost_WeightPackResult();
			$result->set_packed_boxes($boxes);
			return $result;
		}

		/**
         * Formats an item with required keys.
         *
         * @param array $item Item data.
         * @return array Formatted item data.
         */
        public function ph_fetch_item_details( $item ) {
            return array(
                'item_obj'       => $item['data']['item_obj'],
                'sub_product_id' => $item['data']['sub_product_id'],
			);
        }
	}
}