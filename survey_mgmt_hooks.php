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

function create_post_type() {
	global $survey;
	
	register_post_type( $survey->posttype_name,
		array(
			'labels' => array(
				'name' => __('Questions', 'survey_mgmt'),
				'singular_name' => __('Question', 'survey_mgmt')
			),
		'public' => true,
		'has_archive' => true,
		'rewrite' => array('slug' => 'question'),
		'register_meta_box_cb' => 'extend_survey_question_form',
		)
  );
}

function create_question_taxonomies() {
  global $survey;
  // topical taxonomy
  $args = array(
    'label' => __('Question Topics', 'survey_mgmt'),
    'labels' => array(
        'name' => __('Question Topics', 'survey_mgmt'),
        'singular_name' => __('Question Topic'),
      ),
    'show_ui' => true,
    'hierarchical' => true,
  );
  register_taxonomy($survey->taxonomy_question_topics, $survey->posttype_name, $args);  
  
  // difficulty levels
  $args = array(
    'label' => __('Difficulty Levels' , 'survey_mgmt'),
    'labels' => array(
        'name' => __('Difficulty Levels' , 'survey_mgmt'),
        'singular_name' => __('Difficulty Level', 'survey_mgmt'),
      ),
    'show_ui' => true,
    'hierarchical' => true,
  );
  register_taxonomy($survey->taxonomy_difficulty_levels, $survey->posttype_name, $args);
}

function content_to_questionform_filter($content) {
	global $post, $survey;
	if ($post->post_type == $survey->posttype_name)	{
		$question = new survey_question($post->ID);
		return $question->html();
	} else	{
		return $content;
	}
}

function title_save_pre_filter($title) {
  global $post;
  if(is_object($post) && $post->post_type == SURVEY_MGMT_POSTTYPE_NAME) {
    $langs = array();
    $langs['de'] = 'Frage ' . $post->ID;
    $langs['fr'] = 'Question ' . $post->ID;
    $langs['it'] = 'Domanda ' . $post->ID;
    $title = qtrans_join($langs);
  }
  return $title;
}

function content_save_pre_filter($content) {
  global $post;
  if(is_object($post) && $post->post_type == SURVEY_MGMT_POSTTYPE_NAME) {
    if(strlen($content) > 0) {
      $langs = qtrans_split($content);
      if(is_array($langs)) {
	foreach($langs as $key => $lang) {
	  if (strlen($lang) == 0) {
	    $langs[$key] = '@';
	  }
	}
      }
      $content = qtrans_join($langs);
    }
  }
  return $content;
}

function modify_post_form_tag_filter() {
  print ' onsubmit="return validate_question_form(this);"';
}

function posts_where($where) {	
	return $where .= ' AND post_content NOT LIKE \'' . post_by_language() . '\'';
}

function survey_shortcode($attributes)	{

	global $survey;
	global $wpdb;

	_log('short code \'' . $survey->shortcode_name . '\' handled with attributes \'' . print_r($attributes, true) . '\'');

	$attribute_defaults = shortcode_atts(array(
		'id' => false
	), $attributes);
	
	_log('recognised short code with ID[' . $attribute_defaults['id'] . ']');
	
	$survey_survey = new survey_survey();
	//START: teaching_mgmt
    if(function_exists('teaching_mgmt_is_pupil')) {
        if(teaching_mgmt_is_pupil(get_current_user_id())) {
            $session_id_already_entry = $wpdb->get_var( "SELECT COUNT(sessionid) FROM wp_teaching_mgmt_report_session WHERE sessionid = '".$survey_survey->get_sessionid()."';" );
            if($session_id_already_entry == 0) {
                $wpdb->query("INSERT INTO wp_teaching_mgmt_report_session (userid, sessionid) VALUES (".get_current_user_id().", '".$survey_survey->get_sessionid()."');");
            }
        }
    }

	//END: teaching_mgmt
	return $survey_survey->out($attribute_defaults['id']);
}

function load_internationalisation()	{
  load_plugin_textdomain('survey');
}

// Extra Column to List of Questions in Admin Interface START
function question_columns($defaults) {
	unset($defaults['language']);
    $defaults['question'] = 'Frage';
    return $defaults;
}

function question_custom_column($column_name) {
    global $wpdb, $post;
    if( $column_name == 'question' ) {
		$question = new survey_question($post->ID);
		echo $question->get_question_value();
    }
}
// Extra Column to List of Questions in Admin Interface END

// extending the survey question form with additional fields for answers
function extend_survey_question_form($post) {
  add_meta_box('survey_question_div', __('Question', 'survey_mgmt'), 'survey_question_form', 'survey_question', 'normal', 'default', array($post));
  // remove_meta_box('postdivrich');
}

