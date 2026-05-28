<div class="agc_screen" id="agc_bg"></div>
<div id='agc_preview'></div>
<aside class='agc_screen' id='agc_form'>
    <div id='agc_container'>
        <!-- COVID-19 message -->
        <!-- <div class="covid-age-gate covid_message">
            <h5>IMPORTANT INFORMATION</h5>
            <p>Due to the COVID-19 outbreak we are only serving our US &amp; Canadian customers at this time. We are also taking extra precautions for the safety of our staff, our customers, and our communities. Our processing and shipping times are not guaranteed during this time but rest assured we’re still working hard to meet and exceed your expectations. Thank you in advance for your patience and support!</p>
        </div> -->
        <?php $image = wp_get_attachment_image_src(get_theme_mod('custom_logo'), 'full'); ?>
        <div class="before-smile-text"><p>Hi</p><i class="far fa-smile"></i>
        <!-- <img src="https://cdn.arizer.com/wp-content/uploads/2020/01/arizer-logo-black.png" alt="Logo" height="<?php echo absint($image[2]); ?>px" width="<?php echo absint($image[1]); ?>px"> -->
        </div>
        <p id='agc_title'>Welcome to Arizer</p>
        <?php $site_id = get_current_blog_id();
        if($site_id == 8){ 
            
           
            
            ?>
            <p class="agc_title_subtext">Bitte geben Sie Ihren Standort und Ihr Geburtsdatum ein, um zu beginnen.</p>
        <?php  
            }
        else { ?>
            <p class="agc_title_subtext">Please enter your location and date of birth to get started</p>
        <?php }
        ?>
        <form id='agc_verify_form' method="post" action="">
            <?php
            $option_name = 'age_limit' ;
            $data = get_option($option_name);
            $data = @unserialize("$data");
            $countryArr = array();
            foreach ($data as $key => $value) {
                $countryArr[] = WC()->countries->countries[$key];
            }
            //Country
            $countryall = array();
            $countries_obj   = new WC_Countries();
            $countries   = $countries_obj->__get('countries');
            if ($countries) {
                $countryall += $countries;
            }
            $countryNewArr1 = array();
            $url = $_SERVER['HTTP_HOST'];
            // $url = str_replace( '/', '', get_blog_details()->path );; //$_SERVER['SERVER_NAME'];
            $domain='US';
            $dob='block';
            if ($url == 'arizer.ca') {
                $domain='CA';
                $dob='none';
            } elseif ($url == 'arizer.net') {
                $domain='AU';
                $dob='block';
            } elseif ($url == 'arizer.eu') {
                $domain='AT';
                $dob='block';
            } elseif ($url == 'arizeruk.com') {
                $domain='GB';
                $dob='block';
            }
            $current_blog_id = get_current_blog_id();
            
            if (!empty($countryall)) {
                foreach ($countryall as $k => $v) {
                    if (in_array($v, $countryArr)) {
                        if ($k == 'US') {
                            $countryNewArr1[$k] = 'United States (US)';
                        } elseif($k == 'CA'){
                            $countryNewArr1[$k] = 'Canada';
                        }elseif($k == 'AT'){
                            $countryNewArr1[$k] = 'European Union';
                        }elseif($k == 'AU'){
                            $countryNewArr1[$k] = 'International';
                        } elseif($k == 'GB'){
                            $countryNewArr1[$k] = 'United Kingdom (UK)';
                        } else {
                            $countryNewArr1[$k] = $countryall[$k];
                        }
                    }
                }
            }
            $countryNewArr =  array_reverse($countryNewArr1);
            //Get State
            $states = array();
            $default_county_states = $countries_obj->get_states($domain);
            if ($default_county_states) {
                $states += $default_county_states;
            }
            $statesArr=array();
            $statesArr['allstates'] = 'Select a region';
            if (!empty($data[$domain]) && !array_key_exists("allstates", $data[$domain])) {
                foreach ($data[$domain] as $k => $v) {
                    $statesArr[$k] = $states[$k];
                }
            } ?>
            <?php 
            if ($domain=='US' || $domain=='MX' || $domain=='AU' || $domain=='AT' || $domain=='GB') { 
                ?>
                <div id="age_limit_countries_field" class="col-md-4 form__field field_for_others">
                <label>Location</label>
                <?php woocommerce_form_field('age_limit_country', array('type' => 'select', 'class' => array('chzn-drop', 'select', 'age-validate'),
                'options' => $countryNewArr, 'default' => $domain));?> 
        <?php } else { ?>   
            <div class="country-and-state-wrap">
                <div id="age_limit_countries_field" class="col-md-4 form__field field_for_others">
                    <label>Location</label>
                    <?php woocommerce_form_field('age_limit_country', array('type' => 'select', 'class' => array('chzn-drop', 'select', 'age-validate'),
                    'options' => $countryNewArr, 'default' => $domain));?>
                </div>

                <div id="age_limit_state_field" class="col-md-4 form__field field_for_others">
                    <label>State / Province</label>
                    <?php woocommerce_form_field('age_limit_state', array('type' => 'select','class' => array('chzn-drop' ,'select', 'age-validate'),
                    'options' => $statesArr)); ?>
                </div>
            </div>
            <?php } ?>

            <div class="age-gate__info" style="display: <?=$dob?>;">
                <div id='agc_dob'>
                    <input type="hidden" name="current_site_id" class="current_site_id"  value="<?php echo $current_blog_id; ?>">
                    <div class="agegate_state_validation">
                        <?php $site_id = get_current_blog_id(); 
                         if($site_id == 8){  
                            ?>
                            <label class="global_checkbox"><input type="checkbox" class="agegate_check_validation" id="agegate_check_validation" name="agegate_check_validation" value=""><span class="check"></span><p>Bitte aktivieren Sie das Kontrollkästchen, um zu bestätigen <span class="age_confirm"> dass Sie <span class="age_response"></span> Jahre alt oder älter sind.</span></p></label></div>
                        <?php } 
                        else {?>
                    <label class="global_checkbox"><input type="checkbox" class="agegate_check_validation" id="agegate_check_validation" name="agegate_check_validation" value=""><span class="check"></span><p>Please check the checkbox to confirm that you are <span class="age_confirm"><span class="age_response"></span> years of age or older.</span></p></label></div>
                    <?php } ?>
                </div>

                <div id='agc_verify_submit'>
                    <input type='hidden' name='action' value='agc_verify'/>
                    <input type='hidden' name='agc_preview' value='1'/>
                    <label class="global_checkbox"><input type="checkbox" class="change_product_new" id="remember-user-checkbox" name="remember_cookies" checked=""><span class="check"></span>
                    <?php global $sitepress;
                    if($site_id == 8){
                        $current_language = $sitepress->get_current_language();
                        if($current_language == 'de'){
                            echo "Für die nächsten 30 Tage merken";
                        } elseif($current_language == 'fr'){
                            echo "Remember me for the next 30 days";
                        } elseif($current_language == 'it'){
                            echo "Remember me for the next 30 days";
                        } elseif($current_language == 'es'){
                            echo "Remember me for the next 30 days";
                        }  
                        else {
                            echo "Remember me for the next 30 days";
                        }
                    } else {?>  Remember me for the next 30 days<?php } ?></label>
                    <button type='submit' class='agc_verify_button' id='agc_verify_button' disabled>Submit</button>
                </div>
                    <?php
                    if ($url == 'arizer.com') {
                        ?>
                        <div class="brand-logos">
                            <span>Age Verification by:</span>
                            <a href="https://agechecker.net/" target="_blank" rel="noopener"> <img src="/wp-content/uploads/2021/03/agechecker-black.png" width="160" height="80" alt="Age verification by AgeChecker.Net"> </a>
                        </div>
                        <?php
                    }
                    ?>
                </div>
            </div>


        </form>
    </div>
</aside>
