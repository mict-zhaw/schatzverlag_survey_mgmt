<?php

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


class survey_question {

	private $question_id;    // post-id
	private $question_title; // post-title (Question[n])
	private $question_value; // post-content
	
	private $answertype;	
	private $answers = array();
	private $correct_answers = array(); // array IDs of the correct answers
	private $notgiven_answers = array(); // array IDs of the answers that weren't given

	private $post_data; // the wp-post itself

	private $locale_cde;
	
	public function __construct($question_id)	{
		global $wpdb, $survey;

		// TODO (alex) check if question exists? what if not?
		if (!survey_question::exists($question_id))	{
			die('unable to instantiate question with ID ' . $question_id . ': no such question');
		}
		
		$this->locale_cde = survey_get_locale();
		$this->question_id = $question_id;
		$this->post_data = get_post($question_id);		
		
		// retrieve the question
		$question = $wpdb->get_results("
			SELECT p.post_content, p.post_title 
			FROM " . $wpdb->prefix . "posts p 
			WHERE p.id = " . $this->question_id,
			ARRAY_A
		);
		$this->question_value = $question[0]['post_content'];
		$this->question_title = $question[0]['post_title'];
		$this->answertype = get_post_meta($this->question_id, 'answertype', true);

		
		// retrieve the answers
		$tmp_answers = $wpdb->get_results("
			SELECT a.id, a.answer 
			FROM " . $survey->table_answers . " a INNER JOIN " . $survey->table_questionshaveanswers . " qha ON a.id = qha.answer_id
			WHERE qha.question_id = " . $this->question_id
		, ARRAY_A);
		foreach($tmp_answers as $key => $answer) {
			$answer['answer'] = qtrans_split($answer['answer']);
			$this->answers[] = $answer;
		}
		
		$cor_answ = $wpdb->get_results("
			SELECT a.answer_id 
			FROM " . $survey->table_questionshaveanswers . " a
			WHERE a.question_id = " . $this->question_id . " AND a.correct = 1"
		, ARRAY_A);
		foreach($cor_answ as $key => $value) {
			$answ_id = $value['answer_id'];
			$this->correct_answers[$answ_id] = $answ_id;
		}
		
		$no_answ = $wpdb->get_results("
			SELECT a.answer_id 
			FROM " . $survey->table_questionshaveanswers . " a
			WHERE a.question_id = " . $this->question_id . " AND a.correct is NULL"
		, ARRAY_A);
		foreach($no_answ as $key => $value) {
			$answ_id = $value['answer_id'];
			$this->notgiven_answers[$answ_id] = $answ_id;
		}
	}

	public function set_answers($answers, $reuse = false)	{
		global $wpdb, $survey;
		$reuse_cde = '';
		if($reuse) {
			$reuse_cde = survey_question::get_answer_reusecode();
		}
		foreach($answers as $key => $answer) {
			if(max(strlen($answer['answer']['de']), strlen($answer['answer']['it']), strlen($answer['answer']['fr'])) > 0) {
				$correct = 0;
				if(array_key_exists('correct', $answer) && $answer['correct'] == 'on') $correct = 1;
				if(strlen($answer['answer']['de']) == 0) $answer['answer']['de'] = '@';
				if(strlen($answer['answer']['fr']) == 0) $answer['answer']['fr'] = '@';
				if(strlen($answer['answer']['it']) == 0) $answer['answer']['it'] = '@';
				$imploded = qtrans_join(stripslashes_deep($answer['answer']));
				// update or create?
				if(array_key_exists('id', $answer) && !is_null($answer['id']) && $answer['id'] != "") {
					$rows_affected = $wpdb->update( $survey->table_answers, array( 'answer' => $imploded, 'reuse' => $reuse_cde ), array('id' => $answer['id']));
					survey_question::update_answer_to_question($this->question_id, $answer['id'], $correct);
				} else {
					$rows_affected = $wpdb->insert( $survey->table_answers, array( 'answer' => $imploded, 'reuse' => $reuse_cde ));
					survey_question::add_answer_to_question($this->question_id, $wpdb->insert_id, $correct);
				}
			} else {
				if(array_key_exists('id', $answer)) {
					$wpdb->query('DELETE FROM ' . $survey->table_answers . ' WHERE id = ' . $answer['id']);
					$wpdb->query('DELETE FROM ' . $survey->table_questionshaveanswers . ' WHERE answer_id = ' . $answer['id']);
					_log('answer ' . $answer['id'] . ' deleted.');
				}
			}
		}
		$this->answers = $answers;
	}
		
