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

class survey_survey {

  private $session_id;
  private $questions = array();
  private $questions_answered = array();
  private $topics_terms = array();
  private $levels_terms = array();
  private $locale_cde;
  private $tries_option_name;
  private $tries;
  private $total_questions_option_name;
  private $total_questions;
  /*private $correct_questions = array();
  private $correct_questions_option_name;*/

	public function __construct()	{
		global $survey;

		$this->locale_cde = survey_get_locale();
		$this->session_id = session_id();

		if (!is_array($this->questions = get_option($survey->option_name_questions . $this->session_id))) {
			$this->questions = array();
		}

		if (!is_array($this->questions_answered = get_option($survey->option_name_questions_answered . $this->session_id))) {
			$this->questions_answered = array();
		}
		
		//added @wase
		/*if (!is_array($this->correct_questions = get_option($survey->correct_questions_option_name . $this->session_id))) {
			$this->correct_questions = array();
		}*/

		$this->topics_terms = get_option('topics_terms_' . $this->session_id);
		$this->levels_terms = get_option('levels_terms_' . $this->session_id);
    
    if(is_array($this->topics_terms) && is_array($this->levels_terms)) {
      $this->tries_option_name = 'tries_' . implode('|', $this->topics_terms) . '@' . implode('|', $this->levels_terms) . '_' . $this->session_id;
      if(!$this->tries = get_option($this->tries_option_name)) {
        $this->tries = 0;
      }      
      $this->total_questions_option_name = 'total_questions_' . implode('|', $this->topics_terms) . '@' . implode('|', $this->levels_terms) . '_' . $this->session_id;
      if(!$this->total_questions = get_option($this->total_questions_option_name)) {
        $this->total_questions = 0;
      }
    }
	
	}
	
	function get_sessionid() {
		return $this->session_id;
	}
  
	private function get_count_questions_total() {
		return (count($this->questions_answered) + count($this->questions));
	}
	
	private function get_timer() {
		global $survey;
		if (($timer = get_option($survey->option_name_timer . $this->session_id)) > 0) {
			return (time() - $timer);
		}
		return;
	}
  
	private function set_terms($name, $terms) {
		$terms_name = $name . '_terms';
		$this->$terms_name = $terms;
		$option_name = $terms_name . '_' . $this->session_id;
		survey_set_option($option_name, $terms);    
	}

	private function set_timer() {
		global $survey;
		survey_set_option($survey->option_name_timer . $this->session_id, time());
	}

	/**
	* $parent_cat (int): The id of the parent-category to display the terms. only of interest on 'cat-selection' mode
	*/
	public function out($parent_cat = false) {
		global $survey;

		_log('generating output for category with ID ' . $parent_cat);

		// something to save?
		if(array_key_exists('survey_question_topics', $_POST) && is_array($_POST['survey_question_topics'])) {
			_log('Setting topic-terms to ' . print_r($_POST['survey_question_topics'], true));
			$this->set_terms('topics', $_POST['survey_question_topics']);
		}
		
		if(array_key_exists('survey_difficulty_levels', $_POST) && is_array($_POST['survey_difficulty_levels'])) {
			_log('Setting level-terms to ' . print_r($_POST['survey_difficulty_levels'], true));
			$this->set_terms('levels', $_POST['survey_difficulty_levels']);
			_log('Determining questions...');
			$this->determine_questions();
		}
		
		if(array_key_exists('survey_answer', $_POST) && $_POST['survey_answer']) {
			// process given answer
			_log('Processing answer...');
			$this->process_answer($_POST['survey_post_id'], $_POST['survey_answer']);
		}
		
		// redo incorrect answers
		if(array_key_exists('survey_redo_incorrect', $_POST) && $_POST['survey_redo_incorrect']) {
			if(is_array($_POST['survey_incorrect']) && count($_POST['survey_incorrect']) > 0) {
				_log('Storing incorrect answers to redo them.');
				$this->questions = $_POST['survey_incorrect'];
				survey_set_option($survey->option_name_questions . $this->session_id , $_POST['survey_incorrect']);
				$this->questions_answered = array();
				delete_option($survey->option_name_questions_answered . $this->session_id);
			}
		}
		
		// regularly, 'survey_next_question' will be hit -> serve new question
		// in some cases, we will have to resume a survey -> serve new question
		// or evaluate the survey, even if not every question has been answered -> evaluate
        $onsubmit = '';
		if(survey_is_in_active_survey()) {
			if(
				count($this->questions) == 0
				  ||
				(array_key_exists('evaluate_survey', $_POST) && $_POST['evaluate_survey'] && (count($this->questions_answered) > 0))
			) {
				_log('Evaluating survey...');
				$out = $this->evaluate();
			} else {
				// when it's the first question, set timer
				if(count($this->questions_answered) == 0) {
				  $this->set_timer();
				}
				$out = $this->serve_question();
			}
		} else {
			// initial form (term selection)
			$out = $this->cat_selection($parent_cat);
			$onsubmit = 'return survey_check_selection_form(this)';
		}
		// prepare output form
		$start = '<form action="' . survey_build_url() . '" method="post" onsubmit="' . $onsubmit . '"><div class="survey_main">';
		$end = '</div></form>';

		return $start . $out . $end;
	}
  
