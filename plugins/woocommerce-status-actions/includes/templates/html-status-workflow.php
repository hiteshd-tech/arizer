<?php $met = false; ?>
<div class="tracking-progress-bar">
    <?php
    $percent = 100 / (count($workflow_statuses) - 1);
    $width = $percent == 100 ? 99 : $percent;
    $active_background = get_option('wc_sa_workflow_active_color', '#27ae60');
    $not_active_background = get_option('wc_sa_workflow_not_active_color', '#E5E7ED');

    if(empty($active_background)){
        $active_background = "#27ae60";
    }

    if($not_active_background){
        $not_active_background = "#E5E7ED";
    }
    ?>
    <?php foreach ($workflow_statuses as $key => $status): ?>
        <?php
        $icon = 'f6d8';
        $_status = wc_sa_get_status_by_name(str_replace('wc-', '', $key));
        if($_status){
            $_status = new WC_SA_Status($_status->id);
            $icon = $_status->status_icon;
        }
        ?>
        <div class="tracking-progress-bar__item tips <?php echo !$met ? 'tracking-progress-bar__item--active' : '' ?>"
             data-icon="<?php echo "&#x" . $icon ?>"
             data-tip="<?php echo $status ?>" style="background: <?php echo !$met ? $active_background : $not_active_background ?>;"><span></span>
        </div>
        <?php
        if($key == 'wc-' . $order->get_status()){
            $met = true;
        }
        ?>
        <span class="tracking-progress-bar__item__bar <?php echo !$met ? 'tracking-progress-bar__item__bar--active' : '' ?>"
              style="width: <?php echo $width . '%' ?>; background:0 <?php echo !$met ? $active_background : $not_active_background ?>;">
        </span>
    <?php endforeach; ?>
</div>