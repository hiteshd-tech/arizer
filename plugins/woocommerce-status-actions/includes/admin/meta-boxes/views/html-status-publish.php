<div class="submitbox" id="submitpost">
    <div id="major-publishing-actions">
        <div id="delete-action">
            <a class="submitdelete" href="<?php echo home_url() ?>/wp-admin/admin.php?page=wc_sa_delete_status&status_id[0]=<?php echo $post->ID ?>"><?php _e('Delete status', 'woocommerce_status_actions') ?></a>
        </div>
        <div id="publishing-action">
            <span class="spinner"></span>
            <input name="original_publish" type="hidden" id="original_publish" value="Update">
            <?php if (!isset($_GET['action'])) { ?>
                <input type="submit" name="publish" id="publish" class="button button-primary button-large"
                       value="<?= __('Create Status', 'wc_packages') ?>">
            <?php } else { ?>
                <input name="save" type="submit" class="button button-primary button-large" id="publish"
                       value="<?php _e('Update Status', 'woocommerce_status_actions') ?>">
            <?php } ?>
        </div>
        <div class="clear"></div>
    </div>
</div>