	private function process_answer($question_id, $answer)	{
		global $wpdb, $survey;
		
		// update the two arrays
		if (is_numeric($index = array_search($question_id, $this->questions)))	{
			_log('Moving question ' . $question_id . ' from questions to questions_answered');
			unset($this->questions[$index]);
			_log($this->questions_answered);
			array_push($this->questions_answered, $question_id);
			_log($this->questions_answered);
			survey_set_option($survey->option_name_questions . $this->session_id, $this->questions);
			survey_set_option($survey->option_name_questions_answered . $this->session_id, $this->questions_answered);
		}

		// reset question if already answered
		$wpdb->query("DELETE FROM " . $survey->table_useranswers . " WHERE sess_id = '" . $this->session_id . "' AND question_id = '" . $question_id . "'");

		$question_object = new survey_question($question_id);

		// store to database
		switch($question_object->get_answertype()) {
			case 1:
				// value answer type
				$wpdb->insert($survey->table_useranswers, array('sess_id' => $this->session_id,'question_id' => $question_id, 'answer_value' => $answer));
				break;
			case 2:
			case 3:
				// reference answer type
				if(!is_array($answer)) {
					$answ = $answer;
					$answer = array();
					$answer[$answ] = 'on';
				}
				
				foreach($answer as $a_id => $a) {
					$wpdb->insert($survey->table_useranswers, array('sess_id' => $this->session_id,'question_id' => $question_id, 'answer_id' => $a_id));
				}
				
				break;
		}

		// done
		_log('answer \'' . implode('', $answer) . '\' to question[' . $question_id . '] given by session_id[' . $this->session_id . '] processed');
	}

    private function serve_question($post_id = false)
    {
        global $survey, $CategoryImagesII, $stats;

        if (!$post_id) {
            _log('Picking a random question out of the pool');
            $post_id = $this->questions[array_rand($this->questions)];
        }

        // get category of this post
        $terms = wp_get_post_terms($post_id, $survey->taxonomy_question_topics, array());
        foreach ($terms as $term) {
            if ($img = $CategoryImagesII->get_image_url($term->term_id, 'original', qtrans_getLanguage())) {
                $imgs[] = $img;
            }
        }
        $term_img_html = null;
        if (isset($imgs) && is_numeric($img_id = array_rand($imgs))) {
            $term_img_html = '<div class="survey_question_cat_img"><img src=' . $imgs[$img_id] . ' /></div>';
        }

        if (is_object($question = new survey_question($post_id))) {
            $out = '';

            // write stats
            $stats->hit($post_id, $terms, 1);

            $out .= ($term_img_html ? $term_img_html : '');
            $out .= '<h1 class="entry-title">' . sprintf(__('Question %1$d of %2$d', 'survey_mgmt'), (count($this->questions_answered) + 1), $this->get_count_questions_total()) . '</h1>';
            $out .= $question->html();
            $out .= '<input type="hidden" name="survey_post_id" value="' . $question->get_id() . '" />';
            $out .= '<div class="survey_buttons">';
            if ((count($this->questions_answered) + 1) != $this->get_count_questions_total()) {
                $out .= '<div class="survey_button_next"><input type="submit" name="survey_next_question" class="survey_submit_button" value="' . __('Next question', 'survey_mgmt') . '" /></div>';
                $out .= $this->end_actual_survey(__('Evaluate survey', 'survey_mgmt'));
            } else {
                $out .= $this->end_actual_survey(__('Evaluate survey', 'survey_mgmt'));
            }
            $out .= '</div><div class="survey_buttons_end"></div>';


        } else {
            // we're screwed.
            $out = __('An error occured. Question not found.', 'survey_mgmt');
            _log($out);
        }
        return $out;
    }


