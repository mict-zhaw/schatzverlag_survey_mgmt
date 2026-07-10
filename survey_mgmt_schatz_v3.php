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
	register_taxonomies();
	populate_taxonomies();
	populate_questions();
	populate_category_images();
	create_toplevel_pages();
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
        'name' => __('Difficulty Levels' , 'survey_mgmt'),
        'singular_name' => __('Difficulty Level'),
      ),
    'show_ui' => true,
    'hierarchical' => false,
  );
  register_taxonomy($survey->taxonomy_difficulty_levels, 'survey_question', $args);
}

function populate_toplevel($name, $taxonomy, $description, $slug)	{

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
$topic_ids[0]['id'] = populate_toplevel('Recht', $survey->taxonomy_question_topics, '', 'recht');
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
$topic_ids[1]['id'] = populate_toplevel('Staat', $survey->taxonomy_question_topics, '', 'staat');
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
$topic_ids[2]['id'] = populate_toplevel('Wirtschaft', $survey->taxonomy_question_topics, '', 'wirtschaft');
$topic_ids[2]['subs'] = array();
$term_de = htmlspecialchars(stripslashes('Wirtschaft'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Économie'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Economia'), ENT_NOQUOTES);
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

$topic_ids[0]['subs'][1] = populate_sublevel('Das Familienrecht', $survey->taxonomy_question_topics, '', 'das-familienrecht', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Das Familienrecht'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Les droits de la famille'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Il diritto di famiglia'), ENT_NOQUOTES);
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

$topic_ids[0]['subs'][3] = populate_sublevel('Grundlagen des Rechts', $survey->taxonomy_question_topics, '', 'grundlagen-des-rechts', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Grundlagen des Rechts'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Connaissances fondamentales'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Basi del diritto'), ENT_NOQUOTES);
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

$topic_ids[0]['subs'][16] = populate_sublevel('Der Allgemeine Teil des Obligationenrechts', $survey->taxonomy_question_topics, '', 'der-allgemeine-teil-des-obligationenrechts', $topic_ids[0]['id']);
$term_de = htmlspecialchars(stripslashes('Der Allgemeine Teil des Obligationenrechts'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Connaissances générales du CO'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('La parte generale del codice delle obbligazio'), ENT_NOQUOTES);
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

$topic_ids[1]['subs'][0] = populate_sublevel('Steuern und Finanzen', $survey->taxonomy_question_topics, '', 'steuern-und-finanzen', $topic_ids[1]['id']);
$term_de = htmlspecialchars(stripslashes('Steuern und Finanzen'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Les impôts et les finances'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Fiscalità e Finanza'), ENT_NOQUOTES);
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

$topic_ids[2]['subs'][3] = populate_sublevel('Das Bankwesen', $survey->taxonomy_question_topics, '', 'das-bankwesen', $topic_ids[2]['id']);
$term_de = htmlspecialchars(stripslashes('Das Bankwesen'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Système bancaire'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Sistema bancario'), ENT_NOQUOTES);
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

$topic_ids[2]['subs'][5] = populate_sublevel('Wirtschaftsfaktor Auto', $survey->taxonomy_question_topics, '', 'wirtschaftsfaktor-auto', $topic_ids[2]['id'], true);
$term_de = htmlspecialchars(stripslashes('Wirtschaftsfaktor Auto'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Le facteurs économique "Voiture"'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('@'), ENT_NOQUOTES);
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

$topic_ids[2]['subs'][7] = populate_sublevel('Marktstrategie,Unternehmensstruktur der AFG', $survey->taxonomy_question_topics, '', 'marktstrategieunternehmensstruktur-der-afg', $topic_ids[2]['id']);
$term_de = htmlspecialchars(stripslashes('Marktstrategie,Unternehmensstruktur der AFG'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Stratégie de marché et structure de l`entreprise AFG'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Strategia di mercato e struttura del AFG'), ENT_NOQUOTES);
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

$topic_ids[2]['subs'][11] = populate_sublevel('Kernenergie', $survey->taxonomy_question_topics, '', 'kernenergie', $topic_ids[2]['id'], true);
$term_de = htmlspecialchars(stripslashes('Kernenergie'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('L`énergie nucléaire'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('@'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[2]['subs'][12] = populate_sublevel('Budget, Ersparnis, Investition', $survey->taxonomy_question_topics, '', 'budget-ersparnis-investition', $topic_ids[2]['id']);
$term_de = htmlspecialchars(stripslashes('Budget, Ersparnis, Investition'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Budget – Epargne – Placement - Emprunt'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('Budget - Risparmio - Investimento - Prestito'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);
update_option('qtranslate_term_name', $option);

// END CATEGORIES	

	// code generated from import END
	
	$option = get_option('qtranslate_term_name');
	
	// manually added from Wattenhofer START
	
	$topic_ids[2]['subs'][13] = populate_sublevel('Gesundheitswesen', $survey->taxonomy_question_topics, '', 'gesundheitswesen', $topic_ids[2]['id']);
	$term_de = htmlspecialchars(stripslashes('Gesundheitswesen'), ENT_NOQUOTES);
	$term_fr = htmlspecialchars(stripslashes('Système de santé'), ENT_NOQUOTES);
	$term_it = htmlspecialchars(stripslashes('Sanità pubblica'), ENT_NOQUOTES);
	$option[$term_de] = array(
		'de' => $term_de,
		'fr' => $term_fr,
		'it' => $term_it
	);
	update_option('qtranslate_term_name', $option);
	
	$topic_ids[1]['subs'][7] = populate_sublevel('Berner Kapo', $survey->taxonomy_question_topics, '', 'berner-kapo', $topic_ids[1]['id']);
	$term_de = htmlspecialchars(stripslashes('Berner Kapo'), ENT_NOQUOTES);
	$term_fr = htmlspecialchars(stripslashes('Police cantonale bernoise'), ENT_NOQUOTES);
	$term_it = htmlspecialchars(stripslashes('Polizia cantonale bernese'), ENT_NOQUOTES);
	$option[$term_de] = array(
		'de' => $term_de,
		'fr' => $term_fr,
		'it' => $term_it
	);
	update_option('qtranslate_term_name', $option);
	
	// manually added from Wattenhofer END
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
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/staat.php');
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/nagra.php');
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/afg.php');
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/bankenwesen.php');
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/nachhaltigkeit.php');
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/pensionskasse.php');
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/steuern_finanzen.php');
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/versicherungen.php');
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/victorinox.php');
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/volkswirtschaftslehre.php');
  require_once(SURVEY_MGMT_PLUGIN_DIR . '/schatz_data/wirtschaftliche_landesversorgung.php'); // $topic_ids[2]['subs'][1]


	// code generated from import START
	
// START QUESTIONS
$question = array(
	'de' => 'Welches sind die nächsten Erben eines Erblassers?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Seine Nachkommen',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Seine Geschwister und Eltern.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Sein überlebender Ehegatte',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Diejenigen, welche er durch ein Testament einsetzt',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Was verstehen Sie unter "enterben"?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ein Testament schreiben',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Einem Erben den Pflichtteil entziehen;  er wird von der Erbschaft ausgeschlossen.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Einem Erben den Pflichtteil zusprechen',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ein Testament rückgängig machen',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Zu welchem Zeitpunkt erwerben die Erben die Erbschaft?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '1 Monat nach Ableben des Erblassers',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'erst nach der Trauerfeier',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'mit dem Tod des Erblassers',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'wenn der Notar das Erbschaftsinventar aufgenommen hat',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Innert welcher Frist kann ein Erbe die Erbschaft ausschlagen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'innert 3 Monaten',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'sofort',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'innert 400 Tagen',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'niemals',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Die Erbfolge (d.h. die Übernahme von Vermögen und Schulden) wird durch das Gesetz oder durch den Willen des Erblassers (Testament / Erbvertrag) geregelt. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Hat der Erblasser keine Erben, so fällt die Erbschaft an den Kanton. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Die Erbfolge wird durch das ZGB geregelt.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Paula ist der Meinung, dass sie ihren frisch geschiedenen Ehemann beerben kann; schliesslich waren sie 35 Jahre lang verheiratet. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Jedermann, der urteilsfähig ist und das 18. Altersjahr zurückgelegt hat, kann seinen letzten Willen in einem Testament festhalten. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Der 17-jährige Tom ist schwer krank. Er möchte gerne, dass nach seinem Ableben sein bester Freund Tim sein Moped bekommt und schreibt ein entsprechendes Testament. Freundin Helen sagt ihm, dass er nach Gesetz noch zu jung sei, ein gültiges Testament zu schreiben. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Edith hat soeben ihren Ehemann verloren. Aus dessen erster Ehe sind zwei Kinder vorhanden. Wie hoch ist der gesetzliche Erbanspruch von Edith?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '1/3',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '1/2',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '3/4',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'alles',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Timo ist am Ende seines erfüllten Single-Lebens angekommen. Er ist der Meinung, dass er  seinen treuen Hund Lollypop als Erben einsetzen kann. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Wer sind die Erben des ersten Stammes?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Kinder',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Ehegatte',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Eltern',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Cousine, Cousin',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Der Erblasser hinterlässt seinen Ehegatten und drei Kinder. Die Erbmasse beträgt nach der güterrechlichen Teilung CHF 90\'000.-. Wie viel erhält jedes Kind? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'CHF   5\'000,.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'CHF 15\'000,-',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'CHF 20\'000,-',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'CHF 25\'000,-',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Was ist mit "Willensvollstrecker" gemeint?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Eine Vertrauensperson, die mit der Durchführung der Erbteilung beauftragt ist.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Ein Notar, der das Testament vor den Erben verliest.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ein Mediator, der zwischen den streitenden Erben schlichtet.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ein Beamter, der die überschuldete Erbschaft liquidiert.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Berta möchte ihren Ehemann gegenüber den beiden Söhnen erbrechtlich bevorteilen. Was muss sie dazu vorkehren?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Sie muss ihre Söhne zu einem Erbverzicht überreden.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Sie muss ihre Söhne auf den Pflichtteil setzen.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Sie kann ihre Söhne enterben.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Sie kann ihren Ehemann gar nicht erbrechtlich bevorteilen.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Wie muss ein Testament verfasst werden, damit es einer allfälligen Anfechtung stand hält?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'handschriftlich, datiert und auf privatem Briefpapier',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'mit der Schreibmaschine geschrieben und persönlich unterschrieben',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'vom Notar verfasst, persönlich unterschrieben und datiert',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'handschriftlich, persönlich datiert und unterschrieben',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Paul ist gestorben und hinterlässt seiner Ehefrau Klara und seinem Sohn Xaver nur Schulden. Wie sollten die Erben vorgehen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Sie sollten die Erbschaft ausschlagen.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Sie sollten nur mit Hilfe eines Notars die Erbschaft annehmen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Sie sollten die Erbschaft verprassen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Sie können gar nichts machen.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Was verstehen Sie unter "Pflichtteil"?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Teil der Erbschaft, den der Erblasser als Erbschaftssteuern zahlen muss.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Mindestanteil bzw. Quote der Erbschaft, welcher den pflichtteilsberechtigten Erben zusteht und über die der Erblasser nicht frei verfügen kann.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Quote der Erbschaft, über welche der Erblasser frei verfügen kann.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Mindestanteil der Erbschaft, welcher der Erbe seinen Enkeln zukommen lassen muss.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Das Testament ist ein einseitiges Rechtsgeschäft und kann jederzeit vom Erblasser widerrufen, abgeändert oder vernichtet werden. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Beim Erbvertrag schliessen die Erben des Erblassers einen Vertrag über die Erbschaft und vereinbaren, wer welchen Vermögensbestandteil bekommt. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Notar Paul erklärt Martha, dass sie zwischen einem öffentlichen und einem eigenhändigen Testament wählen kann. Ein mündliches Testament hingegen könne sie nur in Notfällen machen. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Pflichtteilsberechtigte Erben sind die Nachkommen, die Eltern und der Ehegatte bzw. der eingetragene Partner. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Um die Familienwohnung zu kündigen, braucht es die Unterschrift beider Ehegatten.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Die Ehegatten haben eine gegenseitige Auskunftspflicht über Schulden, Einkommen und Vermögen. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Das Verlöbnis ist ein privates Versprechen zweier Menschen, in der Zukunft die Ehe einzugehen.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Zum Heiraten braucht es nach Gesetz eine kirchliche Trauung. Richtig ode falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Eine Eheschliessung verlangt eine zivile Trauung mit zwei Zeugen auf dem Zivilstandesamt. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Jeder Ehegatte kann die eheliche Gemeinschaft für die laufenden Bedürfnisse der Familie vertreten; es haftet jedoch immer nur derjenige Ehegatte, der ein Rechtsgeschäft unterschrieben hat.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Was heisst "Rechtsfähigkeit"?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Die Möglichkeit, nach rechts abzubiegen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Rechtsfähigkeit heisst Pflichten erfüllen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Mit der Mündigkeit wird man rechtsfähig.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Rechtsfähig ist jedermann.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Was heisst "ordentlicher Güterstand" bei einer Eheschliessung?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Gütertrennung',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Errungenschaftsbeteiligung',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Eheversprechen',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Gütergemeinschaft',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Ist ein noch nicht geborenes Kind erbfähig?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ja, unter der Voraussetzung, dass es eine Stunde am Leben bleibt.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Erst nach einem Lebensjahr.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ja, unter der Voraussetzung, dass es lebendig geboren wird.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Nein, erst das geborene Kind ist erbfähig.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Wie kann die Wirtin Klara erkennen, dass Olaf wegen seiner Spielsucht unter Vormundschaft steht?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Im Amtsblatt die Veröffentlichungen der Vormundschaft lesen',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Auf das Grundbuchamt gehen',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Das Handelsregister konsultieren',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Die Tageszeitung lesen',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Was bedeutet ein Leben im Konkubinat?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Gütergemeinschaft',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ehevertrag',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Eheversprechen',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Zusammenleben ohne Trauschein',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Unter welchem Güterstand leben die meisten Ehen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Errungenschaftsbeteiligung',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Gütertrennung',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Gütergemeinschaft',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Unter keinem Güterrecht',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Welche Konsequenz ist nach ZGB bei Trunksucht zu erwarten?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Man wird aus der Krankenkasse ausgeschlossen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Man wird unter Vormundschaft gestellt.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Pass wird beschlagnahmt.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Die Franchise bei der Krankenkasse wird erhöht.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Was bedeutet "Pflichtteil"?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ein Erbberechtigter wird bevorzugt.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Nur der überlebende Ehegatte erhält einen Pflichtteil.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Pflichtteil wird durch das Testament festgelegt.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ein Teil des Nachlasses muss an die Nachkommen gehen.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Marc hat eine aussereheliche Tochter. Ist er mit dieser verwandt?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Nein, da die Verwandtschaft zum Kind nur durch Heirat entstehen kann.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ja, aber das Kindsverhältnis zum Vater entsteht erst durch Anerkennung oder Vaterschaftsurteil.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Ja, das Kindsverhältnis entsteht mit der Geburt.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Nein, das Kindsverhältnis entsteht erst mit der Mündigkeit des Kindes.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Ein Lehrling möchte vier Monate nach Vertragsabschluss (Lehrvertrag) aus dem Vertrag aussteigen und beruft sich auf seine Unmündigkeit.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Lehling handelt rechtsmissbräuchlich, was vom Gesetz nicht geschützt wird.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Lehling handelt nicht vertragsbrüchig.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Lehrling bzw. sein Vormund hätte den Vertrag nie unterschreiben dürfen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ein Lehrvertrag ist grundsätzlich missbräuchlich.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Was umfasst die Errungenschaft des Ehegatten?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Sachen zum persönlichen Gebrauch',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Erträge aus dem Eigengut',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Ersatzanschaffung aus dem Eigengut',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Eingebrachte Vermögenswerte',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Welche Heirat ist zulässig?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Cousin Karl heiratet Cousine Rahel.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Stiefmutter Sophia heiratet Stiefsohn Julius.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Schwiegermutter Maria heiratet Schwiergersohn Brian.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Vater Josef heiratet Adoptivtochter Anna.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Hans möchte sich von Rita scheiden lassen. Er packt also seine sieben Sachen und nimmt sich ein Hotelzimmer. Am Tag darauf reicht er seine Scheidungsklage beim Gericht ein. Rita möchte noch eine Bedenkzeit haben. Kann Hans sofort die Scheidung verlangen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ja',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Nein, die Ehegatten müssen mindestens zwei Jahre getrennt gelebt haben.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Nein, die Ehegatten müssen nur ein Jahr getrennt gelebt haben.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ja, wenn er Rita eine hohe Abgeltungssumme zahlt.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Mike und Susan sind mitten im Scheidungsverfahren, sie haben ein gemeinsames Begehren um Scheidung eingereicht und hatten bereits vor dem Gericht gesprochen. Nun verunfallt Mike tödlich. Kann die Ehe als geschieden angeschaut werden?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Falsch. Nein da das Endurteil noch nicht gesprochen wurde, ist die Ehe noch rechtsgültig.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Sandra (Hausfrau) und Mirko (Banker) haben vor der Ehe die Gütertrennung vereinbart. Sandra erwartet nun ein Kind und wird so schnell nicht mehr in die Berufswelt einsteigen. Ein Freund erklärt, die Gütertrennung sei, falls Mirko sich scheiden lassen will, nicht vorteilhaft. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Esther und Hugo sind verheiratet und unterstehen dem ordentlichen Güterstand der Errungenschaftsbeteiligung. Wie ist die Verwaltung und Nutzung des Vermögens in der Ehe gesetzlich geregelt?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Jeder verwaltet sein Vermögen alleine.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Die Ehegatten verwalten das Vermögen gemeinsam.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Hugo verwaltet als Mann und Haupt der Familie das ganze Vermögen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Esther ist emanzipiert und verwaltet das eheliche Vermögen.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Unter "Vorschlag" ist das während der Ehe gemeinsam Ersparte zu verstehen. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Ein aussereheliches Kind erhält sofort nach der Geburt einen Beistand, der die Rechte des Kindes (z.B. Kindsverhältnis zum Vater) wahrnimmt. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Erfüllt ein Ehegatte seine Unterhaltspflicht gegenüber der Familie nicht, so kann das Gericht dessen Arbeitgeber anweisen, den Lohn teilweise an den anderen Ehegatten zu leisten. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Leo und Tina befinden sich im Scheidungsverfahren. Tina erklärt Leo, dass sie den gemeinsamen Haushalt zumindest für die Dauer des Verfahrens aufheben möchte und ausziehen will. Leo erwidert, dass das ungesetzlich sei, da sie ja noch verheiratet seien. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Juristische Personen sind fiktive, von der Rechtsordnung (d.h. von der "Lehre" (Rechtswissenschaft)) geschaffene Rechtsgebilde.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Eine Stiftung ist ein Vermögen, das für einen bestimmten Zweck gegeben, d.h. gewidmet, wird.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Die Persönlichkeit eines Menschen beginnt mit der Geburt und endet mit dem Tode.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Grundsätzlich kann jedermann tun und lassen was er will. Man kann sich jedoch nicht in einem das Recht oder die Sittlichkeit verletzenden Grade beschränken (z.B. für immer auf sein Stimmrecht verzichten).',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Der Zweck eines Vereins sollte ein nichtwirtschaftliches Ziel verfolgen. ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Was verstehen Sie unter dem Begriff "Rechtssubjekt"?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Eine natürliche oder juristische Person, d.h Träger von Rechten und Pflichten',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Gar keine Person',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ein Objekt',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Eine Rechtstheorie',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Was passiert (wahrscheinlich), wenn die 25-jährige Klara die Urteilsfähigkeit verliert?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Sie ist nicht mehr mündig.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Sie kann weiterhin Verträge über Büromaterial unterschreiben.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Sie ist handlungsunfähig und braucht einen Vormund.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Sie ist geistesschwach.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Wie ist der Begriff "Wohnsitz" juristisch zu verstehen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Als Ort  (Sitz), wo man täglich arbeitet.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Als Ort, wo man schläft.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Bürgerort.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Als Ort, wo man sich mit der Absicht dauernden Verbleibens aufhält.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Wer deliktsfähig im Sinne des Zivilrechtes ist, ist auch automatisch deliktsfähig im Sinne des Strafrechtes.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Die siebzehnjährige Tina ist reich und hat sich ein Rennpferd gekauft. Was sagen Sie dazu?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Da Tina reich ist, kann sie sich das Pferd leisten, der Kauf geht in Ordnung.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Tina ist noch nicht mündig und kann daher keinen Kaufvertrag unterschreiben.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Tina ist noch nicht mündig, aber urteilsfähig; da sie sich das Pferd leisten kann, ist der Kauf gültig, solange die Eltern nicht intervenieren.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Der Verkäufer hätte die Identitätskarte von Tina verlangen sollen.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Für die verursachten Schulden haftet die minderjährige Christina persönlich mit ihrem Einkommen und mit ihrem Vermögen.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Handlungsunfähige Personen sind nicht urteilsfähig, so z.B. Geisteskranke, Geistesschwache oder Kinder. Sie können durch ihre Handlungen überhaupt keine Rechte und Pflichten begründen und brauchen einen Vormund.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Sonja und Marcel lassen sich scheiden; bleibt Marcels Bruder Leo weiterhin Sonjas Schwager?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Nein',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ja, ZGB Art. 21 Abs. 2',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Was müssen sie u.a. juristisch vorkehren, wenn Sie einen Sportverein gründen wollen.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Sie müssen mind. drei Personen sein.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'verfassen, genehmigen und unterschreiben der Statuten',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Kauf einer geeigneten Lokalität.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Die juristische Person erlangt das Recht der Persönlichkeit mit dem Eintrag ins Handelsregister.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Was verstehen Sie unter einem "Organ" einer juristischen Person?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Die einzelnen Abteilungen innerhalb der Gesellschaft.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Natürliche Personen, welche die juristische Person in ihren Handlungen vertreten.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Struktur eines Konzernes.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Die Rechtsabteilung einer Gesellschaft.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Durch Beschluss der Vereinsversammlung kann der Verein jederzeit aufgelöst werden.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Ein ungeborenes Kind ist auch erbberechtigt, wenn der Vater vor der Geburt des Kindes stirbt.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Journalist Jonas verfasst einen scharfen Artikel über Manager Marcel. Dieser fühlt sich dadurch unmittelbar in seiner Persönlichkeit betroffen. Was kann Marcel tun?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Das Gericht anrufen und es bitten, die Persönlichkeitsverletzung zu beseitigen (ZGB Art. 28a Abs. 1 Ziff. 2)',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Den Journalisten persönlich bitten, den Artikel zurückzunehmen',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Eine Gegendarstellung beim Herausgeber der Wochenzeitung fordern (ZGB Art. 28g)',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Schadenersatz wegen seelischer Verletzung fordern',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Die schweizerische Rechtsordnung besteht aus vier Hauptgruppen: dem Obligationenrecht, dem Strafrecht, den Völkerrechtsbestimmungen mit der UNO und dem Prozessrecht.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Beim wem liegt im Strafprozess die Beweislast?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Zeugen',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Staat',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Anwalt',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ankläger',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Die Anstandsfibel "Knigge" umfasst eine altrechtliche Sammlung von Verhaltensregeln in schriftlicher Form, welche rechtlich durchsetzbar sind. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Bei welchem Beispiel spricht man von zwingendem Recht?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Die Rechnungen sind innert 10 Tagen zu bezahlen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Alle Personen, d.h. Frauen und Männer müssen Militärdienst leisten.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Vertragliche Abmachungen müssen immer schriftlich abgeschlossen werden.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Der Vermieter muss dem Mieter mit einem amtlichen Formular kündigen.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Die Arbeit mit den Gesetzen hat das Ziel, einen konkreten Sachverhalt einem gesetzlichen Tatbestand unterzuordnen und daraus eine Rechtsfolge zu ermitteln, wobei die Auswirkung dieser Rechtsfolge Sache des Gerichtes ist.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Im Zivilprozess unterscheidet man zwischen Offizialdelikt und Antragsdelikt. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Welcher Sachverhalt gehört ins öffentliche Recht?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Kaufvertrag',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Betreibung',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Vereinsgründung',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Aktienkauf',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Welchem Teil des ZGB ist folgende Aussage zuzuorden: Wer Eigentümer einer Sache ist, kann in den Schranken der Rechtsordnung über sie nach seinem Belieben verfügen.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Dem 2. Teil - Familienrecht',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Dem 4. Teil - Sachenrecht',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Dem 1. Teil - Personenrecht',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Dem 3. Teil - Erbrecht',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Welcher Rechtsvorgang gehört ins private Recht?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Sie heiraten.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Sie werden wegen Falschparkierens gebüsst.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Sie füllen die Steuererklärung aus.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Sie reichen Klage auf Schadenersatz beim Kreisgericht ein.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Was ist ein Offizialdelikt?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ein Vergehen, das man bei der Polizei melden muss.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ein Vergehen, das von vielen Personen begangen wird.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Bei schweren Delikten wird der Staat von sich aus tätig und leitet einen entsprechenden Prozess ein.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Ein Vergehen, bei dem eine polizeiliche Untersuchung manchmal gefordert werden muss.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Bezeichnen Sie die juristische Person nach OR.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Notar',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Gerichtspräsident',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Aktiengesellschaft',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Rechtsanwalt',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Bei Eintritt ins Gymnasium mit 16 Jahren bin ich:',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'testamentfähig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'beschränkt handlungsfähig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'mündig',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'nicht urteilsfähig',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Welche Sicherheiten können im Bedarfsfall bei einem Vertragsabschluss verlangt werden?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'mündliche Zusage',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Bürgschaft',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Leihgabe',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Beteiligungspapier',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'In welchem Fall spricht man von ergänzendem (d.h. dispositivem) Recht?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Arbeitgeber gewährt dem Arbeitnehmer 5 Tage mehr Ferien als die gesetzlichen 4 Wochen.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Arbeitgeber zahlt eine Reparatur für den Arbeitnehmer.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Es müssen unentgeltlich Überstunden geleistet werden.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Es gibt kein dispositives Recht.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Was versteht man unter Gewohnheitsrecht?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Zusatzparagraphen im Gesetz',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'mündliche Vereinbarungen',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Regeln, die sich mit der Zeit entwickelt und dadurch Geltung erreicht haben.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'erzwingbare Gesetze für den Notfall',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Steht ein Gesetzesartikel im Widerspruch zu einem Verfassungsartikel, so wird der Gesetzesartikel nicht angewandt. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig ',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Um welchen Prozess handelt es sich bei einem Rekurs gegen eine Steuerveranlagung?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Um einen politischen Prozess.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Um einen Strafprozess.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Um einen Verwaltungsprozess.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Um einen Zivilprozess.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Welches Prinzip ist ein Rechtsgrundsatz nach ZGB?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Die Beweisregel besagt, dass derjenige das Vorhandensein einer falschen Tatsache zu beweisen hat, der aus ihr Rechte ableitet.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Das Paretoprinzip besagt, dass 80 % der Ergebnisse in 20 % der Gesamtzeit eines Projekts erreicht werden, wobei die verbleibenden 20 % der Ergebnisse die meiste Arbeit verursachen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Wer bei der Aufmerksamkeit, wie sich nach den Umständen von ihm verlangt werden darf, nicht gutgläubig sein konnte, ist nicht berechtigt, sich auf den guten Glauben zu berufen.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '-',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Welche Gesellschaft gilt als Kapitalgesellschaft?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Kollektivgesellschaft',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Genossenschaft',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Einfache Gesellschaft',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Kommanditgesellschaft',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Welche Gesellschaft gilt als Personengesellschaft?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Gesellschaft mit beschränkter Haftung',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Einzelunternehmen',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Kollektivgesellschaft',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Aktiengesellschaft',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Die zivilrechtlichen Vorschriften haben meistens zwingenden Charakter. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Die 10 FIS-Regeln über das Verhalten auf der Skipiste gehören zum Gewohnheitsrecht. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Zwingendes Recht bedeutet, dass solche Normen nicht von den Vertragsparteien abgeändert werden dürfen, ansonsten solche Vereinbarungen nichtig sind. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Öffentliche Register (z.B. Grunduch)sowie öffentliche Urkunden erbringen den vollen Beweis, solange nicht die Unrichtigkeit ihres Inhaltes nachgewiesen werden kann. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Die Verfassung bildet das Fundament der Gesetzgebung, wobei sie die wichtigsten Gebiete lediglich in den Grundzügen regelt.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'In welcher Situation ist ein Vertrag ungültig?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'bei mündlichem Abschluss',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'bei schriftlichem Abschluss',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'bei einem unmöglichen oder widerrechtlichen Inhalt',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'nur bei einem unmöglichen Inhalt',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Bei welchem Begriff handelt es sich um Grundeigentum (ZGB Art. 655)? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Motorrad',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Rasenmäher',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Eigentumswohnung',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Waschmaschine',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Was heisst ich bin Besitzer einer Sache?
Die tatsächliche Gewalt über einer Sache haben, der ist Besitzer einer Sache (ZGB Art. 919). So bin ich z.B. bei einer gemieteten Wohnung Besitzer der Sache. Auch wenn ich ein Auto ausleihe, bin ich der Besitzer. In beiden Fällen steht mir ein Gebrauch der Sache zu.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Was heisst Eigentum?
Nach ZGB Art. 641 die absolute rechtliche Herrschaft über eine Sache, z.B. das Recht etwas zu verkaufen oder zu verschenken.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'In welchem Beispiel spricht man von Eigentum?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Yvonne füttert und pflegt während den Ferien den Hund Bello vom Nachbarn bei sich zu Hause.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Peter fährt mit seinem neu erworbenen Roller für ein paar Tage ins Tessin.  ',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Etienne will das Auto von Caroline ausleihen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Manuel passt in Rom auf den Koffer von Jane auf.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Welche Pflicht habe ich als Stockwerkeigentümer?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Vertrag mit dem Architekt genügt',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Grundbucheintrag und öffentliche Beurkundung',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Notar bestätigt per E-Mail den Besitz.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Es ist ein Fahrmiskauf und ich habe keine Verpflichtung mehr.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'In welchem Fall spricht man vom Besitz einer Sache?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ich sende eine Preisanfrage an den Motorradhändler.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ich leihe von Jacqueline den Opel Tigra aus.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Im Grundbuchamt ist mein Name auf das Waldgrundstück Nr. 3811 eingetragen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ich spreche am Telefon mit dem Reisebüro über die Flug - und Unterkunftskosten.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Welche Aussage trifft nicht auf das "Miteigentum" zu (ZGB Art. 646)?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Miteigentum besteht, wenn mehrere Personen eine Sache besitzen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Stockwerkeigentum (Eigentumswohnung) ist eine Form von Miteigentum.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Miteigentümer können mit einer Ordnung bestimmen, wie die Sachen, welche im Miteigentum stehen, genutzt werden sollen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Jeder Miteigentümer kann die ganze Sache verkaufen, ohne dass die anderen etwas dazu zu sagen haben. Sie kriegen als Ersatz dann einfach das Geld heraus.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Beim Gesamteigentum (ZGB Art. 652) handelt es sich um mehrere Personen, welche durch Gesetzesvorschrift oder Vertrag zu einer Gemeinschaft verbunden sind und aufgrund dieser Gemeinschaft eine Sache zum Eigentum haben. Ein Beispiel sind drei Kinder eines verstorbenen Vaters, welche als Erbengemeinschaft vom Vater eine Liegenschaft vererbt bekommen haben. Diese Aussage ist',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Wobei handelt es sich um Zugehör (ZGB Art. 644 Abs. 2) und nicht um einen Bestandteil (ZGB Art. 642) eines Hauses?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ziegel auf dem Dach',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Fensterläden',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Waschmaschine im Keller',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Holzfeuerung',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Was ist "Grundeigentum" im Sinne des ZGB Art. 655?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Liegenschaften',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Pflanzen und Gartenwerkzeuge ',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'selbstständige und dauernde Rechte (z.B. eine Eigentumswohnung)',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Miteigentumsanteile an Grundstücken (z.B. eine Eigentumswohnung)',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Beat kauft sich eine Eigentumswohnung, sogenanntes Stockwerkeigentum (ZGB Art.712a ff., dabei handelt es sich um Miteigentum). An der ersten Versammlung der Stockwerkeigentümer wird ihm mitgeteilt, dass der jährliche Beitrag für die Verwaltung Fr. 1`000.- betrage. Beat will das nicht zahlen. Was sagen Sie ihm?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Wenn Beat nachweisen kann, dass er seine Wohnung selber verwaltet und für den Unterhalt seines Treppenhausabschnitts selber sorgt, muss er nicht bezahlen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Jeder Stockwerkeigentümer hat einen bestimmten Betrag an die gemeinschaftliche Verwaltung und den laufenden Unterhalt zu leisten. Beat muss das bezahlen (ZGB Art. 712h).',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Beat muss nicht bezahlen, denn er verwaltet ja seine Wohnung selber.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Beat muss nicht bezahlen, weil die Abgeltung für die Verwaltung immer im Kaufpreis enthalten ist.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Fritz wird das Fahrrad gestohlen. Emma kauft das Fahrrad einen Monat später von ihrem Bekannten Paul ab. Sie weiss nicht, dass es gestohlen ist. Fritz, der Emma kennt, will sein Fahrrad wieder haben. Was kann Fritz tun? (Schauen Sie ZGB Art. 934 an).',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Er kann die Sache innerhalb von 5 Jahren jedem Empfänger abfordern (ZGB Art. 934 Abs. 1).',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Er kann das Fahrrad nicht heraus verlangen, weil Emma nicht gewusst hat, dass das Fahrrad gestohlen ist.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Er kann das Fahrrad heraus verlangen, aber nur, wenn er Paul dazu bewegen kann, Emma den Kaufpreis zurück zu erstatten.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Er kann das Fahrrad nicht heraus verlangen, da Emma schon lange Eigentümerin des Fahrrades ist.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Der Finder einer Sache ist verpflichtet, den Eigentümer zu benachrichtigen, sofern er ihn kennt, und, wenn das nicht der Fall ist, bei der Polizei Anzeige zu erstatten. Anzeige ist immer dann zu erstatten, wenn die gefundene Sache den Wert von Fr. 10.- Wert übersteigt. (ZGB Art. 720). Diese Aussage ist',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Welche Aussage zu "Besitz" und "Eigentum" stimmt nicht?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Erna wohnt in der Wohnung von Jolanda, der sie die monatliche Miete bezahlt. Erna ist damit Mieterin, Jolanda Eigentümerin der Wohnung.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Wenn Hans das Fahrrad von Franz ausleiht, wird er Eigentümer des Fahrrads. Franz bleibt Besitzer.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Hans leiht von Franz das Fahrrad aus. Franz ist Eigentümer.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Geldschulden sind "Bringschulden"? Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Was versteht man unter "Gattungskauf"?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Einen Ehevertrag',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Kauf von Kleidern ab Lager',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Kauf eines einmaligen Rennpferdes',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Einen Arbeitsvertrag',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Wie lange hat der Verkäufer die Gewährleistung gemäss OR Art. 219 Abs. 3 für Mängel am Gebäude zu übernehmen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '1 Jahr',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '5 Jahre',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '20 Jahre',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '12 Jahre',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Was verstehen Sie unter "Eigentumsvorbehalt"?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Bei Anzahlung der Kaufsache gehört die Ware dem Käufer.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Die Ware kann nach dem Kauf nicht mehr zurückgegeben werden.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Ware gehört erst dann dem Käufer, wenn dieser den ganzen Kaufpreis bezahlt hat.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Die Ware gehört bis zur vollständigen Bezahlung beiden.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Beate möchte sich ihre Traumreise erfüllen und nimmt hierzu einen Kredit bei der Bank X auf. Innerhalb welcher Zeit sollte sie den Kredit nach dem Gesetz zurückbezahlt haben?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'nach 30 Monaten',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'nach 36 Monaten',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'nach 6 Monaten',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'nach 28 Monaten',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Sabine hält das gutmütige Reitpferd Sunshine in Pflege und bekommt nun von der Eigentümerin ein Kaufangebot offeriert. Um welche Art von Kauf handelt es sich?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Spezieskauf',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Einzelkauf',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Gattungskauf',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Tierkauf',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Was verstehen Sie unter "Warenschulden sind Holschulden"?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Transportkosten gehen zu Lasten des Verkäufers.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Transportkosten gehen zu Lasten des Käufers.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Transportkosten gehen zu Lasten des Käufers oder des Verkäufers.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Transportkosten sind auf die Parteien aufzuteilen.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Gabi kauft sich ein gebrauchtes Fahrrad. Hierüber besteht ein mündlicher Kaufvertrag. Nadine meint, dass dieser gesetzlich nicht genügt. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Welche Möglichkeit bei Mängel einer Sache trifft nicht zu?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Zurücksenden',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Ersatztlieferung',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Preisminderung',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Wandelung',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Welche moderne Vertragsart ist im Konsumkreditgesetz (KKG)  erwähnt?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Leihe',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Pachtvertrag',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Kaufvertrag',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Leasingvertrag',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Paula hat immer pünktlich ihre Raten des Konsumkredites bezahlt. Zufällig gewinnt sie im Lotto und möchte nun all ihre Schulden begleichen. Sie geht davon aus, dass sie bei einer vorzeitiger Rückzahlung der Restschuld ein Erlass (z.B. der Zinsen und eine angemessene Ermässigung der Kosten) herausholen kann. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Carlos hat seiner Frau einen neuen Dampfkochtopf gekauft. Nach drei Monaten ist bereits das Ventil defekt. Frau Emma meint, dass Carlos Anrecht auf Garantie hat, dabei spiele es keine Rolle, dass er keinen Garantieschein sondern nur die Originalquittung vorweisen kann. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Was versteht man unter einem "Leasingvertrag"?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'ein in Teilbeträgen bezahltes Entgelt',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'ein Barkredit',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'ein Darlehensschuldvertrag',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'ein günstiger Geldverleih',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Beim Konsumkreditvertrag KKG liegt der Höchstzinsatz bei:',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => ' 8 %',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '15 %',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '20 %',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '22 %',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Offerte: Wann ist eine Offerte verbindlich?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Anfragen am Telefon ',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Preisänderungen vorbehalten',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Schriftlich abgefasste, unterzeichnete mit Ort u. Datum versehene Offerten / verbindliche Preisangaben in Schaufensterauslagen',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Abmachungen, bei denen Preise und Lieferfristen noch nicht definitiv fest stehen',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Tom kauft sich in einem Fabrikgelände eine Loft, welche kurz zuvor wohntauglich gemacht wurde. Nach vier Jahren muss Tom diverse Wasserdurchlässigkeiten in den Wänden und an der Decke feststellen. Er sucht Rat bei Jurastudentin Theres, welche ihm sagt, dass er den Eigentümer früher zur Verantwortung hätte ziehen müssen, jetzt sei die Sache verjährt. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Was verstehen Sie unter "Eigentumsvorbehalt"?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Verkäufer bleibt solange Eigentümer der verkauften Ware, bis der Käufer den vollen Kaufpreis beglichen hat.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Einen modernen Kaufvertrag',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Dass der Käufer die Ware sofort mit nach Hause nehmen kann',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Eine besondere Zahlungskondition zwischen Käufer und Verkäufer',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Andreas glaubt, dass der Übergang von Nutzen und Gefahr beim Grundstückkaufvertrag bei Abschluss des Vertrages (d.h. bei der öffentlichen Beurkundung) übergeht und nicht mit Schlüsselübergabe. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Welche Formvorschriften müssen erfüllt werden, damit ein Grundstückkauf rechtsgültig zustande kommt?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Öffentliche Beurkundung des Grundstückkaufs und Eintragung ins Grundbuch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Öffentliche Beurkundung des Kaufvertrages und Eintragung ins Handelsregister',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Öffentliche Beglaubigung des Kaufvertrages und Eintragung ins Grundbuch',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Qualifizierte Schriftlichkeit und Eintragung ins Grundbuch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Quentin kauft sich eine Harley Davidson. Nach sechs Monaten bemerkt er motorbedingte Probleme. Wie sollte er nun vorgehen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Den Mangel sofort rügen und eine Minderung des Kaufpreises verlangen',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Den Mangel rügen und eine Wandelung verlangen',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Vom Vertrag zurücktreten',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Den Mangel sofort rügen einen neuen Motor (Nachbesserung) verlangen',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Kann von einem gültig geschlossenen Kaufvertrag nachträglich zurückgetreten werden?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ja, jederzeit. Dies ist in der Vertragsfreiheit begründet.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Nein, korrekt geschlossene Verträge sind immer zu halten.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Grundsätzlich nein, korrekt geschlossene Verträge sind zu halten, wobei das Gesetz auch Ausnahmen vorsieht.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Ja, der Vertrag muss aufgekündigt werden.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Welcher Form bedarf der Vorvertrag über einen Grundstückkauf?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'der öffentlichen Beurkundung',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'der öffentlichen Beglaubigung',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'der einfachen Schriftlichkeit',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'der qualifizierten Schriftlichkeit',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Mathilde kauft ihr Nachbargrundstück, welches vor kurzem von der Grünzone in die Landwirtschaftszone umgezont wurde. Zwei Jahre später möchte sie es mit Gewinn an Theo verkaufen, der jedoch rechtliche Bedenken äussert. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Das Konsumkreditgesetz umfasst auch Konsumkredite, welche an natürliche Personen ausbezahlt werden, die den Kredit für einen beruflichen oder gewerblichen Zweck benutzen. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Beim Konsumkreditvertrag besteht die Möglichkeit, den offenen Saldo in Raten zu begleichen. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Der Kaufvertrag ist ein mehrseitiges Rechtsgeschäft. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Sandro ist der Meinung, dass der Konsumkreditvertrag eine Art des Kaufvertrages ist und dementsprechend auch mündlich abgeschlossen werden kann. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Der Kreditnehmer eines Konsumkredites hat bei stillschweigend akzeptierter Kontoüberziehung kein Widerrufsrecht innert 7 Tagen. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Bruno bewohnt für ein Jahr ein Zimmer bei seinem Onkel. Was für ein Vertrag liegt vor, wenn Bruno für das Zimmer nichts bezahlen muss?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Darlehensvertrag',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Pachtvertrag',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Gebrauchsüberlassungsvertrag',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Mietvertrag',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Peter kündigt dem Ehepaar Sahli die Geschäftsräume auf Ende September. Wie muss Peter vorgehen, damit die Kündigung rechtsgenüglich ist?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Er kündigt auf einem vom Kanton genehmigten Formular und schickt dies Herrn Sahli per Post.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Er kündigt auf einem vom Kanton genehmigten Formular und übergibt dieses Herrn und Frau Sahli je einzeln persönlich.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Er kündigt auf einem vom Kanton genehmigten Formular und sendet diesen mit separatem Einschreibebrief persönlich an Herrn und Frau Sahli.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Er schickt einen eingeschriebenen Brief an die Eheleute Sahli.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Wie lange beträgt die Kündigungsfrist für ein möbliertes Zimmer auf Ende eines Monats?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '1 Monat',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '2 Wochen',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '3 Monate',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '1 Woche',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Wohin kann man sich bei Fragen und Unklarheiten von Mietzinsen wenden?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'An den Wohnungseigentümer',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'An die Mieter- und Hauseigentümerverbände',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'An ein Immobilienbüro',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'An die Gemeinde. ',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Biancas Wohnung ist schon älter und die Dichtungen (ca. Fr. 145.-) an den Fenstern müssten ersetzt werden. Sie meldet sich beim Vermieter und bittet um Ersatz. Dieser erklärt ihr, dass sie sich selber darum kümmern muss. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Vera mietet eine 1-Zimmer-Wohnung im Hause ihrer Tante. Sie benützt die Wohnung nur während der Woche. Am Wochenende ist sie meistens unterwegs. Sie ist nun der Meinung, dass sie nur für 5 Tage Mietzins zahlen muss. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Hanna liebt ihre Katze über alles. Ihr neuer Vermieter kann ihr jedoch das Halten von Kleintieren in der Wohnung verbieten. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Ein befristetes Mietverhältnis liegt vor, wenn es ohne Kündigung mit Ablauf der vereinbarten Dauer endigen soll. Die übrigen Mietverhältnisse gelten als unbefristet. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Die paritätisch zusammengesetzte Schlichtungsbehörde ist nur Beratungsstelle in Mietfragen. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Was braucht es für eine Mietzinserhöhung?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'einen eingeschriebenen Brief',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'eine gute Erklärung',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'viel Mut',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'eine gute Wirtschaftslage',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Der Abschluss eines Mietvertrages bedarf keiner besonderen Form. Hingegen muss eine Kündigung sowohl vom Mieter als auch vom Vermieter schriftlich erfolgen. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Kann ein Mieter während der vertraglichen Kündigungsfrist vorzeitig ausziehen, ohne weiter den Mietzins zu zahlen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Nein, er darf nicht ausziehen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Er darf nur ausziehen, wenn beide Parteien einverstanden sind.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ja, sofern er einen zahlungskräftigen Mieter stellen kann.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Nein, er muss die Kündigungsfrist abwarten.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Wie muss eine Mietzinserhöhung erfolgen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Begründet, auf einem vom Kanton genehmigten Formular, mind. 10 Tage vor Beginn der Kündigungsfrist im Besitz des Mieters',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Angemessen, rechtzeitig kommuniziert',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Angemessen, auf einem vom Kanton genehmigten Formular, mind. 20 Tage vor Beginn der Kündigungsfrist im Besitz des Mieters',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Begründet, auf einem vom Kanton genehmigten Formular, rechtzeitig kommuniziert ',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Familie Huber will, wie vertraglich vereinbart, auf den 1. April die Wohnung beziehen. Durch einen Wasserschaden ist der Einzug jedoch erst im Mai möglich. Was kann Familie Huber tun?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Vom Vertrag zurücktreten und Schadenersatz geltend machen',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Die Miete für den April nicht bezahlen',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Den Vermieter einklagen',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Nur vom Vertrag zurücktreten',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'In Marlies Mietwohnung gab es einen Rohrbruch. Sie muss nun für 21 Tage in ein Hotel umsiedeln. Was kann sie vom Vermieter verlangen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Beseitigung des Mangels, angemessene Herabsetzung des Mietzinses, Schadenersatz (falls Vermieter Verschulden trifft). Auch kann sie androhen, bei Nichtbehebung des Mangels den Mietzins zu hinterlegen.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Sie kann androhen, bei Nichtbehebung des Mangels den Mietzins zu hinterlegen. Zudem kann sie Beseitigung des Mangels und angemessene Herabsetzung des Mietzinses verlangen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Schadenersatz, Beseitigung des Mangels, angemessene Herabsetzung des Mietzinses. Auch kann sie androhen, bei Nichtbehebung des Mangels den Mietzins zu hinterlegen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Schadenersatz, Beseitigung des Mangels, fristlose Kündigung',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Gegen eine Mietzinserhöhung kann sich der Mieter folgendermassen wehren:',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Binnen 30 Tagen bei der Schlichtungsbehörde Einsprache erheben und den Mietzins wegen Missbräuchlichkeit anfechten',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Den Mietzins wegen Missbräuchlichkeit bei der Schlichtungsstelle anfechten',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Binnen 20 Tagen bei der Schlichtungsbehörde Einsprache erheben und den Mietzins wegen Missbräuchlichkeit anfechten',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Binnen 30 Tagen bei der Schlichtungsbehörde Einsprache erheben und ein Schlichtungsgespräch fordern',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Wann kann der Vermieter eine Untermiete verbieten?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Gar nicht',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Wenn dem Vermieter aufgrund der Untermiete wesentliche Nachteile entstehen.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Wenn der Vermieter aufgrund der Untermiete mit gewissen Nachteilen zu rechnen hat.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Wenn der Mieter dem Vermieter nicht vertrauenswürdig vorkommt.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Wann muss die Kündigung bei einem unbefristeten Wohnungsmietverhältnis beim Vermieter eintreffen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Am letzten Werktag des Monats, auf den gekündigt werden will.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Am letzten Tag des Monats, auf den gekündigt werden will.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Marco ist Maler und kündigt ausserterminlich seine Geschäftsräume.  Der Vermieter bemerkt säuerlich, dass er dennoch bis zum Ablauf der vertraglichen Kündigungsfrist für den Mietzins aufkommen muss. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Jim kündigt seine Wohnung fristgerecht auf Ende Mai, indem er ein E-Mail an den Vermieter schickt. Ist dieses Vorgehen richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => '5 Studenten mieten zusammen ein geräumiges Haus. Im Winter fällt die Heizung für mehrere Wochen aus. Student Remo verlangt nun die Reduktion des Mietzinses bis zur Behebung des Mangels. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Ein Mietzins gilt grundsätzlich als "missbräuchlich", wenn der Vermieter damit einen übersetzten Ertrag erzielt, oder wenn er auf einem offensichtlich übersetzten Kaufpreis beruht. Auch ein "orts- oder quartierüblicher" Mietzins kann missbräuchlich sein. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Welche Art von Vertrag liegt vor, wenn Studentin Paula zwei Nachmittage pro Woche in einem Büro arbeitet?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Gesamtarbeitsvertrag',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Auftrag',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Normalarbeitsvertrag',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Einzelarbeitsvertrag',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Muss ein Arbeitnehmer Überstunden leisten?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Nein, Überstunden sind nie zu leisten.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ja, er muss auf Weisung des Arbeitgebers Überstunden leisten.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ja, aber nur, wenn er sie zu leisten vermag und sie ihm zugemutet werden können.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Ja, aber nur, wenn er zwingend einen Lohnzuschlag von 24 % erhält.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Lilo ist mit ihrem Job seit Jahren unzufrieden. Wann kann sie kündigen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Grundsätzlich jederzeit auf Ende eines Monats unter Einhaltung der vereinbarten bzw. gesetzlichen Kündigungsfrist',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Nur Ende Monat unter Einhaltung der gesetzlichen Kündigungsfristen',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Jederzeit auf Ende Monat unter Einhaltung der vertraglichen Kündigungsfrist von 1 Monat',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Lilo kann nur kündigen, wenn es ihr der Arbeitgeber sowie der Arbeitsanfall erlaubt.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Wer kann die Allgemeinverbindlichkeit von Gesamtarbeitsverträgen erlassen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Bundesrat',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Parlament',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Arbeitgeber',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Arbeitnehmer',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Sarah zieht mit ihrer Lebenspartnerin Doris zusammen. Nachdem ihr Arbeitgeber davon erfährt, kündigt er ihr fristgerecht mit der Begründung, dass er Frauenbeziehungen nicht akzeptiere. Wie beurteilen Sie die Kündigung?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Die Kündigung ist in Ordnung, da der Arbeitgeber ehrlich war.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Die Kündigung ist missbräuchlich. Sarah kann eine Entschädigung fordern.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Kündigung ist nichtig. Sarah kann eine Entschädigung fordern.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Die Kündigung ist in Ordnung, da sie fristgerecht erfolgt.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Georg ist gelernter Schweisser und findet sein Berufsstand hätte schon lange eine Lohnerhöhung verdient. Er will nun zum Streik aufrufen. Kollege Bruno bemerkt, dass sie sich durch den Gesamtarbeitsvertrag zum Arbeitsfrieden verpflichtet haben und nicht streiken dürfen. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Tim erleidet plötzlich eine schweren Lungenerkrankung und ist seit zwei Wochen nicht mehr arbeitsfähig. Sein Arbeitgeber stellt eine neue Arbeitskraft an und kündigt Tim mit dem Hinweis, dass er als Arbeitgeber unter solchen Umständen zur Kündigung berechtigt sei. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Mirte prahlt mit ihrem Wissen. Sie erzählt, dass ein Gesamtarbeitsvertrag auch Tarifvertrag genannt wird und ein schriftlicher Rahmenvertrag zwischen Arbeitgeberverbänden und einzelnen Arbeitnehmern sei. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Student Xaver hilft während der Semesterferien seinem Onkel auf dem Campingplatz aus. Zu Semesterbeginn fragt Xaver um eine Entschädigung an, welche ihm der Onkel mit der Aussage verweigert: "Wir hatten ja keine schriftliche Abmachung, somit muss ich dir nichts bezahlen. Nett, dass Du freiwillig gearbeitet hast." Ist diese Aussage des Onkels richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Maler Karl plaudert am Stammtisch aus Versehen über die  Zusammensetzung eines erfolgreichen Farbgemisches seines Arbeitgebers. Karin macht ihn diskret auf seine Treuepflicht aufmerksam. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Worin besteht der Zweck eines Lehrvertrages?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Den Lehrling in Hinblick auf eine Stelle im Unternehmen fachlich zu schulen',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Es ist kein spezieller Zweck vorgesehen. Der Lehrvertrag ist einfach ein Arbeitsvertrag für Lehrlinge, welche noch nicht mündig sind.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Den Lehrling fachlich korrekt und nach dem Ausbildungsreglement auszubilden',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Den Lehrling so auszubilden, dass er die Lehrabschlussprüfung besteht',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Wie lange dauert die Probezeit beim Lehrvertrag?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '2 Monate',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '1 bis 3 Monate',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '1 Monat',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '4 Monate',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Wann ist der Arbeitnehmer haftbar für die von ihm verursachten Schäden im Betrieb?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Wenn er fahrlässig mit der Maschine umgeht.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Wenn er korrekt die Maschine in Betrieb nimmt, diese nach der Revision aber nicht funktioniert.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Er ist immer haftbar.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Er ist nie haftbar.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Wann kommt der Gesamtarbeitsvertrag zur Anwendung?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'bei Verhandlungen zwischen Arbeitgebern und Arbeitnehmern',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'bei Änderungen im OR',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'bei Ferienzulagen',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'bei Gratifikationen',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Wie lange darf die Höchstarbeitszeit pro Tag für Jugendliche (d.h. bis zum 20. Altersjahr) dauern?
',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '9 Stunden pro Tag (reine Arbeitszeit) ',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '8 Stunden pro Tag (reine Arbeitszeit)',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '10 bis 12 Stunden pro Tag (reine Arbeitszeit)',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'je nach Kanton verschieden, ca. 9 Stunden',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Darf der Arbeitgeber im Arbeitsvertag unterschiedlich lange Kündigungsfristen festsetzen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ja, solange der Arbeitnehmer eine längere Kündigungsfrist erhält.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ja',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ja, solange der Arbeitnehmer eine kürzere Kündigungsfrist erhält.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Nein',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Esther hat sich bei einem grossen Unternehmen beworben. Die Stelle wurde jedoch anderwärtig besetzt. Esther bittet nun um die Rückgabe ihrer Bewerbungsunterlagen. Muss das Unternehmen ihr diese herausgeben?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Nur mit Zustimmung des Unternehmens',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Sie muss gar keine Unterlagen mitbringen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ja',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Nein',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Rosa arbeitet als Journalistin für ein Modemagazin. Nebenher schreibt sie freischaffend in der NZZ am Sonntag. Ist ihr dieser Nebenerwerb erlaubt?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Nur im Umfang von 10 %.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ja, sofern Rosa ihren Arbeitgeber nicht konkurrenziert, keine Treuepflichten verletzt und ihre Leistung am Arbeitsplatz nicht darunter leidet. ',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Nur mit Zustimmung des Hauptarbeitgebers',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Nein.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Wann ist eine fristlose Kündigung gerechtfertigt?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Wenn der Arbeitnehmer zu spät zur Arbeit kommt.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Wenn der Arbeitnehmer manchmal über die strenge Arbeit reklamiert.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Wenn der Arbeitnehmer beim Diebstahl von Werkzeugen erwischt wird. ',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Wenn der Arbeitnehmer sich auf eine andere Arbeitsstelle beworben hat.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Andi hat per 1. Juli eine neue Arbeitsstelle. Weil er durch Temporärarbeit jedoch mehr verdienen kann, tritt er diese nicht wie vereinbart an. Der geprellte Arbeitgeber macht Schadenersatz in der Höhe von 1/4 des vereinbarten Monatslohnes plus Ersatz des weiteren Schadens geltend. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Wann kann der Arbeitgeber einer Schwangeren frühestens kündigen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '16 Wochen nach der Niederkunft',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Zu keiner Zeit',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Jederzeit während der Schwangerschaft',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '10 Wochen vor der Geburt des Kindes',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Ein Lehrvertrag bedarf der Genehmigung durch das Kantonale Amt für Berufsbildung, welches die Funktion einer Aufsichts- und Beratungsstelle einnimmt. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Tina erklärt Reto, dass die gesetzliche Probezeit von 3 Monaten gilt, wenn sein Arbeitsvertrag keine Probezeit vorsieht. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Der Gesamtarbeitsvertrag regelt folgendes:',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Lehrlingsprobleme',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Minimallöhne für Arbeitnehmer',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Geschäftsabschluss',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Neueinstellung eines Arbeitnehmers',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Welche Kündigungsfristen gelten bei einem Arbeitsverhältnis über 1 Jahr?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '3 Monate',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '1 Monat',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '2 Monate',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '2 Wochen',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Welche gesetzlichen Formvorschriften gelten beim Einzelarbeitsvertrag?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'öffentliche Beurkundung',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'qualifizierte Schriftlichkeit',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Formfreiheit, d.h. auch ein mündlicher Vertrag ist gültig.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'einfache Schriftlichkeit',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Welches sind die Vertragsparteien im Werkvertrag?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Käufer und Verkäufer eines Hauses',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Besteller und Unternehmer',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Händler und Kaufhaus',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Gesuchssteller und Amtsbüro',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Im Werkvertrag gelten Garantieverpflichtungen auf geleistete Arbeit und auf das verwendete Material.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Bei welchem Beispiel sprechen wir von einem Werkvertrag?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Max erwirbt einen Klavierflügel.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Max bewirbt sich um eine Stelle in einer Klavierfabrik.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Max nimmt Musikstunden.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ein Klavierflügel wird repariert.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Ihre PC-Anlage mit diversen Zusatzgeräten läuft nicht mehr. Sie bringen diese zur Reparatur ins Fachgeschäft. Der PC-Händler schickt Ihnen per eingeschriebener Post einen Kostenvoranschlag von Fr. 1200.-, dem Sie zustimmen. Beim Abholen der Anlage präsentiert der Händler Ihnen jedoch eine Rechnung von Fr. 1300.-. Müssen Sie diesen Aufpreis bezahlen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Das würde zu einem rechtlichen Chaos führen. Ich muss nur Fr. 1\'200.- bezahlen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Es liegt eine vertragliche Abmachung vor. Ich zahle als Kunde nur Fr. 1\'200.-.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Bei begründeten Situationen kann ein Kostenvoranschlag um max. 10% überschritten werden (lt. Bundesgerichtentscheid). Der PC Händler erklärt die Mehrkosten von Fr. 100.- .Die Rechung von Fr. 1\'300.- ist gültig.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '.Nein, er kann nur einen Betrag von Fr. 1250.- einfordern.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Um was handelt es sich beim Werkvertrag?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Um eine Bezahlung von vorgefertigten Zementplatten vom Grosshändler',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Um Waren im Detailhandelsgeschäft',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Um den Zuschnitt von 100 Fichtenholzbrettern',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Um die Herstellung eines Werkes (OR Art. 363).',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Der Besteller soll nach Übergabe das Werk unverzüglich auf allfällige Mängel prüfen und diese sofort dem Unternehmer mit eingeschriebenen Brief (Mängelrüge) bekannt geben (OR Art. 367).',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Welche dieser Leistungen kann nicht Gegenstand eines Werkvertages sein?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Reparatur eines Fernsehgerätes',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Bau einer Eisenbahnbrücke',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Backen eines Brotes',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Finanzielle Beratung eines Bankkunden',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Welche der folgenden Aussagen zum Werkvertrag trifft zu (OR Art. 363)?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Durch den Werkvertrag verpflichtet sich der Unternehmer zur Herstellung eines Werkes und der Besteller zur Leistung einer Vergütung.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Beim Werkvertrag ist der Unternehmer dem Besteller untergeordnet.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Beim Werkvertrag hat der Unternehmer Anspruch auf einen Arbeitsvertrag.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Beim Werkvertrag reicht ein Tätigwerden des Unternehmers aus, ein Erfolg ist nicht geschuldet.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Welche dieser Aussagen zur persönlichen Erfüllungspflicht trifft nicht zu (sehen Sie sich OR Art. 364 Abs. 2 an)?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Bildhauer muss seine Werksaufträge immer persönlich ausführen, weil es dabei auf seine besonderen Fähigkeiten ankommt.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Maurer darf einen Werksauftrag durch einen Lehrling ausführen lassen, wenn er diesen persönlich beaufsichtigt und leitet.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Chefmechaniker darf den Service an einem Auto zusammen mit seinem angestellten Automechaniker vornehmen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Die auf besonders aufwendige Ballkleider spezialisierte Schneiderin darf das Nähen eines bestellten Ballkleides ihrer auf Massanzüge spezialisierten Arbeitskollegin überlassen.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Für den Besteller ist es besonders wichtig, das Werk sofort nach seiner Ablieferung zu überprüfen und dem Unternehmer allfällige Mängel mitzuteilen, weil der Unternehmer sonst nicht für die Mängel haftet (sehen Sie sich Art. 370 OR an). Diese Aussage ist',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Welche der folgenden Möglichkeiten stehen dem Besteller nicht zu, wenn das Werk an kleineren oder grösseren Mängeln leidet? (Sehen Sie sich Art. 368 OR an).',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Er kann die Annahme verweigern und Schadenersatz fordern.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Er kann das Werk entgegennehmen und dem Unternehmer gar keinen Lohn zahlen.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Er kann den Werklohn kürzen und Schadenersatz geltend machen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Er kann die unentgeltliche Nachbesserung forden.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Was kann der Besteller tun, der beim Konditor eine Torte für seinen Geburtstag bestellt hat und merkt, dass der Konditor zu spät angefangen hat und unmöglich bis zum vereinbarten Liefertermin fertig wird? (Sehen Sie sich dazu OR Art. 366 an).',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Wenn die Torte tatsächlich zu spät kommt, muss er sie nicht bezahlen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Er kann vom Vertrag zurücktreten, ohne den Liefertermin abzuwarten und die Torte bei einem anderen Konditor bestellen.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Er kann nichts machen, der Vertrag gilt.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Er kann nichts machen, weil er dem Konditor schon früher hätte sagen müssen, dass er endlich mit der Torte anfangen soll.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Welche dieser Aussagen zur Höhe des geschuldeten Werklohnes trifft nicht zu? (Vergleichen Sie OR Art. 373 und 374).',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Wenn eine bestimmte Summe verabredet worden ist, darf der Unternehmer nach Erstellung des Werkes keine Erhöhung fordern.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ist nichts über den Werklohn abgemacht worden, so wird er entsprechend dem Aufwand des Unternehmers berechnet.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Wenn eine Offerte besteht, ist der in ihr aufgeführte Lohn geschuldet.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ist nichts über den Werklohn abgemacht worden, muss der Besteller auch nichts bezahlen.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Was passiert, wenn ein Werk vor Übergabe durch einen Zufall zugrunde geht, z.B. also ein bestelltes Bild durch einen Brand zerstört wird, bevor der Maler es dem Besteller übergeben konnte? (Schauen Sie OR Art. 376 an).',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Unternehmer kann keinen Werklohn verlangen.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Unternehmer kann einen Werklohn verlangen. Falls aber der Besteller schon einen Teil des Lohnes bezahlt hat, kann er diesen behalten.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Besteller muss den ganzen Werklohn bezahlen, weil er das Risiko bis zur Übergabe trägt.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Es passiert gar nichts. Der Maler muss einfach ein neues Bild malen.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Was passiert, wenn der Maler das bestellte Bild fertig gestellt hat und der Besteller versprochen hat, das Bild am Freitag zu holen, dies unterlässt und das Bild am Samstag bei einem Brand beim Maler zu Hause zerstört wird? (Siehe OR Art. 376)',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Es passiert gar nichts. Der Maler muss einfach ein neues Bild malen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Maler kann den ganzen Lohn verlangen, weil der Besteller sich im Verzug befindet, d.h. das Bild vorher hätte abholen sollen.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Maler kann den ganzen Werklohn behalten, aber nur,  wenn der Besteller diesen schon bezahlt hat.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Der Besteller muss den Werklohn für das Bild nicht bezahlen, weil das Bild im Haus des Malers zerstört worden ist.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Stirbt der Maler, bevor er das bestellte Bild mit dem Säntis fertig malen konnte, müssen seine Erben dafür sorgen, dass sie einen Maler finden, der das Bild zu Ende malt, oder die Erben müssen es selber zu Ende malen (schauen Sie OR Art. 379 an). Diese Aussage ist',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Der Beauftragte verpflichtet sich, die ihm übertragenen Geschäfte oder Dienstleistungen gemäss den vertraglichen Abmachungen zu besorgen (OR Art. 394).',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => 'Der einfache Auftrag kann jederzeit aufgelöst werden. Erfolgt diese Auflösung zur Unzeit, können Schadenersatzforderungen entstehen (OR Art. 404).',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => 'Welches Beispiel trifft für den einfachen Auftrag zu?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Getreue und sorgfältige Ausführung des Auftrages',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Qualität spielt keine Rolle, nur Schnelligkeit zählt.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Für schlechte Arbeit gibt es einen Abzug von 30 %.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Er hat den Auftrag übertragen.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => 'Was kann als "einfacher Auftrag" bezeichnet werden?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Eine Taxifahrt',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Kauf einer Autooccasion',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Steuerformulare einreichen',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Die gebrauchten Werkzeuge zurückgeben',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => 'In dieser Aufgabe finden Sie drei Werkverträge und einen einfachen Auftrag. Bei welchem Beispiel handelt es sich um einen einfachen Auftrag?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Automechaniker baut in ein Auto einen neuen Motor ein und erhält dafür CHF 3`000.-',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Anwalt verpflichtet sich, für seinen Klienten CHF 250.- pro Stunde einen Prozess zu führen. Anwälte geben keine Erfolgsgarantie.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Maurer erhält für seine fachtgerecht ausgeführten Arbeiten CHF 4`000.- pro Monat.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Der Dachdecker erhält CHF 8`000.- für seine Arbeit und das gesamte Material.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => 'Der Beauftragte hat beim einfachen Auftrag verschiedene Pflichten zu erfüllen. Welche gehört nicht dazu?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Beauftragte muss nach dem Pflichtenheft arbeiten.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Wenn der Auftraggeber dem Beauftragten eine bestimmte Vorschrift erteilt, muss der Beauftragte dieser nachkommen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Beauftragte muss dem Auftraggeber rund um die Uhr zu Verfügung stehen.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Der Beauftragte wird schadenersatzpflichtig, wenn er grobfahrlässige Fehler begeht.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => 'Um einen Auftrag zu erfüllen, kann der Beauftragte weitere Personen zu Hilfe nehmen. So darf zum Beispiel ein Schreiner seinen Lehrling für Arbeiten heranziehen, die im Ausbildungsreglement stehen.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => 'Welche Pflicht hat der Auftraggeber zu erfüllen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Er muss den Auftragnehmer rund um die Uhr überwachen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Auftraggeber muss dem Auftragnehmer die zusätzlichen Ausgaben bezahlen, welche durch den Auftrag entstanden sind (z.B. zusätzliche Telefonkosten, unerlässliche Überstunden).',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Er muss dem Auftragnehmer den Lohn immer im Voraus bezahlen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Der Auftraggeber hat keine Pflichten.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => 'Wie heissen die Parteien in der Bürgschaft?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Bürge und Hauptschuldner',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Gläubiger und Staat',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Gläubiger und Dritter',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Bürge und Gläubiger',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Was verstehen Sie unter einfacher Bürgschaft?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Einem Freund finanziell unter die Arme zu greifen',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Für eine Freundin die Schulden begleichen und gegenüber dem Gläubiger die Administrativarbeit erledigen',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Für den besten Freund gegenüber dem Gläubiger, im Falle der Zahlungsunfähigkeit des Freundes, für seine Schulden haften (Wobei der Gläubiger Sie erst zur Zahlung anhalten kann, wenn er Ihren Freund erfolglos betrieben hat.)',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Für die Schuld eines Freundes persönlich haften und auf Begehren des Gläubigers die Bürgschaft auch zahlen.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Wann darf eine natürliche Person eine Bürgschaft eingehen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Mit Erlaubnis der Eltern',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Wenn sie mündig ist',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Wenn sie urteilsfähig ist',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Wenn sie handlungsfähig ist',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Durch den Bürgschaftsvertrag verpflichtet sich der Bürge gegenüber dem Hauptschuldner, für die Erfüllung der Schuld einzustehen. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Peter hat sich bereit erklärt, für die Rückzahlung des Kredites gegenüber der Bank von Eva zu bürgen. Dieses Versprechen muss er schriftlich geben. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Petra und Sandro sind verheiratet. Petra möchte gerne ihrem Kollegen Uwe finanziell unter die Arme greifen und bürgt für ihn für einen Bankkredit. Sandro wehrt sich dagegen und sagt, dass es ohne seine Unterschrift nicht geht. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Die Solidarbürgschaft ist für den Gläubiger vorteilhafter als alle anderen Bürgschaften. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Trudi und Max sind verheiratet. Max hat mit schriftlicher Zustimmung seiner Ehefrau eine einfache Bürgschaft unterzeichnet. Trudi macht Max klar, dass er zwar ihre Zustimmung hat, er jedoch alleine haftet. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Welche Formvorschriften muss Jim für die Bürgschaft über Fr. 1\'980.- (Schulden seiner Freundin) einhalten?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Schriftlicher Bürgschaftsvertrag und Angabe des Haftungsbetrages',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Öffentliche Beurkundung und persönliche Unterschrift',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Qualifizierte Unterschrift und handschriftliche Eingabe des Haftungsbetrages',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Es gibt keine gesetzlichen Formvorschriften.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Was ist ein Bürge?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Jemand, der für eine Schuld eines anderen einsteht',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ein Stadtbürger',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Jemand, der im Falle der Nichtbezahlung der Schuld eines Schuldners, die Schuld bezahlt',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Ein schweizerischer Staatsbürger',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Was verstehen Sie unter der Aussage "bürgen tut würgen"?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Bürge wird vom Schuldner gewürgt.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Die Bürgschaft erlaubt, den Gläubiger "in die Mangel zu nehmen".',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Schuldner kann Druck auf den Bürgen ausüben, was die Zahlung der Schuld angeht.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Eine Bürgschaft ist mit Vorsicht einzugehen, da sie den Bürgen finanziell ruinieren kann.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Wann erlischt eine Bürgschaft?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Spätestens nach 1 Jahr.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Spätestens nach 20 Jahren von Gesetzes wegen.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Spätestens nach 10 Jahren.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Wenn der Hauptschuldner seine Bürgschaftsverpflichtung abstreitet.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Wann kann ein Solidarbürge vom Gläubiger belangt werden?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Wenn die Parteien vor Gericht gehen',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Erst nachdem der Gläubiger den Schuldner erfolglos gemahnt hat',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Erst nachdem der Gläubiger den Schuldner erfolglos betrieben hat',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Niemals',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Was passiert, wenn die zwingenden Formvorschriften für den Bürgschaftsvertrag von den Parteien nicht eingehalten werden?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Vertrag ist nichtig.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Keine Wirkung, der Vertrag ist trotzdem gültig.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Formvorschriften sind nicht wichtig.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Der Vertrag löst sich auf.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Die Bürgschaft ist unmittelbar mit dem Bestehen einer gültigen Hauptschuld verknüpft. Ist die Hauptschuld ungültig oder fällt sie weg, besteht keine Bürgschaftsverpflichtung mehr. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Sowohl bei der einfachen Bürgschaft wie auch bei der Solidarbürgschaft ist es möglich, dass sich mehrere Bürgen für die gleiche Schuld verbürgen. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Lilian ist der Meinung, dass jede Bürgschaft jederzeit innert 3 Monaten aufgekündigt werden kann. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Moritz ist reich und grosszügig. Er hält insgesamt 11 Bürgschaften verschiedenster Art. Sein Sohn ist besorgt, denn beim Tod seines Vaters werden die Bürgschaften auf ihn übergehen. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Ohne gegenteilige Vereinbarung haftet der Bürge für welchen der nachstehenden Geldbeträge?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Hauptschuld, verfallene und laufende Jahreszinsen, allfällige Betreibungskosten',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Verzugszinsen',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Betreibungskosten und den verfallenen Jahreszins',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Keine weiteren Beträge',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Zita lebt seit 2 Monaten von Reto durch richterliches Urteil getrennt. Nun möchte sie für eine Freundin eine Solidarbürgschaft unterzeichnen, damit diese ihr Café eröffnen kann. Zita meint dafür Retos schriftliche Zustimmung zu benötigen. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Ab wann ist eine Aktiengesellschaft handlungsfähig?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Wenn die Aktiengesellschaft im Handelsregister eingetragen ist.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Wenn das Kapital von Fr. 100\'000.- einbezahlt worden ist.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Wenn die Statuten der Aktiengesellschaft geschrieben sind.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Wenn der Präsident gewählt wurde.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Wie hoch muss der jährliche Umsatz eines kaufmännisch geführten Einzelunternehmens sein, damit es sich in das Handelsregister eintragen muss?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Fr. 50\'000.-',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Fr. 100\'000.-',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Fr. 20\'000.-',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Fr. 150\'000.-',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Welches Medium müssten die Unternehmen täglich lesen, damit sie über die rechtlichen Veränderungen in der Unternehmenswelt orientiert sind?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'das Amtsblatt',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'den kantonalen Schuldenregisterauszug',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'die schweizerische Wirtschaftszeitung',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'das schweizerische Handelsamtsblatt',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Wer haftet bei der Aktiengesellschaft für die Gesellschaftsschulden?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'die Aktionäre',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'das Aktienkapital',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'der Verwaltungsrat',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'die Revisionsstelle',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Für Gesellschaftsschulden der Genossenschaft haftet nur das Genossenschaftsvermögen. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Livia ist der Meinung, dass die Anzahl Personen in einer Genossenschaft begrenzt ist. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Denise will sich selbständig machen und gründet eine AG. Dorothea ist der Meinung, es brauche mindestens 2 Personen dazu und sie würde sich als weitere Aktionärin zur Verfügung stellen. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Genossenschafter, die zusammen mindestens 10 % des Anteilscheinkapitals vertreten, können eine ordentliche Revision der Jahresrechnung durch eine Revisionsstelle verlangen. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Nur diejenigen Gesellschafter der GmbH, welche mehr als 30 % des Stammkapitals halten, können die Geschäftsführung ausüben. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Jeder Gesellschafter der GmbH muss mindestens mit einem Stammanteil an der Gesellschaft beteiligt sein, sonst kann er kein Gesellschafter sein. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Was haben AG und Genossenschaft gemeinsam?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Zur Gründung braucht es ein Mindestkapital.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Beide erlangen das Recht der Persönlichkeit erst mit dem Eintrag in das Handelsregister.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Beide sind juristische Personen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Beide geben Aktien aus.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Wie entsteht die Kollektivgesellschaft?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Durch Abschluss eines Gesellschaftsvertrages',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Durch Eintragung in das Handelsregister',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Durch Eintragung ins Schweizerische Handelsamtsblatt',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Es braucht keine besondere Form für die Entstehung.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Wer kann Kollektivgesellschafter werden?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'juristische Personen',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'mündige Personen',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'juristische und natürliche Personen',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'natürliche Personen',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Welches sind die Organe einer Aktiengesellschaft?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Kommission, Revisionstelle und Kader',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Revisionsstelle, Verwaltungsrat und Generalversammlung',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Revisionsstelle, CEO und Kader',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Generalversammlung und CEO',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Wie viel Prozent des Jahresgewinnes muss die Aktiengesellschaft so lange der allgemeinen Reserve zuweisen, bis diese 20 % des einbezahlten Aktienkapitals erreicht?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '10%',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '2%',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '15%',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '5%',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Worin besteht die Pflicht des Aktionärs?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'im Liberieren (= Einzahlen) des Aktienkapitals',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'in der Treuepflicht gegenüber der AG',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'in der Sorgfaltspflicht an der GV',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Er hat keine Pflicht.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Der Eintrag ins Handelsregister hat u.a. folgende Rechtswirkungen: Firmenschutz, Betreibung auf Konkurs, Buchführungspflicht. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Die einfache Gesellschaft ist die vertragsmässige Verbindung von zwei oder mehreren Personen zur Erreichung eines gemeinsamen Zweckes mit gemeinsamen Kräften oder Mitteln. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Peter meint, dass Stiftungen immer im Handelsregister eingetragen sind. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Die Führungskompetenz einer Aktiengesellschaft besitzt der Verwaltungsrat. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Die Inhaberaktien lauten immer auf den Namen des Aktionärs. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Malermeister Ueli betreibt ein Einzelunternehmen. Er schuldet Alex aus einer Wette noch Fr. 10\'000.-. Ueli kann diesen Betrag jedoch nicht aufbringen. Alex meint, Ueli müsse wahrscheinlich sein Geschäft verkaufen, um die Privatschulden zu tilgen. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Wie viele Personen braucht es für die Gründung einer GmbH?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'mindestens 5 Personen',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'mindestens 1 natürliche oder juristische Person',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '5 Personen',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '2 Personen und 1 Notar',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Bruno besitzt "Evian"-Aktien im Wert von Fr. 250\'000.-. Diese verkauft er Eva. Worauf muss Eva achten, bevor sie den Kaufpreis Bruno überweist?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Dass Bruno ihr eine Bestätigung der Bank über den Aktienkauf vorlegt',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Dass Bruno ihr die Wertpapiere vorweist und aushändigt',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Dass Bruno ihr die Wertpapiere vorweist und dann an ihre Bank versendet',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Dass Bruno ihr den Kaufvertrag vorweist und aushändigt',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Welche Arten von Wertpapieren unterscheidet das OR?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Inhaberpapiere, Orderpapiere und Schuldscheine',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Inhaberpapiere und Namenpapiere',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Orderpapiere und Namenpapiere',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Inhaberpapiere, Orderpapiere und Namenpapiere',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Birte erzählt Martha von ihrem neu erworbenen Wertpapier. Welches der folgenden Wertpapiere meint sie wohl?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Mahlzeitenbons der Universität Zürich',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Kassenbeleg der Bücherei Rösslitor',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Eintrittsbillet des Springtuniers in Avanches',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Lotterielos',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Milosh und Kathi gründen eine AG. Bei der Ausgabe der Aktien entscheiden sie, dass sie die jeweiligen Aktionäre und Aktionärinnen kennen wollen. Für welches Wertpapier sollten sie sich entscheiden?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Namenaktien',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Genossenschaftsanteile',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Inhaberaktien',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Stammanteile',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Ein "Indossament" ist ein Übertragungsvermerk auf einem Orderpapier. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Li hat noch irgendwo zwei verstaubte UBS-Aktien, die sie unbedingt los werden will. Sie kann die Aktien jedoch nicht mehr finden. Li ist der Meinung, dass sie die Aktien für den Verkauf nicht vorweisen muss, da diese ja im Aktienbuch eingetragen sind. Ist ihre Annahme richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Wenn Carl seine Inhaber-Wertpapiere auf seiner Weltreise verlieren sollte, hat er diese verbrieften Rechte endgültig verloren. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Bei Inhaberaktien ist der Aktionär grundsätzlich nicht bekannt und somit kennt die AG auch nicht ihre Eigentümer. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Was für eine Art von Wertpapier ist die Namenaktie und wie wird sie übertragen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ein Namenpapier, übertragen durch Übergabe des Wertpapiers',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ein Orderpapier, übertragen durch Übergabe des Wertpapiers',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ein Namenpapier, übertragen durch Indossament und Übergabe des Wertpapiers',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ein Orderpapier, übertragen durch Indossament und Übergabe des Wertpapiers',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Was kann man unternehmen, wenn man ein Wertpapier vermisst?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Es für kraftlos erklären lassen',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Es spielt keine Rolle, da man immer im Aktienbuch eingetragen ist.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Einen Ersatz beim Herausgeber (z.B. AG) beantragen',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Selbst ein Neues drucken',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Bei welcher Art von Aktien, die eine Gesellschaft ausgegeben hat, besteht das Risiko einer "unfreundlichen Übernahme" der Gesellschaft durch einen Dritten?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Bei den Namenpapieren',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Bei den Orderpapieren',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Bei den Inhaberpapieren',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Es gibt keine unfreundlichen Übernahmen.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Maria möchte sicher gehen, dass ihre Kassenobligationen nicht verloren gehen bzw. gestohlen werden. Welche Aufbewahrungsform würden Sie vorschlagen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Aufbewahren bei den Bankdokumenten zu Hause',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Bankschliessfach',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Unter der Matratze',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'SBB Schliessfach',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Ein Wertpapier ist ein "verbrieftes Recht", d.h. eine Urkunde mit der ein Recht so verknüpft ist, dass es ohne die Urkunde weder geltend gemacht, noch auf einen Dritten übertragen werden kann. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Ein Wertpapier gilt als Namenpapier, wenn aus dem Wortlaut oder der Form der Urkunde ersichtlich ist, dass der jeweilige Namensinhaber als Berechtigter anerkannt ist. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Mario behauptet, dass seine Moped-Quittung ein Wertpapier ist. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Nina ist der Meinung, dass ihre Fussballbillette für die UEFA-Weltmeisterschaft ein Wertpapier ist. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Es gibt drei Arten von Betreibung:',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Betreibung auf Pfändung, Pfandverwertung und Kollokation',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Betreibung auf Pfändung, Pfandverwertung und Konkurs',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Betreibung auf Anschlusspfändung, Pfandverwertung und Konkurs',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Betreibung auf Pfändung, Pfandausfall und Konkurs',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Welches ist wohl die sicherste Betreibung für den Gläubiger?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Die Pfandverwertung',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Konkurs',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Nachlassstundung',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Die Pfändung',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Wo müssen sie die Betreibung einer Aktiengesellschaft einleiten?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Am Wohnsitz des Geschäftsführers',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Am Wohnsitz des Verwaltungsratspräsidenten',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Am Gesellschaftssitz der Aktiengesellschaft',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Am Wohnsitz des Gläubigers',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Pietro besitzt als Faustpfand eine Ming-Vase des Schuldners Marcello. Dieser hat ein Einzelunternehmen und kann seine Rechnungen nicht mehr begleichen. Welche Art von Betreibung muss Pietro einleiten und vor allem, wo muss Pietro diese einleiten?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Betreibung auf Konkurs und am Wohnsitz von Pietro',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Betreibung auf Pfändung und am Gesellschaftssitz der Einzelunternehmung',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Betreibung auf Pfandverwertung und am Wohnsitz von Pietro',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Betreibung auf Konkurs und am Ort des gelegenen Faustpfandes',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Wozu dienen die Anfechtungsklagen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Rechtsgeschäfte des Schuldners anzufechten, die vorgenommen wurden, um sich oder dritte zu begünstigen und die Gläubiger zu schädigen',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Rechtsgeschäfte des Gläubigers anzufechten, die vorgenommen wurden, um sich oder dritte zu begünstigen und die Schuldner zu schädigen',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Rechtsgeschäfte des Schuldners anzufechten, die vorgenommen wurden, um sich, dritte oder die Gläubiger zu schädigen',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Rechtsgeschäfte des Schuldners anzufechten, die vorgenommen wurden, um nur die Gläubiger zu schädigen',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Auf dem Weg der Zwangsvollstreckung können nur Geldforderungen geltend gemacht werden. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Unter "Arrest" ist die private Beschlagnahmung von Vermögensstücken des Schuldners in einem beschleunigten Verfahren zu verstehen. Richtig oder falsch?  ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Im Nachlassverfahren werden drei Arten von Nachlassverträgen unterschieden: der private Nachlassvertrag, der ordentliche Nachlassvertrag und der Nachlassvertag mit Vermögensabtretung. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => '"Nachlass" bedeutet Zahlungsaufschub für den Schuldner. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Lea ist 17 Jahre alt und wird wegen offener Wettschulden von Theo betrieben. Lea macht geltend, dass sie noch nicht mündig und deshalb nicht betreibungsfähig ist. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Was verstehen Sie unter dem "Kollokationsplan"?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ein Plan, der die Rangordnung der angemeldeten Forderungen der Gläubiger aufzeigt',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Ein Plan, der die noch offenen Forderungen der Gläubiger aufzeigt',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Reihenfolge der Schuldner, in welcher sie ihre Anforderungen anmelden müssen',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Eine Kategoriesierung der Gläubiger im Konkurs',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Remo ist hoffnungslos verschuldet und möchte sich sanieren. Welche Vorgehensweise ist wohl am sinnvollsten?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Beim Konkursrichter eine einvernehmliche private Schuldenbereinigung anfragen',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Insolvenz erklären',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Das Land verlassen',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Gar nichts unternehmen und weiter Schulden machen',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Wann gelten die Betreibungsferien?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '7 Tage vor und nach Ostern und Weihnachten, sowie vom 15. bis 31. Juli',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '7 Tage vor und nach Pfingsten und Weihnachten, sowie vom 15. bis 31. Juli',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '7 Tage vor und nach Pfingsten und an staatlichen Feiertagen, sowie vom 15. bis 31. Juli',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '7 Tage vor und nach Ostern und an Weihnachten, sowie vom 15. bis 30. Juli',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Die Wechselbetreibung ist die Folge der Wechselstrenge und zeichnet sich vor allem durch kürzere Fristen und ein strengeres Verfahren aus. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Lorette erhält unverhofft einen Zahlungsbefehl über Fr. 10\'000.-. Sie ist der Meinung, dass sie entweder innert 10 Tagen die Schuld begleichen muss oder aber innert 20 Tagen Rechtsvorschlag erheben sollte. Ist ihre Annahme richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Natalie rät Klara die provisorische Rechtsöffnung beim Richter zu beantragen, wenn sie eine schriftliche Schuldanerkennung oder aber ein Verlustschein aus einer früheren Pfändung vorweisen kann. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Ralf behauptet, dass er gegen eine Person, die ihm nichts schuldet, ja die er gar nicht kennt, die Betreibung einleiten kann. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Was erhält der Gläubiger, wenn er aus der Pfändung nicht voll gedeckt wurde? Marlene meint, einen Verlustschein, der nach 20 Jahren verjährt und unverzinslich ist. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Welche drei Arten der Anfechtungsklagen gibt es?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Schenkungsanfechtung, Absichtsanfechtung, Übervorteilungsanfechtung',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Absichtsanfechtung, Überschuldungsanfechtung, Schenkungsanfechtung',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Überschuldungsanfechtung, Geschenkgsanfechtung, Absichtsanfechtung',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Geschenksanfechtung, Willensanfechtung, Übervorteilungsanfechtung',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Was ist der Sinn eines "Nachlassverfahrens"?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ein wichtiges Instrument der Sanierung von juristischen Personen, welches an die Stelle der Zwangsvollstreckung tritt und den Konkurs und damit den teilweisen Ruin verhindern will',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ein wichtiges Instrument der Sanierung von natürlichen Personen, welches an die Stelle der Zwangsvollstreckung tritt und die Pfändung und damit den vollkommenen Ruin verhindern will',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ein wichtiges Instrument des Konkurses von natürlichen und juristischen Personen, welches an die Stelle der Zwangsvollstreckung tritt und damit den vollkommenen Ruin verhindern will',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ein wichtiges Instrument der Sanierung von natürlichen und juristischen Personen, welches an die Stelle der Zwangsvollstreckung tritt und den Konkurs und damit den vollkommenen Ruin verhindern will',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Bei welchem dieser Beispiele handelt es sich nicht um ein Produkt im Sinne des Produktehaftpflichtgesetzes (PrHg Art.3)?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Strom, der vom Elektrizitätswerk geliefert wird',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ein Handy, das beim Fachhändler gekauft wurde',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ein Kopfsalat vom Hof des benachbarten Bauern',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Der Kopfsalat, der gewaschen, geschnitten und verpackt beim Lebensmittelhändler gekauft wird',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);

$question = array(
	'de' => 'Bei wem handelt es sich nicht um einen Hersteller im Sinne des Produktehaftpflichtgesetzes (vgl. PrHG Art. 2)?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Bei der Firma, welche die Autoreifen für ein Auto liefert',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Firma ',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Bei der Firma, welche Spielzeuge aus China eingeführt hat, aber nicht mehr weiss, von welcher Firma sie diese gekauft hat',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Bei der Firma, welche eine grosse Anzahl Skis wegen Fehlerhaftigkeit vernichten wollte und der die Skis vom Firmengelände gestohlen wurden, bevor sie dies erledigen konnte',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);

$question = array(
	'de' => 'Herr Huber ist ein passionierter Bastler und stellt vor seiner Garage eine Seifenkiste her. Als Huber abwesend ist, sieht sein Nachbar Mettler das Gefährt und will es ausprobieren. Weil auf der Fahrt die Achse bricht, stürzt Mettler in einen Graben und bricht sich das Bein. Muss Huber nun dem Mettler die Arztkosten erstatten (PrHG Art. 5)?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ja, weil er das Produkt selber hergestellt hat.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Nein,weil er das Produkt nicht in den Verkehr gebracht hat. Er wollte die Seifenkiste nur für sich alleine gebrauchen und hat Mettler diese nicht verkauft.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Ja. weil er die Seifenkiste hätte verstecken müssen, damit Mettler sie nicht einfach wegnehmen kann.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Nein, weil er nicht wusste, dass die Seifenkiste einen Fehler hat.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);

$question = array(
	'de' => 'Herr Meier hat 2010 einen Skiunfall (Beinbruch) erlitten, der auf eine fehlerhafte Bindung des ihm bekannten Herstellers zurückzuführen ist. Wann verjähren seine Ansprüche gegenüber dem Hersteller (PrHG Art. 9)?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Nach 1 Monat',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Nach 3 Jahren',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Nach 15 Jahren',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Nach 10 Jahren',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);

$question = array(
	'de' => 'Frau Müller hat 2002 einen Skiunfall, indem sie mit einer anderen Skifahrerin zusammenstösst. Sie gibt sich selber die Schuld am Unfall, weil sie vermutet, zu schnell unterwegs gewesen zu sein. Erst nach acht Jahren, also 2010, erfährt sie, dass der Bindungshersteller in diesem Jahr viele fehlerhafte Bindungen in Verkehr gebracht hat und ihr Unfall vermutlich auf die fehlerhafte Bindung zurückzuführen ist. Sind ihre Ansprüche gegenüber dem Hersteller verjährt?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ja, weil PrHG Art. 9 eine Verjährungsfrist von 3 Jahren vorsieht.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Nein, weil Frau Müller erst jetzt Kenntnis vom Fehler der Herstellers bekommen hat, sind ihre Ansprüche noch nicht verjährt, sondern erst 2013 (PrGH Art. 9).',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Frau Müller kann keine Ansprüche mehr geltend machen. Sie hätte früher reagieren müssen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Warum soll sie Ansprüche geltend machen? Sie hat vor dem Gericht keine Chance auf Ansprüche.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);

$question = array(
	'de' => 'In welchem Gesetz werden Strafbestimmungen behandelt?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Im schweizerischen Zivilgesetzbuch (ZGB)',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Im Reglement über Personalbestimmung',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'In der Vollzugsverordnung',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Im schweizerischen Strafgesetzbuch (StGB)',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Wo wird die Strafprozessordnung angewendet?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Täter einer Straftat kann der Strafe ausweichen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Staat setzt Strafbestimmungen durch.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Das Strafrecht kann umgangen werden, und der Täter bleibt so ohne Strafe.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Es sind Regeln unter Privatleuten.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Streitigkeiten zwischen Personen führen zu einem Zivilprozess. Die beiden Parteien heissen Kläger und Beklagter. Ist die Aussage richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Ab welchem Alter sind die Jugendlichen strafmündig? (Verweis mit Probezeit bis zu 2 Jahren)',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'von 15-20 Jahren',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'von 10-15 Jahren',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'von 18-20 Jahren',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'von 20-25 Jahren',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Welche Aussage stammt aus der Bundesverfassung (BV)?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Die Bürgerrechte und die Bürgerpflichten sind freiwillig.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Alle Menschen sind vor dem Gesetz gleich (BV Art. 8 Abs.1).',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Staat muss nicht in jedem Straffall die Grundsätze der Bundesverfassung (BV) anerkennen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Das Vertragsrecht, d.h. das Privatrecht untersteht nicht der Verfassung.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Strafbare Handlungen führen zu einem Strafprozess. Ist die Aussage richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Bei einem Verwaltungsprozess streiten sich zwei Bürger. Ist die Aussage richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Junge Erwachsene:
Ab welchem Alter wird man strafmündig und wird nach dem Erwachsenenstrafgericht, d.h nach dem StGB beurteilt? (StGB Art. 9 Abs. 2)',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'ab 14 Jahren',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'ab 18 Jahren',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'ab 20 Jahren',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'ab 26 Jahren',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Welche der folgenden Aussagen zum Strafrecht triff nicht zu?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Die Hauptfunktion des Strafrechts ist die Wahrung des Rechts als grundlegende Ordnung unserer Gesellschaft.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Im Gesetz sind in der Regel feste Strafen genannt, denn jeder Delinquent soll immer gleich bestraft werden.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Täter wird nur dann bestraft, wenn er auch schuldhaft gehandelt hat, also die Fähigkeit besitzt, das Unrecht der Tat einzusehen und entsprechend zu handeln.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Die drei Zwecke der Strafe sind Vergeltung, Abschreckung der Allgemeinheit und Einwirken auf den Täter selbst.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Es wird zwischen Verbrechen, Vergehen und Übertretungen unterschieden, wobei es für die Unterscheidung darauf ankommt, mit welcher Strafe eine stafbare Handlung bedroht ist. Diese Aussage ist',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Welche Strafform kennt das schweizerische Strafgesetzbuch nicht?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'An den Pranger stellen',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Geldstrafen',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Freiheitsstrafen',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Gemeinnützige Arbeit',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Eine Gefängnisstrafe kann auf verschiedene Weise vollzogen werden. Welche gehört nicht dazu?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Normalvollzug, bei welchem der Gefangene rund um die Uhr in der Anstalt ist',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Das Arbeitsexternat, bei welchem der Gefangene tagsüber einer von der Anstalt bestimmten Arbeit ausserhalb der Anstalt nachgeht',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Halbgefangenschaft, bei welcher der Gefangene tagsüber seinen normalen Job behalten kann und nur die Ruhe-und Ferienzeit in der Anstalt verbringt',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Das Arbeitsinternat, wo der Gefangene die Arbeit in der Anstalt verrichtet, diese aber für Botengänge verlassen darf',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Bussen können bedingt ausgesprochen werden. Diese Aussage ist',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Hans geht mit einem Messer auf Werner los, um ihn zu töten. Werner sieht das und kann gerade noch ausweichen. Als Hans ein weiteres Mal ausholt, um Werner niederzustechen, schafft es dieser gerade noch, Hans zu packen und festzuhalten. Dabei bricht er ihm einen Arm. Wer wird wie bestraft?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Werner hat Hans verletzt und wird wegen Körperverletzung bestraft.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Werner hat Hans zwar verletzt, weil er aber in Notwehr gehandelt hat, geht er straffrei aus. Hans wird wegen versuchter Tötung bestraft.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Hans wird nicht bestraft, weil er ja nichts gemacht hat.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Hans wird wegen versuchter Tötung bestraft, Werner wegen Körperverletzung.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Kann sich jemand auch strafbar machen, weil er gerade nichts getan hat?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Nein. Jemand kann nur bestraft werden, wenn er auch tatsächlich etwas getan hat.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ja, wenn er pflichtwidrig untätig geblieben ist. Dies ist z.B. dann der Fall, wenn jemand ein Loch gegraben hat, dieses aber nicht sicherte und deshalb jemand hineingestürzt ist und sich verletzt hat.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Ja, aber nur wenn im Gesetz steht, dass man handeln muss (z.B. in StGB Art. 128: Man muss jemandem helfen, der sich in einer Notlage befindet).',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Nein. Jeder ist frei, es kann niemand verpflichtet werden, etwas zu tun.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'André ist Franzose und zieht in die Schweiz. In der ersten Woche entsorgt er seinen Abfall im nahegelegenen Wald. Als er dafür bestraft wird, stellt er sich auf den Standpunkt, das sei in Frankreich so üblich und er habe nicht gewusst, dass dieses Verhalten verboten sei. Was sagen Sie ihm? (Schauen Sie StGB Art. 21).',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Wenn er wirklich nicht gewusst hat, dass das strafbar ist, hat er nicht schuldhaft gehandelt. Er geht straffrei aus.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Es kommt nicht darauf an, ob er gewusst hat, dass ein soches Verhalten rechtswidrig ist, oder nicht.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Auch wenn er nicht gewusst hat, dass dieses Verhalten strafbar ist, wird er dafür bestraft, weil sein Irrtum über die Rechtswidrigkeit vermeidbar war. Er hätte sich erkundigen können, wie die Abfallentsorgung in der Schweiz abläuft.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Weil er Franzose ist, gilt das schweizerische Strafrecht für André gar nicht. Er kann nicht bestraft werden.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Zwei Artikel des Strafgesetzbuchs (StGB Art. 28 und 28a) befassen sich mit den Medien. Was versteht man unter dem "Quellenschutz"?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ein Journalist, der die Identität einer Person, welche ihn mit Informationen versorgt hat, nicht preisgeben will, darf nicht bestraft werden.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Journalist muss seine Quellen immer bekannt geben, weil das dazu beiträgt, Delikte aufzuklären.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ein Journalist muss seine Informationsquellen von Gesetztes wegen schützen und darf sie niemandem bekannt geben. Andernfalls macht er sich strafbar.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ein Journalist darf seine Quellen nur dann verschweigen, wenn er sicher ist, dass diese Quelle keine strafbare Handlung begangen hat.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '"Wer vorsätzlich einen Menschen (...) an Körper oder Gesundheit schädigt, wird, auf Antrag, mit einer Freiheitsstrafe bis zu drei Jahren oder mit einer Geldstrafe bestraft"(StGB Art. 123). Was bedeutet "auf Antrag" (schauen Sie StGB Art. 30 an)?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Das Opfer muss bei der Polizei oder Staatsanwaltschaft einen Antrag stellen, wie schwer der Täter seiner Meinung nach bestraft werden soll.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Dies bedeutet, dass derjenige, der verletzt worden ist, beantragen muss, dass die Straftat verfolgt wird. Stellt er keinen Antrag, so wird der Täter für seine Straftat auch nicht bestraft.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Um das Opfer zu schützen, deshalb muss die Polizei oder Staatsanwaltschaft zuerst beim Opfer den Antrag stellen, dass die strafbare Handlung aufgeklärt werden darf.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Wenn der Täter mit der Bestrafung nicht einverstanden ist, kann er beim Opfer einen Antrag auf Strafbefreiung stellen.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Was unterscheidet den Zivil- vom Stafprozess?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Beim Zivilprozess geht es ausschliesslich um Geldstreitigkeiten, während es beim Strafprozess um Strafen geht.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Beim Zivilprozess geht es um Streitigkeiten zwischen zwei Bürgern, beim Strafprozess um Streitigkeiten zwischen einem Bürger und dem Staat.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Beim Zivilprozess geht es um Streitigkeiten zwischen zwei Bürgern, beim Strafprozess um strafbare Handlungen eines Bürgers gegen den Staat oder einen seiner Bürger.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Beim Zivilprozess ist der Staat nicht involviert, beim Strafprozess in der Form der Polizei.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Was wird im Jugendstrafgesetz geregelt?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Verbrechen und Vergehen, welche nur von Jugendlichen begangen werden können',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Strafen und Massnahmen, die auf die Jugendlichen und ihre Bedüfnisse zugeschnitten sind',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Massnahmen die ergriffen werden, wenn es sich bei einem Opfer einer Straftat um einen Jugendlichen handelt',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Erziehungsmassnahmen, die Eltern von straffälligen Jugendlichen auferlegt werden',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Was kann Tom mit Ware machen, die er gar nicht bestellt hat?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Er muss den Absender informieren und sie zurückschicken.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Er muss sie behalten und bezahlen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Er kann sie behalten.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Er muss sie sofort zurückschicken.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Lea hat einen Vertrag abgeschlossen. Einen Monat später ändert sie ihre Meinung und möchte diesen annullieren lassen. Geht das?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Nein, grundsätzlich nicht. Verträge sind zu halten (Ausnahmen vorbehalten).',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Ja, auch ohne Einverständnis der Gegenpartei.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Nur mit öffentlicher Beurkundung des Auflösungsvertrages.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Nein, Verträge können ohne Einwilligung der Gegenpartei nie aufgelöst werden.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Ab wann ist eine juristische Person handlungsfähig?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Sobald sie sich ins Handelsregister eingetragen hat.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Sobald sie die nach Gesetz und Statuten erforderlichen Organe bestellt hat.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Mit der Idee eine juristische Person (z.B. Verein) zu gründen.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Sie ist nie handlungsfähig.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Was verstehen Sie unter dem Ausdruck: "Die Forderung ist verjährt"?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Die Forderung ist nicht mehr gültig, d.h. sie ist nichtig.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Die Forderung ist fällig.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Forderung besteht immer noch, kann aber nicht mehr eingeklagt und zwangsweise durchgesetzt werden.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Die Forderung ist innerhalb eines Jahres zu begleichen.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Tom hat Mirko als Lehrling angestellt, hat aber die gesetzlichen Formvorschriften (qualifizierte Schriftlichkeit) nicht eingehalten. Wie steht es um den Vertrag?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Vertrag ist nichtig.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Vertrag ist anfechtbar.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Vertrag kann von dem Lehrling aufgehoben werden.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Der Vertrag bleibt bestehen, wenn Tom die gesetzliche Formvorschrift nachholt.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Max definiert die "Obligation" im rechtlichen Sinne folgendermassen: eine Verpflichtung oder ein Schuldverhältnis (d.h. ein Rechtsverhältnis zwischen zwei oder mehreren Personen), wonach die eine Partei zu einer Leistung verpflichtet (= Schuldner) und die andere darauf berechtigt ist (= Gläubiger). Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Ist es richtig, dass der Ausdruck "Verpflichtung oder Schuld" sich zwar auf irgendeine Leistung wie z.B. das Dulden eines Zustandes bezieht, nie aber auf eine Geldleistung? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Wenn man einer Drittperson widerrechtlich (= unerlaubterweise) einen Schaden zufügt, wird man grundsätzlich aus OR Art. 41 schadenersatzpflichtig. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Theres ist der Meinung, dass eine Verjährung durch eine vertragliche Vereinbarung ausgeschlossen werden kann. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Renate ist bei dichtem Schneetreiben mit dem Auto unterwegs. Plötzlich gerät ihr Fahrzeug ins Rutschen und sie verliert die Kontrolle darüber. Sie gerät auf die Gegenfahrbahn und prallt frontal in einen Gartenzaun, der erheblich beschädigt wird. Eine adäquate (d.h. angemessene) Kausalität zwischen dem Sachverhalt und dem Schaden ist gegeben. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Tina meint, dass das teure Rennpferd "Sandor" und der schneidige Aston Martin "Turbo", beides Spezieswaren sind. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Vera hat ihre Wohnung neu renovieren lassen. Maler Georg bittet sie das verdiente Geld auf sein Bankkonto bei der Bank X zu überweisen. Vera meint, er könne es sich auch bei ihr bar abholen. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Im Reitstall Loser geht es drunter und drüber. Schulpferd Xantipe hat Lea in die Schulter gebissen. Freund Harry meint, dass dies gesetzlich unter "unerlaubte Handlung" fällt. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Sobald man mündig ist, wird man auch automatisch urteilsfähig. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Cyrill ist 20 Jahre alt und leidet seit einem Unfall an einer geistigen Behinderung. Kleinere alltägliche Geschäfte kann er jedoch selbst verrichten. Für andere Angelegenheiten hat er einen Vormund.  Wie würden Sie Cyrill beschreiben?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'urteilsunfähig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'voll handlungsunfähig',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'unmündig',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'beschränkt handlungsunfähig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Ist es richtig, dass das Gesetz nur zwei Entstehungsgründe für eine Obligation vorsieht, nämlich die Entstehung aus "unerlaubter Handlung" und die Entstehung aus "ungerechtfertigter Bereicherung"? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Nina hat im Juni 2010 die Handwerksarbeiten im Hause Vontobel abgeschlossen. Da Nina ihre Zahlungen eher vernachlässigt, schickt sie die entsprechende Rechnung über Fr. 12\'250.-  erst im August 2016. Die Familie Vontobel ist der Meinung, die Forderung sei verjährt und sie müssten nichts mehr zahlen. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Vervollständigen Sie die nachfolgende Aussage: Ein Rechtsgeschäft ist eine rechtswirksame Handlung einer Person.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '... der Form einer Willensäusserung.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '... deren Gültigkeit vom Konkurrenzverbot abhängt.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '... deren Bürgschaft aufgelöst werden soll.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '... die zu einem Vertragsabschluss führt.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Welche der nachfolgenden Offerten sehen Sie als verbindlich an?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Katalogofferte, Preisänderungen vorbehalten',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Internet-Angebot',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Preisanschrift 2 kg Birnen zu Fr. 12.-/kg.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Ein briefliches Angebot mit dem Vermerk "solange Vorrat"',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Herr Lauffix mietet sich in den Ferien einen Campingwagen. Wie lautet der Entstehungsgrund der Obligation?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'aus Vertrag',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'aus Leasingvertrag',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'aus unerlaubter Handlung',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'aus ungerechtfertigter Bereicherung',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Die Firma Teleexpress vermarktet ihr Produkt über das Telefon, worin sie sehr erfolgreich ist. Ist Olga bei einem Kauf während des Gesprächs an den Vertrag gebunden? Olga glaubt schon. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Eine Obligation kann durch eine ungerechtfertigte Bereicherung entstehen. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Hektor streichelt einen Hund im Park. Dieser greift Hektor wutentbrannt an. Der Besitzer vermag das Tier nicht zu bändigen. Aus Verzweiflung greift Hektor zu einem Ast und wehrt den Hund ab. Dieser erleidet einen Rippenbruch und fällt jaulend zu Boden. Der Besitzer macht Hektor für den Schaden (Tierarztkosten) voll haftbar. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Tim, Tom und Tam wandern in den Alpen und treiben Unfug. Sie werfen von einem Felsvorsprung aus Steine auf den Wanderweg, ohne zu prüfen, ob Personen oder Tiere vorbeilaufen. Schliesslich trifft Tim einen Wanderer auf den Kopf, der schwere Verletzungen davon trägt. Die drei Lausbuben haften solidarisch. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Von "Übervorteilung" kann dann gesprochen werden, wenn zwischen der Leistung und der Gegenleistung ein offensichtliches Missverhältnis besteht, das aus einer Notlage oder aus Unerfahrenheit einer Vertragspartei entstanden ist. Richtig oder falsch? ',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Ein wesentlicher Irrtum ist: Ein Irrtum, der so schwerwiegend ist, dass der Irrende den Vertrag nie geschlossen hätte, hätte er seinen Irrtum gekannt.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '"Nichtigkeit eines Vertrages" bedeutet, dass der Vertrag gar nicht zustande gekommen ist. Richtig oder falsch',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Wenn die Parteien keinen Zeitpunkt für die Erfüllung des Vertrags vereinbaren, so kann jede Partei die Erfüllung nach 30 Tagen einfordern.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Für die Parteien gilt im OR die Vertragsfreiheit, welche besagt, dass die Parteien alle Fragen bezüglich der Erfüllung frei vereinbaren können. Richtig oder falsch?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);


$question = array(
	'de' => 'Der Erfinder des heutigen Autos mit Verbrennungsmotor als Antrieb war:',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Gottlieb Daimler',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Wilhelm Maybach',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Carl Benz',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Henry Ford',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => 'Welchen Antrieb hatte das Auto, das den ersten dokumentierten Geschwindigkeitsrekord erzielte?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Elektrizität',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Dampf',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Benzin',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Hybrid',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => 'Wer machte das Automobil für die breite Masse erschwinglich?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Gottlieb Daimler',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Wilhelm Maybach',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Carl Benz',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Henry Ford',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => 'Welches ist KEIN Nachteil der individuellen Mobilität mittels Auto?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Verschuldung',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Platzbedarf',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Sicherheit',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Umwelt',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => 'Der Mensch ist fast zur Hälfte für den weltweiten CO2-Ausstoss verantwortlich. Diese Aussage ist',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => 'Das Automobil ist in Sachen Feinstaub der grösste Umweltsünder. Diese Aussage ist',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => 'Von welchen Monatskosten ist im Schnitt für einen geleasten Mittelklassewagen auszugehen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Fr. 500.-- bis Fr. 700.--',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Fr. 300.-- bis Fr. 500.--',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Fr. 700.-- bis Fr. 1000.--',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Fr. 1000.-- bis Fr. 1200.--',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => 'Rund 60% der Autokosten sind "fix" also unabhängig vom tatsächlichen Gebrauch des Fahrzeugs. Diese Aussage ist',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => 'Welcher der aufgeführten Ausgabenposten für ein Auto ist fahrleistungsabhängig?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Versicherung',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Amortisation',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Treibstoff',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Steuer',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => 'In welchem Jahr wurde erstmals eine Geschwindigkeit von über 100 km/h mit einem Automobil erreicht?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '1886',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '1891',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '1901',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '1904',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => 'Welches ist absatzmässig seit Jahren die erfolgreichste Automarke der Schweiz?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Opel (GM)',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Toyota',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ford',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Volkswagen',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => 'Welches ist umsatzmässig der grösste Autohersteller der Welt?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Opel (GM)',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Toyota',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Ford',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Volkswagen',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => 'Wieviele Tote fordert der Schweizer Strassenverkehr im Schnitt?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'ca. 5 pro Tag',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'ca. 2 pro Tag',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'ca. 1 pro Tag',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'ca. 1 alle zwei Tage',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => 'Eine der folgenden Schweizer Firmen ist KEIN wesentlicher Zulieferer der Automobilindustrie. Welche?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Sulzer',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Rieter',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Feintool',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Georg Fischer',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);


$question = array(
	'de' => 'Wie lautet die Reihenfolge des Energieverbrauches in der Schweiz nach Energieträgern (Rangfolge nach Wichtigkeit)?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Benzin / Elektrizität / Heizöl / Gas',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Elektrizität / Benzin / Gas / Heizöl',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Heizöl / Elektrizität / Gas / Benzin',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Benzin / Elektrizität / Gas / Heizöl',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => 'Wie lautet die Reihenfolge der Energieverbraucher nach Sektoren in der Schweiz (Rangfolge nach Verbrauchsgrösse)?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Verkehr / Haushalte / Industrie / Dienstleistungen',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Industrie / Haushalte / Dienstleistungen / Verkehr',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Haushalte / Verkehr / Industrie / Dienstleistungen',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Verkehr / Industrie / Haushalte / Dienstleistungen',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => 'Der Bund stützt die Energieversorgung  auf vier Säulen ab: die Energieeffzienz, erneuerbare Energie,  den Ersatz und Zubau von Grosskraftwerken sowie die Energieaussenpolitik. Diese Aussage ist',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => 'Welcher Kraftwerktyp stellt in der Schweiz am meisten Strom her?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Wasserkraftwerke',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Kernkraftwerke',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Kohle-/Öl-/Gaskraftwerke',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Solaranlagen',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => 'Bandenergie wird kontinuierlich erzeugt und ist immer verfügbar. Diese Aussage ist',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => 'Der Stromverbrauch in der Schweiz ist am höchsten im:',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Frühling',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Sommer',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Herbst',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Winter',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => 'Welcher Kraftwerktyp ist in der Europäischen Union (EU) der wichtigste?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Wasserkraftwerke',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Kernkraftwerke',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Kohle-/Öl-/Gaskraftwerke',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Solaranlagen',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => 'Welche Energiequelle zählt NICHT zu den neuen erneuerbaren Energien?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Wind',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Sonne',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Wasser',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Erdwärme',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => 'Wie lautet die Reihenfolge der Stromverbraucher nach Sektoren in der Schweiz (Rangfolge nach Verbrauchsgrösse)?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Verkehr / Haushalte / Industrie / Dienstleistungen',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Industrie / Haushalte / Dienstleistungen / Verkehr',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Haushalte / Verkehr / Industrie / Dienstleistungen',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Verkehr / Industrie / Haushalte / Dienstleistungen',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => 'Mit welchem Kraftwerktyp wird bei uns am meisten Bandenergie produziert?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Kernkraftwerke',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Flusskraftwerke',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Kohlekraftwerke',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Speicherkraftwerke',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => 'Bandenergie ist teurer als Spitzenenergie. Diese Aussage ist',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => 'Welches ist das grösste Hindernis für den weiteren Ausbau der Wasserkraft in der Schweiz?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Technologische Grenzen',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ökonomische Grenzen',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ökologische Grenzen',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Gesetzliche Grenzen',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => 'Die grössten Potenziale bei der Energie-Effzienz liegen in den Bereichen Gebäude und Mobilität.  Diese bewirken aber oft eine Erhöhung  des Stromverbrauches. Diese Aussage ist',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => 'Um wieviel Prozent liesse sich der Stromverbrauch der Haushalte durch konsequente Sparmassnahmen ohne Komforteinbusse senken?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '10%',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '20%',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '30%',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '50%',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => 'Bei welcher der nachfolgend aufgelisteten Energietechniken ist die Forschung am wenigsten fortgeschritten?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Photovoltaik',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Geothermie',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Biomasse',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Windenergie',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => 'Bei welcher der nachfolgend aufgeführten Energiequellen ist der Sammel- und Transportaufwand das Hauptproblem?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Geothermie',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Photovoltaik',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Biomasse',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Windenergie',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);



$question = array(
	'de' => 'Wieviel Prozent des Strombedarfs wird in der Schweiz mit Kernenergie abgedeckt?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '10%',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '20%',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '30%',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '40%',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][11]);

$question = array(
	'de' => 'Bezüglich Grosskraftwerke erachtet der Bundesrat den Ersatz bestehender bzw. den Bau neuer Kernkraftwerke als notwendig. Diese Aussage ist',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][11]);

$question = array(
	'de' => 'Welche der folgenden Aussagen über die Kernenergie trifft NICHT zu?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Die Produktionskosten sind tief.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Kernenergie ist klimafreundlich.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Kernenergie liefert Bandenergie.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Der Kraftwerkbau ist kostengünstig.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][11]);

$question = array(
	'de' => 'Radioaktivität ist allgegenwärtig; viele Gesteine, Lebensmittel und auch wir selber enthalten geringe Mengen radioaktiver Stoffe. Diese Aussage ist',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][11]);

$question = array(
	'de' => 'Das Babuschka-Prinzip spielt in der Kernenergie eine wichtige Rolle in Bezug auf',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'die Sicherheit von Kernkraftwerken.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'die Betriebskosten von Kernkraftwerken.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'den Rückbau von Kernkraftwerken.',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'den Konstruktionslieferanten (Russland).',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][11]);

$question = array(
	'de' => 'Im konventionellen Anlageteil sind  Kernkraftwerke praktisch identisch  mit Öl­-, Gas­- und Kohlekraftwerken.  Ebenfalls zum konventionellen Teil  gehören Kondensator und Kühlturm. Diese Aussage ist',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][11]);

$question = array(
	'de' => 'Welches der nachfolgend aufgeführten Kernkraftwerke wird noch am längsten in Betrieb bleiben dürfen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Mühleberg',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Gösgen',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Beznau 1',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Beznau 2',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][11]);

$question = array(
	'de' => 'Welches der folgenden Länder verfügt über die grössten Uranvorkommen?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Australien',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Russland',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Brasilien',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Südafrika',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][11]);

$question = array(
	'de' => 'Wann wird in der Schweiz vermutlich über den Bau/Ersatz eines Kernkraftwerkes abgestimmt (fakultatives Referendum)?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '2012',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '2013',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '2014',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '2015',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][11]);

$question = array(
	'de' => 'Welche der nachfolgend aufgeführten Energiequellen hat in der Nutzung die schlechteste CO2-Bilanz?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Wasserkraft',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Kernkraft',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Windenergie',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Solarenergie',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => 'Les règles de la bienséance, dont certaines sont très anciennes, sont impératives lorsqu\'elles sont formulées par écrit.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Le travail du juge a pour but de mettre un état de fait concret en rapport avec un état de fait abstrait contenu dans la loi et d\'en déduire une conséquence juridique. Les effets concrets de cette conséquence juridique sont de la compétence du juge.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'L\'ordre juridique suisse est composé de quatre groupes principaux: le droit des obligations, le doit pénal, le droit international public de l\'ONU et le droit de procédure',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Dans la procédure civile on différencie entre les délits poursuivis d\'office et les délits poursuivis sur plainte',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Si un article de loi contredit un article de la Constitution, cet article de loi n\'est pas applicable. Vrai ou faux?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Qu\'est-ce qui fait partie du droit public?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'contrat de vente',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'fondation d\'une association',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la poursuite',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'achat d\'actions',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Qui a le fardeau de la preuve dans une procédure pénale?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'accusation',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'Etat',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'avocat',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le témoin',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'A quelle partie du CC attribue-t-on l\'affirmation suivante: "Le propriétaire d\'une chose a le droit d\'en disposer librement, dans les limites de la loi." ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'au livre deuxième: droit de la famille',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'au livre quatrième: des droits réels',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'au livre premier: droit des personnes',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'au livre troisième: des successions',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Quel acte juridique appartient au droit privé?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vous vous mariez.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vous recevez une amende pour un parcage interdit.',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vous remplissez votre déclaration d\'impôt.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vous introduisez une action en dommage-intérêts auprès du tribunal d\'arrondissement.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Quel état de fait appartient au droit public?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le capital-actions d\'une SA doit être au moins 100\'000 francs',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'L\'assemblée générale est le pouvoir suprême de l\'association',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le débiteur doit être mis en poursuite à   son domicile. ',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Celui qui, intentionnellement, cause un dommage à  autrui est tenu de le réparer. ',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Identifiez la personne morale selon le CO.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'notaire',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Président de tribunal',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'société anonyme',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'avocat',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'En entrant au gymnase à 16 ans:',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'je suis capable de faire un testament',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'j\'ai partiellement l\'exercice des droits civils',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'je suis majeur',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'je suis incapable de discernement',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Dans quel exemple parle-t-on de droit impératif?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'toute personne, c\'est à dire hommes et femmes, doit effectuer son service militaire',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'les factures sont à payer dans les 10 jours',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le bailleur doit résilier le contrat du locataire au moyen du formulaire officiel',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'les conventions contractuelles doivent toujours être faites par écrit',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Qu\'entend-on par droit coutumier?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'des paragraphes supplémentaires dans la loi',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'des conventions écrites',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'des règles qui se déveleoppent au fil du temps et obtiennent ainsi une validité',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'des lois imposables en cas de nécessité',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Dans quel cas parle-t-on de droit supplétif?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '',
			'it' => '@'
		),
	),
	4 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'employeur accorde à son employeur cinq jours de vacances en plus des 4 semaines prévues par la loi',
			'it' => '@'
		),
		'correct' => 'on'
	),
	5 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'employeur paie une réparation pour l\'employé',
			'it' => '@'
		),
	),
	6 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'il faut effectuer des heures supplémentaires non payées',
			'it' => '@'
		),
	),
	7 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'il n\'y a pas de droit supplétif',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Qu\'est-ce qu\'un délit poursuivi d\'office?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'un délit commis par plusieurs personnes',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'un délit qu\'il faut annoncer à la police',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'pour un délit grave, l\'État intervient spontanément et entâme les procédures incidentes',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'un délit où il faut explicitement exiger une enquête policière',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Les 10 règles FIS (Fédération internationale de ski) sur le comportement sur une piste de ski font-elles partie du droit coutumier?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'oui',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'non',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'La Constitution est le fondement de la législation. Cependant, elle ne traite les domaines importants que dans les grandes lignes',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Les dispositions de droit civil sont souvent de genre impératif',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Les registres publics (p.ex. le registre foncier) et les actes authentiques sont destinés et propres à prouver un fait tant qu\'une erreur de contenu n\'a pas été démontrée.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Quel genre de procédure utilise-t-on dans le cas d\'un recours contre un avis de taxation?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'une procédure politique',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'une procédure pénale',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'une procédure adminsitrative',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'une procédure civile',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Quelle société est dite société de capitaux?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'société en nom collectif',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'société anonyme',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'société simple',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'société en commandite',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Quelle société est une société de personnes?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'société à  responsabilité limitée',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'entreprise individuelle',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'société en nom collectif',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'société anonyme',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Droit impératif signifie que des normes ne peuvent être modifiées par convention, car de tels arrangements seraient nuls.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Dans quel cas un contrat est-il nul?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 's\'il est conclu par oral',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 's\'il est conclu par écrit',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 's\'il a un contenu impossible ou illicite',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'seulement s\'il a un contenu impossible',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => '@',
	'fr' => 'Quand commence l’exercice des droits civils pour une personne morale?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'dès le moment où elle est inscrite au registre du commerce',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'dès qu\'elle a nommé les organes nécessaires selon la loi et ses statuts',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'avec l\'idée de fonder une personne morale (p.ex association)',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'elle n\'a jamais l\'exercice des droits civils',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'La loi prévoit deux causes pour la naissance d\'une obligation. Vrai ou faux ? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Comment comprenez-vous la phrase "La créance est prescrite"?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la créance n\'est plus valable, donc nulle',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la créance est exigible',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la créance existe toujours, elle ne peut cependant plus être exigée ni imposée par le créancier',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la créance doit être payée dans un délai d\'une année',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Est-ce vrai que le terme "engagement" (ou dette) se rapporte à  n’importe quelle prestation (p.ex. tolérer une situation), mais jamais à  une prestation pécuniaire ?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Léa a conclu un contrat. Un mois plus tard elle change d\'avis et veut l\'annuler. Est-ce possible ?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'non, en principe les contrats sont à  respecter (sous réserve d\'exceptions)',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'oui, même sans l\'accord de l\'autre partie',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'seulement si le contrat de dissolution est passé en la forme authentique',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'non, un contrat ne peut jamais être dissout sans l\'accord de l\'autre partie',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Max définit «obligation» au sens juridique de la manière suivante : c\'est un engagement entre deux ou plusieurs parties selon lequel une partie est tenue d\'exécuter une prestation et l\'autre a droit à l\'exécution. Vrai ou faux?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Nina a effectué et terminé des travaux manuels dans la maison Vontobel en juin 2010. Un peu négligente, elle n\'envoie sa facture d\'un total de CHF 12\'250.- qu\'en août 2015. La famille Vontobel estime que la créance est prescrite et qu\'elle ne doit plus payer. Vrai ou faux?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Claire se rend chez ses parents. Soudain, une tempête de neige éclate, son véhicule dérape et elle en perd le contrôle. Elle se retrouve sur la voie en sens inverse et heurte de plein fouet la barrière d\'un jardin qui est complètement détruite. Il y a une causalité adéquate entre l\'état de fait et le dommage. Vrai ou faux?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Therèse est d’avis que l’on peut exclure la prescription par convention. Vrai ou faux ?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Tina pense que le cheval de course coûteux «Sandor» et la très rapide Aston Martin «Turbo» sont tous deux des choses déterminées. Vrai ou faux ?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Tom a engagé Mirko comme apprenti, mais sans respecter les exigences légales de forme (forme écrite qualifiée). Qu’en est-il de ce contrat ?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le contrat est nul',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le contrat est annulable',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le contrat peut être annulé par l\'apprenti',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le contrat est maintenu',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Claudette a fait rénover son appartement. Le peintre Georges la prie de verser l\'argent qu\'elle doit sur son compte auprès de la banque X. Claudette estime qu\'il peut aussi venir chercher la somme chez elle en liquide. Vrai ou faux?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Si l’on cause un dommage à  un tiers de manière illicite (=non autorisée), on est automatiquement tenu de réparer le dommage selon l’art. 41 CO. Vrai ou faux?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Que peut faire Tom d\'une marchandise qu\'il n\'a pas commandée?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'il peut la garder',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'il doit immédiatement la renvoyer',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'il doit informer l\'expéditeur et la renvoyer',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'il doit la garder et la payer',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'A l\'écurie Gerber, c\'est le chaos. Le cheval Xantipe a mordu Lea à l\'épaule. Son ami Harry estime que cela est qualifiable d\'acte illicite selon la loi. Vrai ou faux ?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Une erreur « essentielle » est une erreur tellement importante que, si la partie qui s\'en prévaut en avait eu connaissance, elle n\'aurait pas conclu le contrat. Vrai ou Faux ? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Un contrat est nul signifie que l\'on peut considérer qu\'il n\'a pas été conclu. Vrai ou faux ? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Une obligation peut résulter d’un enrichissement illégitime. Vrai ou faux ?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'L’entreprise Tele-express vend ses produits par téléphone avec grand succès. Olga est-elle liée par une vente à  laquelle elle s’est engagée au téléphone ? Olga pense que oui. Vrai ou faux ?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Si les parties n\'ont rien convenu concernant l\'exécution du contrat, chaque partie peut exiger l\'exécution dans les 30 jours. Vrai ou faux ? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Hector caresse un chien dans un parc. Le chien l\'attaque. Le propriétaire ne parvient pas à maîtriser l\'animal. Hector saisit alors une branche et repousse le chien, qui subit une fracture d\'une côte et s\'écroule par terre en hurlant. Le propriétaire considère Hector comme responsable de l\'entier du dommage (frais de vétérinaire, etc.). Vrai ou faux? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Monsieur Lauffix loue un camping-car pour les vacances. Quelle est l\'origine de l\'obligation?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'un contrat de bail',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'un contrat de leasing',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'un acte illicite',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'un enrichissement illégitime',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Nathalie s?intéresse à  une chaîne stéréo et demande une offre. Pendant combien de temps le vendeur est-il lié par son offre ?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '3 mois',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '2-4 jours',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '1 mois',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'au maximum 1 jour',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Dès que l’on est majeur, on est automatiquement capable de discernement. Vrai ou faux ?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Tim, Tom et Tam sont en randonnée dans les Alpes et font des bêtises. Depuis un précipice, ils lancent des cailloux sans vérifier si des personnes ou des animaux passent. Finalement, Tim touche un randonneur qui est grièvement blessé à  la tête. Les trois garçons répondent solidairement du dommage. Vrai ou faux?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Dans le CO, on applique la liberté contracuelle. Cela signifie que les parties peuvent librement convenir de ce qu\'elles veulent pour toutes les questions relatives à l\'exécution. Vrai ou faux?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'On parle de lésion lorsqu\'il y a une disproportion évidente entre la prestation promise et la contre-prestation. Vrai ou faux ? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Laquelle de ces offres oblige son auteur?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'offre catalogue',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'offre internet',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '2kg de poires pour Fr. 12.-/kg',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'un offre par lettre avec la mention "dans la limite des stocks disponibles"',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Depuis un accident, Cyrill, 20 ans, souffre d\'un handicap mental. Il est toutefois capable de remplir des tâches quotidiennes. Pour les autres affaires, il a un tuteur. Comment qualifieriez-vous Cyrill ?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'incapable de discernement',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'incapable d\'exercer les droits civils',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'mineur',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'partiellement incapable d\'exercer les droits civils',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '@',
	'fr' => 'Le but d\'une association devrait être non commercial',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => 'La personnalité d\'un humain commence avec la naissance et prend fin par la mort.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => 'Une fondation est un patrimoine affecté/consacré à un but précis.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => 'Christina, mineure, répond avec sa fortune et ses revenus des engagements et dettes qu\'elle a contractés.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => 'Chacun peut faire ce qu\'il veut; toutefois, on ne peut le faire d\'une manière contraire aux lois ou aux moeurs. ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => 'Les personnes incapables d\'exercer les droits civils sont incapables de discernement. C\'est le cas, par exemple, des malades mentaux, des faibles d\'esprit ou des enfants. Ils ne peuvent donner à leurs actions un effet juridique et ont besoin d\'un tuteur.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => 'Les personnes morales sont des entités juridiques fictives crées par l\'ordre juridique (donc par la doctrine). ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => 'Que se passera-t-il (probablement) si Claire, âgée de 25 ans, perd la capacité de discernement ?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'elle ne sera plus majeure',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'elle pourra toujours signer des contrats pour du matériel de bureau',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'elle n\'aura plus l\'exercice des droits civils et aura besoin d\'un tuteur',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'elle sera faible d\'esprit',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => 'Qu\'entendez-vous par sujet de droit?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'personne morale ou physique, donc un titulaire de droits et de devoirs',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'aucune personne',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'un objet',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'une théorie juridique',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => 'Comment doit-on comprendre le mot domicile?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le lieu où l\'on travaille tous les jours',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le lieu où l\'on dort',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le lieu d\'origine',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le lieu où l\'on réside avec l\'intention de s\'y établir',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => 'Une personne morale acquiert la personnalité par l\'inscription au registre du commerce',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => 'Par décision de l\'assemblée générale, une association peut être dissoute à tout moment.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => 'L\'enfant conçu a droit à l\'héritage si le père meurt avant la naissance.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => 'Le journaliste Jonas rédige un article très critique au sujet du CEO X. Ce dernier se sent touché dans sa personnalité. Que faut-il lui conseiller?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'requérir le juge et demander de faire cesser l\'atteinte illicite à la personnalité (art. 28a al 1 ch. 2 CC)',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'prier personnellement le journaliste de retirer l\'article',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'exiger un droit de réponse auprès de la maison d\'édition qui a publié l\'article (art. 28g CC)',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'demander des dommages-intérêts pour tort moral',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => 'Sonja et Marcel divorcent ; est-ce que le frère de Marcel, Leo, reste le beau-frère de Sonja ?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'non',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'oui, art. 21 al. 2 CC',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => 'Tina, une fille de 17 ans très riche, s\'est acheté un cheval de course. Qu\'en dites-vous ?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Puisque Tina est riche, elle a les moyens de s\'acheter un cheval. L\'achat est correct.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Tina est mineure et, de ce fait, elle ne peut signer un contrat de vente.',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Tina est encore mineure, mais capable de discernement ; puisqu\'elle a les moyens de s\'acheter le cheval, l\'achat est possible avec le consentement de ses parents.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le vendeur aurait dû demander une pièce d\'identité à Tina',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => 'Quelles précautions, juridiques notamment, devez-vous prendre si vous voulez fonder un club de sport ?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'il faut au moins être deux personnes',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'rédaction, homologation et signature de statuts ',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'acquisition d\'un local adéquat ',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'organisation de manifestations',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => 'Qu\'est-ce qui fait partie des organes d\'une société:',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'assemblée générale',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le département marketing',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le management',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le service juridique',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => 'Celui qui est capable de commettre un acte illicite au sens du droit civil, est aussi capable de commettre un délit au sens du droit pénal',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => 'Les fiançailles sont la promesse privée de deux personnes de se marier dans l\'avenir. ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Les époux ont un devoir mutuel d\'information sur leurs dettes, revenus et fortunes. Vrai ou faux?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Un mariage requiert une célébration civile avec deux témoins devant l\'office de l\'état civil',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Chaque époux peut représenter le couple pour les besoins courants de la famille; toutefois, c\'est celui qui a signé un acte qui en répond.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Il faut la signature des deux époux pour résilier l\'appartement familial.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Que signifie vivre en concubinage?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'promesse de mariage',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vie commune sans mariage',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'communauté de biens',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'contrat de mariage',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Comment s\'appelle le régime matrimonial ordinaire?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'communauté de biens',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'participation aux acquêts',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'promesse de mariage',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'séparation des biens',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Que signifie jouissance des droits civils?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la possibilité de biffurquer à droite',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'remplir ses devoirs',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'on jouit des droits civils dès la majorité',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'chacun jouit des droits civils',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Quelle peut-être la conséquence de l\'ivrognerie selon le CC?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le passeport est réquisitionné',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'on est mis sous tutelle',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'on est exclu de la caisse maladie',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la franchise de la caisse maladie est augmentée',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Comment un aubergiste saura-t-il qu\'un de ses clients est sous tutelle pour addiction aux jeux de hasard?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'par la publication des mises sous tutelle dans la feuille officielle',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'il consulte le registre foncier',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'il consulte le registre du commerce',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'il lit le journal',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Il faut se marier à l\'église pour être marié légalement.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Marc  a une fille née hors mariage. Est-ce que les deux ont un lien de parenté? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Non, car un lien de parenté avec un enfant ne peut se créer que par un mariage. ',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Oui, mais le lien parenté n\'existe que par reconnaissance de la fille par le père ou par jugement. ',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Oui, le lien de parenté existe dès la naissance. ',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Non, le lien de parenté naît avec la majorité de l\'enfant. ',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'À quel régime matrimonial sont soumis la plupart des couples mariés? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'participation aux acquêts',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'séparation des biens',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'communauté de biens',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'à aucun régime matrimonial',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Un apprenti aimerait se départir de son contrat d\'apprentissage après quatre mois. Il invoque le fait qu\'il est encore mineur.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'aprenti commet un abus de droit, ce qui n\'est pas protégé par la loi',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'apprenti ne viole pas le contrat',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'apprenti, resp. son représentant légal, n\'auraient jamais dû signer le contrat',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'un contrat d\'apprentissage est par définition abusif',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Jean aimerait divorcer de Rita. Il plie bagage et va à l\'hôtel. Le jour suivant, il dépose sa demande de divorce au tribunal. Rita aimerait un temps de réflexion. Jean peut-il demander le divorce immédiatement?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'oui',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'non, les époux doivent vivre séparés pendant au moins 2 ans',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'non, les époux doivent avoir vécu séparément pendant 1 an',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'oui, si Rita paie une indemnisation',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Un enfant pas encore né peut-il hériter?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'à condition qu\'il reste en vie une heure au moins',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'après une année de vie',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'à condition de naître vivant',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'non, seul un enfant né peut hériter',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Mike et Susan sont en instance de divorce. Ils ont déposé une requête commune et ont déjà été entendus par le tribunal. Mike meurt dans un accident. Le mariage est-il (théoriquement) considéré comme dissout par divorce?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'oui',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'non; puisque le jugement n\'a pas encore été rendu, le mariage demeure valable',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Qu\'entend-on par "quote-part disponible"?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le droit à l\'héritage légal des héritiers',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la part de l\'héritage dont le défunt peut disposer librement',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'une part des acquêts à laquelle l\'héritier a droit',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '1/10 de l\'héritage',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Que signifie "réserve"?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'un héritier est privilégié',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'seul le conjoint survivant bénéficie d\'une réserve',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la réserve est fixée par le testament',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'une partie de l\'héritage doit aller aux descendants',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Que sont les acquêts?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'objets à usage personnel',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'ensemble des biens acquis par les époux pendant le mariage',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'biens acquis en remploi des biens propres',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'actifs apportés lors du mariage',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Quel mariage est licite?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le cousin Charles épouse sa cousine Rahel',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la belle-mère (nouvelle mère) Sophia épouse son beau-fils Julius',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la belle-mère Maria épouse son beau-fils Brian',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le père Joseph épouse sa fille adoptive Anna',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Immédiatement après la naissance d\'un enfant né hors mariage, on lui nomme un curateur qui défend ses droits (p.ex. le lien de filiation avec le père).',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Si un époux viole son obligation d\'entretien envers la famille, un tribunal peut ordonner à son employeur de verser une partie du salaire directement à l\'autre conjoint. Vrai ou faux? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Esther et Hugo sont mariés et sont soumis au régime ordinaire de la participation aux acquêts. Comment sont réglées la gestion et la jouissance de la fortune dans la loi? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Les époux gèrent la fortune ensemble.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Chacun gère sa propre fortune.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Hugo, chef de famille, gère toute la fortune.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Esther, émancipée, gère la fortune du couple.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Olivier et Tina sont en instance de divorce. Tina explique à Leo qu\'elle désire dissoudre le ménage commun et lui communique son intention de déménager. Leo répond que c\'est contraire à la loi, car ils sont encore mariés. Vrai ou faux? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Sandra (femme au foyer) et Mirko (banquier) se sont mariés sous le régime de la séparation de biens. Sandra est enceinte et ne reprendra pas de travail prochainement. Un ami lui explique que, si Mirko veut divorcer, la séparation de biens n\'est pas à son avantage. Vrai ou faux? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Par "bénéfice", on entend les économies communes faites pendant le mariage. Vrai ou faux? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => 'Le défunt avait une épouse et trois enfants. Après la liquidation du régime matrimonial, la masse héréditaire s\'élève à CHF 90\'000.-. Combien reçoit chaque enfant?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'CHF 5\'000.-',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'CHF 15\'000.-',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'CHF 20\'000.-',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'CHF 25\'000.-',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => 'Qui sont les héritiers du premier degré?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'cousin, cousine',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'enfants',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'parents',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'époux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => 'La dévolution est réglée dans le CC.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '"Celui qui a la maîtrise effective de la chose en a la possession" (art. 919, al. 1 CC). Exemple: Je suis le possesseur de l\'appartement que je loue, je suis le possesseur de la voiture de location. Dans les deux cas, j\'ai le droit d\'utiliser la chose.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => '@',
	'fr' => 'Avoir le droit de propriété, c\'est le droit de disposer librement d\'une chose, dans les limites de la loi (art. 641 CC)
Exemple: vendre ou offrir une chose',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => '@',
	'fr' => 'Dans quel exemple parle-t-on de propriété?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Pendant les vacances, Yvonne s\'occupe de Bello, le chien du voisin, et nourrit ce dernier chez elle.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Peter roule avec sa nouvelle voiture',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Etienne veut emprunter la voiture de Caroline.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Jimmy surveille la valise de Jane à Rome',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => '@',
	'fr' => 'Quel devoir m\'incombe en tant que propriétaire par étage?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'un contrat avec l\'architecte suffit',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'inscription au registre foncier et acte authentique',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le notaire confirme la possession par email',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'c\'est une acquisition de chose mobilière, je n\'ai donc plus aucun devoir',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => '@',
	'fr' => 'Quand parle-t-on de la possession d\'une chose?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'J\'envoie une demande de prix à un vendeur de motos.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'J\'emprunte l\'Opel Tigra de Jaqueline.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Mon nom est inscrit au registre foncier pour la parcelle forestière no 3811.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Je parle au téléphone de prix de vol et de logement avec une agence de voyages.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => '@',
	'fr' => 'Fritz se fait voler son vélo. Emma achète ce même vélo de son ami Paul. Elle ignore que le vélo a été volé. Fritz, qui connaît Emma, veut récupérer son vélo. Que peut-il faire? (consultez l\'art. 934 CC)',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'il peut réclamer la chose à quiconque pendant 5 ans (art. 934 al. 1 CC)',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'il ne peut réclamer le vélo, car Emma ne savait pas que le vélo était volé ',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'il peut réclamer le vélo à condition de persuader Paul de rembourser le prix d\'achat à Emma',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'il ne peur récupérer le vélo car Emma est depuis longtemps propriétaire du vélo',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => '@',
	'fr' => 'Quelle affirmation ne correspond pas à la copropriété?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Il y a copropriété quand plusieurs personnes possèdent une chose.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'La propriété par étages est une forme de copropriété',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Les copropriétaires peuvent décider de l\'usage de la chose en copropriété',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Chaque copropriétaire peut vendre la chose sans consulter les autres. ',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => '@',
	'fr' => 'Qu\'est-ce qui n\'est pas un immeuble au sens de l\'art. 655 CC?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'les biens-fonds',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'les plantes et outils de jardin',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'les droits distincts et permantents (p. ex. copropriété par étages)',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'les parts de copropriété (p. ex. copropriété par étages)',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => '@',
	'fr' => 'Celui qui trouve une chose perdue est tenu d\'en informer le propriétaire et, s\'il ne le connaît pas, d\'aviser la police. Il est tenu d\'aviser la police lorsque la valeur de la chose est manifestement supérieure à 10 francs (art. 720 CC)',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => '@',
	'fr' => 'Quel terme désigne une propriété foncière (art. 655 CC)?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'moto',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'tondeuse',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'appartement en propriété',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'machine à laver',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => '@',
	'fr' => 'Claude s\'achète un appartement en copropriété par étage (art. 712a ss. CC). Lors de la première assemblée des copropriétaires, on l\'informe que sa contribution annuelle pour l\'administration s\'élève à 1\'000.-. Claude refuse de payer. Que lui dites-vous?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Si Claude peut démontrer qu\'il gère lui-même son appartement et qu\'il se charge du nettoyage de la cage d\'escalier devant son appartement, il ne doit pas payer.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Chaque copropriétaire doit verser un certain montant pour l\'administration commune et aux charges communes. Beat doit payer cela (art. 712h CC)',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Claude ne doit pas payer car il administre son appartement lui-même.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Claude ne doit pas payer car l\'indemnisation pour l\'administration est toujours comprise dans le prix d\'achat.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => '@',
	'fr' => 'Dans la propriété commune, plusieurs personnes formant une communauté de par la loi ou par contrat sont ensemble propriétaires d\'une chose (art. 652 CC). Par exemple: trois enfants d\'un père décédé qui ont hérité d\'un bien-fonds en tant que communauté héréditaire.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => '@',
	'fr' => 'Quelle affirmation concernant la possession et la propriété est fausse?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Erna habite dans l\'appartement de Jolanda et lui verse un loyer mensuel. Erna est donc locataire et Jolanda propriétaire de l\'appartement',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Si Jean emprunte le vélo de François, il en devient le propriétaire. François reste possesseur.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Jean emprunte le vélo de Claude. Claude est propriétaire.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Je prête un roman policier à Josiane. J\'en reste propriétaire',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => '@',
	'fr' => 'Qu\'est-ce qui est accessoire (art. 644 al. 2 CC) et non pas partie intégrante d\'une maison?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'les tuiles sur le toit',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'les volets',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la machine à laver dans la cave',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le chauffage au bois',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => '@',
	'fr' => 'Dans le contrat de crédit à la consommation, le taux d\'intérêt maximal est de:',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '20%',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '22%',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '15%',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '8%',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => 'Offre: quand est-on lié par une offre?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'conventions dans lesquelles le prix et les délais de livraison ne sont pas encore fixés',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'offre/indication de prix dans vitrine écrite et signée avec indication du lieu et de la date',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'sous réserve de modification de prix',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'au téléphone',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => 'Quel type de contrat moderne est traité dans la loi sur le crédit à la consommation (LCC)?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le bail à ferme',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le contrat d\'achat',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le contrat de leasing',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le prêt',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => 'Qu\'entendez-vous par "réserve de propriété"?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'un contrat d\'achat moderne',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'que le vendeur reste propriétaire de la chose jusqu\'à ce que l\'acheteur ait payé l\'entier du prix',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'que l\'acheteur peux emporter la chose immédiatement à la maison',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'une condition spéciale pour le paiement entre acheteur et vendeur',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => 'Qu\'entend-on par vente d\'une chose de genre?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'achat d\'habit dans un stock',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'achat d\'un cheval de course unique',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'un contrat de travail',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'un contrat de mariage',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => 'Une dette pécuniaire est-elle payable au domicile du créancier?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => 'De quel moyen ne dispose-t-on pas lors de la réclamation d\'un défaut?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la rédhibition',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'renvoyer à l\'expéditeur',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'réduction du prix',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'remplacement',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => 'Un jeune a droit à combien de vacances jusqu\'à ses 20 ans révolus?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '3 semaines',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '4 semaines',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '30 à 40 jours',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '5 semaines',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'Quels délais de congés s\'appliquent à des rapports de travail de plus d\'une année?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '3 mois',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '2 mois',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '2 semaines',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '1 mois',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'Quelle est la durée de la période d\'essai dans un contrat d\'apprentissage?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '2 semaines',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '1 mois',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '1-3 mois',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '4 mois',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'Quand applique-t-on la convention collective de travail?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'lors de changements dans le CO',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'lors de négociations entre employeurs et employés',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'lors de suppléments pour vacances',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'lors de gratifications',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'La convention collective de travail traite notamment: ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'de salaires minimaux pour les travailleurs',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'des problèmes avec les apprentis',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'de conclusions d\'affaires',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'de l\'engagement de nouveaux travailleurs',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'Quand l\'employé répond-il des dommages qu\'il a causés dans l\'entreprise?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'quand il a correctement utilisé la machine',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'quand la machine ne fonctionne plus après la révision',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'en cas de négligence de la part de l\'employé',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'quand le fournisseur de la machine instruit l\'employée de manière insuffisante',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'Quelles sont les parties dans un contrat d\'entreprise?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'acheteur et vendeur d\'une maison',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le maître et l\'entrepreneur',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'marchant et distributeur',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'requérant et office',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Dans quel exemple parle-t-on d\'un contrat d\'entreprise?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Max achète un piano à queue',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Max postule pour un travail dans une production de pianos',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Max prend des lessons de musique',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'On répare un piano à queue',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Votre ordinateur est en panne. Vous l\'amenez chez un spécialiste. Il vous envoie un devis de CHF 1\'200.- par courrier recommandé. En allant chercher votre appareil, on vous présente une facture de CHF 1\'300.-. Devez-vous payer ce nouveau montant?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Non, le spécialiste ne peut que réclamer le prix convenu de CHF 1\'250.-.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Il y a une convention. En tant que client je ne paie que CHF 1\'200.-.',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Selon le Tribunal fédéral, dans des situations justifiées, un devis peut être dépassé de 10%. Le nouveau montant doit donc être payé.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Cela amènerait un désordre juridique. Je ne paie que CHF 1\'200.-.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'De quoi s\'agit-il dans un contrat d\'entreprise?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'du paiement de dalles en beton achetées chez un grossiste',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'de marchandises dans un magasin au détail',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'de la coupe de 100 planches de bois de sapin',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'de la confection d\'un ouvrage, CO 363',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Après la livraison de l\'ouvrage, le maître doit immédiatement en vérifier l\'état et en signaler les défaut à l\'entrepreneur par courrier recommandé. CO 367',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Dans le contrat d\'entreprise, il y a une garantie pour le travail fourni et pour le matériel utilisé.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Laquelle de ces affirmation ne s\'applique pas à l\'exécution personnelle de l\'ouvrage (lire à cet effet l\'art. 364 al.2 CO)?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le sculpteur doit effectuer tous ces ouvrages personnellement, car ses aptitudess sont requises.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le maçon peut laisser son apprenti effectuer un ouvrage, pour autant qu\'il en surveille l\'exécution.',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le mécanicien en chef peut effectuer le service sur une voiture en collaboration avec son employé.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'La spécialiste de robes de bal peut déléguer la création et la finition d\'une robe de bal à sa collègue, spécialiste en complets sur mesure.',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Que se passe-t-il si le tableau commandé chez un peintre est détruit lors d\'un incendie le samedi alors que le maître d\'ouvrage avait promis de venir le chercher le vendredi? (voir art. 376 CO)',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le peintre peut garder l\'entier du prix de l\'ouvrage, mais seulement s\'il a déjà été payé.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Il ne se passe rien. Le peintre doit simplement peindre un nouveau tableau.',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le peintre peut garder l\'entier du prix, car le maître était en demeure. Il aurait dû venir chercher le tableau.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le maître d\'ouvrage ne doit rien payer, car le tableau a été détruit dans la maison du peintre.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Le maître d\'ouvrage doit absolument vérifier l\'ouvrage au moment de la livraison afin de signaler d\'éventuels défauts. S\'il ne le fait pas, l\'entrepreneur ne répond pas de ces défauts (art. 370 CO). Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vraie',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'fausse',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Quelle affirmation concernant le prix de l\'ouvrage est erronnée? (Lisez les art. 373 et 374 CO)',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Si le prix n\'a pas été fixé d\'avance, le maître d\'ouvrage ne doit rien payer.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Si le prix n\'a pas été fixé à l\'avance, il est déterminé selon les dépenses et la valeur du travail.',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Si une offre est dépassée de manière excessive (de plus de 10%), le maître peut se départir du contrat.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Si une somme a été fixée, l\'entrepreneur ne peut réclamer un supplément après la fin du travail.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Quelle affirmation concernant le contrat d\'entreprise est correcte (art. 363 CO)?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Dans le contrat d\'entreprise, seule l\'activité de l\'entrepreneur est importante, un résultat n\'est pas dû.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Dans le contrat d\'entreprise, l\'entrepreneur a droit à un contrat de travail.',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Dans le contrat d\'entreprise, l\'entrepeneur est soumis au maître d\'ouvrage.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Dans le contrat d\'entreprise, l\'entrepeneur s\'oblige à exécuter un ouvrage et le maître s\'engage à lui payer un prix.',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Laquelle de ces prestations ne peut pas faire l\'objet d\'un contrat d\'entreprise?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'réparation d\'un téléviseur',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'construction d\'un pont ferroviaire',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'préparation d\'un pain',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'conseil financier à un client bancaire',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Si un peintre meurt avant d\'avoir pu terminer son tableau du Mont Säntis, ses héritiers doivent trouver un peintre qui termine le tableau ou alors le terminer eux-mêmes (voir art. 379 CO). Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vraie',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'fausse',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Laquelle de ces possibilités n\'est pas ouverte au maître si l\'ouvrage présente des défauts plus ou moins grands (voir art. 368 CO)?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Il peut refuser d\'accepter l\'ouvrage et demander des dommages-intérêts.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Il peut accepter l\'ouvrage sans payer de prix.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Il peut réduire le prix de l\'ouvrage et demander des dommages-intérêts.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Il peut demander la réparation gratuite de l\'ouvrage.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Que se passe-t-il si l\'ouvrage disparaît avant la livraison, p. ex. si un tableau commandé est détruit dans un incendie avant que le peintre ne le remette au maître? (voir art. 376 CO)',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'L\'entrepreneur ne peut pas réclamer le prix.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'L\'entrepreneur peut réclamer un prix. Si le maître s\'est déjà acquitté d\'une partie de la somme, le peintre peut la garder.',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le maître doit payer l\'entier du prix, car c\'est lui qui supporte le risque jusqu\'à la livraison.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Il ne se passe rien. Le peintre doit simplement peindre un nouveau tableau.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Que peut faire le maître qui a commandé un gâteau d\'anniversaire et qui remarque que le pâtissier a commencé trop tard et ne finira pas dans les temps? (voir art. 366 CO)',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Il ne peut rien faire, le contrat est valable.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Il peut se départir du contrat sans attendre le délai de livraison. Il peut commander son gâteau chez un autre pâtissier.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Si le gâteau arrive réellement en retard, il ne doit pas le payer.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Il ne peut rien faire, car il aurait dû dire au pâtissier de commencer avant.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Le mandat simple peut être révoqué à tout moment. Si cette révocation s\'opère en temps inopportun, l\'autre partie peut demander des dommages-intérêts.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => '@',
	'fr' => 'Le mandataire s\'oblige, dans les termes de la convention, à gérer l\'affaire dont il s\'est chargé ou à rendre les services qu\'il a promis. CO 394',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => '@',
	'fr' => 'Quel exemple est un mandat proprement dit?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'bonne et fidèle exécution',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la uqalité ne joue aucun ròle',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'pour un mauvais travail, on opère une réduction de 30%',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'il a transmis le mandat à une personne non autorisée',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => '@',
	'fr' => 'Qu\'est-ce qui peut être qualifié de mandat proprement dit?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'trajet en taxi',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'achat d\'une voiture d\'occasion',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'dépôt de la déclaration d\'impôt',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'rendre les outils empruntés',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => '@',
	'fr' => 'Le mandataire a plusieurs devoirs dans le mandat simple. Lequel n\'en fait pas partie?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Si le mandant donne une instruction au mandataire, ce dernier doit la suivre.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le mandataire répond des dommages causés s\'il a agit avec négligence grave.',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le mandataire doit se tenir à disposition du mandant 24 heures sur 24.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le mandataire doit travailler selon le cahier des charges.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => '@',
	'fr' => 'Vous trouverez ci-dessous trois contrats d\'entreprise et un mandat simple. Lequel est le mandat?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le maçon reçoit CHF 4\'000.- par mois pour son travail accompli de manière correcte.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'L\'avocat s\'engage à mener un procès pour son client au tarif de CHF 250/heure. Un avocat ne garantit pas de résultat.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Un mécanicien remplace le moteur d\'une voiture et touche CHF 3\'000.-.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Un couvreur perçoit CHF 8\'000.- pour son travail y compris le matériel.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => '@',
	'fr' => 'Quels sont les devoirs du mandant?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Il doit payer les dépenses supplémentaires du mandataire, par ex. les heures supplémentaires.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le mandant n\'a pas de devoirs.',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Il doit toujours payer le mandataire à l\'avance avance.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Il doit surveiller le mandataire en permanence.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => '@',
	'fr' => 'Afin de remplir son mandat, le mandataire peut faire appel à d\'autres personnes. Ainsi, un menuisier peut charger son apprenti d\'exécuter les tâches contenues dans le règlement de formation.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => '@',
	'fr' => 'Comment s\'appellent les parties d\'un cautionnement?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'La caution et le débiteur principal',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le débiteur principal et le créancier',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le créancier et un tiers',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'La caution et le créancier',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => 'Quelles exigences de forme Jim doit-il respecter pour le cautionnement de CHF 1\'980.- (dettes de son amie)? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Contrat de cautionnement écrit et indication du montant total du cautionnement',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Acte authentique et signature personnelle ',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Signature qualifiée et indication, de sa main, du montant à concurrence duquel il est tenu',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Il n\'y a pas d\'exigences légales concernant la forme ',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => 'Quand une personne physique peut-elle conclure un cautionnement?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Si elle a l\'accord de ses parents',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Si elle est majeure',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Si elle est capable de discernement',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Si elle a l\'exercice des droits civils',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => 'Qu\'est-ce que le cautionnement simple? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Dépanner un ami financièrement',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Eponger une dette pour une amie et régler le travail administrativ vis-à-vis du créancier',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Répondre des dettes de quelqu\'un en cas d\'insolvabilité de ce dernier vis-à-vis d\'un créancier, celui-ci ne pouvant vous saisir qu\'une fois qu\'il aura en vain intenté des poursuites contre cette personne ',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Répondre personnellement de la dette d\'un ami et aussi payer cette dernière sur requête du créancier',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => 'Le cautionnement est un contrat par lequel une personne s\'engage envers le créancier à garantir le paiement de la dette contractée par le débiteur. Vrai ou faux? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => 'Pierre s\'est engagé à être caution pour le remboursement du crédit de Eva auprès d\'une banque. Cette promesse doit être faite par écrit. Vrai ou faux? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => 'Petra et Sandro sont mariés. Petra aimerait aider son ami Claude et se porte caution pour un crédit bancaire. Sandro s\'en défend et affirme que cela n\'est pas possible sans sa signature. Vrai ou faux? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => 'Le cautionnement solidaire est plus avantageux pour le créancier que toutes les autres formes de cautionnement. Vrai ou faux? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => 'Magali et Max sont mariés. Max a signé un acte de cautionnement simple avec le consentement de son épouse. Magali explique à Max qu\'il a bien son consentement, mais qu\'il répond seul. Vrai ou faux? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => 'Quand une caution solidaire peut-elle être saisie par le créancier?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Si les parties vont devant un tribunal',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Uniquement après que le créancier a sommé en vain le débiteur. ',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Uniquement après que le créancier a en vain intenté des poursuites contre le débiteur. ',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Jamais ',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => 'Qu\'est-ce que la caution?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'quelqu\'un qui répond de la dette d\'un autre',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'un citoyen d\'une ville',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'quelqu\'un qui paie la dette en cas de non paiement par la débiteur',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'un citoyen suisse',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => 'Sans autre convention, la caution répond des montants suivants: ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'De la dette principale, des intérêts courants pour l\'année et des intérêts annuels échus, le cas échéant, des frais de poursuite',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Des intérêts moratoires',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Des frais de poursuite et des intérêts échus d\'une année ',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'D\'aucun autre montant',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => 'Un cautionnement s\'éteint: ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'au maximum après 20 ans en vertu de la loi',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'au maximum après 10 ans',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'au maximum après 1 an',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'si le débiteur principal nie les obligations liées au cautionnement',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => 'Quelle est la conséquence du non respect des exigences de formes légales pour l\'acte de cautionnement?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'nullité de l\'acte',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'annulabilité de l\'acte',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'dissolution de l\'acte',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'pas d\'effet, l\'acte est malgré tout valable',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => 'Le cautionnement est directement lié à l\'existence d\'une dette principale valable. Si la dette principale n\'est pas valable ou si elle cesse d\'exister, il n\'y a plus d\'obligations liées au cautionnement. Vrai ou faux? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => 'Claire est séparée son marie depuis deux mois. Elle désire à présent signer un acte de cautionnement solidaire pour une amie, afin que cette dernière puisse ouvrir son café. Claire pense avoir besoin de l\'accord écrit de son mari. Vrai ou faux? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => 'Autant pour le cautionnement simple que pour le cautionnement solidaire, il est possible que plusieurs personnes soient caution de la même dette. Vrai ou faux? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => 'Lilian affirme que tout cautionnement peut être résilié dans un délai de trois mois. Vrai ou faux? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => 'Maurice est riche et généreux. Il est caution de 11 cautionnements de tous genres. Son fils est inquiet, car au décès de son père, il devra reprendre ces cautionnements. Vrai ou faux? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => 'Qui est un producteur au sens la loi sur la responsabilité du fait des produits (LRFP)?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'entreprise qui importe des jouets de Chine qui ne sait plus chez qui elle les a acheté',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'entreprise "HotPen" qui achète des stylos en Chine et écrit "HotPen" dessus',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'entreprise qui voulait détruire un grand nombres de skis défectueux mais dont les skis ont été volé dans l\'enceinte de l\'entreprise',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'entreprise qui fournit des pneus pour une voiture',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);

$question = array(
	'de' => '@',
	'fr' => 'M. Huber est bricoleur. Devant son garage, il a entreposé un véhicule de sa fabrication. En son absence, son voisin Clerc voit l\'engin et veut l\'essayer. Un axe se rompt pendant la course et Clerc se casse une jambe en finissant dans un fossé. Huber doit-il les frais médicaux à Clerc (art. 5 LRFP)?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'oui, car il a produit l\'appareil',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'oui, car il aurait dû cacher l\'engin, afin que Clerc ne puisse le trouver',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'non, car il ne savait pas que l\'axe était défectueux',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'non, car il n\'a pas distribué l\'engin. Il voulait lui-même utiliser l\'engin et ne l\'avait pas vendue à Clerc',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);

$question = array(
	'de' => '@',
	'fr' => 'Qu\'est-ce qui n\'est pas un produit au sens de la loi sur la responsabilité du fait des produits (LRFP)?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'un téléphone portable acheté dans un magasin spécialisé',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'une salade achetée chez le voisin agriculteur',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'électricité fournie par la centrale électrique',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'une salade, lavée, coupée et emballée qui est achetée chez un distributeur',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);

$question = array(
	'de' => '@',
	'fr' => 'En 2002, Mme Müller a un accident de ski et a percuté une autre skieuse. Elle se donne elle-même la faute, car elle estime avoir été trop rapide. Huit ans après, donc en 2010, elle apprend qu\'un fabricant de fixation a mis en circulation des fixations défectueuses et que l\'accident était probablement dû à ce défaut. Ses prétentions vis-à-vis du producteur sont-elles prescrites?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Pourquoi ferait-elle valoir des prétentions? Devant un tribunal est serait sans la moindre chance',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Non. Puisque Mme Müller vient seulement de prendre connaissance du défaut, ses prétentions ne se prescrivent pas en 2010 mais en 2013 (art. 9 LRFP)',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Oui, parce que l\'art. 9 LRFP prévoit un délai de prescription de 3 ans',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Mme Mèller ne peut plus faire valoir de prétentions, elle aurait dû agir plus vite.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);

$question = array(
	'de' => '@',
	'fr' => 'En 2010, M. Müller a eu un accident de ski causé par une fixation défectueuse. Quand ses prétentions contre le fabricant se prescrivent-elles?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'après 1 mois',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'après 3 ans',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'après 15 ans',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'après 10 ans',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);

$question = array(
	'de' => '@',
	'fr' => 'Quelle loi traite de dispositions pénales?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le code civil suisse (CC)',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le règlement sur les directives concernant le personnel',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'les ordonnances d\'exécution',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le code pénal suisse (CPS)',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => 'Où applique-t-on des dispositions de procédure pénale? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'auteur d\'une délit grave peut éviter la peine',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'État  exécute des dispositions pénales',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'on peut éviter le droit pénal et l\'auteur reste sans peine',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'ce sont des règles entre privés',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => 'Quelle affirmation est issue de la Constitution fédérale (Cst.)',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Les droits et les devoirs civiques sont facultatifs.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Tous les êtres humains sont égaux devant la loi.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'L\'État ne doit pas appliquer les principes le la Cst. dans tous les cas pénaux.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le droit des contrats, c\'est-à-dire le droit privé, n\'est pas soumis à la Constitution',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => 'Toutes les infractions aboutissent à une procédure pénale. Cette affirmation est-elle vraie ou fausse?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vraie',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'fausse',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => 'Lors d\'une procédure administrative, deux citoyens se querellent. Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vraie',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'fausse',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => 'Des disputes entre privés aboutissent à une procédure civile. Les parties sont appelées demandeur et défendeur. Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vraie',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'fausse',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => 'À partir de quel âge des adolescents sont-ils punissables pour leurs actes?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '15 à 20 ans',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '10 à 15 ans',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '18 à 20 ans',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '19 à 25 ans',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => 'À partir de quel âge est-on punissable et soumis au droit pénal des adultes, à savoir au code pénal (art. 9 al. 2 CP)?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'dès 14 ans',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'dès 18 ans',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'dès 20 ans',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'dès 26 ans',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => 'André est français et s\'installe en Suisse. Lors de la première semaine, il dépose ses ordures dans une forêt. Lorsqu\'on le verbalise, il invoque qu\'en France cela est normal et qu\'il ne savait pas que cela était interdit. Que lui dites-vous?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'S\'il ne savait vraiment pas que cela était punissable, il ne s\'est pas rendu coupable. Il ne sera pas puni.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le fait de savoir ou non que cela était punissable ne joue pas de rôle. ',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Même en ne sachant pas que cela était punissable, il sera sanctionné. L\'erreur était évitable. Il aurait pu s\'informer au sujet de la gestion des déchets en Suisse.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le droit pénal suisse ne s\'applique pas à André qui est français. Il ne peut pas être sanctionné.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => 'Laquelle de ces affirmations au sujet du droit pénal est fausse?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le rôle principal du droit pénal est le maintient du droit en tant qu\'ordre fondamental de la société.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Les trois fonctions du droit pénal sont la rétorsion, la prévention de la société entière et un impact sur l\'auteur lui-même',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'L\'auteur n\'est sanctionné que s\'il est coupable, c\'est à dire qu\'il possède la faculté de reconnaître le tort de ses actes et d\'agit en conséquences.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'La loi contient en général des sanctions fixes, car chaque délinquant doit être sanctionné de la même manière.',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => 'Est-ce que l\'on peut être sanctionné bien qu\'on n\'ait rien fait?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'oui, si on a omis d\'agir à l\'encontre de son devoir. Ceci est par exemple le cas si quelqeu\'un creuse un trou sans l\'assurer et que quelqu\'un se blesse en tomabtn dedans.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'oui, mais uniquement s\'il est écrit dans la loi que l\'on doit agir (ex. art. 128 CP: on doit aider une personne qui est en danger)',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'non, chacun est libre; on ne peut forcer personne à agir.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'non, on peut uniquement être sanctionné si on a fait quelque chose',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => 'Quelle différence y a-t-il entre la procédure civile et la procédure pénale?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'En procédure civile, il s\'agit de dispute entre deux citoyens, tandis qu\'en procédure pénale, il s\'agit d\'infractions d\'un citoyen contre l\'Etat ou un citoyen.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'En procédure civile, l\'Etat n\'est pas impliqué, tandis qu\'en procédure pénale, il l\'est au moyen de la police.',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'En procédure civile, il s\'agit de dispute entre deux citoyens, tandis qu\'procédure pénale, il s\'agit de disputes entre un citoyen et l\'Etat.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'En procédure civile, il s\'agit de disputes financières, tandis qu\'en procédure pénale, il s\'agit de sanctions.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => 'Il y a différents modes d\'exécution d\'une peine. Laquelle n\'en fait pas partie?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la détention normale, dans laquelle le détenu est incarcéré en permanence',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la semi-détention, dans lquelle le détenu peut garder son emploi normal et passe uniquement son temps de repos et son temps libre en prison',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'externat de travail, dans lequel le détenu effectue un travail déterminé par la prison en dehors de cette dernière',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'internat de travail, dans lequel le détenu effectue un travail dans la prison, mais peut quitter cette dernière pour des courses',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => 'Deux articles du code pénal traitent des médias (art. 28 et 28a CP). Qu\'entend-on par "protection des sources"?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le journaliste doit toujours dévoiler ses sources, car cela contribue à résoudre les crimes.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'un journaliste qui ne veut pas dévoiler l\'identité d\'une personne qui l\'a fourni en renseignements ne peut être sanctionné.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Un journaliste peut uniquement garder pour lui sa source s\'il est sûr que cette personne n\'a pas commis d\'infractions',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Un journaliste doit, de par la loi, garder le secret sur ses sources, car sinon il est punissable.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => 'Les amendes peuvent être assorties d\'un sursis.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vrai',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'faux',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => 'On différencie entre crimes, délits et contraventions. La différence réside dans la peine prévue pour l\'infraction commise. Cette affirmation est ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vraie',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'fausse',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => '"Celui qui, intentionnellement, aura fait subir à une personne une [...] atteinte à l\'intégrité corporelle ou à la santé sera, sur plainte, puni d\'une peine privative de liberté de trois ans au plus ou d\'une peine pécuniaire (art. 123 CP). Que signifie "sur plainte"?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Afin de protéger la victime, la police doit d\'abord lui demander son avis avant de pouvoir enquêter sur l\'infraction',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'La victime doit déposer une plainte qui indique quelle sanction elle estime justifiée pour l\'auteur.',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Si l\'auteur n\'est pas satisfait de la sanction, il peut déposer plainte auprès de la victime afin d\'être blanchi.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Celui qui a été blessé doit déposer plainte. A défaut d\'une plainte, l\'auteur ne sera pas sanctionné.',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => 'Jean attaque Louis avec un couteau et veut le tuer. Louis l\'évite de justesse. Lors de la deuxième tentative de Jean, Louis parvient à le saisir au bras. Ce faisant, il lui casse le bras. Comment seront sanctionnés Jean et Louis?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Louis a blessé Jean, mais puisqu\'il a agi en légitime défense, il ne sera pas puni. Jean sera condamné pour tentative d\'homicide',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Jean ne sera pas puni, car son acte n\'a pas abouti.',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Louis a blessé Jean et sera sanctionné pour lésions corporelles',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Jean sera sanctionné pour tentative d\'homicide, Louis pour lésions corporelles.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => 'Quelle sanction est étrangère au droit pénal suisse?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le pilori',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'peine pécuniaire',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'peine privative de liberté',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'travail d\'intérê général',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => 'Qu\'est-ce qui est réglé dans le droit pénal des mineurs?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Les crimes et délits qui peuvent uniquement être commis par des mineurs',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Des sanctions éducatives qui peuvent être prises à l\'égard de parents de mineurs délinquants',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Les peines et mesures qui sont adaptés aux adolescents et leur besoins',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Les mesures qui sont prises si la victime d\'une infraction est mineure',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);


$question = array(
	'de' => '@',
	'fr' => 'Un organigramme répond à  la question "A qui dois-je m’adresser en cas de problème?". Cette affirmation est ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'correcte',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'fausse',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => 'Ce que les entreprises paient pour les facteurs de production devrait être inférieur à ce qu\'elles obtiennent pour leurs biens et leurs services. A ce moment-là, la différence s\'appelle ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'profit',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'perte',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'profit négatif',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'dépôt de bilan',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => 'Qu\'est-ce qui ne fait PAS partie de la gestion du risque?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Déceler le risque ',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Estimer le risque ',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Diminuer le risque ',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Nier le risque ',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);


$question = array(
	'de' => '@',
	'fr' => 'Dans l\'assurance de base, les assurés paient un pourcentage du traitement ambulatoire ou stationnaire. Ce pourcentage s\'appelle: ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Franchise',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Provision',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Quote-part',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Prime',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);



$question = array(
	'de' => '@',
	'fr' => 'Est réputé accident toute atteinte dommageable, soudaine et involontaire, portée au corps humain par une cause extérieure extraordinaire qui compromet la santé physique, mentale ou psychique ou qui entraîne la mort. Cette affirmation est ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'correcte',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'fausse',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);


$question = array(
	'de' => '@',
	'fr' => 'Selon Intrum Justitia, .... des jeunes Suisses font actuellement des dettes, dont la moyenne s\'élève à CHF 500.-.',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'un tiers',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'deux tiers',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la moitié',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'les trois quarts',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => '@',
	'fr' => 'Le triangle magique de l\'investissement comporte trois buts. Lequel n\'en fait pas partie?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Sécurité',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Échéance',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Rentabilité',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Disponibilité',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);


$question = array(
	'de' => '@',
	'fr' => 'Les caisses de pension font partie du',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '1er pilier',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '2ème pilier',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '3e pilier',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '4e pilier',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][4]);


$question = array(
	'de' => '@',
	'fr' => 'En 2008, le taux de couverture de la PAT-LPP représentait:',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '107.1',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '100.2',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '90.2',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '85.7',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][4]);


$question = array(
	'de' => '@',
	'fr' => 'Comment était propulsée la première voiture ayant réalisé un record de vitesse enregistré et documenté?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'électricité',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'vapeur',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'essence',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'hybride',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => 'Qui fit de la voiture un engin abordable pour tout le monde?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Gottlieb Daimler',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Wilhelm Maybach',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Carl Benz',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Henry Ford',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => 'Qu’est-ce qui n’est PAS un inconvénient de la mobilité individuelle au moyen d’une voiture? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Endettement',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Besoin de place',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Sécurité',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Environnement',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => 'L’Homme est responsable de presque la moitié de la production mondiale de CO2. Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'correcte',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'fausse',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => 'La voiture est le principal pollueur en matière de particules fines. Cette affirmation est ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'correcte',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'fausse',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => 'Quels sont les frais de leasing mensuels pour une voiture de classe moyenne?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'CHF 300 à 500',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'CHF 500 à  700',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'CHF 700 à  1000',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'CHF 1000 à 1200',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => 'Environ 60% des coûts engendrés par une voiture sont "fixes" et donc indépendants de l\'utilisation effective de la voiture. Cette affirmation est ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'correcte',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'fausse',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => 'Quelle dépense liée à  une voiture est indépendante de son utilisation?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'L’assurance',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'La taxe routière',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Amortissement',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le carburant',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => 'Quelle est la marque de voiture la plus populaire de Suisse en terme de ventes? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Opel (GM)',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Toyota',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Ford',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Volkswagen',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => 'Quel est le plus grand fabricant de voiture au monde en terme de chiffre d’affaires?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Opel (GM)',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Toyota',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Ford',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Volkswagen',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => 'Chaque année, en moyenne, combien de décès sont dus à  la circulation routière?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'environ 5 par jour',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'environ 2 par jour',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'environ 1 par jour',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'environ 1 tous les deux jours ',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => 'Laquelle de ces entreprises suisses n’est pas un sous-traitant important de l’industrie automobile?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Sulzer',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Rieter',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Feintool',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Georg Fischer',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => 'AFG est une entreprise du secteur tertiaire. Cette affirmation est ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Juste',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Fausse',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'AFG conquiert de nouveaux marchés en Europe de l\'Est ainsi qu\'au Proche-Orient et en Extrême-Orient. Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Juste',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Fausse',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'La Suisse et l\'Allemagne font partie des marchés domestiques de AFG. Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Fausse',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Juste',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'Quelle industrie ne fait pas partie des clients cibles de AFG?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Industrie du papier',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Construction',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Industrie automobile',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Industrie lourde',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'L\'abréviation AFG signifie Arbonia Forster Holding AG. Cette affirmation est...',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Juste',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Fausse',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'Lors du choix d\'un site d\'implantation, le critère suivant joue un rôle mineur :',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la situation géographie',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'infrastructure',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la culture',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le climat',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'Corporate Citizenship signifie que, tout comme un citoyen, une entreprise n\'a pas seulement des droits, mais aussi des obligations envers la communauté. Elle doit se comporter de manière responsable. Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Juste',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Fausse',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'Le mot synergie implique la création de plus-value: la somme a plus de valeur que les parties prises isolément (1 + 1 = 3). Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Juste',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Fausse',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'Un(e) holding est un regroupement de divisions d\'entreprises indépendantes du point de vue économique et juridique. Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Juste',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Fausse',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'Lequel de ces domaines ne fait PAS partie des activités de AFG?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Cuisines et réfrigération',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Fenêtres et portes',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Techniques du traitement de l\'acier',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Techniques de coffrage',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'Laquelle des marques suivantes ne fait PAS partie du Groupe AFG?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Bauknecht',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Miele Cuisines',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Piatti',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'EgoKiefer',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'Le domaine Technique de chauffage et sanitaires fait partie de la division Technologie des surfaces. Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Fausse',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Juste',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'De combien de pourcent Forster, le domaine Cuisines de AFG, a-t-il diminué la consommation d\'énergie de tout son assortiment de réfrigérateurs ces quinze dernières années?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '10%',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '20%',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '50%',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '80%',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'Lequel des facteurs suivants ne fait PAS partie de l\'infrastructure lors du choix de l\'emplacement d\'un site?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'bon réseau routier',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'approvisionnement en énergie stable',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'installations de communication rapides',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'risques de change bas',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'Après que la direction de AFG a autorisé un projet pour un nouveau produit novateur, le projet en question se subdivise en 4 phases: phase de conception, phase de développement, phase de produits O et phase de production en série. Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Juste',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Fausse',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'Laquelle des divisions suivantes de AFG profite-t-elle en général en premier d\'un redressement économique?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Techniques du traitement de l\'acier',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Technologie des surfaces',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Fenêtres et portes',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Cuisines et réfrigération',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => 'Combien de pourcent des besoins en énergie sont-ils couverts en Suisse par l\'énergie nucléaire?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '10%',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '20%',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '30%',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '40%',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => 'Le Conseil fédéral considère que le remplacement des centrales nucléaires existantes et/ou la construction de nouvelles centrales est nécessaire. Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Juste',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Fausse',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => 'Laquelle des affirmations suivantes sur l\'énergie nucléaire n\'est PAS exacte ?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Les coûts de production sont bas.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'L\'énergie nucléaire est respectueuse du climat.',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'L\'énergie nucléaire produit de l\'énergie en ruban.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'La construction de centrales nucléaires est bon marché.',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => 'La radioactivité est omniprésente; de nombreuses roches, des denrées alimentaires et même les êtres humains contiennent de faibles quantités de matières radioactives. Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Juste',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Fausse',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => 'En ce qui concerne l\'énergie nucléaire, le principe de la poupée russe est important pour',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la sécurité des centrales nucléaires',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'les coûts d\'exploitation des centrales nucléaires',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le démantèlement des centrales nucléaires',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le fournisseur de constructions (la Russie)',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => 'La partie conventionnelle d\'une centrale nucléaire est pratiquement identique à celle des centrales thermiques (à charbon,  fioul et gaz). En font également partie le condenseur et la tour de refroidissement. Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Juste',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Fausse',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => 'Laquelle des centrales nucléaires suivantes pourra-t-elle rester le plus longtemps en service?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Mühleberg',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Gösgen',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Beznau 1',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Beznau 2',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => 'Lequel des pays indiqués dispose de grandes ressources d\'uranium?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'Australie',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la Russie',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le Brésil',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'Afrique du Sud',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => 'Quand le peuple suisse décidera-t-il probablement de la construction/du remplacement d\'une centrale nucléaire (référendum facultatif)?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '2012',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '2013',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '2014',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '2015',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => 'Laquelle des sources d\'énergie suivantes a-t-elle le bilan CO2 le plus mauvais lors de son utilisation?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'énergie hydraulique',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'énergie nucléaire',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'énergie éolienne',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'énergie solaire',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][11]);


$question = array(
	'de' => '@',
	'fr' => 'Lequel des éléments suivants n\'est PAS un avantage des emballages carton par rapport aux bouteilles réutilisables?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'poids réduit',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'technologie aseptique',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'matière première renouvelable',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'bonne possibilité d\'impression (étiquettes, etc.)',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => '@',
	'fr' => 'Selon la théorie climatique actuelle, le dioxyde de carbone (CO2) est enrichi dans l\'atmosphère, ce qui modifie son forçage radiatif, diminuant de la sorte la diffusion de la chaleur terrestre vers l\'univers. Les températures moyennes augmentent donc. Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Juste',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Fausse',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);


$question = array(
	'de' => '@',
	'fr' => 'Depuis sa fondation il y a plus de 125 ans, Victorinox n\'a jamais licencié de collaborateurs. Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Juste',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Fausse',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][10]);


$question = array(
	'de' => '@',
	'fr' => 'Sous quelle forme la consommation énergétique des Suisses est-elle la plus élevée (allant de la plus élevée à la moins élevée)? ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'essence ? électricité ? mazout ? gaz',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'électricité ? essence ? gaz ? mazout',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'mazout ? électricité ? gaz ? essence',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'essence ? électricité ? gaz ? mazout',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Dans quels secteurs la consommation énergétique suisse est-elle la plus élevée (allant de la plus élevée à la moins élevée)?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'transports | ménages | industrie | services',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'industrie | ménages | services | transports',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'ménages | transports | industrie | services',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'transports | industrie | ménages | services',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'La Confédération étaie l\'approvisionnement énergétique sur quatre piliers: efficience énergétique, énergies renouvelables, remplacement et construction de grandes centrales nucléaires et politique énergétique extérieure. Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Juste',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Fausse',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Lequel de ces types de centrale produit le plus d\'électricité en Suisse?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'centrales hydroélectriques',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'centrales nucléaires',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'centrales thermiques conventionnelles (charbon, fioul, gaz)',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'centrales solaires',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'L\'énergie en ruban est produite en continu et est disponible en tout temps. Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Juste',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Fausse',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'La consommation d\'électricité en Suisse est la plus élevée',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'au printemps',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'en été',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'en automne',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'en hiver',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Quel type de centrale est le plus important dans l\'UE?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'centrales hydroélectriques',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'centrales nucléaires',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'centrales thermiques conventionnelles (charbon, fioul, gaz)',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'centrales solaires',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Quelle source d\'énergie ne compte PAS parmi les Nouvelles sources renouvelables?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le vent',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le soleil',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l`eau',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la géothermie',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Sélectionnez les secteurs dans lesquels la consommation d\'électricité est la plus élevée (classification décroissante).',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'transports | ménages | industrie | services',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'industrie | ménages | services | transports',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'ménages | transports | industrie | services',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'transports | industrie | ménages | services',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Quel type de centrale produit le plus d\'énergie en ruban en Suisse?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'centrales nucléaires',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'centrales au fil de l\'eau',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'centrales au charbon',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'centrales à accumulation',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'L\'énergie en ruban est plus chère que l\'énergie de pointe. Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Juste',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Fausse',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Quel est le plus grand obstacle à l\'extension des centrales hydroélectriques en Suisse ?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'limites technologiques',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'limites économiques',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'limites écologiques',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'limites légales',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Le plus grand potentiel en termes d\'efficience énergétique se trouve dans les domaines bâtiments et mobilité, ceux-ci causant toutefois souvent une augmentation de la consommation d\'électricité. Cette affirmation est',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Juste',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Fausse',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'De combien de pourcent les ménages pourraient-ils diminuer leur consommation d\'électricité sans perte de confort?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '10%',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '20%',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '30%',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '50%',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Dans quel domaine l\'avancée technologique en est-elle le moins loin ?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le photovoltaïque',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la géothermie',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la biomasse',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l`énergie éolienne',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => 'Pour quelle source d\'énergie la collecte et le transport sont-ils le principal problème?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la géothermie',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'le photovoltaïque',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la biomasse',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'l\'énergie éolienne',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][8]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Quali sono i prossimi eredi di un deceduto? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'I suoi discendenti.'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'I suoi fratelli e sorelle come anche i genitori. '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Il coniuge sopravvissuto. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Coloro che sono citati nel testamento.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Maria ha appena perso il marito. Dal suo primo matrimonio sono nati due figli. A quanto ammonta la parte di Maria? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '1/3 '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '1/2 '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '3/4 '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'tutto'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Cosa s?intende con diseredare? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Escludere un\'erede dall\'eredità.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sottrarre ad un\' erede la porzione legittima.  '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Mettere un\'erede sulla porzione legittima. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Ritirare un testamento.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Cosa s\'intende con esecutore dell\'eredità? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Una persona di fiducia con l\'incarico di eseguire la divisione dell\'eredità. '
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Un notaio che legge il testamento di fronte agli eredi.  '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Un mediatore che placa le liti tra gli eredi. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Un impiegato del comune che liquida l\'eredità indebitata.  '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'In quale momento gli eredi hanno diritto all\'eredità? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Dopo che l\'ufficio incaricato ha emesso il certificato di successione.  '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Dopo che è stato steso l\'inventario dell\'eredità.  '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Con la morte del testatore. (colui che lascia un\'eredità) '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Con la firma del contratto ereditario.  '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Francerca vuole avvantaggiare successoriamente il marito nei confronti dei figli. Cosa deve fare? 
'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Deve convincere i figli a rinunciare all\'eredità.  '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Deve mettere i figli sulla porzione legittima.  '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Può diseredare i figli.  '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Non è possibile avvantaggiare il marito. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Come dev?essere steso un testamento per poter sostenere ogni impugnamento di quest?ultimo?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Redatto a mano su carta formato A4 e provvisto di data.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Scritto con la macchina da scrivere e firmato personalmete.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Redatto dal notaio, firmato e datato personalmente.  '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Redatto personalmente e per intero a mano, firmato e datato personalmente.  '
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Paolo è deceduto e lascia alla moglie Clara ed al figlio Matteo solo un\'eredità irrisoria. 
Quali sono le possibilità per acquisire l\'eredità? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Ogni erede può chiedere un\'inventario ufficiale.  '
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Ogni erede può chiedere la liquidazione dell\'eredità.  '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Tutti e due possono contestare di essere eredi.  '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Ognuno dei due può rinunciare all\'eredità.  '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Entro quale limite un\'erede può rinunciare all\'eredità? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Immediatamente dopo averne preso conoscenza presso l\'ufficio ereditario. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Secondo la legge Svizzera una rinuncia è solamente possibile se l\'eredità è indebitata.  '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'erede deve rinunciare entro 180 giorni dopo aver preso conoscenza dell\'eredità.  '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'erede può rinunciare fino a quando l\'eredità non è stata suddivisa tra gli eredi.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Cosa s?intende per porzione legittima? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Quella parte dell\'eredità che il defunto deve pagare come tassa di successione.  '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Parte o quota minima dell\'eredità che è dovuta agli eredi per via di legge e sulla quale il defunto non può disporre liberamente.  '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Parte dell\'eredità sulla quale il defunto può disporre liberamente. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Parte minima dell\'eredità che il defunto deve lasciare ai suoi nipoti.  '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'La successione (beni attivi e passivi) viene regolata dalla legge o tramite il volere dell\'esecutore (testamento o contratto di successione). '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Se il defunto non ha nessun ereditario l\'eredità passa alla Confederazione Svizzera.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Daniela è dell\'opinione che può ereditare dal marito dal quale si è divorziata da poco; in fin\' dei conti sono stati sposati per ben 35 anni. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Giorgio è alla fine della sua vita da single. E\' dell\'opinione che possa dare l\'eredità al suo fedele cane \'Fuffi\'. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Ogni persona che ha compiuto i 18 anni ed è capace di discernimento può stendere il proprio testamento.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Il testamento è un negozio unilaterale a causa di morte e può essere corretto, revocato o distrutto in ogni momento dal testatore (colui che stende il testamento).'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Col contratto di successione gli eredi del testatore stabiliscono tra loro che parte dell\'eredità gli spetta. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Il notaio Paolo spiega a Michela che può scegliere tra un testamento pubblico o uno redatto a mano. Un testamento orale è solo possibile in casi d\'emergenza. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Gli eredi con diritto alla porzione legittima sono i figli, i genitori e il/la coniuge rispettivamente il partner registraro ufficialmente.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Tommaso ha 17 anni ed è gravemente ammalato. Vorrebbe che dopo la sua morte il suo migliore amico Valentino ricevesse il suo motorino e lo scrive così nel testamento. La sua amica Simona gli dice che data la sua età per legge non è possibile fare un testmento.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Marco ha una figlia extraconiugale. Si trova in uno stato di parentela con questa figlia?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'No, giacchè la parentela verso la figlia avviene solamente tramite matrimonio.  '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sì, se la figlia viene riconosciuta da Marco o dal tribunale (accertamento della paternità). '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sì,  la parentela con la figlia avviene automaticamente con la nascita di quest\'ultima.  '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'No, la parentele avviene solamente con il compimento dei 18 anni.  '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Paolo e Francesca sono sposati e vivono con la Partecipazione agli acquisti (CC 196-220). Com\'è regolata la custodia e l\'usufrutto del patrimonio coniugale?
'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'I coniugi custodiscono il patrimonio coniugale insieme.  '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Ognuno custodisce il proprio patrimonio da solo.  '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Paolo come uomo si occupa del patrimonio coniugale.  '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Francesca è emancipata e così custodisce lei il patrimonio coniugale.  '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Sotto quale stato patrimoniale vive la maggioranza dei coniugi in Svizzera?  '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Partecipazione agli acquisti (CC 196-220)'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Separazione dei beni (CC 247-251)'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Comunione dei beni (CC 221-246)'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sotto nessuno stato coniugale '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'In che caso consiglierebbe ad una coppia di scegliere la comunione dei beni?  '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Se i coniugi guadagnano moltissimo.  '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Se il marito resta a casa e la moglie guadagna.  '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Se ambo i coniugi non hanno lavoro e hanno dei figli.  '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Se i coniugi sono senza figli e il sopravvivente debba ricevere possibilmente molto.'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Sandra (casalinga) e Mirko (banchiere) hanno stabilito prima del matrimonio la separazione dei beni. Sandra ora aspetta un bambino e non rientrerà così presto nel mondo del lavoro. Un amico le spiega, che la separazione dei beni non è vantaggioso per lei nel caso che Mirko chiedesse il divorzio.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Con ?aumento? s?intende la somma racimolata durante gli anni di matrimonio dai due coniugi. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Un bambino nato extraconiugalmente riceve immediatamente dopo la nascita un curatore che  veglia sui diritti del neonato (p. es. contatti col padre). '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Se un coniuge non adempie i suoi obbligi alimentari verso la famiglia il tribunale può attenere il rispettivo datore di lavoro di versare in parte la paga direttamente all\'altro coniuge. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Leo e Tina si stanno divorziando. Tina spiega a Leo, che vorrebbe dissolvere la comune dimora, per lo meno durante la durata del divorzio e loggiare presso un?amica. Leo replica che questo è contro la legge giacchè sono ancora sposati. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'A quale somma deve ammontare il giro d\'affari di un\'impresa individuale perchè debba registrarsi nel registro di commercio?  '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '50\'000.- '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '100\'000.- '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '20\'000.- '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '150\'000.- '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Quale giornale devono leggere le imprese regolarmente per rimanere informati sui cambiamenti del mondo commerciale che li circonda? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'il gazzettino ufficiale '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'il registro cantonale delle persecuzioni  '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'il giornale commerciale svizzero  '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'la gazzetta della camera di commercio svizzera '
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Cosa hanno in comune società cooperativa e società anonima? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Per la fondazione ci vuole un capitele minimo.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Ambedue costituiscono la loro personalità con la registrazione nel registro di commercio'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Ambedue sono persone giuridiche. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Ambedue rilasciano azioni.  '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Chi risponde in una società anonima per i debiti della società?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'gli azionisti '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'solo il patrimonio sociale'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'il consiglio d\'amministrazione '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'l\'ufficio di revisione'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Come si forma una società collettiva? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Tramite un contratto di società. (2 o più persone) '
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Tramite registrazione nel registro commerciale.  '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Tramite registrazione nella Gazzetta della Camera di Commercio Svizzera.  '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Non è necessaria nessuna forma particolare. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Per i debiti della società cooperativa risponde solamente il capitale della società. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Livia è dell\'opinione che il numero dei societari di una cooperativa è limitata. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Karin vuole mettersi in proprio e fonda una società anonima. Nicola è dell\'opinione che ci vogliono almenno due persone per farlo.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Societari di una cooperativa che insieme possiedono almeno il 10% del capitale cooperativo possono richiedere una revisione ordinaria del conteggio annuale tramite un?ufficio di revisione.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Solamente i societari in una società a garanzia limitata che possiedono più del 30% del capitale possono dirigere la società. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Ogni societario di una società a garanzia limitata deve partecipare alla società con almeno una quota sociale, altrimenti non può essere societario. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Chi può diventare socio in una società colletiva? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Chiunque '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Solo persone maggiorenni '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Solo persone naturali con la facoltà dell\'esercicio dei diritti civili  '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Persone giuridiche e naturali con la facoltà dell\'esercicio dei diritti civili'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Quale sono gli organi di una società anonima? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'assemblea generale, Il direttivo della società, l\'ufficio di revisione '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'ufficio di revisione, il consiglio d\'amministrazione e l\'assemblea generale '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Il direttivo, l\'assemlea generale e il consiglio d\'amministrazione  '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'assemblea generale, la revisione interna e il direttivo  '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Quanti  % del guadagno annuale devono essere rimessi nelle riserve generali di una società anonima fino a quando questa arriva al 20% del capitale azionario immesso?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '10% '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '2% '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '15%'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '5% '
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'In cosa consiste il dovere dell\'azionista? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Nel liberare (= pagare) il capitale azionario '
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Nella fedeltà verso la società '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Nel controllare che gli affari della società siano legali '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Non ha nessun dovere verso la società '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'La registrazione nel registro commerciale ha le seguenti conseguenze legali: protezione dell\'impresa, perseguibilità per concorso, obbligo alla contabilità e di conservazione dei documenti, pubblicizzazione dell\'impresa, tassabilità dell\'impresa. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'La società semplice è un contratto col quale due o più persone si riuniscono per conseguire con forze e mezzi comuni uno scopo comune. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Pietro è dell\'opinione che anche una fondazione deve registrarsi nel registro di commercio.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'La direzione principale e le direttive finali sono nella competenza del consiglio d\'amministrazione e non può essere delegata o revocata.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Le azioni sono sempre proviste col nome dell\'azionista. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'L\'imbianchino Rossi ha un\'impresa individuale. Deve ancora ad Alex per una scommessa CHF 100\'000.?. Alex è dell\'avviso che Rossi risponde anche col suo capitale privato ai debiti. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Una fondazione è un capitale che viene messo a disposizione per un determinato scopo.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Cosa s?intende per soggetto di diritto? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Una persona naturale o giuridica, cioè portatore di diritti e di doveri'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Nessun tipo di persona '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Un\'oggetto'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Una teoria giuridica'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Persone giuridiche sono persone fittive, cioè create artificialmente dall\'ordine giuridico.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'La personalità di un?individuo inizia con la nascita e termina con la morte. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Giuridicamente cosa s?intende con ?domicilio?? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Luogo dove si lavora giornalmente.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Luogo dove si dorme.  '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Luogo dove si ha la cittadinanza.  '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Luogo dove una persona si stabilisce e vive con l\'intenzione di rimanerci. '
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Lo scopo di un?associazione non dovrebbe seguire quello economico.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Cosa succede (provabilmente) se la 25enne Clara perde la capacità di discernimento?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Non è più maggiorenne. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Può continuare a firmare contratti.  '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Non è capace di discernimento e necessita un tutore.  '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'E\'svogliata. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Il datore di lavoro può fissare liberamente i termini di disdetta nel contratto di lavoro?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sì, allorquando il datore di lavoro si da un termine di disdetta più lungo. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'No'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sì'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sì, allorquando il datore di lavoro si da un termine di disdetta più corto. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Il prestatore d\'opera (lavoratore) è tenuto a prestare ore straordinarie?  '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'No, gli straordinari non sono mai da concedere.  '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sì, a richiesta del datore di lavoro ore straordinarie devono essere prestate.  '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sì, ma solo se il lavoratore è in grado di prestarle e gli vengono retribuite.  '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sì, ma solo se gli vengono retribuite per legge con un supplemento del 24 %.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Chi può emettere la convalida generale di contratti collettivi di lavoro?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Consiglio federale'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Parlamento'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Datore di lavoro '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Prestatore di lavoro (lavoratore)'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Quando un datore di lavoro può dare la disdetta ad una donna incinta?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '10 settimane prima del parto.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'In ogni momento durante la gravidanza. '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '16 settimane dopo il parto. '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'mai durante la gravidanza. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'A parte al lavoro principale è permesso di fare un lavoro parziale (part-time)? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Si'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'No'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Solo col consenso del datore di lavoro'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Al massimo il 10% del tempo lavorativo dell\'attività principale'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Quando un licenziamento ad effetto immediato (licenziamento in tronco) è giustificato?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Impiegato viene in ritardo al lavoro. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Impiegato si lamenta per il lavoro pesante. '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Impiegato viene colto in flagranti a rubare degli utensili di lavoro.'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Impiegato fa un concorso per un\'ltro posto di lavoro. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Erika ha fatto un concorso presso una grande impresa. Il posto è stato però occupato in altro modo. Erika chiede la restituzione dei documenti di candidatura. L\'impresa deve restituirle i documenti?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sì '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'No '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Solo col consenso dell\'impresario '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Erika non deve dare nessuna documentazione'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Qual\'è lo scopo di un contratto di tirocinio? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Di trasmettere all\'apprendista le capacità necessarie per poterlo assumere dopo l\'apprendistato. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Non è previsto nessuno scopo preciso. Il contratto di tirocinio è semplicemente un contratto di lavoro per apprendisti che non sono ancora maggiorenni.  '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Di formare l\'apprendista correttamente e secondo i regolamenti di formazione. '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Di formare l\'apprendista in maniera che passi l\'esame finale d\'apprendista.  '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Quale delle seguenti frasi riguardanti il contratto d\'opera è esatta? (Art. 363-379 CO)'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Nel contratto d\'opera l\'impresario è sottomesso all\'ordinatore/cliente.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Nel contratto d\'opera l\'impresario ha diritto ad un contratto di lavoro.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Tramite il contratto d\'opera l\'impresario s\'impegna ad eseguire una dovuta opera ed il cliente al pagamento di quest\'ultima.'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Nel contratto d\'opera basta la messa in opera dell\'impresario ? il risultato del lavoro non è rilevante.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Quali dele seguenti prestazioni non può essere soggetto di un contratto d\'opera?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Riparazione di un televisore'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Costruzione di un ponte ferroviario'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Produzione di un pane'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Consulenza finanziaria di un cliente bancario'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Quale dei seguenti casi riguardanti l\'adempimento personale non è corretto (consulti Art. 364,2 CO)?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Uno scultore deve eseguire la sua opera sempre personalmente giacchè sono necessarie le sue capacità personali.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Un muratore può far svolgere un lavoro di contratto d\'opera dal suo apprendista se lo supervisiona e controlla personalmente.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Un meccacico può eseguire il servizio all\'auto insieme al suo apprendista.'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Una sarta specializzata nella produzione di sofisticati abiti da ballo può fare eseguire questo lavoro da una sua collega che è specializzata nel cucire abiti su misura. '
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Per colui che ordina un\' opera è particolarmente importante, di controllare quest\'ultima subito dopo la consegna e verificarne danni o difetti. L\'impresario non è tenuto a nessun risarcimento in caso contrario. (verifichi Art. 370 CO).'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Quale delle seguenti possibilità non è a disposizione dell\'ordinatore/cliente se l\'opera è difettosa? Consulti Art. 368 CO.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Può rifiutare l\'accettezione e chiedere un risarcimento.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Può prendere in consegna l\'opera e rifiutarne qualsiasi pagamento. '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Può diminuire la somma dovuta e chiedere un risarcimento. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Può chiedere una riparazione del danno gratuitamente.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Cosa può fare l\'ordinatore di una torta per il proprio compleanno quando si accorge che il pasticcere ha iniziato troppo tardi e la torta non sarà mai e poi mai pronta in tempo per la data prestabilita? Consulti Art. 366 CO.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Se la torta arriva effettivamente in ritardo non deve pagarla.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Può tirarsi indietro dal contratto senza aspettare la data prestabilita e ordinare una torta da un altro pasticcere.'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Non può fare nulla, il contratto è valido.'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Non può fare nulla, perchè avrebbe dovuto richiamare prima il pasticcere a darsi da fare in tempo per finire la torta.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Quale punto riguardante la somma dovuta in un contratto d\'opera non è esatto? Consulti Art. 373 e 374 CO.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Se è stata pattuita una somma l\'impresario non può chiedere di più dopo aver finito l\'opera. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Se non è stato prestabilito niente sulla somma dovuta viene calcolata secondo le spese sostenute dall\'imprenditore. '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Se una offerta fatta viene superata in maniera \'sproporzionata\' (più del 10%) il cliente può tirarsi in dietro dal contratto.'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Se non è stata pattuita una somma precisa il cliente non deve pagare nulla. '
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Cosa accade se un\'opera viene distrutta o danneggiata casualmente prima della consegna p. es un quadro ordinato viene distrutto da un incendio prima che il pittore lo abbia dato al cliente? Consulti Art. 376 CO.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'impresario (quì il pittore) non può chiedere alcun denaro.  '
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'impresario può chiedere una paga. In caso di pagamenti parziali effettuati questi restano all\'impresario. '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'ordinatore/cliente deve pagare tutta la somma dovuta perchè è lui che sostiene tutto il rischio fino a consegna dell\'opera. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Non succede assolutamente nulla; il pittore deve semplicemente ridipingere il quadro. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Cosa succede se il pittore finisce il quadro in data prestabilita, il cliente promette di ritirarlo venerdì ma non lo ritira, e sabato il quadro viene distrutto da un incendio a casa del pittore? Anche quì consulti Art. 376 CO.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Non succede assolutamente nulla; il pittore deve semplicemente ridipingere il quadro. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Il pittore può chiedere tutta la somma dovuta perchè il cliente si trova in mora, cioè avrebbe dovuto ritirare il quadro già da un pezzo. '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Il pittore può tenere tutta la paga, ma solo se il cliente ha già pagato tutta la somma. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Il cliente non deve pagare per il quadro perchè distruto dalle fiamme i casa del pittore. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Se il pittore muore prima di aver terminato il quadro ordinato col lago di lugano, gli eredi devono incaricare un?altro pittore che lo finisca o gli eredi lo finiscono da sè. Consulti Art. 379 CO. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Che tipo di contratto sussiste se la studentessa Paola lavora 2 pomeriggi a settimana in un ufficio? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Kontratto di lavoro collettivo '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Mandato '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Contratto normale di lavoro'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Contratto di lavoro individuale '
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Un?impiegato è tenuto a fare gli straordinari?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'No, è solo tenuto a fare le ore stabilite nel contratto di lavoro. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sì, deve sempre farle quando il datore di lavoro lo richiede.  '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sì, ma solo se è in grado di prestarle. '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sì, ma solo se gli viene pagato un supplemento di 24 %. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Lillo da anni non è contento col suo lavoro; quando può disdire il lavoro? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'In linea generale in ogni momento a fine mese rispettando il termine di disdetta prestabilito dal contratto e dalla legge.  '
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Solo a fine mese e tenendo conto dei termini di disdetta stabiliti dalla legge.  '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'In ogni momento a fine mese tenendo conto del termine di disdetta di un mese.  '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Lillo può solo disdire se il datore di lavoro lo permette. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Il Consiglio Federale ha deciso nel 1971 come disporre sulle ore di lavoro e di riposo di medici assistenti diplomati che tra l\'altro svolgono un lavoro determinante in ospedali. In quale forma potrebbe essere stata decisa e messa in atto questa disposizione?  '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'In forma di contratto di lavoro collettivo '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'In forma di un mandato'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'In forma di un contratto normale di lavoro '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'In forma di un contratto di lavoro individuale  '
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Sara và a vivere insieme alla sua partner Laura. Dopo che lo viene a sapere il suo datore di lavoro viene licenziata con la motivazione che relazioni tra donne non sono accettabili per lui.  Come giudica la disdetta? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'La disdetta è in ordine giacchè il datore di lavoro è stato sincero.  '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'La disdetta è abusiva. Sara può richiedere un risarcimento.  '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'La disdetta è nulla. Sara può richiedere un risarcimento.  '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'La disdetta è in ordine giacchè fatta in tempo.   '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Giorgio è saldatore specializzato ed è dell\'avviso che il suo gruppo di lavoro merita un aumento di paga. Vuole organizzare uno sciopero. Il suo amico Bruno gli fa presente che si sono impegnati col contratto di lavoro collettivo a non scioperare e di conseguenza non possono farlo. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Sergio si ammala improvvisamente di una grave polmonite e già da due settimane non può più lavorare. Il suo datore di lavoro assume un nuovo impiegato e gli manda la disdetta con l\'avviso che date queste circostanze la disdetta è lecita. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Michela spavoneggia col suo sapere dicendo che un contratto di lavoro collettivo viene chiamato anche contratto tariffario ed è un contratto valido collettivamente tra sindacati dei datori di lavoro e singoli im piegati.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Fabrizio aiuta durante le vacanze universitarie suo zio a gestire un camping. A fine del primo mese chiede una paga che lo zio gli rinnega dicendo: ? non è stato fatto nessun contratto per iscritto e per tanto non devo pagarti nulla; gentile da parte tua che sei venuto ad aiutarmi di tua spontanea volontà.? Giusto o falso quello che dice lo zio?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'L\'inbianchino Tommaso sparla al bar per darsi delle arie della composizione segreta di una formula di colore del suo datore di lavoro che ha molto successo. Karin gli dice discretamente che è tenuto a tenere segrete queste informazioni del suo datore di lavoro.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Francesco fa il cameriere in un ristorante e fa presente al suo datore di lavoro che nel suo contratto ci sono diversi termini di disdetta di contratto per il lavoratore ed il datore di lavoro. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Va bene così, giacchè Francesco ha firmato il contratto in questo modo.  '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Va bene così, giacchè Francesco come lavoratore ha la durata di disdetta più corta che il suo datore di lavoro ed è così avvantaggiato.  '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Non va bene così, giacchè datore di lavoro ed impiegato hanno gli stessi termini di disdetta.  '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Non va bene così, giacchè Francesco come impiegato ha la durata di disdetta più lunga che il suo datore di lavoro ed è così svantaggiato.  '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Esther concorre per un posto in una grande azienda. Il posto però è stato già dato ad un?altra persona. Esther richiede la restituzione del suo curriculum inoltrato per il concorso.  '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'azienda non lo restituisce, il curriculum rimane il loro possesso. '
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'azienda non lo restituisce in virtù di una futura possibilità di lavoro.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'azienda non lo restituisce e agisce contro la legge perchè il curriculum rimane di Esther.  '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'azienda non lo restituisce perchè il curriculum và distrutto.  '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Rosa lavora come giornalista per una rivista di moda. A tempo parziale scrive per il Corriere del Ticino come libera collaboratrice. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Il lavoro per il Corriere del Ticino è lecito, se il datore di lavoro principale da il consenso.  '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Il lavoro per il Corriere del Ticino è lecito se Rosa non concorre con il datore di lavoro principale, si comporta con diligenza e fedeltà nei suoi confronti e non trascura il lavoro principale.   '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Un lavoro a tempo parziale a canto di un lavoro a tempo pieno non è lecito.  '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Il lavoro per il Corriere del Ticino è lecito se Rosa non concorre con il datore di lavoro principale e si comporta con diligenza e fedeltà nei suoi confronti.  '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Berta gestisce un?albergo e non è contenta con il lavoro di Giuseppe. Per tanto lo licenzia in tronco. Cosa consiglierebbe a Berta? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Il licenziamento in tronco è corretto ma deve essere motivato come segue: La fiducia tra datore di lavoro ed impiegato non sussiste più e per tanto non è più pensabile ad una continuazione della collaborazione?. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Berta deve immediatamente cessare il versamento della paga a Giuseppe e mandargli la disdetta per via raccomandata.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Il licenziamento in tronco è corretto ma deve essere motivato come segue:  Come motivo principale per la disdetta è da sottolineare la pigrizia di Giuseppe e per tanto ad continuazione della collaborazione è inpensabile ?.'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Il licenziamento in tronco non è in ordine. Berta dovrebbe disdire il contratto di lavoro a fine mese attenendosi ai termini per la disdetta del contratto e per il resto del tempo esonerarlo dal lavoro.  '
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Qual\'è lo scopo di un contratto d\'apprendista?  '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Di formare l\'apprendista per il prossimo posto di lavoro.  '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Non c\'è nessuno scopo specifico. Il contratto d\'apprendista è un semplice contratto di lavoro per persone che non sono maggiorenni. '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Di formare l\'apprendista in modo tale da essere pronto per il mondo lavorativo che lo aspetta.    '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Di formare l\'apprendisto in modo tale che passi gli esami finali.  '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Andrea per il 1. luglio ha un nuovo posto di lavoro. Giacchè con lovori temporanei riesce a guadagnare di più non si presenta al suo nuovo posto di lavoro come previsto. Il datore di lavoro arrabbiatissimo chiede un risarcimento dei danni di ¼ del previsto mensile più altri risarcimenti di danni vari.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Per sbaglio Claudio rompe la nuova friggitrice della cucina usando l\'olio sbagliato. Il datore di lavoro lo responsabilizza pienamente per l\'errore.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Giulia è incinta ed è dell\'opinione che il suo superiore adesso non può più licenziarla durante questo periodo e durante le 10 settimane dopo il parto. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Un contratto d\'apprendista necessita il consenso dell\'ufficio cantonale di lavoro che veste il ruolo d\'istanza di supervisione, di controllo e di consulenza. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Tina spiega a Luca che il periodo di prova previsto dalla legge di 3 mesi è solo valido se il suo contratto di lavoro non prevede alcun periodo di prova. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Come si definisce il mandato?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'incaricato lavora solamente per un cliente e non può prendere altri impegni durante questo incarico.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'incaricato s\'impegna di svolgere il lavoro secondo il volere e gli interesi del cliente. Può svolgere allo stesso tempo più incarichi/mandati.'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'incaricato s\'impegna di produrre un oggetto per il cliente.'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'incaricato riceve dal cliente una paga mensile e fa parte dell\'impresa del cliente.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'L\'incaricato ha diversi doveri. Quale non ne fa parte?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'incaricato deve svolgere l\'incarico secondo i desideri del cliente.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Se il cliente gli impone delle regole specifiche deve seguirle.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'incaricato deve essere a disposizione del cliente 24 ore su 24.'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'incaricato è obbligato a risarcire i danni se non svolge l\'incarico a dovere.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Per svolgere un incarico l\'incaricato può chiedere l\'aiuto di terzi. In questo senso un falegname può far svolgere dei lavori al suo apprendista. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Quali di questi doveri ha colui che dà l\'incarico? (cliente)'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Deve sorvegliare l\'icaricato continuamente.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Deve risarcire le spese che si sono create all\'incaricato per svolgere il suo incarico, p. es. Spere per fotocopie.'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Deve pagare all\'incaricato la paga sempre in anticipo. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Non può imporre all\'incaricato in che maniera deve svolgere il suo incarico.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'L\'incarico può normalmente essere disdetto dal cliente come dall\'incaricato in ogni momento. Quando non conta questa regola?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Questa regola conta sempre.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Se la disdetta avviene in un momento che per l\'incaricato o per il cliente è inopportuno. Questo è p. es. il caso se l\'avvocato si licenzia anche se il giorno dopo avrebbe un appuntamento in tribunale.'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Se la paga non è ancora stata pagata.'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Se l\'altra parte non consente. Un mandato può solamente essere disdetto se ambo le parti acconsentono.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Il mandato può terminare per vari motivi. Quale non ne fa parte? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'incaricato subisce un incidente e muore.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'icaricato ha svolto l\'incarico ed il cliente è pienamente soddisfatto.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'incaricato è a corto di soldi e va in fallimento.'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Il cliente non paga in tempo l\'onorario dovuto.'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Se l\'incaricato disdice l\'incarico \'in momento inopportuno? e per tanto ne scaturisce uno svantaggio o danno per il cliente, p.es. il cliente perde la causa perchè senza avvocato, l\'incaricato deve risarcirgli i danni causati. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Quale punto sul diritto penale non è esatto?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'La funzione principale del diritto penale è la custodia del diritto come base della nostra società.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Nella legge sono previste normalmente punizioni ben precise; ogni deliquente deve esssere immediatamente punito severamente. '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'autore del delitto viene punito solamente se ha agito consapevolmente, cioè vuol dire che possiede la capacità di capire l\'illecità della sua azione e le conseguenze che ne scaturiscono. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Le tre intenzioni della punizione sono: il ricambio (punizione) di un torto, intimorimento della colletività e influsso diretto sull\'autore del delitto stesso. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'La legge distingue tra delitto, infrazione e violazione. Per la differenziazione conta con quale pena viene punita l\'azione fatta. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Quale forma di punizione il Codice Panale Svizzero non conosce?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Mettere al bando'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Punizioni pecuniarie'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Reclusione'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Lavoro utile alla società'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Una reclusione carceraria può essere svolta in differenti maniere. Quale maniera non è prevista in Svizzera?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'La reclusione normale o continuata, dove il detenuto è in carcere 24 ore su 24. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'esternamento lavorativo, dove il detenuto durante il giorno svolge un lavoro dettato dalla prigione al di fuori del carcere. '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'La semilibertà, dove il detenuto svolge il suo abituale lavoro quatidiano; nel tempo libero e nelle ferie però è recluso in carcere. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'L\'internamento lavorativo, dove il detenuto lavora in prigione che però può lasciare per fare delle commissioni. '
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Contravvenzioni possono essere emesse con la condizionale.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Marco attacca Luca con un coltello per ucciderlo. Luca lo vede e può schivarlo all\'ultimo momento. Marco ritenta l\'attacco e Luca riesce a spingerlo per terra. Cadendo Marco si frattura un braccio. Chi verrà punito e come?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Luca ha ferito Marco è verrà punito per lesione. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Luca ha ferito Marco ma agendo per legittima difesa non verrà punito. Marco verrà condannato per tentato omicidio. '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Marco non verrà punito perchè ha già subito la punizione rompendosi il braccio. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Marco verrà punito per tentato omicidio, Luca per lesione. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Una persona può essere punita per non avere fatto nulla?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'No, si può essere puniti solamente se si ha commesso un reato. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sì, se si rimane inerti senza intervenire di dovere. Questo p.es. è il caso quando si vede per primi un incidente è non si presta il dovuto soccorso o se si scava una buca e non si copre dovutamente e qualcuno vi ci cade facendosi male. '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sì, ma solo se la legge lo prevede espressamente che si deve aiutare (p. es. Art. 128 CP: Si deve aiutare a chi si trova in una emergenza).'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'No, ognuno è libero, nessuno può essere costretto a prestare aiuto.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'André è Francese e si trasferisce in Svizzera. Nella prima settimana smaltisce i suoi rifiuti in un bosco vicino. Quando viene punito per tanto si scusa dicendo che in Francia fosse normale attuare in questo modo e di non aver saputo che quì fosse proibito. Cosa dirà ad André? Consulti Art. 21 CP.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Se veramente non lo sapeva che attuare in questa maniera fosse punibile non è punibile. Non vi sarà alcuna sanzione.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Non dipende se sapesse o non sapesse se un tale comportamento fosse punibile. Il fatto è accaduto e per tanto deve essere punito. '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Anche se non sapendo che un tale comportamente fosse punibile, verrà punito per tanto. Il suo sbaglio sulla illecità del suo comportamento avrebbe potuto essere evitato se si fosse informato anteriormente sul funzionamento dello smaltimento dei rifiuti in Svizzera. '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Essendo Francese il Codice Penale Svizzero per André non conta. Per tanto non può essere punito. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Due articoli del CP (Art. 28 e 28a CP) parlano dei Media. Cosa s?intende con ?protezione della fonte??'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Un giornalista che conosce l\'identità di una persona che gli ha fornito delle informazioni e non ne vuole svelare l\'identità, non può essere punito.'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Un giornalista deve sempre svelare la sua fonte perchè solo così delitti possono essere perseguitati con successo. Questi a loro volta hanno diritto ad un programma di pretezione. '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Un giornlista deve proteggere per via di legge la sua fonte e non può rivelarla a nessuno; sarebbe punibile se lo facesse. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Un giornalista può tacere sulla sua fonte solamente se è sicuro che questa non ha commesso alcun atto illecito contro la legge. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => '"Chiunque intenzionalmente cagiona un danno al corpo o alla salute di una persona, è punito, a querela di parte, con una pena detentiva sino a tre anni o con una pena pecuniaria." (Art. 123 CP). Cosa significa "punibile a querela di parte" (Consulti Art. 30 CP)?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'La vitima deve denunciare il fatto alla polizia o presso la procura ed esprimere secondo lei come deve essere punito il trasgressore. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Significa che colui che è stato danneggiato deve fare una querela affinchè il fatto venga seguito dalle autorità. Se questo non avviene non succede nulla. (Dove non c\'è querela, non c\'è giudice...). '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Per proteggere la vittima la polizia o la procura deve prima chiedere il permeso di poter perseguitare e risolvere il caso. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Se l\'autore di un delitto non è d\'accordo con la pena inflittagli può chiedere alla vittima di essere scagionato dalla pena. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Cosa differenzia un processo civile da uno penale?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Nel processo civile si infliggono esclusivamente pene pecuniarie mentre in quello penale si infliggono pene di reclusione. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Nel processo civile si tratta di liti tra cittadino e cittadino, nel penale vengono trattate liti tra cittadino e lo stato. '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Nel processo civile si tratta di dispute tra due cittadini, nel penale si tratta di atti perseguibili per via d\'ufficio o per diritto di querela. '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Nel processo civile lo stato non è coinvolto, nel processo penale è coinvolta la polizia. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Cosa viene regolato nel Codice Penale Giovanile?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Reati e trasgressioni che possono essere commessi solamente da giovani. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Punizioni e sanzioni che sono adattate ai giovani ed alle loro esigenze. '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Le sanzioni che vengono prese se la vittima è minorenne. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Mezzi educativi che vengono imposti ai genitori di giovani criminali. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Per quanto tempo un venditore di un\'immobile è tenuto a risarcire i danni scoperti a quest\'ultimo secondo l\'Art. 219, 3 del CO? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '1 anno '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '5 anni'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '12 anni '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '3 anni'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Cosa s?intende per riserva della proprietà? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'A pagamento di un acconto per la cosa, la cosa passa in proprietà del compratore. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'La cosa/merce non può essere restituita dopo la compra. '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'La cosa è del compratore solamente a pagamento totale della cosa. '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'La cosa appartiene sia al compratore che al venditore fino a pagamento totale effettuato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Maria vuole partire per i Caraibi ed esaudirsi il suo viaggio da sogno; per tanto fà un credito presso la banca X. Entro quale lasso di tempo dovrebbe restituire il credito seconde la legge?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'dopo 30 mesi '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'dopo 36 mesi '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'dopo 6 mesi '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'dopo 28 mesi '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Sabina tiene in custodia il cavallo da sella ?Sunshine?. La proprietarie le fà una proposta di vendita. Di che tipo di vendita si tratterebbe?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Vendita di cosa specifica '
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Vendita singola'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Vendita di cosa generica'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Vendita di animali '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Cosa s?intende con ?debiti di merce sono debiti franco partenza?? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Eventuali costi di trasporto vanno a carico del venditore. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Eventuali costi di trasporto vanno a carico del compratore. '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Eventuali costi di trasporto vanno a carico del compratore o del venditore.  '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Eventuali costi di trasporto sono da dividere in pari parti. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Karin si compra una bici usata facendo un contratto senza forma specifica. La sua amica dice che per via di legge questo non basta.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Nicola compra un loft in una vecchia zona industriale che è appena stato ristrutturato e reso abitabile. Dopo quattro anni si accorge di diverse perdite d\'acqua dai muri e dalla volta. Chiede un parere a Sandra, la sua ragazza e studentessa di diritto, che gli dice che avrebbe dovuto responsabilizzare il proprietario prima e che oramai la cosa è caduta in prescrizione.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Giovanni compra il cavallo da corsa \'fulmine\' per vari milioni e lo fà portare dall\'america in europa via nave. In alto mare la nave affonda a causa di una grave tempesta tropicale con tanto di ciurma e cavallo. Il venditore insiste sul pagamento dei 2,5 milioni per via di legge, giacchè non è stato prestabilito niente di specifico tranne il prezzo di vendita.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Paula ha sempre pagato puntualmente le sue rate del suo credito. Casualmente vince al lotto e vuole pagare subito tutti i suoi debiti. Pensa che il pagamento di tutte le rate in una volta sia più vantaggioso. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Carlo ha comprato a sua moglie una pentola a pressione nuova. Dopo tre mesi la valvola di pressione già difetta. La moglie è dell\'opinione che Carlo ha il diritto di garanzia indipendentemente dal fatto che non ha più la cedola di garanzia ma solamente la ricevuta originale.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Andrea crede di sapere che il passaggio di usufrutto e responsabilità in un contratto di vendita di un?immobile avviene già con la firma del contratto (atto notarile pubblico) e non solo al momento del ritiro delle chiavi. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Quale forme ufficiali devono essere attuate in modo che un\'atto di vendita di un?immobile sia giuridicamente svolto in forma corretta?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Atto notarile pubblico del contratto (rogito) e registrazione nel catasto '
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Atto notarile pubblico del contratto (rogito) e registrazione nel registro di commercio '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Autentificazione ufficiale del contratto di vendita e registrazione nel catasto '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Scritturalità qualificata e registrazione nel catasto '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Cosa s?intende con un contratto leasing? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'un pagamento del debito a rate '
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'un credito in contanti'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'un contratto di credito '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'un prestatore di soldi economico '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Giovanni si compra una Harley Davidson. Dopo sei mesi si accorge di problemi al motore. Cosa deve fare? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Annunciare il difetto e chiedere una riduzione del prezzo. (azione estimatoria CO 205) '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Annunciare il difetto e chiedere la risoluzione della vendita. (azione redibitoria CO 205) '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Ritirarsi dal contratto. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Annunciare il difetto e chiedere un nuovo motore. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Ci si può ritirare da un contratto di vendita stipulato correttamente? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sì, sepre ed in ogni momento. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'No, contratti stipulati correttamente sono sempre validi e vanno mantenuti. '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'In linea generale no, contratti stipulati correttamente sono validi e bisogna attenersi, ma la legge prevede anche delle eccezioni.  '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sì, basta disdire il contratto.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Quale forma necessita una premessa di contratto sulla vendita di un\'immobile?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Atto notarile pubblico'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Autentificazione ufficiale'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Scritturalità semplice'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Scritturalità qualificata '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Matilda compra il terreno dei vicini che poco tempo fà è stato spostato da zona verde a zona agricola. Due anni dopo vuole vendere con guadagno lo stesso terreno a Giuseppe che però ha delle perplessità giuridiche sulla vendita. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'La legge del credito al consumo include anche crediti che vengono emessi a persone naturali per scopi professionali o industriali. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Come credito al consumo conta anche una carta di credito o una carta clienti con l\'opzione di credito, cioè con la possibilità di pagare il saldo in rate.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Il contratto di vendita è un negozio che coinvolge sempre molte parti.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Sandro è dell\'opinione che un contratto di credito al consumo sia una specie di contratto di vendita e che di consegueza può essere fatto anche oralmente. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Colui che fà und credito al consumo e oltrepassa il suo limite di credito rinuncia inespressamente alla possibilità di potersi ritirare dal contratto entro 7 giorni. '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Cos?è una fideiussione? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Una forma di sicurezza. '
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Una riunione di cittadini di un comune. '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Un credito. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Una forma di stato. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Cosa succede se le forme vincolanti per un contratto di fideiussione non vengono rispettate dalle parti in causa? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Il contratto è nullo. '
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Nessuna conseguenza, il contratto è comunque valido.  '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Il contratto è contestabile. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Il contratto si annulla da se. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Quando termina una fideiussione? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Al più tardi dopo 1 anno. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Al più tardi dopo 20 anni per via di legge. '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Al più tardi dopo 10 anni. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Quando il debitore principale rinnega i suoi doveri di fideussore.  '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Cos?è un fideussore? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Una persona che controlla i debiti di un\'altra persona.  '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Un cittadino.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Una persona che paga i debiti di un\'altra persona in caso di mancato pagamento'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Un cittadino Svizzero. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Quando il fideussore può essere citato dal creditore per rispondere solidarmente ad un debito?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Quando le parti sono in giudizio. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Solo dopo aver sollecitato inutilmente il debitore. '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Solo dopo che il creditore ha perseguitato inutilmente il debitore. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Mai'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Quali delle seguenti offerte sono vincolanti? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '2kg di pere a Fr. 12.--/kg. '
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Offerta di catalogo '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Un offerta per posta con il ragguaglio valida fino a esaurimento dello stock? '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Offerta via internet'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][18]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Un errore essenziale è un errore che è così grave, che l\'errante non avrebbe mai fatto il contratto se avesse saputo dell\'errore. Giusto o falso? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][18]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Se la parti non hanno stabilito niente sul momento dell\'adempimento del contratto, e l\'adempimento non può avvenire immediatamente ogni parte può richieder l\'adempimento entro 30 giorni. Giusto o falso? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][18]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Nadia s?interessa per un impianto stereo e si fa fare un?offerta per iscritto. Per quanto tempo è valida questa offerta?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '3 mesi '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '2-4 giorni '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => '1 mesi '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'max. 1 giorno '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][18]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Di lesione si parla allor?quando tra la prestazione e la retribuzione sussiste una  evidente sproporzione. Giusto o falso? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][18]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Il signor Lurati noleggia nelle vacanze un camper. Per quale motivo viene a crearsi un?obbligazione?  '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'per contratto d\'affitto '
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'per contratto leasing  '
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'per atto illecito '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'per indebito arricchimento '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][18]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Nullità di un contratto significa che il contratto non è venuto a crearsi. Giusto o falso? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][18]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Un contratto è oppugnabile allor?quando il contratto è stato fatto ma una parte però si oppone al contratto entro un termine stabilito. Giusto o falso? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][18]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'La legge prevede due motivi per i quali viene a crearsi un contratto. Giusto o falso?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][18]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'In quale di questi esempi non si tratta di un prodotto nel senso della legge sulla responsabilita dei prodotti (Art. 3)?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Elettricità, che viene erogata dalla centrale elettrica.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Un telefonino che è stato comprato in un negozio specializzato.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Una lattuga del campo del contadino a fianco.'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'La lattuga che viene comprata già lavata, tagliata ed imballata bella e pronta dal rivenditore di generi alimentari. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'In quali di questi esempi non si tratta di un produttore nel senso della legge sulla responsabilità dei prodotti (confronta Art. 2)?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Una ditta che fornisce pneumatici per auto.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'La ditta \'HotPen\', che compra penne in Cina e le etichetta con la scritta \'HotPen\'.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'La ditta che ha importato giocattoli dalla Cina ma non sa più da quale ditta. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'La ditta che voleva distruggere una partita di sci per errori di produzione, i quali però sono stati rubati prima di averlo potuto fare.'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Il signor Bianchi è un accanito hobbista e costruisce un automobile in legno a quattro ruote senza motore. In un momento di assenza del signor Bianchi il suo vicino vede la macchina e vuole provarla. Durante la corsa si svita un asse ed il vicino si rompe una gamba cadendo. Il signor Bianchi è tenuto ora a risarcire i costi medici del suo vicino per l?accaduto (Art. 5)?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sì, perchè ha costruito da se la macchina con le proprie mani. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'No, perchè non ha messo in circolazione il prodotto (la macchina). Bianchi voleva usare la macchina solo per se stesso e non l\'ha venduta al vicino. '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sì, perchè avrebbe dovuto nascondere la macchina alla vista di estranei. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'No, perchè non sapeva che la macchina era difettosa. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Il signor Rossi ha avuto un incidente di sci nel 2010 (frattura di una gamba) conseguenza di un attacco difettoso di un conosciuto produttore. Quando decadono (o vanno in prescrizione) le sue pretese verso il produttore (Art. 9)?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Dopo 1 anno, cioè nel 2011.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Dopo 3 anni, cioè nel 2013.'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Dopo 5 anni, cioè nel 2015.'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Dopo 10 anni, cioè nel 2020.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);

$question = array(
	'de' => '@',
	'fr' => '@',
	'it' => 'Il signor Tomba provoca un incidente di sci nel 2002 sbattendo contro un altro sciatore. Si assume la colpa perchè convinto di essere andato troppo veloce. Solo dopo otto anni, cioè nel 2010, viene a sapere che il produtore degli attacchi proprio in quell?anno ha prodotto molti attacchi difettosi e che il suo incidente provabilmente è stato causato proprio da uno di questi attacchi difettosi. Le pretese del signor Tomba verso il produttore sono decadute (prescritte)? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'Sì, perchè Art. 9 della legge sulla responsabilità dei prodotti prevede la prescrizione dopo tre anni. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => '@',
			'it' => 'No, perchè il signor Tomba venendo solamente ora a conoscenza del difetto del produttore le sue pretese non sono ancora andate in prescrizione. Lo saranno solamente nel 2013 (Art. 9 ).'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);

// END QUESTIONS
		
	// code generated from import END
	
	// manually added from Wattenhofer START
	
	$question = array(
		'de' => 'Von allen Erwerbstätigen in der Schweiz arbeitet welcher Anteil im Gesundheitswesen:',
		'fr' => 'Quelle partie de la population active suisse travaille dans le secteur de la santé?',
		'it' => 'Quante persone attive in Svizzera lavorano nell’ambito della salute?'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'jeder Fünfte',
				'fr' => 'un actif sur cinq',
				'it' => 'un attivo su cinque',
			),
		),
		1 => array(
			'answer' => array(
				'de' => 'jeder Dritte',
				'fr' => 'un actif sur trois',
				'it' => 'un attivo su tre',
			),
		),
		2 => array(
			'answer' => array(
				'de' => 'jeder Neunte',
				'fr' => 'un actif sur neuf',
				'it' => 'un attivo su nove',
			),
			'correct' => 'on'
		),
		3 => array(
			'answer' => array(
				'de' => 'jeder Zwölfte',
				'fr' => 'un actif sur douze',
				'it' => 'un attivo su dodici',
			),
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Welches Land liegt bezogen auf den BIP-Anteil der Gesundheitskosten auf dem ersten Platz?',
		'fr' => 'Quel est le pays dont la quote-part des coûts de santé au PIB occupe la première place?',
		'it' => 'Qual è il paese che dedica la parte maggiore del Pil in favore della salute?'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'CH',
				'fr' => 'CH',
				'it' => 'CH',
			),
		),
		1 => array(
			'answer' => array(
				'de' => 'USA',
				'fr' => 'USA',
				'it' => 'USA',
			),
			'correct' => 'on'
		),
		2 => array(
			'answer' => array(
				'de' => 'GB',
				'fr' => 'GB',
				'it' => 'GB',
			),
		),
		3 => array(
			'answer' => array(
				'de' => 'D',
				'fr' => 'D',
				'it' => 'D',
			),
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Seit 1996 haben die Gesundheitsausgaben in der Schweiz um über 60% zugenommen. Diese Aussage ist',
		'fr' => 'Depuis 1996, les dépenses engendrées par la santé ont augmenté  de plus de 60% en Suisse. Cette affirmation est',
		'it' => 'Dal 1996 i costi della salute sono aumentati in Svizzera di oltre il 60%. Questa affermazione è'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'richtig',
				'fr' => 'juste',
				'it' => 'giusta',
			),
			'correct' => 'on'
		),
		1 => array(
			'answer' => array(
				'de' => 'falsch',
				'fr' => 'fausse',
				'it' => 'sbagliata',
			),
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);

	$question = array(
		'de' => 'Der grösste Teil der Gesundheitskosten fällt an für:',
		'fr' => 'En Suisse, la plus grosse partie des coûts est occasionnée par:',
		'it' => 'La maggior parte dei costi della salute è destinata a:'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'Stationäre Behandlung in Spitälern',
				'fr' => 'Les traitements hospitaliers stationnaires',
				'it' => 'Degenza ospedaliera'
			),
			'correct' => 'on'
		),
		1 => array(
			'answer' => array(
				'de' => 'Ambulante Behandlung in Spitälern',
				'fr' => 'Les traitements hospitaliers ambulants',
				'it' => 'Trattamento ospedaliero ambulatoriale'
			),
		),
		2 => array(
			'answer' => array(
				'de' => 'Ausgaben für Medikamente',
				'fr' => 'Les dépenses pour les médicaments',
				'it' => 'Medicamenti'
			),
		),
		3 => array(
			'answer' => array(
				'de' => 'Ausgaben für Prävention',
				'fr' => 'Les dépenses pour la prévention',
				'it' => 'Spese per la prevenzione'
			),
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);

	$question = array(
		'de' => 'In der Schweiz beträgt die Lebenserwartung bei guter Gesundheit zur Zeit:',
		'fr' => 'En Suisse, l’espérance de vie dans un bon état de santé est actuellement de:',
		'it' => 'In Svizzera la speranza di vita in buona salute è di:'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => '65 Jahre',
				'fr' => '65 ans',
				'it' => '65 anni'
			),
		),
		1 => array(
			'answer' => array(
				'de' => '70 Jahre',
				'fr' => '70 ans',
				'it' => '70 anni'
			),
		),
		2 => array(
			'answer' => array(
				'de' => '75 Jahre',
				'fr' => '75 ans',
				'it' => '75 anni'
			),
			'correct' => 'on'
		),
		3 => array(
			'answer' => array(
				'de' => '80 Jahre',
				'fr' => '80 ans',
				'it' => '80 anni'
			),
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Der Kontrahierungszwang besagt, dass jede Krankenkasse mit jedem zugelassenen Arzt einen Leistungsvertrag einzugehen hat. Diese Aussage ist',
		'fr' => 'L’obligation de contracter signifie que tous les assureurs-maladie doivent conclure un contrat de prestations avec tout médecin admis. Cette affirmation est',
		'it' => 'Obbligo assicurativo significa che ogni assicuratore deve concludere un contratto per prestazioni di servizio con tutti i medici ammessi. Questa affermazione è:'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'richtig',
				'fr' => 'juste',
				'it' => 'corretta'
			),
			'correct' => 'on'
		),
		1 => array(
			'answer' => array(
				'de' => 'falsch',
				'fr' => 'fausse',
				'it' => 'sbagliata'
			),
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Jeder Einwohner der Schweiz ist gesetzlich verpflichtet, eine Grundversicherung abzuschliessen. Diese Aussage ist',
		'fr' => 'Chaque résident de la Suisse est obligé de souscrire une assurance santé. Cette affirmation est',
		'it' => 'Ogni persona domiciliata in Svizzera è obbligata a concludere un contratto d’assicurazione in caso di malattia, questa affermazione è'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'richtig',
				'fr' => 'juste',
				'it' => 'giusta'
			),
			'correct' => 'on'
		),
		1 => array(
			'answer' => array(
				'de' => 'falsch',
				'fr' => 'fausse',
				'it' => 'sbagliata'
			),
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Die Prämien für die Grundversicherungen sind für Männer und Frauen, für Jung und Alt und je nach Wohnort unterschiedlich. Diese Aussage ist:',
		'fr' => 'Les primes de l’assurance de base sont différentes selon qu’il s’agit d’un homme ou d’une femme, d’un jeune ou d’une personne âgée, et selon le domicile. Cette affirmation est:',
		'it' => 'I premi dell’assicurazione di base sono diversi a seconda che si tratti di un uomo o di una donna, di giovane o di persona anziana. Questa affermazione è:'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'richtig',
				'fr' => 'juste',
				'it' => 'giusta'
			),
		),
		1 => array(
			'answer' => array(
				'de' => 'falsch',
				'fr' => 'fausse',
				'it' => 'sbagliata'
			),
			'correct' => 'on'
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Bei uns ist jeder Einwohner obligatorisch für die Behandlungskosten bei Krankheit versichert. Diese Aussage ist:',
		'fr' => 'En Suisse, tout habitant est obligatoirement assuré pour les frais de traitement en cas de maladie. Cette affirmation est:',
		'it' => 'In Svizzera, ogni residente è assicurato obbligatoriamente contro i costi dei trattamenti in caso di malattia'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'richtig',
				'fr' => 'juste',
				'it' => 'giusto'
			),
			'correct' => 'on'
		),
		1 => array(
			'answer' => array(
				'de' => 'falsch',
				'fr' => 'fausse',
				'it' => 'sbagliato'
			),
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'In der Schweiz gibt es keine staatliche Krankenkasse. Diese Aussage ist:',
		'fr' => 'En Suisse, il n’y a pas de caisse-maladie étatique. Cette affirmation est:',
		'it' => 'In Svizzera non esiste una cassa malati pubblica. Questa affermazione è'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'richtig',
				'fr' => 'juste',
				'it' => 'giusta'
			),
			'correct' => 'on'
		),
		1 => array(
			'answer' => array(
				'de' => 'falsch',
				'fr' => 'fausse',
				'it' => 'sbagliata'
			),
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Krankenkassen können sich weigern, besondere Risikogruppen (z.B. Alte und chronisch Kranke) in die Grundversicherung aufzunehmen. Diese Aussage ist:',
		'fr' => 'Les caisses-maladie peuvent refuser d’assurer certains groupes à risques (par exemple personnes âgées et malades chroniques). Cette affirmation est:',
		'it' => 'Casse malati possono rifiutare la copertura di base a persone o gruppi di persone (anziani, malati cronici). Questa affermazione è:'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'richtig',
				'fr' => 'juste',
				'it' => 'giusta'
			),
		),
		1 => array(
			'answer' => array(
				'de' => 'falsch',
				'fr' => 'fausse',
				'it' => 'sbagliata'
			),
			'correct' => 'on'
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Krankenkassen können sich weigern, besondere Risikogruppen (z.B. Alte und chronisch Kranke) in die Zusatzversicherung aufzunehmen. Diese Aussage ist:',
		'fr' => 'Les caisses-maladie peuvent refuser d’assurer en complémentaire certains groupes à risques (par exemple personnes âgées, malades chroniques). Cette affirmation est:',
		'it' => 'Le casse malati possono rifiutare di assicurare le prestazioni complementari a certi pazienti a rischio (anziani, malati cronici). Questa affermazione è:'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'richtig',
				'fr' => 'juste',
				'it' => 'giusta'
			),
			'correct' => 'on'
		),
		1 => array(
			'answer' => array(
				'de' => 'falsch',
				'fr' => 'fausse',
				'it' => 'sbagliata'
			),
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Die Kankenversicherer sind frei im Festlegen der Prämien. Diese Aussage ist:',
		'fr' => 'Les assureurs-maladie sont libres de fixer les primes comme ils l’entendent. Cette affirmation est:',
		'it' => 'Gli assicuratori malattia sono liberi di fissare i premi come lo desiderano. Questa affermazione è:'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'richtig',
				'fr' => 'juste',
				'it' => 'giusta'
			),
		),
		1 => array(
			'answer' => array(
				'de' => 'falsch',
				'fr' => 'fausse',
				'it' => 'sbagliata'
			),
			'correct' => 'on'
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Die Grundversicherung wird über Lohnprozente oder Steuern finanziert. Diese Aussage ist',
		'fr' => 'L’assurance de base est financée par des pourcent salariaux ou les impôts.
Cette affirmation est:',
		'it' => 'L’assicurazione di base è finanziata da una percentuale sul salario o dalle imposte. Questa affermazione è:'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'richtig',
				'fr' => 'juste',
				'it' => 'giusta'
			),
		),
		1 => array(
			'answer' => array(
				'de' => 'falsch',
				'fr' => 'fausse',
				'it' => 'sbagliata'
			),
			'correct' => 'on'
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Die dramatische Steigerung der Gesundheitskosten ist vor allem auf Preiserhöhungen zurückzuführen. Diese Aussage ist',
		'fr' => 'L’explosion des coûts de la santé est principalement due à l’augmentation des prix. Cette affirmation est',
		'it' => 'L’esplosione dei costi della salute è principalmente causata dall’aumento dei prezzi. Questa affermazione è:'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'richtig',
				'fr' => 'juste',
				'it' => 'giusta'
			),
		),
		1 => array(
			'answer' => array(
				'de' => 'falsch',
				'fr' => 'fausse',
				'it' => 'sbagliata'
			),
			'correct' => 'on'
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Die dramatische Steigerung der Gesundheitskosten ist vor allem auf Mengensteigerungen zurückzuführen. Diese Aussage ist',
		'fr' => 'L’explosion des coûts de la santé est principalement due à l’augmentation des prestations utilisées. Cette affirmation est',
		'it' => 'L’esplosione dei costi della salute è dovuta essenzialmente all’aumento delle prestazioni fornite. Questa affermazione è:'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'richtig',
				'fr' => 'juste',
				'it' => 'giusta'
			),
			'correct' => 'on'
		),
		1 => array(
			'answer' => array(
				'de' => 'falsch',
				'fr' => 'fausse',
				'it' => 'sbagliata'
			),
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Krankenkassen können sich weigern, mit allzu teuren Ärzten Leistungsverträge einzugehen. Diese Aussage ist',
		'fr' => 'Les caisses-maladie peuvent refuser de conclure un contrat de prestations avec des médecins qui sont trop «chers». Cette affirmation est',
		'it' => 'Le casse malati possono rifiutare di concludere un contratto di prestazioni con medici troppo cari. Questa affermazione è:'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'richtig',
				'fr' => 'juste',
				'it' => 'giusta'
			),
		),
		1 => array(
			'answer' => array(
				'de' => 'falsch',
				'fr' => 'fausse',
				'it' => 'sbagliata'
			),
			'correct' => 'on'
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Der Staat als Akteur im Gesundheitswesen nimmt eine besondere Rolle ein, denn er ist sowohl Gesetzgeber als auchin vielen Fällen Leistungserbringer. Diese Aussage ist',
		'fr' => 'L’État en tant qu’acteur du système de santé joue un rôle particulier, car il est à la fois législateur et souvent prestataire. Cette affirmation est',
		'it' => 'Lo Stato, quale attore del sistema sanitario, ha un ruolo particolare in quanto è allo stesso tempo legislatore e spesso fornitore di prestazioni. Questa affermazione è:'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'richtig',
				'fr' => 'juste',
				'it' => 'giusta'
			),
			'correct' => 'on'
		),
		1 => array(
			'answer' => array(
				'de' => 'falsch',
				'fr' => 'fausse',
				'it' => 'sbagliata'
			),
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Eine der folgenden Aufgaben ist KEINE der Krankenversicherer. Welche?',
		'fr' => 'Les assureurs-maladie remplissent certaines tâches. Laquelle n’en fait PAS partie?',
		'it' => 'Gli assicuratori malattia adempiono a certi compiti. Quale dei seguenti ne è scluso?'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'Sie übernehmen das Prämieninkasso und stellen ihren Kunden entsprechende Versicherungsdokumente aus.',
				'fr' => 'Ils encaissent les primes et délivrent les documents d’assurance nécessaires',
				'it' => 'Incassano i premi e gestiscono i documenti necessari'
			),
		),
		1 => array(
			'answer' => array(
				'de' => 'Sie erstellen Kostengutsprachen an Heilanstalten.',
				'fr' => 'Ils établissent des attestations de prise en charge pour les maisons de santé',
				'it' => 'Stabiliscono le garanzie di presa a carico dei costi delle case di cura'
			),
		),
		2 => array(
			'answer' => array(
				'de' => 'Sie erfassen systematisch alle Vorgänge für die zentrale Statistik der Gesundheitsdaten.',
				'fr' => 'Ils saisissent systématiquement tous les processus pour la statistique centrale des données de santé',
				'it' => 'Acquisiscono sistematicamente tutte le informazioni per la statistica centrale dei dati sulla salute'
			),
		),
		3 => array(
			'answer' => array(
				'de' => 'Sie betreiben eigene Spitäler und Arztpraxen, um die Versicherten günstiger zu behandeln.',
				'fr' => 'Ils exploitent des hôpitaux et des cabinets de médecin pour traiter les assurés à meilleur compte',
				'it' => 'Gestiscono ospedali e studi medici per il trattamento dei pazienti a minor costo'
			),
			'correct' => 'on'
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Die Aufsicht über die Versicherer, welche die Grundversicherung anbieten, wird ausgeübt vom',
		'fr' => 'La surveillance des assureurs-maladie de base est effectuée par',
		“it=>'La sorveglianza degli assicuratori di base è effettuata da'  
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'Bundesamt für Gesundheit (BAG)',
				'fr' => 'l’Office fédéral de la santé (OFS)',
				'it' => 'L’ufficio federale della salute'
			),
			'correct' => 'on'
		),
		1 => array(
			'answer' => array(
				'de' => 'Bundesamt für Privatversicherungen (BPV)',
				'fr' => 'l’Office fédéral des assurances privées (OFAP)',
				'it' => 'L’ufficio federale degli assicuratori privati'
			),
		),
		2 => array(
			'answer' => array(
				'de' => 'Bundesamt für Versicherungsaufsicht (BVA)',
				'fr' => 'l’Office fédéral de la surveillance des assurances (OFSA)',
				'it' => 'L’ufficio federale per la sorveglianza delle assicurazioni'
			),
		),
		3 => array(
			'answer' => array(
				'de' => 'Bundesamt für  Grundversicherung (BGV)',
				'fr' => 'l’Office fédéral de l’assurance de base (OFAB)',
				'it' => 'L’ufficio federale dell’assicurazione di base' 
			),
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Welche Aufgabe gehört NICHT in das Gebiet des Bundesamtes für Gesundheit (BAG)?',
		'fr' => 'Quelle tâche ne fait PAS partie des attributions de l’Office fédéral de la santé (OFS)?',
		'it' => 'Quale non è fra i compiti dell’Ufficio federale della sanità (UFS)?'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'Genehmigung der Prämien der Grundversicherung',
				'fr' => 'Approbation des primes de la caisse-maladie de base',
				'it' => 'Approvazione dei premi di cassa malati'
			),
		),
		1 => array(
			'answer' => array(
				'de' => 'Genehmigung der Prämien der Zusatzversicherung',
				'fr' => 'Approbation des primes de la caisse-maladie complémentaire',
				'it' => 'Approvazione dei premi delle prestazioni complementari'
			),
			'correct' => 'on'
		),
		2 => array(
			'answer' => array(
				'de' => 'Finanzielle Überwachung der Krankenversicherer',
				'fr' => 'Surveillance financière des assureurs-maladie',
				'it' => 'Sorveglianza economica degli assicuratori malattia'
			),
		),
		3 => array(
			'answer' => array(
				'de' => 'Sicherstellung einer einheitliche KVG-Anwendung',
				'fr' => 'Assurance de l’application uniforme de la LAMal',
				'it' => 'Garantire l’applicazione corretta della LAMAL'
			),
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Welches ist KEINE Aufgabe von santésuisse?',
		'fr' => 'Santésuisse assume certaines tâches. Laquelle n’en fait PAS partie?',
		'it' => 'Santésuisse si assume certi compiti; quale dei seguenti non è compreso?'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'führt Tarif- und Vertragsverhandlungen',
				'fr' => 'Mène des négociations en matière de tarifs et de contrats',
				'it' => 'Gestire negoziati in materia di tariffe e contratti'
			),
		),
		1 => array(
			'answer' => array(
				'de' => 'überwacht die Wirtschaftlichkeit der Behandlungen',
				'fr' => 'Surveille l’économicité des traitements',
				'it' => 'Sorvegliare l’economicità dei trattamenti'
			),
		),
		2 => array(
			'answer' => array(
				'de' => 'nimmt Einfluss	auf Gesundheitspolitik',
				'fr' => 'Influence la politique de santé',
				'it' => 'Influenzare la politica sanitaria'
			),
		),
		3 => array(
			'answer' => array(
				'de' => 'genehmigt die Prämien ihrer Mitglieder',
				'fr' => 'Approuve les primes de ses membres',
				'it' => 'Approvare i premi dei suoi membri'
			),
			'correct' => 'on'
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Welche Eigenschaft muss eine Leistung in der Grundversicherung NICHT aufweisen?',
		'fr' => 'Quelle caractéristique une prestation de l’assurance de base ne doit-elle pas remplir?',
		'it' => 'Quale caratteristica non deve avere una prestazione di base di un’assicurazione malattia?'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'Praktisch',
				'fr' => 'Pratique',
				'it' => 'Pratica'
			),
			'correct' => 'on'
		),
		1 => array(
			'answer' => array(
				'de' => 'Wirtschaftlich',
				'fr' => 'Economique',
				'it' => 'Economica'
			),
		),
		2 => array(
			'answer' => array(
				'de' => 'Zweckmässig',
				'fr' => 'Adéquate',
				'it' => 'Adeguata'
			),
		),
		3 => array(
			'answer' => array(
				'de' => 'Wirksam',
				'fr' => 'Efficace',
				'it' => 'Efficace'
			),
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Welches ist KEIN Bestanteil der Kostenbeteiligung der Versicherten gemäss KVG?',
		'fr' => 'Les assurés doivent participer aux frais. Quels frais n’en font PAS partie?',
		'it' => 'Gli assicuratori devono partecipare alle spese. Quali spese non devono assumere?'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'Die Franchise',
				'fr' => 'La franchise',
				'it' => 'La franchigia'
			),
		),
		1 => array(
			'answer' => array(
				'de' => '10% der die Franchise übersteigenden Kosten',
				'fr' => '10% des coûts dépassant la franchise',
				'it' => 'Il 10% dei costi che superano la franchigia '
			),
		),
		2 => array(
			'answer' => array(
				'de' => 'Die Selbstbeteiligung bei Spitalaufenthalt',
				'fr' => 'La participation en cas d’hospitalisation',
				'it' => 'La partecipazione in caso di ricovero'
			),
		),
		3 => array(
			'answer' => array(
				'de' => 'Die Behandlungskosten Zuhause',
				'fr' => 'Les coûts de traitements à domicile',
				'it' => 'I costi per le cure a domicilio'
			),
			'correct' => 'on'
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Die Tatsache, dass Aufgrund ihres Informationsvorsprungs gegenüber den Patienten viele Leistungserbringer im Gesundheitswesen Art und Umfang der Leistungen massgeblich selbst bestimmen können, bezeichnen wir als:',
		'fr' => 'Le fait que bien des prestataires aient une bonne longueur d’avance par rapport aux patients et qu’ils puissent de ce fait déterminer eux-mêmes la manière et l’étendue des prestations s’appelle:',
		'it' => 'Il fatto che parecchi prestatori possano contare su una certa durata del contratto e quindi determinare loro stessi il modo e l’estensione della copertura si chiama'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'Angebotsinduzierte Nachfrage',
				'fr' => 'La demande induite par l’offre',
				'it' => 'Domanda condizionata dall’offerta'
			),
			'correct' => 'on'
		),
		1 => array(
			'answer' => array(
				'de' => 'Nachfrageinduziertes Angebot',
				'fr' => 'L’offre induite par la demande',
				'it' => 'Offerta condizionata dalla domanda'
			),
		),
		2 => array(
			'answer' => array(
				'de' => 'Fremdbestimmte Nachfrage',
				'fr' => 'La demande induite par un tiers',
				'it' => 'Domanda condizionata da terzi'
			),
		),
		3 => array(
			'answer' => array(
				'de' => 'Gesundheitsgetriebenes Angebot',
				'fr' => 'L’offre stimulée par la santé',
				'it' => 'Offerta stimolata dalla salute'
			),
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => '„Kopfprämie“ bedeutet: Es gibt keine risikogerechten Prämien in der Grundversicherung. Diese Aussage ist',
		'fr' => '«Cotisation par tête» signifie qu’il n’y a pas de primes de risque dans l’assurance de base. Cette affirmation est:',
		'it' => 'Premi individualizzati significa che non ci sono premi a rischio nell’assicurazione di base'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'richtig',
				'fr' => 'juste',
				'it' => 'giusto'
			),
			'correct' => 'on'
		),
		1 => array(
			'answer' => array(
				'de' => 'falsch',
				'fr' => 'fausse',
				'it' => 'sbagliato'
			),
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	$question = array(
		'de' => 'Der Wettbewerb unter den Grundversicherern erfolgt über freiwillige Zusatzleistungen. Diese Aussage ist',
		'fr' => 'La concurrence entre assureurs-maladie s’établit grâce à des prestations complémentaires facultatives. Cette affirmation est:',
		'it' => 'La concorrenza tra le casse malati avviene grazie alle prestazioni complementari facoltative. Questa affermazione è:'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'richtig',
				'fr' => 'juste',
				'it' => 'giusta'
			),
		),
		1 => array(
			'answer' => array(
				'de' => 'falsch',
				'fr' => 'fausse',
				'it' => 'sbagliata'
			),
			'correct' => 'on'
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][13]);
	
	// manually added from Wattenhofer END
  
  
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
	$file_fr = array('name' => '71_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][1],
		$file_de,
		$file_fr,
		null);
		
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
	$file_fr = array('name' => '79_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][4],
		$file_de,
		$file_fr,
		null);
		
	// Wohin mit den radioaktiven Abfällen?
	$file_de = array('name' => '94_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][6],
		$file_de,
		null,
		null);
		
	// Marktstrategie,Unternehmensstruktur der AFG
	$file_de = array('name' => '147_sponsorenbild.jpg', 'type' => 'image/jpeg');
	$file_fr = array('name' => '160_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][7],
		$file_de,
		$file_fr,
		null);
	
	// Strom und Energie
	$file_de = array('name' => '150_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][8],
		$file_de,
		null,
		null);
	
	// Nachhaltigkeit
	$file_de = array('name' => '149_sponsorenbild.png', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][9],
		$file_de,
		array('name' => '149_sponsorenbild.png', 'type' => 'image/jpeg'),
		null);
		
	// Victorinox: Vom Soldatenmesser zur Weltmarke
	$file_de = array('name' => '148_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][10],
		$file_de,
		null,
		null);
		
	// Kernenergie
	$file_de = array('name' => '151_sponsorenbild.jpg', 'type' => 'image/jpeg');
	$file_fr = array('name' => '161_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][11],
		$file_de,
		$file_fr,
		null);
		
	// Budget, Ersparnis, Investition
	$file_fr = array('name' => '73_sponsorenbild.jpg', 'type' => 'image/jpeg');
	populate_category_image($topic_ids[2]['subs'][12],
		null,
		$file_fr,
		null);
    
  // Gesundheitswesen
	$file_de = array('name' => '75_sponsorenbild.jpg', 'type' => 'image/jpeg');
	$file_fr = array('name' => '75_sponsorenbild.jpg', 'type' => 'image/jpeg');
	$file_it = array('name' => '75_sponsorenbild.jpg', 'type' => 'image/jpeg');
  populate_category_image($topic_ids[2]['subs'][13],
		$file_de,
		$file_fr,
		$file_it);
		
	_log('populating category images: DONE');
}

