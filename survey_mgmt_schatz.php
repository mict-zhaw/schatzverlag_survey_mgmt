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

function populate()	{
	// register_taxonomies();
	// populate_taxonomies();
	// populate_questions();
	// populate_category_images();
	// create_toplevel_pages();
}

function create_toplevel_pages()	{
	global $survey, $user_id;
	
	_log('starting to create top level pages');
	
	$args = array(
		'taxonomy' => $survey->taxonomy_question_topics,
		'parent' => 0
	);
	$toplevels = get_categories($args);
	
	wp_get_current_user();
	foreach ($toplevels as $toplevel)	{

		// alex hat hier mehrsprachigkeit fuer page titles gemacht
		$option = get_option('qtranslate_term_name');
		$title = qtrans_join($option[$toplevel->name]);

		$post_data = array(
			'post_title' => $title,
			'post_content' => '[' . $survey->shortcode_name . ' id="' . $toplevel->term_id . '"]',
			'post_status' => 'publish', 
			'post_author' => $user_id,
			'post_type' => 'page',
			'comment_status' => 'closed'
		);
		$post_id = wp_insert_post($post_data);
		if( $post_id > 0 ){
			_log('top level page for category ' . $toplevel->name . ' created with ID ' . $post_id . ' and title ' . $title);		
		} else {
			_log('top level page for category ' . $toplevel->name . ' could not be created');
		}
	}
}

function register_taxonomies()	{
  global $survey;
  // topical taxonomy
  $args = array(
    'label' => __('Question Topics', 'survey_mgmt'),
    'labels' => array(
        'name' => __('Question Topics', 'survey_mgmt'),
        'singular_name' => __('Question Topic', 'survey_mgmt'),
      ),
    'show_ui' => true,
    'hierarchical' => true,
  );
  register_taxonomy($survey->taxonomy_question_topics, 'survey_question', $args);  
  
  // difficulty levels
  $args = array(
    'label' => __('Difficulty Levels', 'survey_mgmt'),
    'labels' => array(
        'name' => __('Difficulty Levels', 'survey_mgmt'),
        'singular_name' => __('Difficulty Level', 'survey_mgmt'),
      ),
    'show_ui' => true,
    'hierarchical' => false,
  );
  register_taxonomy($survey->taxonomy_difficulty_levels, 'survey_question', $args);
}

function populate_toplevel($name, $taxonomy, $description, $slug, $color = false)	{

	$result = wp_insert_term(
	  $name,
	  $taxonomy,
	  array(
		'description'=> '',
		'slug' => $slug
	  )
	);
	if (is_wp_error($result))	{
		_log($name . ", " . $taxonomy . ": " . $result->get_error_message());
		return -1;
	} else	{
    // if $color is set, save it
    if($color) {
			$m = get_option( 'tax_meta_'.$result['term_id']);
			$m['term_color'] = $color;
			update_option('tax_meta_'.$result['term_id'],$m);
      _log('Color saved for ' . $name . ': ' . $color);
    }
		return $result['term_id'];
	}
}



function populate_sublevel($name, $taxonomy, $description, $slug, $parent, $set_inactive=false)	{

	$result = wp_insert_term(
	  $name,
	  $taxonomy,
	  array(
		'description'=> '',
		'slug' => $slug,
		'parent'=> $parent
	  )
	);
	if (is_wp_error($result))	{
		_log($name . ", " . $taxonomy . ", " . $parent . ": " . $result->get_error_message());
		return -1;
	} else	{
    // activate term
    if($set_inactive) {
      set_topic_is_inactive($result['term_id'], true);
    }
		return $result['term_id'];
	}
}