    private function evaluate()
    {
        global $wpdb, $survey;

        /*
            $score = $wpdb->get_var($wpdb->prepare("SELECT COUNT(DISTINCT qha.question_id)
                FROM " . $survey->table_questionshaveanswers . " qha, " . $survey->table_useranswers . " ua
                WHERE qha.correct = 1
                AND qha.question_id = ua.question_id
                AND qha.answer_id = ua.answer_id
                AND ua.sess_id = '" . $this->session_id . "'
            " ));
            */
        $score = $wpdb->get_var($wpdb->prepare("SELECT COUNT(DISTINCT qha.question_id)
			FROM " . $survey->table_questionshaveanswers . " qha, " . $survey->table_useranswers . " ua 
			WHERE qha.correct = 1 
			AND qha.question_id = ua.question_id 
			AND qha.answer_id = ua.answer_id 
			AND ua.sess_id = '%s'
		", $this->session_id));


        $incorrect_questions = $wpdb->get_results("SELECT ua.question_id
			FROM " . $survey->table_questionshaveanswers . " qha, " . $survey->table_useranswers . " ua 
			WHERE qha.correct != 1
			AND qha.question_id = ua.question_id 
			AND qha.answer_id = ua.answer_id 
			AND ua.sess_id = '" . $this->session_id . "'
		", ARRAY_A);

        if (is_array($incorrect_questions)) {
            $tmp = array();
            foreach ($incorrect_questions as $value) {
                $tmp[] = $value['question_id'];
            }
            $incorrect_questions = $tmp;
        }


        // set try-counter +1
        $this->tries++;
        survey_set_option($this->tries_option_name, $this->tries);

        // count score to total_questions
        $this->total_questions = $this->total_questions + $score;
        survey_set_option($this->total_questions_option_name, $this->total_questions);


        //$rate = round(100/$this->get_count_questions_total()*$score);
        $number_of_questions_answered = count($this->questions_answered);
        $rate = 0;

        if ($number_of_questions_answered > 0) {
            $rate = round(100 / $number_of_questions_answered * $score);
        }

        if ($time = $this->get_timer()) {
            $hours = intval(intval($time) / 3600);
            $minutes = intval(($time / 60) % 60);
            $seconds = intval($time % 60);

            survey_set_option('timer_end_' . $this->session_id, $hours . ',' . $minutes . ',' . $seconds); //save time easy to show
        }

        $out = '';
        $out .= '<div class="survey_evaluation">';
        $out .= '<h1 class="entry-title">' . __('Your result', 'survey_mgmt') . '</h1>';
        $out .= '<p>' . __('Thank you for participating', 'survey_mgmt') . '</p>';

        if ($time) {
            $out .= '<p>';
            $out .= __('It took you', 'survey_mgmt') . ' <span style="font-weight: bold;">';

            if ($hours > 0) {
                $out .= $hours . ' ';
                if ($hours == 1) {
                    $out .= __('hour', 'survey_mgmt');
                } else {
                    $out .= __('hours', 'survey_mgmt');
                }
                $out .= ' ' . __('and', 'survey_mgmt') . ' ';
            }

            $out .= $minutes . ' ';

            if ($minutes == 1) {
                $out .= __('minute', 'survey_mgmt');
            } else {
                $out .= __('minutes', 'survey_mgmt');
            }

            $out .= ' ' . __('and', 'survey_mgmt') . ' ';
            $out .= $seconds . ' ';

            if ($seconds == 1) {
                $out .= __('second', 'survey_mgmt');
            } else {
                $out .= __('seconds', 'survey_mgmt');
            }

            $out .= '</span> ' . sprintf(__('to complete %d questions.', 'survey_mgmt'), count($this->questions_answered));
            $out .= '</p>';
        }

        $out .= '
		<div class="survey_resultbox_outer">
		<div class="survey_resultbox_inner" style="width: ' . $rate . '%;"></div>
		<span class="survey_percentage_label">0%</span>
		<span class="survey_percentage_label" style="left: 47%;">50%</span>
		<span class="survey_percentage_label" style="right: 0px;">100%</span>
		</div>';

        $out .= '<div class="survey_result_judgement">' . sprintf(__('You answered %1$d out of %2$d questions correctly (%3$d%%).', 'survey_mgmt'), $score, count($this->questions_answered), $rate);
        $out .= ' ' . __('This is', 'survey_mgmt') . ' <span style="font-weight: bold;">';

        switch ($rate) {
            case (0 < $rate && $rate < 20):
                $out .= __('poor', 'survey_mgmt');
                break;
            case (20 <= $rate && $rate < 40):
                $out .= __('fair', 'survey_mgmt');
                break;
            case (40 <= $rate && $rate < 60):
                $out .= __('good', 'survey_mgmt');
                break;
            case (60 <= $rate && $rate < 80):
                $out .= __('very good', 'survey_mgmt');
                break;
            case (80 <= $rate):
                $out .= __('excellent', 'survey_mgmt');
                break;
        }

        $out .= '</span></div>';

        $out .= '<div class="survey_result_details">';

        if (is_array($this->topics_terms)) {
            $out .= '<p><span class="survey_result_terms">' . __('Chosen topics', 'survey_mgmt') . ': </span>';
            $i = 0;
            foreach ($this->topics_terms as $term) {
                $term = qtrans_useTermLib(get_term($term, $survey->taxonomy_question_topics));
                if ($i > 0) $out .= ', ';
                $out .= $term->name;
                $i++;
            }
            $out .= '<br />';
            if (is_array($this->levels_terms)) {
                $out .= '<span class="survey_result_terms">' . __('Level', 'survey_mgmt') . ': </span>';
                $i = 0;
                foreach ($this->levels_terms as $term) {
                    $term = qtrans_useTermLib(get_term($term, $survey->taxonomy_difficulty_levels));
                    if ($i > 0) $out .= ', ';
                    $out .= $term->name;
                    $i++;
                }
                $out .= '<br />';
            }
            $out .= '<span class="survey_result_tries">' . __('Total tries', 'survey_mgmt') . ': </span> ' . $this->tries . '<br />';
            $out .= '<span class="survey_result_total">' . __('Total correct questions', 'survey_mgmt') . ': </span> ' . $this->total_questions . '<br />';
            $out .= '</p>';
        }
        $out .= '<div class="survey_print_button"><input type="button" class="print_button" value="' . __('Print your result', 'survey_mgmt') . '" onClick="window.print()"></div>';
        $out .= '</div>';


        $out .= '<div class="survey_new_button"><input type="submit" name="survey_new" value="' . __('New survey', 'survey_mgmt') . '" /></div>';

        if ((is_array($incorrect_questions) && count($incorrect_questions) > 0)) {
            foreach ($incorrect_questions as $key => $question_id) {
                $out .= '<input type="hidden" name="survey_incorrect[]" value="' . $question_id . '" />';
            }
            $out .= '<div class="survey_redo_incorrect_button"><input type="submit" name="survey_redo_incorrect" value="' . __('Redo incorrect questions', 'survey_mgmt') . '" /></div>';
        }
        $out .= '</div>';

        //added @wase
        /*$corrects = get_option($survey->correct_questions_option_name . $this->session_id);

        for($tries_cn = 1; $tries_cn < $this->tries; $tries_cn++){
            $out .= '<br/>Durchgang ' . $tries_cn; //ev. __('Try', 'survey_mgmt')
            $out .= '<br/>' . __('Total correct questions', 'survey_mgmt') . ': ' . $corrects[$tries_cn-1];
        }

        $this->correct_questions = $this->total_questions;
        survey_set_option($this->$correct_questions_option_name, $this->correct_questions);*/

        $wpdb->query("DELETE FROM " . $survey->table_useranswers . " WHERE sess_id = '" . $this->session_id . "'");
        //delete_option($survey->option_name_questions . $this->session_id);
        survey_set_option('total_questions_answered_report_' . $this->session_id, count($this->questions_answered));
        survey_set_option($survey->option_name_questions_answered . $this->session_id, array());
        //delete_option($survey->option_name_timer . $this->session_id);
        $this->questions = array();
        $this->questions_answered = array();
        if ($incorrect_questions == 0) {
            //delete_option($this->tries_option_name);
            //delete_option($this->total_questions_option_name);
        }

        return $out;
    }

	private function cat_selection($parent_cat = false) {
	
		global $survey;

		if(array_key_exists('survey_choose_level', $_POST) && $_POST['survey_choose_level']) {
			$taxonomy = array('name' => __('Difficulty level', 'survey_mgmt'), 'id' => $survey->taxonomy_difficulty_levels);
			$submit_name = 'survey_next_question';
			$submit_value = __('Start survey', 'survey_mgmt');
			
			$all_cats = false;
			$args = array();
		} else {
			$taxonomy = array('name' => __('Topic', 'survey_mgmt'), 'id' => $survey->taxonomy_question_topics);
			$submit_name = 'survey_choose_level';
			$submit_value = __('Next', 'survey_mgmt');
			
			if(is_numeric($parent_cat)) {
				$all_cats = false;
				$args = array(
					'child_of' => $parent_cat
				);
			} else {
				$all_cats = true;
			}
		}
		$out = '<div class="survey_cat_choose">';
		$out .= '<h3>' . $taxonomy['name'] . '</h3>';
		$out .= '<table class="survey_cat_choose_maintable" id="survey_cat_choose_maintable" cellpadding="0" cellspacing="0">';
		
		if($all_cats) {
			// print all parents
			foreach(survey_survey::get_selected_categories($taxonomy['id'], array('parent' => 0)) as $term) {
        $color = get_tax_meta($term->term_id,'term_color');
				$subelement_id = 'subcats_' . $term->term_id;
				$chooseall_id = 'chooseall_' . $term->term_id;
				$out .= '<tr><td class="survey_cat_choose_spacer2"></td></tr>';
				$out .= '
				<tr class="arrow_right">
				<td class="survey_cat_choose_parent" style="' . ($color ? 'background-color:'.$color.'; ' : '') . 'background-image: url(\'' . SURVEY_MGMT_PLUGIN_URL . '/img/arrow_right.png\');" onclick="showhide(\'' . $subelement_id . '\');showhide(\'' . $chooseall_id . '\');switch_arrow(this);">
				' . $term->name . '
				</td>
				<td class="survey_cat_choose_parent_right" ' . ($color ? 'style="background-color:'.$color.';"' : '') . '>
				<span id="' . $chooseall_id . '" class="survey_cat_choose_toggle" style="display: none;" onclick="toggle_all_in(\'' . $subelement_id . '\')">' . __('(un)choose all', 'survey_mgmt') . '</span>
				</td>
				</tr>';

				$out .= '
				<tr id="' . $subelement_id . '" style="display: none;">
				<td colspan="2" class="survey_cat_choose_subtd">
				<table class="survey_cat_choose_subtable">';
				foreach(survey_survey::get_selected_categories($taxonomy['id'], array('child_of' => $term->term_id)) as $term) {
					$out .= '
					<tr>
					<td><label for="' . $term->term_id . '">' . $term->name . '</label></td>
					<td class="survey_cat_choose_spacer"></td>
					<td class="survey_cat_choose_right">
					<input type="checkbox" name="survey_' . $taxonomy['id'] . '[]" value="' . $term->term_id . '" id="' . $term->term_id . '" class="survey_cat_choose_checkbox" />
					</td>
					</tr>';
				}
				$out .= '
				</table>
				</td>
				</tr>';
			}
		} else {
			// print only subterms of a specific parent ($parent_cat)

			$out .= '
			<tr>
			<td class="survey_cat_choose_right" colspan="3">
			<span class="survey_cat_choose_toggle" onclick="toggle_all_in(\'survey_cat_choose_maintable\')">' . __('(un)choose all', 'survey_mgmt') . '</span>
			</td>
			</tr>';
			
			// FIXME (alex): check whether questions exist for levels
			// if (array_key_exists('survey_choose_level', $_POST) && $_POST['survey_choose_level'])	{
				// get levels that contain questions contained in all topics of $this->topics_terms as well as in current language
			// }
			
			
			foreach(survey_survey::get_selected_categories($taxonomy['id'], $args) as $term) {
				$out .= '<tr><td><label for="' . $term->term_id . '">' . $term->name . '</label></td><td class="survey_cat_choose_spacer"></td><td class="survey_cat_choose_right"><input type="checkbox" name="survey_' . $taxonomy['id'] . '[]" value="' . $term->term_id . '" id="' . $term->term_id . '" class="survey_cat_choose_checkbox" /></td></tr>';
			}
		}
		$out .= '</table>';
		$out .= '</div>';

		$out .= '<div class="survey_buttons">';
		$out .= '<div class="survey_button_next"><input type="submit" value="' . $submit_value . '" accesskey="p" id="' . $submit_name . '" class="survey_submit_button" name="' . $submit_name . '"></div>';
		$out .= '<div class="survey_button_resume">' . $this->resume_existing_survey(__('Resume survey', 'survey_mgmt')) . '</div>';
		$out .= '</div><div class="survey_buttons_end"></div>';

		return $out;
	}
  
	public static function get_selected_categories($taxonomy_id, $args)	{
		
		$all = get_terms($taxonomy_id, $args);
		$active = survey_survey::remove_inactive_categories($all);
		$language = survey_survey::remove_categories_without_questions_in_language($active);
		
		return $language;
	}
	
	private static function remove_categories_without_questions_in_language($categories)	{
	
		$result = array();
		foreach ($categories as $category)	{
			if (survey_survey::category_contains_questions_in_language($category))	{
				array_push($result, $category);
			}
		}
	
		return $result;
	}
	
	private static function category_contains_questions_in_language($category)	{
		global $wpdb;
		
		// log('category_contains_questions_in_language checking if category ' . $category->term_id . ' (' . $category->name . ') contains questions in ' . qtrans_getLanguage());
		
		$sql = '
			SELECT count(p.ID) 
			FROM ' . $wpdb->prefix . 'posts p, ' . $wpdb->prefix . 'term_relationships tr, ' . $wpdb->prefix . 'term_taxonomy tt 
			WHERE p.post_content NOT LIKE \'' . post_by_language() . '\'
			AND p.ID = tr.object_id 
			AND tr.term_taxonomy_id = tt.term_taxonomy_id 
			AND tt.term_id = ' . $category->term_id . '
		';
		
		// _log('category_contains_questions_in_language query: ' . $sql);
		
		$number_of_questions_in_language = $wpdb->get_var($sql);
		
		_log('category_contains_questions_in_language category ' . $category->term_id . ' (' . $category->name . ') contains ' . $number_of_questions_in_language . ' questions in ' . qtrans_getLanguage());
		
		// we need at least one
		return $number_of_questions_in_language >= 1;
	}
	
	private static function remove_inactive_categories($categories)	{
		global $survey;
		
		$current_option_value = get_option($survey->option_name_innactive_categories);
		if (!$current_option_value || empty($current_option_value))	{
			// no inactive topics are defined
			return $categories;
		}

		$result = array();
		foreach ($categories as $category)	{
			if (!in_array($category->term_id, $current_option_value))	{
				array_push($result, $category);
			}
		}

		return $result;
	}
  
	private function determine_questions() {
		global $wpdb, $survey;

		$sql = 'SELECT lhs.ID
			FROM (
				SELECT p.ID
				FROM wp_posts p, wp_term_relationships tr
				WHERE tr.term_taxonomy_id IN (' . implode(',',$this->levels_terms) . ')
				AND p.ID = tr.object_id
				AND p.post_type = \'survey_question\'
				AND p.post_content NOT LIKE \'' . post_by_language() . '\'
			) lhs, wp_term_relationships tr
			WHERE tr.term_taxonomy_id IN (' . implode(',',$this->topics_terms) . ')
			AND lhs.ID = tr.object_id
			ORDER BY RAND()
			LIMIT ' . $survey->number_of_questions_to_select;

		_log('querying posts with ' . $sql);

		$result = $wpdb->get_results($sql);

		$p = array();
		foreach($result as $k => $post) {
			$p[] = $post->ID;
		}
		survey_set_option($survey->option_name_questions . $this->session_id , $p);
		// save post-ids in instance
		$this->questions = $p;
	} 

  /**
   * $type str(button|link) type of the output
   *
   */
	private function resume_existing_survey($label) {
		if(count($this->questions) > 0) {
			$out = '
				<div class="survey_resume_existing_survey">
				<input type="submit" name="resume_survey" value="' . $label . '" id="resume_survey" onclick="change_id_name(this, \'resume_survey_submitted\')" />
				</div>';
		}	// FIXME (alex) else?
			// weeee gonnnaaa diiiieeee!!!!!
		else	{
			$out = '';
		}
		return $out;
	}

	/**
	* $type str(button|link) type of the output
	*
	*/
	private function end_actual_survey($label) {

		if(count($this->questions_answered) >= 0) {
			$out = '
			<div class="survey_end_actual_survey">
			<input type="submit" name="evaluate_survey" value="' . $label . '" />
			</div>';
		}	// FIXME (alex) else?
		else	{
			$out = '';
		}
		return $out;
	}

}
