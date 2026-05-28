<h3>Archives</h3>
<p class="instructions">Current UTC Time: <?php echo date('Y-m-d H:i:s'); ?></p>
	<table class="widefat  striped jemex-archive-table">
		<tbody>
		<thead>
			<tr>
				<th>Filename</th>
				<th>Filetype</th>
				<th>Date</th>
				<th>Actions</th>
			</tr>
		</thead>
<?php 

	$files = jemxp_get_archive_posts();
	
	foreach($files as $archive){
		
		$entity = get_post_meta($archive->ID, '_jemxp_entity', true);
		$date = get_post_meta($archive->ID, '_jemxp_run_date', true);
		
		$html = '<tr>';
		$html .= '<td><div class="dashicons dashicons-archive"></div>' . $archive->post_title . '</td>';
		$html .= '<td>' . $entity . '</td>';
		$html .= '<td>' . $date . '</td>';			
		$html .= '<td>';
		$html .= '<span class="view"><a href="' . wp_get_attachment_url( $archive->ID, "", false, false,  "Download") . '">' . __('Download', JEM_XPRO_DOMAIN) .'</a>';
		$html .= '</span>';
		$html .= '  |  ';
		$html .= '<span class="trash"><a href="' . get_delete_post_link( $archive->ID, "", true ) . '" ';
		$html .= 'title="' . __( 'Delete Permanently', 'jemxp' ) . '">' . __( 'Delete', 'jemxp' ) . '</a></span></td>';
		$html .= '</tr>';
		
		echo $html;
	}

?>

			</tbody>
	</table>
		 
	


