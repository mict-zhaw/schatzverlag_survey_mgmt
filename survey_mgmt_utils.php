<?php

/*  Copyright 2011  Alexandre de Spindler, Simon Guldener  (email : {desa,guldesim}@zhaw.ch)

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


function post_by_language()	{

	// <!--:de-->@<!--:--><!--:fr-->@<!--:--><!--:it-->@<!--:-->

	$language = qtrans_getLanguage();

	_log('post_by_language for language ' . $language);

	switch ($language)	{
		case 'de':
		return '%<!--:de-->' . NO_QUESTION . '<!--:-->%';
		case 'fr':
		return '%<!--:fr-->' . NO_QUESTION . '<!--:-->%';
		case 'it':
		return '%<!--:it-->' . NO_QUESTION . '<!--:-->%';
		default:
		_log('post_by_language for UNKNOWN language ' . $language);
		return '%';
	}
}

function survey_generate_strcode($len) {
  $chars = "1234567890abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ";
  $res = '';
  $i = 0;
  while ($i <= $len) { 
    $res .= $chars[mt_rand(0,strlen($chars))];
    $i++;
  }
  return $res;
}

function survey_get_answertypes() {

  global $wpdb, $survey;
  
  return $wpdb->get_results("
    SELECT at.id, at.name
    FROM " . $survey->table_answertypes . " at"
  , ARRAY_A);
}

/**
 * Because empty arrays are handled as false we also include is_array to the if condition (30.03.2021, mict)
 * Example: var_dump((bool) array()); = bool(false)
 * @param $name
 * @param $value
 */
function survey_set_option($name, $value) {
    $option = get_option($name);
    if ($option || is_array($option)) {
        update_option($name, $value);
    } else {
        add_option($name, $value);
    }
}

function array_keys_exist($keys,$array) {
    if (count (array_intersect($keys,array_keys($array))) == count($keys)) {
        return true;
    }
}

function survey_get_locale() {
  return substr(get_locale(), 0, 2);
}

function survey_build_url($values = array()) {
  global $survey;
  $locale_cde = survey_get_locale();
  $url = $_SERVER['PHP_SELF'];
  if((!array_key_exists('lang', $values) || !$values['lang']) && ($locale_cde != $survey->default_locale_cde)) {
    $values['lang'] = $locale_cde;
  }
  
  $params = array_merge($_GET, $values);
  _log($params);
  $i = false;
  foreach($params as $key => $value) {
    if(!$i) $url .= '?'; else $url .= '&';
    $url .= $key . '=' . $value;
    $i = true;
  }
  return $url;
}

function survey_is_in_active_survey() {
  return (  
	    (array_key_exists('survey_next_question', $_POST) && $_POST['survey_next_question'])
	    ||
	    (array_key_exists('resume_survey', $_POST) && $_POST['resume_survey'])
	    ||
	    (array_key_exists('evaluate_survey', $_POST) && $_POST['evaluate_survey'])
	    ||
	    (array_key_exists('survey_redo_incorrect', $_POST) && $_POST['survey_redo_incorrect'])
	  );
}

function survey_session_control() {
  global $wpdb, $survey;
  
  // query db if session stamp exists
  // if yes: update stamp for session
  // if not: create stamp for session
  $wpdb->query("REPLACE INTO " . $wpdb->prefix . "options SET option_name='session_expire_" . session_id() . "', option_value='" . (time() + ($survey->session_db_clean * 3600)) . "'");

  // check if another session expired
  $res = $wpdb->get_results("SELECT o.option_id, o.option_name FROM " . $wpdb->prefix . "options o WHERE o.option_name LIKE 'session_expire_%' AND o.option_value < '" . time() . "'", ARRAY_A);
  // if yes, delete all option-entries related to the according session
  foreach($res as $key => $value) {
    $explode = explode('_', $value['option_name']);
    $session = array_pop($explode);
	if(!survey_teaching_mgmt_report_pupilsession($session)) {
		$wpdb->query("DELETE FROM " . $wpdb->prefix . "options WHERE option_name LIKE '%_" . $session . "'");
	}
  }
}

function survey_teaching_mgmt_report_pupilsession($sessionid) {
	$result = false;
	global $wpdb;
	
	$all_sessions = $wpdb->get_col('SELECT sessionid FROM '.$wpdb->prefix.'teaching_mgmt_report_session;');
	
	if(in_array($sessionid, $all_sessions)) {
		$result = true;
	}
	
	return $result;
}

function survey_mgmt_cron() {
  global $survey, $wpdb;
  $query = "DELETE FROM " . $survey->table_stats . " WHERE `stamp` < " . mktime(0,0,0,date('n')-$survey->stats_keep,date('j'), date('Y'));
  $wpdb->query($query);
}
  

function survey_mgmt_set_postmeta($post_id, $name, $value) {
  if(!get_post_meta($post_id, $name, $value)) {
    add_post_meta($post_id, $name, $value);
  } else {
    update_post_meta($post_id, $name, $value);
  }
}

  
  
  