function populate_taxonomies()	{

	global $level_ids, $topic_ids, $survey;

	$level_ids = array();
	$topic_ids = array();
  $option = get_option('qtranslate_term_name');

	// code generated from import START

// START CATEGORIES
$level_ids[0] = populate_toplevel('Grundlagen', $survey->taxonomy_difficulty_levels, '', 'grundlagen');
$term_de = htmlspecialchars(stripslashes('Grundlagen'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Elémentaire'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Principiante'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$level_ids[1] = populate_toplevel('Fortgeschritten', $survey->taxonomy_difficulty_levels, '', 'fortgeschritten');
$term_de = htmlspecialchars(stripslashes('Fortgeschritten'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Avancé'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Avanzato'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[0] = array();
$topic_ids[0]['id'] = populate_toplevel('Recht', $survey->taxonomy_question_topics, '', 'recht', $survey->initial_termcolor_recht);
$topic_ids[0]['subs'] = array();
$term_de = htmlspecialchars(stripslashes('Recht'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Droit'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Diritto'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[1] = array();
$topic_ids[1]['id'] = populate_toplevel('Staat', $survey->taxonomy_question_topics, '', 'staat', $survey->initial_termcolor_staat);
$topic_ids[1]['subs'] = array();
$term_de = htmlspecialchars(stripslashes('Staat'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('État'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Stato'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[2] = array();
$topic_ids[2]['id'] = populate_toplevel('Wirtschaft', $survey->taxonomy_question_topics, '', 'wirtschaft', $survey->initial_termcolor_wirtschaft);
$topic_ids[2]['subs'] = array();
$term_de = htmlspecialchars(stripslashes('Wirtschaft'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Économie'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Economia'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[0]['subs'][3] = populate_sublevel('Grundlagen des Rechts', $survey->taxonomy_question_topics, '', 'grundlagen-des-rechts', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Grundlagen des Rechts'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Connaissances fondamentales'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Basi del diritto'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[0]['subs'][16] = populate_sublevel('Der Allgemeine Teil des Obligationenrechts', $survey->taxonomy_question_topics, '', 'der-allgemeine-teil-des-obligationenrechts', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Der Allgemeine Teil des Obligationenrechts'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Connaissances générales du CO'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('La parte generale del codice delle obbligazio'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[0]['subs'][2] = populate_sublevel('Das Personenrecht', $survey->taxonomy_question_topics, '', 'das-personenrecht', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Das Personenrecht'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Le droit des personnes'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Il dirito delle persone'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[0]['subs'][1] = populate_sublevel('Das Familienrecht', $survey->taxonomy_question_topics, '', 'das-familienrecht', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Das Familienrecht'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Les droits de la famille'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Il diritto di famiglia'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[0]['subs'][0] = populate_sublevel('Das Erbrecht', $survey->taxonomy_question_topics, '', 'das-erbrecht', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Das Erbrecht'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Des successions'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Il diritto successorio'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[0]['subs'][4] = populate_sublevel('Das Sachenrecht', $survey->taxonomy_question_topics, '', 'das-sachenrecht', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Das Sachenrecht'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Des droits réels'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('@'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[0]['subs'][5] = populate_sublevel('Kauf und Tausch', $survey->taxonomy_question_topics, '', 'kauf-und-tausch', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Kauf und Tausch'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('De la vente et de l\'échange'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Compravendita e permuta'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[0]['subs'][6] = populate_sublevel('Die Miete', $survey->taxonomy_question_topics, '', 'die-miete', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Die Miete'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Du bail à loyer'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('La locazione'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[0]['subs'][7] = populate_sublevel('Der Arbeitsvertrag', $survey->taxonomy_question_topics, '', 'der-arbeitsvertrag', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Der Arbeitsvertrag'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Le contrat de travail'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Il contratto di lavoro'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[0]['subs'][8] = populate_sublevel('Der Werkvertrag', $survey->taxonomy_question_topics, '', 'der-werkvertrag', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Der Werkvertrag'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Le contrat d\'entreprise'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Il contratto d\'opera'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[0]['subs'][9] = populate_sublevel('Der Auftrag', $survey->taxonomy_question_topics, '', 'der-auftrag', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Der Auftrag'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Du mandat'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Il mandato'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[0]['subs'][10] = populate_sublevel('Die Bürgschaft', $survey->taxonomy_question_topics, '', 'die-buergschaft', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Die Bürgschaft'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Du cautionnement'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('La Fideiussione'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[0]['subs'][11] = populate_sublevel('Das Gesellschaftsrecht', $survey->taxonomy_question_topics, '', 'das-gesellschaftsrecht', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Das Gesellschaftsrecht'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Le droit des sociétés'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Il diritto di società'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[0]['subs'][12] = populate_sublevel('Wertpapiere', $survey->taxonomy_question_topics, '', 'wertpapiere', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Wertpapiere'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Les papiers-valeurs'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Valori'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[0]['subs'][13] = populate_sublevel('Schuldbetreibungs- und Konkursgesetz', $survey->taxonomy_question_topics, '', 'schuldbetreibungs-und-konkursgesetz', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Schuldbetreibungs- und Konkursgesetz'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('De la poursuite'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('@'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[0]['subs'][14] = populate_sublevel('Produktehaftplicht', $survey->taxonomy_question_topics, '', 'produktehaftplicht', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Produktehaftplicht'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('De la responsabilité du fait des produits'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Legge sulla responsabilità dei prodotti'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[0]['subs'][15] = populate_sublevel('Strafrecht', $survey->taxonomy_question_topics, '', 'strafrecht', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Strafrecht'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Le code pénal'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Il diritto penale'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);




$topic_ids[1]['subs'][1] = populate_sublevel('Unser Staat', $survey->taxonomy_question_topics, '', 'unser-staat', $topic_ids[1]['id']);
$term_de = htmlspecialchars(stripslashes('Unser Staat'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Notre État'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Il nostro Stato'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[1]['subs'][2] = populate_sublevel('Sicherheitspolitik und Schweizer Armee', $survey->taxonomy_question_topics, '', 'sicherheitspolitik-und-schweizer-armee', $topic_ids[1]['id']);
$term_de = htmlspecialchars(stripslashes('Sicherheitspolitik und Schweizer Armee'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('La politique de sécurité et l\'armée suisse'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Politica di sicurezza ed Esercito svizzero'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[1]['subs'][0] = populate_sublevel('Steuern und Finanzen', $survey->taxonomy_question_topics, '', 'steuern-und-finanzen', $topic_ids[1]['id']);
$term_de = htmlspecialchars(stripslashes('Steuern und Finanzen'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Les impôts et les finances'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Fiscalità e Finanza'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);






$topic_ids[2]['subs'][0] = populate_sublevel('Volkswirtschaftslehre', $survey->taxonomy_question_topics, '', 'volkswirtschaftslehre', $topic_ids[2]['id']);
$term_de = htmlspecialchars(stripslashes('Volkswirtschaftslehre'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('L\'économie politique'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('L\'economia politica'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[2]['subs'][1] = populate_sublevel('Wirtschaftliche Landesversorgung', $survey->taxonomy_question_topics, '', 'wirtschaftliche-landesversorgung', $topic_ids[2]['id']);
$term_de = htmlspecialchars(stripslashes('Wirtschaftliche Landesversorgung'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('L\'approvisionnement économique du pays'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('L\'approvvigionamento economico'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[2]['subs'][2] = populate_sublevel('Die Versicherungen', $survey->taxonomy_question_topics, '', 'die-versicherungen', $topic_ids[2]['id']);
$term_de = htmlspecialchars(stripslashes('Die Versicherungen'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Les assurances'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Assicurazione'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[2]['subs'][13] = populate_sublevel('Gesundheitswesen', $survey->taxonomy_question_topics, '', 'gesundheitswesen', $topic_ids[2]['id']);
$term_de = htmlspecialchars(stripslashes('Gesundheitswesen'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Système de santé'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Sanità pubblica'), ENT_NOQUOTES);
$option[$term_de] = array(
  'de' => $term_de,
  'fr' => $term_fr,
  'it' => $term_it
);

$topic_ids[2]['subs'][12] = populate_sublevel('Budget, Sparen, Anlegen, Aufnehmen', $survey->taxonomy_question_topics, '', 'budget-ersparnis-investition', $topic_ids[2]['id']);
$term_de = htmlspecialchars(stripslashes('Budget, Sparen, Anlegen, Aufnehmen'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Budget – Epargne – Placement - Emprunt'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Budget - Risparmio - Investimento - Prestito'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[2]['subs'][7] = populate_sublevel('Marktstrategie,Unternehmensstruktur der AFG', $survey->taxonomy_question_topics, '', 'marktstrategieunternehmensstruktur-der-afg', $topic_ids[2]['id']);
$term_de = htmlspecialchars(stripslashes('Marktstrategie,Unternehmensstruktur der AFG'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Stratégie de marché et structure de l`entreprise AFG'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Strategia di mercato e struttura del AFG'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[2]['subs'][6] = populate_sublevel('Wohin mit den radioaktiven Abfällen?', $survey->taxonomy_question_topics, '', 'wohin-mit-den-radioaktiven-abfaellen', $topic_ids[2]['id']);
$term_de = htmlspecialchars(stripslashes('Wohin mit den radioaktiven Abfällen?'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Qu\'advient-il des déchets radioactifs en Suisse?'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Cosa succede ai rifiuti radioattivi in Svizzera?'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[2]['subs'][9] = populate_sublevel('Nachhaltigkeit', $survey->taxonomy_question_topics, '', 'nachhaltigkeit', $topic_ids[2]['id']);
$term_de = htmlspecialchars(stripslashes('Nachhaltigkeit'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('La durabilité'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Durevolezza'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[2]['subs'][10] = populate_sublevel('Victorinox: Vom Soldatenmesser zur Weltmarke', $survey->taxonomy_question_topics, '', 'victorinox-vom-soldatenmesser-zur-weltmarke', $topic_ids[2]['id']);
$term_de = htmlspecialchars(stripslashes('Victorinox: Vom Soldatenmesser zur Weltmarke'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Victorinox'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Victorinox'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[2]['subs'][4] = populate_sublevel('Pensionskassen', $survey->taxonomy_question_topics, '', 'pensionskassen', $topic_ids[2]['id']);
$term_de = htmlspecialchars(stripslashes('Pensionskassen'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Les caisses de pension'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Fondi pensione'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);




$topic_ids[1]['subs'][7] = populate_sublevel('Berner Kapo', $survey->taxonomy_question_topics, '', 'berner-kapo', $topic_ids[1]['id']);
$term_de = htmlspecialchars(stripslashes('Berner Kapo'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Police cantonale bernoise'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Polizia cantonale bernese'), ENT_NOQUOTES);
$option[$term_de] = array(
  'de' => $term_de,
  'fr' => $term_fr,
  'it' => $term_it
);

$topic_ids[2]['subs'][5] = populate_sublevel('Wirtschaftsfaktor Auto', $survey->taxonomy_question_topics, '', 'wirtschaftsfaktor-auto', $topic_ids[2]['id'], true);
$term_de = htmlspecialchars(stripslashes('Wirtschaftsfaktor Auto'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Le facteurs économique "Voiture"'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('@'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[2]['subs'][8] = populate_sublevel('Strom und Energie', $survey->taxonomy_question_topics, '', 'strom-und-energie', $topic_ids[2]['id'], true);
$term_de = htmlspecialchars(stripslashes('Strom und Energie'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Électricité et énergie'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('@'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[2]['subs'][11] = populate_sublevel('Kernenergie', $survey->taxonomy_question_topics, '', 'kernenergie', $topic_ids[2]['id'], true);
$term_de = htmlspecialchars(stripslashes('Kernenergie'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('L`énergie nucléaire'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('@'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[2]['subs'][3] = populate_sublevel('Das Bankwesen', $survey->taxonomy_question_topics, '', 'das-bankwesen', $topic_ids[2]['id']);
$term_de = htmlspecialchars(stripslashes('Das Bankwesen'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Système bancaire'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Sistema bancario'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[0]['subs'][17] = populate_sublevel('Eigentumsrecht', $survey->taxonomy_question_topics, '', 'eigentumsrecht', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Eigentumsrecht'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Droit de propriété'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Il diritto della proprietà'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[0]['subs'][18] = populate_sublevel('Obligationenrecht', $survey->taxonomy_question_topics, '', 'obligationenrecht', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Obligationenrecht'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Droit des obligations'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Diritto delle obbligazioni'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[1]['subs'][3] = populate_sublevel('Politik: Existenzgrundlage', $survey->taxonomy_question_topics, '', 'politik-existenzgrundlage', $topic_ids[1]['id']);
$term_de = htmlspecialchars(stripslashes('Politik: Existenzgrundlage'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('La politique: fondement de l\'existence'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('@'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[1]['subs'][4] = populate_sublevel('Stimm- und Wahlrecht', $survey->taxonomy_question_topics, '', 'stimm-und-wahlrecht', $topic_ids[1]['id']);
$term_de = htmlspecialchars(stripslashes('Stimm- und Wahlrecht'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Droit de vote'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Il diritto di voto'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[1]['subs'][5] = populate_sublevel('Souveränität', $survey->taxonomy_question_topics, '', 'souveraenitaet', $topic_ids[1]['id']);
$term_de = htmlspecialchars(stripslashes('Souveränität'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Souveraineté'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Sovranità'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[1]['subs'][6] = populate_sublevel('Das Panaschiersystem', $survey->taxonomy_question_topics, '', 'das-panaschiersystem', $topic_ids[1]['id']);
$term_de = htmlspecialchars(stripslashes('Das Panaschiersystem'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Panachage'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Panachage'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

update_option('qtranslate_term_name', $option);
	
}

function populate_question($question, $answertype, $answers, $level, $topic_top, $topic_sub)	{
	global $survey;

	$post_id = survey_question::create_question_highlevel($question, $answertype, $answers);
	wp_set_object_terms($post_id, $level, $survey->taxonomy_difficulty_levels);
	wp_set_object_terms($post_id, array($topic_top, $topic_sub), $survey->taxonomy_question_topics);
}

function populate_questions()	{

	global $level_ids, $topic_ids;
  
  
  // some questions have their own files. so its' easier to edit them:

  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/recht/erbrecht.php');                               // $topic_ids[0]['subs'][0]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/recht/familienrecht.php');                          // $topic_ids[0]['subs'][1]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/recht/personenrecht.php');                          // $topic_ids[0]['subs'][2]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/recht/grundlagen_des_rechts.php');                  // $topic_ids[0]['subs'][3]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/recht/sachenrecht.php');                            // $topic_ids[0]['subs'][4]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/recht/kauf_und_tausch.php');                        // $topic_ids[0]['subs'][5]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/recht/die_miete.php');                              // $topic_ids[0]['subs'][6]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/recht/arbeitsvertrag.php');                         // $topic_ids[0]['subs'][7]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/recht/werkvertrag.php');                            // $topic_ids[0]['subs'][8]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/recht/auftrag.php');                                // $topic_ids[0]['subs'][9]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/recht/buergschaft.php');                            // $topic_ids[0]['subs'][10]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/recht/gesellschaftsrecht.php');                     // $topic_ids[0]['subs'][11]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/recht/wertpapiere.php');                            // $topic_ids[0]['subs'][12]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/recht/schkg.php');                                  // $topic_ids[0]['subs'][13]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/recht/produktehaftpflicht.php');                    // $topic_ids[0]['subs'][14]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/recht/strafrecht.php');                             // $topic_ids[0]['subs'][15]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/recht/allgemeiner_teil_or.php');                    // $topic_ids[0]['subs'][16]
  // require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/recht/obligationenrecht.php');                      // $topic_ids[0]['subs'][18] // todo missing
  
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/staat/steuern_finanzen.php');                       // $topic_ids[1]['subs'][0]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/staat/unser_staat.php');                            // $topic_ids[1]['subs'][1]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/staat/sicherheitspolitik_armee.php');               // $topic_ids[1]['subs'][2]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/staat/berner_kapo.php');                            // $topic_ids[1]['subs'][7]

  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/wirtschaft/volkswirtschaftslehre.php');             // $topic_ids[2]['subs'][0]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/wirtschaft/wirtschaftliche_landesversorgung.php');  // $topic_ids[2]['subs'][1]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/wirtschaft/versicherungen.php');                    // $topic_ids[2]['subs'][2]
  // require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/wirtschaft/bankenwesen.php');                     // $topic_ids[2]['subs'][3]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/wirtschaft/pensionskasse.php');                     // $topic_ids[2]['subs'][4]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/wirtschaft/wirtschaftsfaktor_auto.php');             // $topic_ids[2]['subs'][5]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/wirtschaft/nagra.php');                             // $topic_ids[2]['subs'][6]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/wirtschaft/afg.php');                               // $topic_ids[2]['subs'][7]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/wirtschaft/strom_energie.php');                     // $topic_ids[2]['subs'][8]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/wirtschaft/nachhaltigkeit.php');                    // $topic_ids[2]['subs'][9]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/wirtschaft/victorinox.php');                        // $topic_ids[2]['subs'][10]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/wirtschaft/kernenergie.php');                       // $topic_ids[2]['subs'][11]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/wirtschaft/budget_sparen_investieren.php');         // $topic_ids[2]['subs'][12]
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/wirtschaft/gesundheitswesen.php');                  // $topic_ids[2]['subs'][13]
  
}

function populate_category_image($category, $file_de, $file_fr, $file_it)	{

	global $CategoryImagesII;

	$files = array();
  $import_dir = SURVEY_MGMT_PLUGIN_DIR . '/cat_images_port/';

	if (is_array($file_de))	{
	
		_log('populate_category_image for $category [' . $category . '] with $file_de ' . print_r($file_de, true));
	
		$files['de'] = array (
				'name' => $file_de['name'],
				'type' => $file_de['type'],
				'tmp_name' => $import_dir . $file_de['name'], // dirname(__FILE__) . '\\cat_images_port\\'
				'error' => 0,
				'size' => 0
			);
	} else	{
	
		$files['de'] = array (
				'name' => '',
				'type' => '',
				'tmp_name' => '',
				'error' => 4,
				'size' => 0
			);
	}
	
	if (is_array($file_fr))	{
	
		$files['fr'] = array (
				'name' => $file_fr['name'],
				'type' => $file_fr['type'],
				'tmp_name' => $import_dir . $file_fr['name'],
				'error' => 0,
				'size' => 0
			);
	} else	{
	
		$files['fr'] = array (
				'name' => '',
				'type' => '',
				'tmp_name' => '',
				'error' => 4,
				'size' => 0
			);
	}
	
	if (is_array($file_it))	{
	
		$files['it'] = array (
				'name' => $file_it['name'],
				'type' => $file_it['type'],
				'tmp_name' => $import_dir . $file_it['name'],
				'error' => 0,
				'size' => 0
			);
	} else	{
	
		$files['it'] = array (
				'name' => '',
				'type' => '',
				'tmp_name' => '',
				'error' => 4,
				'size' => 0
			);
	}
	
	if (!$files || empty($files))	{
		die('populate_category_image for category [' . $category . '] called without any array');
	}
	
	_log('populate_category_image for category [' . $category . '] with files ' . print_r($files, true));

	$CategoryImagesII->process_programmatic($files, $category);
}

function populate_category_images()	{

	global $topic_ids;
  
	_log('populating category images: START');
	
	// Steuern und Finanzen
	$file_de = array('name' => '17_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[1]['subs'][0],
		$file_de,
		null,
		null);
		
	// Unser Staat
	$file_de = array('name' => '25_sponsorenbild.jpg', 'type' => 'image/jpeg');
  $file_it = array('name' => '27_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[1]['subs'][1],
		$file_de,
		null,
		$file_it);

		
	// Sicherheitspolitik und Schweizer Armee
	$file_de = array('name' => '26_sponsorenbild.jpg', 'type' => 'image/jpeg');
	$file_fr = array('name' => '68_sponsorenbild.jpg', 'type' => 'image/jpeg');
	$file_it = array('name' => '112_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[1]['subs'][2],
		$file_de,
		$file_fr,
		$file_it);
	
	// Politik: Existenzgrundlage
	$file_fr = array('name' => '67_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[1]['subs'][3],
		null,
		$file_fr,
		null);
    
    
	// Volkswirtschaftslehre
	$file_it = array('name' => '27_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][0],
		null,
		null,
		$file_it);
		
    
	// Wirtschaftliche Landesversorgung
	$file_de = array('name' => '29_sponsorenbild.jpg', 'type' => 'image/jpeg');
	$file_fr =
  $file_it = array('name' => '71_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][1],
		$file_de,
		$file_fr,
		$file_it);
		
	// Die Versicherungen
	$file_de = array('name' => '30_sponsorenbild.jpg', 'type' => 'image/jpeg');
	$file_fr = array('name' => '72_sponsorenbild.jpg', 'type' => 'image/jpeg');
	$file_it = array('name' => '74_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][2],
		$file_de,
		$file_fr,
		$file_it);
	
	// Das Bankwesen
	$file_de = array('name' => '31_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][3],
		$file_de,
		null,
		null);
	
	// Pensionskassen
	$file_de = array('name' => '37_sponsorenbild.jpg', 'type' => 'image/jpeg');
	$file_fr = 
  $file_it = array('name' => '79_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][4],
		$file_de,
		$file_fr,
		$file_it);
		
	// Wohin mit den radioaktiven Abfällen?
	$file_de =
  $file_fr = 
  $file_it = array('name' => '94_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][6],
		$file_de,
		$file_fr,
		$file_it);
		
	// Marktstrategie,Unternehmensstruktur der AFG
	$file_de = array('name' => '147_sponsorenbild.jpg', 'type' => 'image/jpeg');
	$file_fr =
  $file_it = array('name' => '160_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][7],
		$file_de,
		$file_fr,
		$file_it);
	
	// Strom und Energie
	$file_de = array('name' => '150_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][8],
		$file_de,
		null,
		null);
	
	// Nachhaltigkeit
	$file_de = 
  $file_fr = 
  $file_it = array('name' => '149_sponsorenbild.png', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][9],
		$file_de,
		$file_fr,
		$file_it);
		
	// Victorinox: Vom Soldatenmesser zur Weltmarke
	$file_de = array('name' => '148_sponsorenbild.jpg', 'type' => 'image/jpeg');
  $file_fr = array('name' => 'tetrapak_fr.jpg', 'type' => 'image/jpeg');
  $file_it = array('name' => 'tetrapak_it.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][10],
		$file_de,
		$file_fr,
		$file_it);
		
	// Kernenergie
	$file_de = array('name' => '151_sponsorenbild.jpg', 'type' => 'image/jpeg');
	$file_fr = array('name' => '161_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][11],
		$file_de,
		$file_fr,
		null);
		
	// Budget, Ersparnis, Investition
  $file_de =
	$file_fr =
  $file_it = array('name' => '73_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][12],
		$file_de,
		$file_fr,
		$file_it);
    
  // Gesundheitswesen
	$file_de = 
  $file_fr = 
  $file_it = array('name' => '75_sponsorenbild.jpg', 'type' => 'image/jpeg');
  populate_category_image($topic_ids[2]['subs'][13],
		$file_de,
		$file_fr,
		$file_it);
		
	_log('populating category images: DONE');
}