function survey_question_form($post) {
  
  global $survey, $available_langs;
  
  // check if question already exists
  if(is_numeric(get_post_meta($post->ID, 'answertype', true))) {
    $question = new survey_question($post->ID);
    $question_value = $question->get_question_value();
    $answers = $question->get_answers();
    $answertype = $question->get_answertype();
    $correct_answers = $question->get_correct_answers();
  } else	{
	// question doe not exist yet
    $question = null;
  }
  
  
  $out =  __('Answertype', 'survey_mgmt') . ': <select name="survey_answertype">';
      $answertypes = survey_get_answertypes();
      foreach($answertypes as $at) {
        $out .= '<option value="' . $at['id'] . '"';
        if($question!= null && $at['id'] == $answertype)	{
			$out .= ' selected ';
		}
        $out .= '>' . $at['name'] .'</option>';
      }
    $out .= '</select><br /><br />';
    $i = 0;
	
    $cnt = false;
    foreach($available_langs as $key => $lang) {
      $cde = substr($lang, 0, 2);
      $i = 0;
      $out .= '<div class="survey_answers_lang_box_title">' . $lang . '</div>';
      $out .= '<div class="survey_answers_lang_box" id="survey_answers_lang_box_' . $cde . '">';
		while($i < $survey->number_of_possible_answers) {
		  $out .= __('Answer', 'survey_mgmt') . ' ' . ($i+1) . ': ';
		  $out .= '<input name="survey_answers[' . $i . '][id]" ';
			  if ($question != null && $i < count($answers))	{
				$out .= 'value="' . $answers[$i]['id'] . '" ';
			  }
			  $out .= 'type="hidden" />' . "\n";
		  $out .= '<input name="survey_answers[' . $i . '][answer][' . $cde . ']" ';
			  if ($question != null && $i < count($answers))	{
				$out .= 'value="' . $answers[$i]['answer'][$cde] . '" ';
			  }
			  $out .= 'type="text" />' . "\n";
		  if(!$cnt) {
			$out .= '<input type="checkbox" name="survey_answers[' . $i . '][correct]" ';
			if ($question != null && $i < count($answers))	{
				  $out .= (array_key_exists($answers[$i]['id'], $correct_answers) ? ' checked' : '');
			}
			$out .= ' title="' . __('Mark as correct solution', 'survey_mgmt') . '" />';
		  }
		  $out .= "<br />\n";
		  $i++;
		}
	  $cnt = true;
      $out .= '</div>';
    }
  echo $out;
}

function survey_question_save($post_ID) {
  global $wpdb, $survey;

  if(array_key_exists('post_type', $_POST) && $_POST['post_type'] == $survey->posttype_name) {

    _log('survey_question_save with ID ' . $post_ID . ' and post type ' .  $_POST['post_type'] . ': START');
    
    // add/update answers
    if(array_key_exists('survey_answertype', $_POST) && is_numeric($_POST['survey_answertype'])) {
      $question = new survey_question($post_ID);
      // check if answertype is already added, then only update
      if(is_numeric($question->get_answertype())) {
	// update answers and answertype
	$question->set_answers($_POST['survey_answers']);
	$question->set_answertype($_POST['survey_answertype']);
      } else {
	// add answers and answertype to post
	survey_question::create_question($post_ID, $_POST['survey_answertype'], $_POST['survey_answers']);
      }
    }
    _log('survey_question_save with ID ' . $post_ID . ': DONE');
  }
}

function survey_question_delete($post_ID)	{

  global $survey;

  _log('survey_question_delete delete post with ID ' . $post_ID . ': START');
  
  $post_type = get_post_type($post_ID);
  
  _log('survey_question_delete post with ID ' . $post_ID . ' is of type ' . $post_type);
  
  if ($post_type && $post_type == $survey->posttype_name)	{
	survey_question::delete($post_ID);
	_log('survey_question_delete delete question with ID ' . $post_ID . ': DONE');
  } else	{
    _log('survey_question_delete delete post with ID ' . $post_ID . ': NOT DELETED');
  }
}

// enable qtranslate for our custom taxonomies
// add_action($survey->taxonomy_question_topics . '_add_form', 'qtrans_modifyTermFormFor');
// add_action($survey->taxonomy_question_topics . '_edit_form', 'qtrans_modifyTermFormFor');
// add_action($survey->taxonomy_difficulty_levels . '_add_form', 'qtrans_modifyTermFormFor');
// add_action($survey->taxonomy_difficulty_levels . '_edit_form', 'qtrans_modifyTermFormFor');
add_filter('single_term_title', 'qtrans_useTermLib');