	function set_answertype($answertype) {
		if(!get_post_meta($this->question_id, 'answertype', true)) {
			add_post_meta($this->question_id, 'answertype', $answertype);
		} else {
			update_post_meta($this->question_id, 'answertype', $answertype);
		}
		//$rows_affected = $wpdb->update( $survey->table_questions, array( 'answertype' => ), array('id' => $this->question_id));
		$this->answertype = $answertype;
	}
	
	function get_id() {
		return $this->question_id;
	}
	
	function get_question_value() {
		$split = qtrans_split($this->question_value);
		return $split[$this->locale_cde];
	}
	
	function get_answers($only_active_lang = false) {
		if($only_active_lang) {
			foreach($this->answers as $key => $answer) {
				$this->answers[$key]['answer'] = $this->answers[$key]['answer'][$this->locale_cde];
			}
		}
		return $this->answers;
	}
	
	function get_answertype() {
		return $this->answertype;
	}
	
	function get_correct_answers() {
		return $this->correct_answers;
	}
	
	function get_notgiven_answers() {
		return $this->notgiven_answers;
	}
	
	public function html() {
		$out = '<div class="survey_question_value">' . $this->get_question_value() . '</div>';
		$out .= '<table>';
		switch($this->get_answertype()) {
			case 1:
				$out .= '
					<tr>
						<td class="survey_answer_input"><label for="survey_answer_' . $answer['id'] . '">' . __('Your answer', 'survey_mgmt') . '</label></td>
						<td class="survey_answer_spacer"></td>
						<td class="survey_answer_text"><input type="text" name="survey_answer" id="survey_answer_' . $answer['id'] . '" class="survey_answer_single" /></td>
					</tr>';
				break;
			case 2:
				if(is_array($answers = $this->get_answers(true))) {
					foreach($answers as $answer) {
						$out .= '
							<tr>
								<td class="survey_answer_input"><input type="radio" name="survey_answer" value="' . $answer['id'] . '" id="survey_answer_' . $answer['id'] . '" /></td>
								<td class="survey_answer_spacer"></td>
								<td class="survey_answer_text"><label for="survey_answer_' . $answer['id'] . '">' . $answer['answer'] . '</label></td>
							</tr>';
					}
				}
				break;
			case 3:
				if(is_array($answers = $this->get_answers(true))) {
					foreach($answers as $answer) {
						$out .= '
							<tr>
								<td class="survey_answer_input"><input type="checkbox" name="survey_answer[' . $answer['id'] . ']" id="survey_answer_' . $answer['id'] . '" /></td>
								<td class="survey_answer_spacer"></td>
								<td class="survey_answer_text"><label for="survey_answer_' . $answer['id'] . '">' . $answer['answer'] . '</label></td>
							</tr>';
					}
				}
				break;
			default :
				$err = __('Question type cannot be displayed.', 'survey_mgmt');
				_log($err . ' ' . __FILE__ . ' on line ' . __LINE__);
				break;
		}
		$out .= '</table>';
		return $out;
	}

	public static function exists($question_id)	{
		global $wpdb, $survey;
		
		$result = $wpdb->get_var("
			SELECT count(p.ID) 
			FROM " . $wpdb->prefix . "posts p 
			WHERE p.id = " . $question_id
		);
		
		// _log('survey_question::exists with ID ' . $question_id . ' returns [' . $result . ']');
		
		return $result == 1;
	}
	
	/**
	* 
	*
	* returns: int - ID of post created
	**/
	public static function create_question_highlevel($question, $answertype, $answers, $preused_answers = NULL, $reuse = false)	{

		$post_id = survey_question::create_question_post($question);
		_log("post created with id[" . $post_id . "]");		
		
		_log("add answers and answertype to post. args[" . $post_id . ", " . $answertype . ", " . print_r($answers, true) . "]");
		survey_question::create_question($post_id, $answertype, $answers, $preused_answers, $reuse);
		
		
		_log("question post created with id[" . $post_id . "]");
		
		_log("done createing question");
		
		return $post_id;
	}
	
	/**
	 * 
	 * 
	 * returns: int - ID of post created
	 */
	private static function create_question_post($question)	{
		
		global $survey;
		
		// retrieve user id using http://codex.wordpress.org/Function_Reference/wp_get_current_user
		global $user_id;
		wp_get_current_user();
		// .. done retrieving user id
		
		$question = array(
			'post_title' => 'Temporary Title',
			'post_content' => qtrans_join($question),
			'post_author' => $user_id,
			'post_type' => $survey->posttype_name
			// 'post_excerpt' => ...
		);

		$result = wp_insert_post($question);
		
		survey_question::set_post_title($result);
		
		return $result;
	}

