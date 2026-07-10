<?php
/*
 * Plugin Name: Survey Mgmt
 * Plugin URI: http://ares.zhaw.ch/thesocialnet/groups/project-groups/1001-wordpress-misuses/schatzverlag
 * Description: Supports the creation of questions, answer types and answert, their management, rendering to end users, submission and management of answers.
 * Version: 1.0
 * Author: Alexandre de Spindler, Simon Guldener
 * Author URI: http://www.facebook.com/alexandre.despindler, http://www.facebook.com/simon.guldener
 * License: GPL2
 * Domain Path: /languages
*/

/*  Copyright 2011  Alexandre de Spindler, Simon Guldener  (email : {desa,guld}@zhaw.ch)

    This program is free software; you can redistribute it and/or modify
    it under the terms of the GNU General Public License, version 2, as 
    published by the Free Software Foundation.

    This program is distributed in the hope that it will be useful,
    but WITHOUT ANY WARRANTY; without even the implied warranty of
    MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
    GNU General Public License for more details.

    You should have received a copy of the GNU General Public License
    along with this program; if not, write to the Free Software
    Foundation, Inc., 51 Franklin St, Fifth Floor, Boston, MA  02110-1301  USA
*/

define('NO_QUESTION', "@");
define('NO_ANSWER', "@");
define('NO_CATEGORY', "@");
define('SURVEY_MGMT_PLUGIN_DIR', WP_PLUGIN_DIR . '/survey_mgmt');
define('SURVEY_MGMT_PLUGIN_URL', plugins_url( $path = '/survey_mgmt' ));
define('SURVEY_MGMT_DATABASE_VERSION', "0.1");
define('SURVEY_MGMT_DATABASE_PREFIX', "survey_mgmt_");
define('SURVEY_MGMT_POSTTYPE_NAME', "survey_question");
define('SURVEY_MGMT_SHORTCODE_NAME', "survey_mgmt");


if(!function_exists('_log')){
  function _log( $message ) {
    if( WP_DEBUG === true ){
      if( is_array( $message ) || is_object( $message ) ){
        error_log( print_r( $message, true ) );
      } else {
        error_log( $message );
      }
    }
  }
}

if( !ini_get('safe_mode') ){ 
	set_time_limit(0);
	_log('time limit set off');
} else	{
	_log('unable to set time limit due to safe mode');
}

function survey() {
	global $wpdb, $survey;
	
	if (is_object($survey ))	{
		return;
	}

	$survey = (object) array(
		'database_version' => SURVEY_MGMT_DATABASE_VERSION,
		'table_answertypes' => $wpdb->prefix . SURVEY_MGMT_DATABASE_PREFIX . "answertypes",
		'table_questionshaveanswers' => $wpdb->prefix . SURVEY_MGMT_DATABASE_PREFIX . "questionshaveanswers",
		'table_answers' => $wpdb->prefix . SURVEY_MGMT_DATABASE_PREFIX . "answers",
		'table_useranswers' => $wpdb->prefix . SURVEY_MGMT_DATABASE_PREFIX . "useranswers",
		'table_stats' => $wpdb->prefix . SURVEY_MGMT_DATABASE_PREFIX . "stats",
		'posttype_name' => SURVEY_MGMT_POSTTYPE_NAME,
		'taxonomy_question_topics' => "question_topics",
		'taxonomy_difficulty_levels' => "difficulty_levels",
		'option_name_questions' => "questions_",
		'option_name_questions_answered' => "questions_answered_",
		'option_name_timer' => "survey_timer_",
		'option_name_survey_page' => "survey_page",
		'option_name_innactive_categories' => "survey_mgmt_inactive_topics",
		'checkbox_is_innactive_name' => "topic_is_inactive",
		'default_locale' => "de_DE",
		'default_locale_cde' => "de",
		'number_of_questions_to_select' => 25,
		'shortcode_name' => SURVEY_MGMT_SHORTCODE_NAME,
		'stats_keep' => 24, // months
		'number_of_possible_answers' => 5,
		'session_db_clean' => 10, // hours to wait until a session is deleted in the db
    'initial_termcolor_recht' => '#f3cfd6',
    'initial_termcolor_staat' => '#c3def0',
    'initial_termcolor_wirtschaft' => '#c1eded',
	);
}
global $survey;
survey();

function survey_get_languages() {
  global $available_langs;
  $available_langs = array	(
	'de' => 'de_DE',
	'fr' => 'fr_FR',
	'it' => 'it_IT'
  );
}
survey_get_languages();

require_once(SURVEY_MGMT_PLUGIN_DIR . '/survey_mgmt_admin_stats.php');
require_once(SURVEY_MGMT_PLUGIN_DIR . '/survey_mgmt_hooks.php');
require_once(SURVEY_MGMT_PLUGIN_DIR . '/survey_mgmt_utils.php');
require_once(SURVEY_MGMT_PLUGIN_DIR . '/survey_mgmt_question.php');
require_once(SURVEY_MGMT_PLUGIN_DIR . '/survey_mgmt_survey.php');
require_once(SURVEY_MGMT_PLUGIN_DIR . '/survey_mgmt_module.php');
require_once(SURVEY_MGMT_PLUGIN_DIR . '/survey_mgmt_taxonomy_extrafields.php');
// include moved to survey_mgmt_module.php for plugin-activation:
//require_once(SURVEY_MGMT_PLUGIN_DIR . '/survey_mgmt_schatz.php');


session_start();
survey_session_control();

$stats = new survey_mgmt_stats();
global $stats;


// create schema on activation
register_activation_hook(__FILE__, array('survey_module', 'create_schema'));
// create survey page on activation
register_activation_hook(__FILE__, array('survey_module', 'create_survey_page'));
// create data on activation
register_activation_hook(__FILE__, array('survey_module', 'create_data'));
// regularly cleans the database from old stat entries
register_activation_hook(__FILE__, 'activation_container');
register_deactivation_hook(__FILE__, 'deactivation_container');
// destroy upon deactivation
register_deactivation_hook(__FILE__, array('survey_module', 'destroy'));


add_action( 'init', 'survey_mgmt_load_textdomain' );
function survey_mgmt_load_textdomain() {
    load_plugin_textdomain( 'survey_mgmt', false, dirname( plugin_basename( __FILE__ ) ) . '/languages/' );
}

session_write_close();