function enqueue_survey_mgmt_styles() {
  wp_register_style('survey_mgmt_styles', SURVEY_MGMT_PLUGIN_URL . '/css/survey_mgmt.css');
  wp_enqueue_style('survey_mgmt_styles');
}

function enqueue_survey_scripts() {
  wp_register_script('survey_mgmt_scripts', SURVEY_MGMT_PLUGIN_URL . '/js/survey_mgmt.js');
  wp_enqueue_script('survey_mgmt_scripts');
}

function enqueue_custom_admin_css() {
  wp_enqueue_style('base-admin-css', SURVEY_MGMT_PLUGIN_URL .'/css/admin.css', false, '1.0', 'all');
}

function enqueue_custom_admin_js() {
  global $post_type;
  if($post_type == SURVEY_MGMT_POSTTYPE_NAME) {
    wp_enqueue_script('base-admin-js', SURVEY_MGMT_PLUGIN_URL .'/js/admin.js');
  }
}

// add css file for mobile devices
function survey_wptouch_add_css() {
  global $wptouch_pro;
  if(wp_is_mobile()) {
    wp_register_style('survey_mgmt_mobile_styles', SURVEY_MGMT_PLUGIN_URL . '/css/mobile.css');
    wp_enqueue_style('survey_mgmt_mobile_styles');
  }
}

// Question Topic Inactive START
function set_topic_is_inactive($category_ID, $omit_form_check = false)	{
	
	global $survey;
	
	$current_option_value = get_option($survey->option_name_innactive_categories);
	_log('set_topic_is_inactive previous category list: ' . print_r($current_option_value, true));
		
	if ((array_key_exists($survey->checkbox_is_innactive_name, $_POST) && $_POST[$survey->checkbox_is_innactive_name]) || $omit_form_check)	{
	// category is set as inactive

		if (!$current_option_value)	{
			$new_option_value = array($category_ID);
			add_option($survey->option_name_innactive_categories, $new_option_value, '', 'no');
		} else	{
			if (!in_array($category_ID, $current_option_value))	{
				array_push($current_option_value, $category_ID);
				update_option($survey->option_name_innactive_categories, $current_option_value);
			} else	{
				// category alreadey set as innactive, no changes required
			}
		}
	} else	{
	// category is NOT set as innactive
	
		if (!$current_option_value || empty($current_option_value))	{
			// category not set as innactive, no options exist yet, no changes required
		} else	{
			if (in_array($category_ID, $current_option_value))	{
				// remove category from options
				foreach ($current_option_value as $i => $value) {
					if ($value == $category_ID)	{
						unset($current_option_value[$i]);
					}
				}
				update_option($survey->option_name_innactive_categories, array_values($current_option_value));
			} else	{
				// category not set as innactive, neither in options, no changes required
			}
		}
	}
	
	$new_option_value = get_option($survey->option_name_innactive_categories);
	_log('set_topic_is_inactive new category list: ' . print_r($new_option_value, true));
}

function delete_question_topics($category_ID)	{
	
	global $survey;
	
	$current_option_value = get_option($survey->option_name_innactive_categories);
	$update = false;
	if ($current_option_value && !empty($current_option_value))	{
		foreach ($current_option_value as $i => $value) {
			if ($value == $category_ID)	{
				unset($current_option_value[$i]);
				$update = true;
			}
		}
		if ($update)	{
			update_option($survey->option_name_innactive_categories, array_values($current_option_value));
			_log('deleted category with ID ' . $category_ID . ' removed from list of innactive ones');
		}
	}
}

function question_topics_add_activity_checkbox($category)	{

	global $survey;

	$checked = false;
	if (is_object($category))	{
		// we are in the edit form
		$current_option_values = get_option($survey->option_name_innactive_categories);
		if ($current_option_values && in_array($category->term_id, $current_option_values))	{
			$checked = true;
		}
	} else	{
		// we are in the add form
	}
	
	$result = '<table class="form-table">' . "\n";
	$result .= '<tr class="form-field">' . "\n";
	$result .= '<th scope="row" valign="top"><label for="topic_is_inactive">Inaktiv</label></th>' . "\n" .'<td>';

	if ($checked)	{
		$result .= '<input type="checkbox" name="' . $survey->checkbox_is_innactive_name . '" id="topic_is_inactive" checked>';
	} else	{
		$result .= '<input type="checkbox" name="' . $survey->checkbox_is_innactive_name . '" id="topic_is_inactive">';
	}
	
	$result .= '<p class="description">Themenkreis ist inaktiv wenn Hacken gesetzt ist</p></td>' . "\n";
	$result .= '</tr>' . "\n";
	$result .= '</table>' . "\n";
	
	echo $result;
}
// Question Topic Inactive END


