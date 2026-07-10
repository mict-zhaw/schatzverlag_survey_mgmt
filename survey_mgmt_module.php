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


class survey_module {

	public static function create_schema()	{

		global $wpdb, $survey;
		
		_log("starting to create database schema");
		
		$sql[] = "CREATE TABLE " . $survey->table_answertypes . " (
			id mediumint(9) NOT NULL AUTO_INCREMENT,
			name tinytext NOT NULL,
			PRIMARY KEY  (id)
		);";
		
		$sql[] = "CREATE TABLE " . $survey->table_answers . " (
			id mediumint(9) NOT NULL AUTO_INCREMENT,
			answer text NOT NULL,
			reuse varchar(10) DEFAULT NULL,
			PRIMARY KEY (id)
		);";
		
		$sql[] = "CREATE TABLE " . $survey->table_questionshaveanswers . " (
			id mediumint(9) NOT NULL AUTO_INCREMENT,
			question_id int(9) NOT NULL,
			answer_id int(9) NOT NULL,
			correct tinyint(1) DEFAULT NULL,
			PRIMARY KEY (id)
		);";
		
		// FIXME (alex) what is type of user_id?
		$sql[] = "CREATE TABLE " . $survey->table_useranswers . " (
			sess_id varchar(40) NOT NULL,
			question_id mediumint(9) NOT NULL,
			answer_id mediumint(9) NOT NULL,
			answer_value VARCHAR(100)
		);";
    
		$sql[] = "CREATE TABLE " . $survey->table_stats . " (
			id mediumint(6) NOT NULL AUTO_INCREMENT,
			sess_id varchar(40) NOT NULL,
			post_id mediumint(9) NOT NULL,
			term_id mediumint(6) NOT NULL,
			event int(2) NOT NULL,
			stamp bigint(12) NOT NULL,
			PRIMARY KEY (id)
		);";
		
		require_once(ABSPATH . 'wp-admin/includes/upgrade.php');
		
		_log($sql);
		
		try	{
			dbDelta($sql);
		} catch (Exception $e) {
			_log($e);
		}
		
		add_option("survey_db_version", $survey->database_version);
		
		_log("done creating database schema");
	}
	
	public static function create_survey_page(){

		global $survey, $user_id;
		
		_log('starting to create survey page');
		
		wp_get_current_user();
		
		// TODO (alex) qtrans_join, combine with i18n?
		$title = array(
			'de' => 'Alle Themenkreise',
			'fr' => 'Tous les thèmes',
			'it' => 'Tutti gli argomenti'
		);
		
		$post_data = array(
			'post_title' => qtrans_join($title),  // __('Survey')
			'post_content' => '[' . $survey->shortcode_name . ']',
			'post_status' => 'publish', 
			'post_author' => $user_id,
			'post_type' => 'page',
			'comment_status' => 'closed',
		);
		$post_id = wp_insert_post($post_data);
		if( $post_id > 0 ){
			survey_set_option($survey->option_name_survey_page, $post_id);	
			_log('survey_post added with id ' . $post_id);		
		} else {
			_log('survey_post not added.');
		}
	}

	public static function create_data()	{
		
		_log("starting to create database data");
		
		// standard answer types
		$answertypes = array(
			1 => __('Single textfield', 'survey_mgmt'),
			2 => __('Exclusive choice', 'survey_mgmt'),
			3 => __('Multiple choice', 'survey_mgmt')
		);
		foreach($answertypes as $type_id => $type_name) {
			survey_module::add_answertype($type_id, $type_name);
		}
		
		// schatzverlag stuff
    require_once(SURVEY_MGMT_PLUGIN_DIR . '/survey_mgmt_schatz.php');
		populate();
		
		_log("done creating database data");
	}
	
	public static function add_answertype($id, $name) {
		global $wpdb, $survey;
		
		_log('inserting answertype with id ' . $id . ' and name ' . $name);
		
		$wpdb->insert( $survey->table_answertypes, array( 'id' => $id, 'name' => $name ));
	}
	
	public static function destroy()	{
	
		global $wpdb, $survey;
		_log("starting to delete database schema");
		
		$sql = "DROP TABLE ". $survey->table_questionshaveanswers;
		$sql .= ", ". $survey->table_useranswers;
		$sql .= ", ". $survey->table_answertypes;
		$sql .= ", ". $survey->table_answers;
			
		_log("drop query: " . $sql);
		
		$wpdb->query($sql);
		
		_log("done deleting database schema");
		
		// TODO do a lot more!! (e.g. remove pages, shortcodes etc)
	}
}

