<?php

  include('../../../wp-load.php');

  global $wpdb;

  $stamp = (is_numeric($_GET['month']) ? $_GET['month'] : time());
  
  header('Content-Encoding: UTF-8');
  header('Content-Type: application/csv; charset=utf-8');
  header('Content-Disposition: attachment; filename=testdatei_export_' . date_i18n('Y_m', $stamp) . '.csv');
  header('Pragma: no-cache');
  header('Expires: 0');
  echo "\xEF\xBB\xBF"; // UTF-8 BOM

  
  function arrayentry_to_csv($arrline, $deli = ';', $break = "\n", $encl = '"') {
    if(!is_array($arrline)) {
      return false;
    }
    $out = '';
    foreach($arrline as $value) {
      $out .= $encl.$value.$encl.$deli;
    }
    return $out.$break;
  }
  
  
  $stats = new survey_mgmt_stats();
  $month = $stats->get_month($stamp);
  
  //$out = print_r($month, true);
  //print '<pre>' . $out . '</pre>';


  $out = arrayentry_to_csv(array(date_i18n('F Y', $stamp)));
  $out .= arrayentry_to_csv(array('Total ' . $month['this_month_total'] . ' angezeigte Fragen'));
  
  
  foreach($month['terms'] as $term) {
    $out .= arrayentry_to_csv(array(' '));
    $out .= arrayentry_to_csv(array($term['name']));
    $out .= arrayentry_to_csv(array('Kategorie', 'Angezeigte Fragen'));
    if(array_key_exists('subs', $term)) {
      foreach($term['subs'] as $key => $subterm) {
        $out .= arrayentry_to_csv(array($subterm['name'], $subterm['displays']));
      }
    }
  }
  
  //print utf8_decode($out);
  print ($out);
  exit;
