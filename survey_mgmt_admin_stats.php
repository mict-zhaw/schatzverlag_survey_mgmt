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

class survey_mgmt_stats {
  
  var $table;
  
  public function __construct() {
    global $survey;
    
    // add admin-page
    add_action('admin_menu', array($this, 'survey_mgmt_adminmenu'));
    $this->table = $survey->table_stats;
  }
  
  function survey_mgmt_adminmenu() {
    add_menu_page('Schatzverlag Statistiken', 'Statistik', 'manage_options', 'survey_mgmt', array($this, 'overview'), plugins_url('survey_mgmt/img/sv.png'), 30);
    add_submenu_page('survey_mgmt', 'Schatzverlag Statistiken - Monatsauswahl', 'Monatsauswahl', 'manage_options', 'survey_mgmt_month', array($this, 'month_selection'));
  }
  
  
  /* 
   * @args:
   * int $post_id: id of the post
   * arr $terms: list of terms the post belongs to
   * int $event: 
   *    1: question was displayed
   *    2: question was answered
   */
  
  public function hit($post_id, $terms, $event) {
    global $wpdb;
    if(!is_numeric($post_id) || !is_numeric($event) || !is_array($terms) || empty($terms)) {
      _log('stats::hit not correctly fired: $post_id or $event ar not numerical or $terms is even not an array or it\'s empty!');
      return false;
    }
    foreach($terms as $term) {
      if($term->parent != 0) {
        // found!
        break;
      }
    }
    // find term to save
    $data = array(
      'sess_id' => session_id(),
			'post_id' => $post_id,
			'term_id' => $term->term_id,
			'event' => $event,
			'stamp' => time(),
    );
    return $wpdb->insert($this->table, $data);
  }


  // admin overview
  public function overview() {
    global $wpdb;
    $head = '<div id="icon-sv" class="icon32"><br /></div>
      <h2>Statistiken zum Survey-Tool</h2>'."\n";
    
    //@xwoc Wird anscheinend nirgends benötigt. Führt zu Abstürzen bei zuvielen Rows
    //$myrows = $wpdb->get_results( "SELECT * FROM " . $this->table );
    
    
    $stamp = (isset($_GET['month']) ? $_GET['month'] : false);
    $out = '<h3>Monat: ' . date_i18n('F Y', $stamp) . '</h3>';
    $month = $this->get_month($stamp);
    
    $out .= '<h4>Total: ' . $month['this_month_total'] . ' angezeigte Fragen</h4>';
    $out .= '<p><a href="' . SURVEY_MGMT_PLUGIN_URL . '/survey_mgmt_admin_stats_export.php?month=' . $stamp . '">Exportieren!</a></p>';
    $out .= '<table id="stats">';
    
    foreach($month['terms'] as $term) {
      $out .= '<tr><th colspan="2" class="title"><h3 style="background-color: ' . $term['color'] . ';">' . $term['name'] . '</h3></th></tr>'."\n";
      $out .= '<tr><th>Kategorie</th><th>Angezeigte Fragen</th></tr>'."\n";
      if(array_key_exists('subs', $term)) {
        foreach($term['subs'] as $key => $subterm) {
          $out .= '<tr><td>' . $subterm['name'] . '</td><td>' . $subterm['displays'] . '</td></tr>'."\n";
        }
      }
    }

    $out .= '</table>';
    
    print '<div class="wrap">' . $head . $out . '</div>';
  }
  
  public function get_month($stamp = false) {
    global $wpdb, $survey;
    if(!$start = $stamp) {
      // first day of the month
      $start = mktime(0, 0, 0, date('n'), 1, date('Y'));
    }
    $end = mktime(0, 0, 0, date('n', $start)+1, 1, date('Y', $start));
    
    $res = array();
    // month total
      $res['this_month_total'] = $wpdb->get_var($wpdb->prepare( "SELECT COUNT(*) FROM " . $this->table . " WHERE `stamp` >= %s AND `stamp` <= %s", $start, $end));
      
      //foreach(survey_survey::get_selected_categories($survey->taxonomy_question_topics, array('parent' => 0)) as $term) {
      foreach(get_terms($survey->taxonomy_question_topics, array('parent' => 0)) as $term) {
        $arr = array();
        $arr['name'] = $term->name;
        $arr['color'] = get_tax_meta($term->term_id,'term_color');
        $res['terms'][$term->term_id] = $arr;
				foreach(get_terms($survey->taxonomy_question_topics, array('child_of' => $term->term_id)) as $subterm) {
          $arr = array();
          $arr['name'] = $subterm->name;
          $arr['displays'] = $wpdb->get_var($wpdb->prepare( "SELECT COUNT(*) FROM " . $this->table . " WHERE `term_id` = %d AND `stamp` >= %s AND `stamp` <= %s", $subterm->term_id, $start, $end));
          $res['terms'][$term->term_id]['subs'][$subterm->term_id] = $arr;
				}
      }
    return $res;
  }

  
  function month_selection() {
    global $survey;
    $head = '<div id="icon-sv" class="icon32"><br /></div>
      <h2>Statistiken - Monatsauswahl</h2>'."\n";
      
      $out = '<table id="stat_months">';
      $first_of_month = mktime(0, 0, 0, date('n'), 1, date('Y'));
      $months = array();
      $i = 1;
      while($i <= $survey->stats_keep) {
        $stamp = mktime(0, 0, 0, date('n')-$i, 1, date('Y'));
        $name = date_i18n('F Y', $stamp);
        $months[$stamp] = $name;
        $l = 'admin.php?page=survey_mgmt&month=' . $stamp;
        $el = SURVEY_MGMT_PLUGIN_URL . '/survey_mgmt_admin_stats_export.php?month=' . $stamp;
        $out .= '
          <tr>
          <td><a href="' . $l . '">' . $name . '</a></td>
          <td><a href="' . $l . '">ansehen</a></td>
          <td><a href="' . $el . '">exportieren</a></td>
        </tr>';
        $i++;
      }      
      $out .= '</table>';
      
      
      
    print '<div class="wrap">' . $head . $out . '</div>';
  }

}