	private static function set_post_title($question_id)	{

		global $wpdb;

		// TODO (alex) qtrans_join, combine with i18n?
		$titles = array(
			'de' => 'Frage ' . $question_id,
			'fr' => 'Question ' . $question_id,
			'it' => 'Domanda ' . $question_id
		);

		$title = qtrans_join($titles);

		$title_updated = $wpdb->query('UPDATE ' . $wpdb->posts . ' 
			SET post_title = \'' . $title . '\', 
			post_status = \'publish\', 
			comment_status = \'closed\' 
			WHERE ID = ' . $question_id
		);

		if ($title_updated)	{
			_log('survey_question_save post title updated successfully for post with ID ' . $question_id);
		} else	{
			_log('error updating post title for post with ID ' . $question_id);
		}
	}

	/**
	 * 
	 * 
	 * $question_id: str - The post-id the answertype and answers belong to
	 * $answerype: int - The id of the answertype chosen
	 * $anwers: array|false - A non-associative array of the answers. Or false if preused_answers are chosen
	 * $preused_answers: false|str - Code of the preused answerset chosen (or false)
	 * $reuse: bool
	 * 
	 * returns: int - ID of question created
	 */
	public static function create_question($question_id, $answertype, $answers, $preused_answers = NULL, $reuse = false)	{
		
		global $wpdb, $survey;
		
		// store answertype
		add_post_meta($question_id, 'answertype', $answertype, true);
		$question = new survey_question($question_id);

		if($preused_answers) {
			$pa = $wpdb->get_results("
				SELECT pa.id 
				FROM " . $survey->table_answers . " a
				WHERE pa.reuse = " . $preused_answers
				, ARRAY_A);
			foreach($pa as $key => $value) {
				$question->add_answer_to_question($question_id, $value->id);
			}
		} elseif(is_array($answers)) {
			$question->set_answers($answers, $reuse); 
		} else {
			_log('Answers not delivered as Array(). Answers not saved.<br />' . __FILE__ . ' on line ' . __LINE__);
		}
		
		return $question_id;
	}
	
	public static function delete($question_id)	{
		
		global $wpdb, $survey;
		
		// remove answertype
		delete_post_meta($question_id, 'answertype');
		
		// find out the answers to the question
		$links = $wpdb->get_results("
			SELECT qha.id 
			FROM " . $survey->table_answers . " a INNER JOIN " . $survey->table_questionshaveanswers . " qha on a.id=qha.answer_id
			WHERE qha.question_id = " . $question_id . "
			LIMIT 0,1"
		, ARRAY_A);
		
		if ($links)	{
		
			_log('survey_question::delete with question ID ' . $question_id . ': ' . print_r($links, true));
		
			// check if answers are used by other questions. if not, delete them.
			foreach($links as $key => $value) {

				$xlinks = $wpdb->get_results('
					SELECT qha.id 
					FROM ' . $survey->table_questionshaveanswers . ' qha
					WHERE qha.answer_id = ' . $value['id'] . '
					LIMIT 0,1'
					, ARRAY_A);
				
				if(empty($xlinks)) {
					$wpdb->query('DELETE 
						FROM ' . $survey->table_answers . ' 
						WHERE id = ' . $value['id']
					);
						
					_log('survey_question::delete with question ID ' . $question_id . ': deleted answers');
				}
				
				// delete link between question and answer
				$wpdb->query('DELETE 
					FROM ' . $survey->table_questionshaveanswers . ' 
					WHERE question_id = ' . $question_id . ' 
					AND answer_id = ' . $value['id']
				);
					
				_log('survey_question::delete with question ID ' . $question_id . ': deleted question answer associations');
			}
			
		} else	{
			_log('survey_question::delete with question ID ' . $question_id . ': question not associated to any answer');
		}
	}
	
	private static function add_answer_to_question($question_id, $answer_id, $correct = 0)	{
		global $wpdb, $survey;
		$rows_affected = $wpdb->insert( $survey->table_questionshaveanswers, array( 'question_id' => $question_id, 'answer_id' => $answer_id, 'correct' => $correct ));
	}
	private static function update_answer_to_question($question_id, $answer_id, $correct = 0)	{
		global $wpdb, $survey;
		$rows_affected = $wpdb->update( $survey->table_questionshaveanswers, array( 'correct' => $correct), array('question_id' => $question_id, 'answer_id' => $answer_id, ));
	}
	
	private static function get_answer_reusecode() {
		global $wpdb, $survey;
		$cde = survey_generate_strcode(8);
		$answers = $wpdb->get_results("
			SELECT a.id 
			FROM " . $survey->table_answers . " a
			WHERE a.reuse = '" . $cde . "'
			LIMIT 0,1"
		, ARRAY_A);
		if(!(count($answers) > 0)) {
			return $cde;
		}  else {
			return survey_question::get_answer_reusecode();
		}
	}

}