function change_home( $args ) {
	$language = qtranxf_getLanguage();

	switch ($language)	{
		case 'de':
		return preg_replace('/>Home</', '>Alle Themenkreise<', $args, 1);
		case 'fr':
		return preg_replace('/>Accueil</', '>Tous les thèmes<', $args, 1);
		case 'it':
		return preg_replace('/>Home</', '>Tutti gli argomenti<', $args, 1);
		default:
		_log('home_by_language for UNKNOWN language ' . $language);
		return '%';
	}
}

/* For adding custom field to gallery popup */
function survey_mgmt_image_attachment_fields_to_edit($form_fields, $post) {
 
  // load languages
  global $q_config;
  
  // get saved data
  $saved = get_post_meta($post->ID, 'image_langs', true);
  
  // generate html of checkboxes
  $checkboxes = '';
  foreach($q_config['enabled_languages'] as $lang) {
    $id = 'image_langs_' . $post->ID . '_'.$lang;
    // load values for this item
    $checked = 0;
    if(!empty($saved)) $checked = ($saved[$lang] == 1);
    $checkboxes .= '<label for="' . $id . '"><input type="checkbox" name="attachments[' . $post->ID . '][image_langs][' . $lang . ']" id="' . $id . '" value="1" ' . ($checked ? ' checked' : '') . ' />&nbsp;' . $q_config['language_name'][$lang] . '</label><br />';
  }
  
	$form_fields['image_langs'] = array(
		'label' => 'Sprachen',
        'input' => 'html',
        'html' => $checkboxes,
        'helps' => 'In welcher Sprache soll dieses Bild angzeigt werden?',
	);
   return $form_fields;
}
add_filter('attachment_fields_to_edit', 'survey_mgmt_image_attachment_fields_to_edit', 10, 2);


function survey_mgmt_image_attachment_fields_to_save($post, $attachment) {

    print_r("survey_mgmt_image_attachment_fields_to_save");

  // load languages
  global $q_config;
  
  $save = array();
  foreach($q_config['enabled_languages'] as $lang) {
    $save[$lang] = ($attachment['image_langs'][$lang] ? 1 : 0);
  }
  survey_mgmt_set_postmeta($post['ID'], 'image_langs', $save);
	return $post;
}
add_filter('attachment_fields_to_save', 'survey_mgmt_image_attachment_fields_to_save', null , 2);




function activation_container() {
  wp_schedule_event(time(), 'daily', 'survey_cron');
}
function deactivation_container() {
  wp_clear_scheduled_hook('survey_cron');
}


global $survey;

// change name of "Home" in pages navigation
// add_filter( 'wp_page_menu_args', 'schatz_page_menu_args' );
add_filter('wp_page_menu','change_home');

// adding the post-type $survey->name ("survey_question")
add_action('init', 'create_post_type' );

// add taxonomies (difficulty level, topics)
add_action('init', 'create_question_taxonomies');

// display question, answers and form elements rather than the content
add_filter('the_content', 'content_to_questionform_filter');

// overwrite titles for survey_questions
add_filter('title_save_pre', 'title_save_pre_filter');

// change content before its saved (replacing empty languages by @)
add_filter('content_save_pre', 'content_save_pre_filter');

// filter posts containing questions in the current language
add_filter('posts_where' , 'posts_where');


// shortcode [survey_mgmt] and [survey_mgmt id="1"]
add_shortcode(SURVEY_MGMT_SHORTCODE_NAME, 'survey_shortcode');

// __() function (i18n)
add_action('init', 'load_internationalisation');

// extra column to list of questions in admin interface
add_filter('manage_posts_columns', 'question_columns');
add_action('manage_posts_custom_column', 'question_custom_column');

// saving answers when post is saved
add_action('save_post', 'survey_question_save');

// deleting answers when post is deleted
add_action('delete_post', 'survey_question_delete');

add_action('wp_print_styles', 'enqueue_survey_mgmt_styles' );
add_action('init', 'enqueue_survey_scripts' );
add_action('admin_print_styles', 'enqueue_custom_admin_css');
add_action('admin_print_scripts', 'enqueue_custom_admin_js');

// question topic inactive
add_action('create_question_topics', 'set_topic_is_inactive');
add_action('edit_question_topics', 'set_topic_is_inactive');
add_action('delete_question_topics', 'delete_question_topics');
add_action('question_topics_add_form_fields', 'question_topics_add_activity_checkbox');
add_action('question_topics_edit_form', 'question_topics_add_activity_checkbox');

add_filter('post_edit_form_tag', 'modify_post_form_tag_filter');

add_action( 'plugins_loaded', 'survey_wptouch_add_css', 12 );

add_action('survey_cron', 'survey_mgmt_cron');


