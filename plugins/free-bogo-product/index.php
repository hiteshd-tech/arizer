<?php
/*
Plugin Name: Free Bogo Products
Description: Adds ability to set "Buy one, get one" campaigns
Author: Simplior
Version: 1.0
*/
use Aelia\WC\IP2Location;
define( "BOGO_FILE", __FILE__ );
define( "BOGO_DIR", dirname(__FILE__) );

include "lib/class.BOGO_Plugin.php";

BOGO_Plugin::get_instance();