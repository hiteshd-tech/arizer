<?php
add_action( 'wp_ajax_nopriv_cm_addreview', array('CMReviewsFrontend', 'addReview_ajax'));
add_action( 'wp_ajax_cm_addreview', array('CMReviewsFrontend', 'addReview_ajax'));




function arizer_get_meta_value_by_key($meta_key,$limit = 50){
    global $wpdb;
    if (1 == $limit)
        return $value = $wpdb->get_var( $wpdb->prepare("SELECT * FROM $wpdb->postmeta WHERE meta_key = %s and meta_value !='a:0:{}' LIMIT 1" , $meta_key) );
    else
        return $value = $wpdb->get_results( $wpdb->prepare("SELECT * FROM $wpdb->postmeta WHERE meta_key = %s and meta_value !='a:0:{}' LIMIT %d" , $meta_key,$limit) );
}