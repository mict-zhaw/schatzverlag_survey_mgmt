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
    'label' => __('Difficulty Levels' , 'survey_mgmt'),
    'labels' => array(
        'name' => __('Difficulty Levels' , 'survey_mgmt'),
        'singular_name' => __('Difficulty Level', 'survey_mgmt'),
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



function populate_sublevel($name, $taxonomy, $description, $slug, $parent)	{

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
$term_it = htmlspecialchars(stripslashes('@'), ENT_NOQUOTES);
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
$term_it = htmlspecialchars(stripslashes('@'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[2]['subs'][1] = populate_sublevel('Wirtschaftliche Landesversorgung', $survey->taxonomy_question_topics, '', 'wirtschaftliche-landesversorgung', $topic_ids[2]['id']);
$term_de = htmlspecialchars(stripslashes('Wirtschaftliche Landesversorgung'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('L\'approvisionnement économique du pays'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('@'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[2]['subs'][2] = populate_sublevel('Die Versicherungen', $survey->taxonomy_question_topics, '', 'die-versicherungen', $topic_ids[2]['id']);
$term_de = htmlspecialchars(stripslashes('Die Versicherungen'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Les assurances'), ENT_NOQUOTES);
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

$topic_ids[2]['subs'][4] = populate_sublevel('Pensionskassen', $survey->taxonomy_question_topics, '', 'pensionskassen', $topic_ids[2]['id']);
$term_de = htmlspecialchars(stripslashes('Pensionskassen'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Les caisses de pension'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('@'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[2]['subs'][5] = populate_sublevel('Wirtschaftsfaktor Auto', $survey->taxonomy_question_topics, '', 'wirtschaftsfaktor-auto', $topic_ids[2]['id']);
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
$term_fr = htmlspecialchars(stripslashes('@'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('@'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[2]['subs'][7] = populate_sublevel('Marktstrategie,Unternehmensstruktur der AFG', $survey->taxonomy_question_topics, '', 'marktstrategieunternehmensstruktur-der-afg', $topic_ids[2]['id']);
$term_de = htmlspecialchars(stripslashes('Marktstrategie,Unternehmensstruktur der AFG'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Stratégie de marché et structure de l`entreprise AFG'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('@'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[2]['subs'][8] = populate_sublevel('Strom und Energie', $survey->taxonomy_question_topics, '', 'strom-und-energie', $topic_ids[2]['id']);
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
$term_it = htmlspecialchars(stripslashes('@'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[2]['subs'][10] = populate_sublevel('Victorinox: Vom Soldatenmesser zur Weltmarke', $survey->taxonomy_question_topics, '', 'victorinox-vom-soldatenmesser-zur-weltmarke', $topic_ids[2]['id']);
$term_de = htmlspecialchars(stripslashes('Victorinox: Vom Soldatenmesser zur Weltmarke'), ENT_NOQUOTES);
$term_fr = htmlspecialchars(stripslashes('Victorinox: Du couteau d`armée suisse à une diversification globale de l`entreprise'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('@'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);

$topic_ids[2]['subs'][11] = populate_sublevel('Kernenergie', $survey->taxonomy_question_topics, '', 'kernenergie', $topic_ids[2]['id']);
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
$term_fr = htmlspecialchars(stripslashes('Budget, épargne, investissement'), ENT_NOQUOTES);
$term_it = htmlspecialchars(stripslashes('@'), ENT_NOQUOTES);
$option[$term_de] = array(
	'de' => $term_de,
	'fr' => $term_fr,
	'it' => $term_it
);
update_option('qtranslate_term_name', $option);

// END CATEGORIES			

	// code generated from import END
	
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
	'de' => 'Alle Gesetzgebungsvorhaben auf  Bundesebene werden in beiden Kammern behandelt und müssen von beiden Kammern angenommen werden. Im sogenannten Differenzbereinigungsverfahren werden allenfalls unterschiedliche Beschlüsse zu einem Konsens geführt. Diese Aussage ist',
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Die folgenden Bundesräte führen 2010 die anschliessend aufgezählten Departemente: Calmy-Rey, Burkhalter, Leuthard, Maurer.',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'EDA, EDI, EVD, EFD',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'EDA, UVEK, EJPD, VBS',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'EDA, EDI, EVD, VBS',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'EDA, EVD, VBS, EDI',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Das Schweizer Staatsoberhaupt ist der Bundespräsident. Diese Aussage ist',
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Hauptvorteile des Föderalismus sind der intensive (Standort-)Wettbewerb  der Kantone und der geringere Verwaltungsaufwand. Diese Aussage ist',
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Wenn ein Stimmbürger bei Nationalratswahlen eine eigene Liste mit Kandidatennamen aus unterschiedlichen Parteien zusammenstellt, nennt man dies',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Kumulieren',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Panaschieren',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Multiplizieren',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Integrieren',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Wann braucht es KEIN Volks- und Ständemehr?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Bei Verfassungsänderungen',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Bei obligatorischen Referenden',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Beim Beitritt zu internatinalen Organisationen',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Bei Gesetzesänderungen',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Referenden werden oft als "Motor der Politik" bezeichnet. Diese Aussage ist',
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Welche Partei ist gemäss ihrer Wählerstärke auf Bundesebene die grösste?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'SVP',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'SP',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'CVP',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'FDP',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Welche Partei ist die älteste der Schweiz?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'SVP',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'SP',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'CVP',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'FDP',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Welche Partei ist auf Bundesebene die jüngste?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'GLP',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'SP',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'CVP',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'BDP',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Welche dieser Nationen hat KEIN Vetorecht im UN-Sicherheitsrat?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Frankreich',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Grossbritannien',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Deutschland',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'China',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Welches ist eine Sonderorganisation der UNO?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'UNICEF',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'UNESCO',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'UNHCR',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'UNEP',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Die Sicherheit der Bevölkerung und des Landes ist die wichtigste Aufgabe des Bundes. Einzig der Bund setzt sich dafür ein. Diese Aussage ist',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Die Schweiz beteiligt sich an den sicherheitspolitischen Massnahmen der Organisation für Sicherheit und Zusammenarbeit (OSZE). Diese Aussage ist',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Eine der folgenden Grössen ist NICHT Instrument der Schweizer Sicherheitspolitik. Welche?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Armee',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Aussenpolitik',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Informatik und EDV',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Staatsschutz und Polizei',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'In Krisenlagen besteht die Gefahr, dass lebenswichtige Güter knapp werden. Welches Instrument der Schweizer Sicherheitspolitik versucht dies zu verhindern?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Armee',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Wirtschaftspolitik',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Wirtschaftliche Landesversorgung',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Bevölkerungs- und Staatsschutz',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Wer hat den Auftrag, Bedrohungen, z.B. durch Terrorismus, frühzeitig zu erkennen und zu verhindern?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Armee',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Staatsschutz',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Aussenpolitik',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Bevölkerungsschutz',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Mit ihrer Wirtschaftspolitik setzt sich die Schweiz für den freien Welthandel ein, um die Unterschiede zwischen Arm und Reich weltweit zu verkleinern. Diese Aussage ist',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Welches ist KEIN Teilauftrag der Schweizer Armee?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Raumsicherung und Verteidigung',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Internationale Friedenssicherung',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Bewältigung von Naturkatastrophen',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Hilfsdienst bei sportlichen Grossanlässen',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Jeder Schweizer ist verpflichtet, Militärdienst zu leisten. Diese Aussage ist',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Die Schweiz hat eine Berufsarmee. Diese Aussage ist',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Die Schweiz hat eine Milizarmee. Diese Aussage ist',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Militärdiensttaugliche, die den Militärdienst nicht mit ihrem Gewissen vereinbaren können, leisten einen Einsatz',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'in der Armee.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'im Zivilschutz.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'im Zivildienst.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'im Landdienst.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Schweizer Militärdienstuntaugliche leisten in der Regel einen Einsatz',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'in der Armee.',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'im Zivildienst.',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'im Zivilschutz.',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'im Landdienst.',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Für Schweizerinnen ist der Militärdienst wie auch der Dienst im Zivilschutz freiwillig. Diese Aussage ist',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Frauen stehen in der Armee dieselben Möglichkeiten offen wie den Männern, d.h. sie können jede Funktion und jeden Dienstgrad übernehmen. Diese Aussage ist',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Ein "Durchdiener" leistet den grossen Teil seiner Militärdienstpflicht "an einem Stück" und hat deshalb nur noch wenige Wiederholungskurse zu absolvieren. Diese Aussage ist',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Durchdiener können sich ab 21 Jahren ganz ihrer Ausbildung oder dem Beruf widmen, d.h. sie haben keinen Militärdienst mehr zu leisten. Diese Aussage ist',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Der Vorteil einer Kaderausbildung in der Armee besteht im frühen Aneignen von Führungserfahrung. Diese Aussage ist',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Risiko wird definiert als das Produkt von Eintretenswahrscheinlichkeit multipliziert mit:',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Auswirkung einer Gefahr oder Bedrohung',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Dringlichkeit einer Gefahr oder Bedrohung',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Angst vor einer Gefahr oder Bedrohung',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Wahrscheinlichkeit einer Gefahr oder Bedrohung',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Welche der folgenden Gefahren wird als die wahrscheinlichste eingeschätzt:',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Unruhen im Landesinnern',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Naturkatastrophen',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Militärische Auslandskonflikte',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Terrorangriffe',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Die Schweiz engagiert sich für Sicherheit und Frieden auch im Ausland, aber unter Wahrung ihrer',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Souveränität',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Bonität',
			'fr' => '@',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Kredibilität',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Neutralität',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Was muss von der Armee im Rahmen der Raumsicherung NICHT geschützt werden?',
	'fr' => '@',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Landesgrenze',
			'fr' => '@',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Stadtzentren',
			'fr' => '@',
			'it' => '@'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Verkehrsachsen',
			'fr' => '@',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Luftraum',
			'fr' => '@',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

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
	'fr' => 'Laquelle de ces valeurs ne fait PAS partie du flux financier dans le circuit économique?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Salaire',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Intérêts',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Loyers',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Capital',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => 'Les facteurs de production font partie des flux réels dans le circuit économique et vont des entreprises vers les ménages. Cette affirmation est ',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => 'Les deux pôles dans le circuit économique simplifié sont, d’une part, les entreprises et, d’autre part, les familles. Cette affirmation est ',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => 'Quelle est la définition correcte du PIB?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le PIB est un indicateur de tous les biens et services nouvellement crées, à  leur prix de marché, produits durant une période définie par des travailleurs nationaux à  l’intérieur du pays ainsi qu’à  l’étranger.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le PIB est un indicateur de tous les biens et services nouvellement crées, à  leur prix de marché, produits durant une période définie par des agents résidant dans un pays dans ce pays.',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le PIB est un indicateur de tous les biens et services nouvellement crées, à  leur prix de marché, produits durant une période définie par des agents résidant dans un pays.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le PIB est un indicateur de tous les biens et services nouvellement crées, à  leur prix de marché, produits durant une période définie par des travailleurs nationaux et étrangers à  l’extérieur du pays.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => 'Quelle affirmation est correcte?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le PIB nominal est supérieur le PIB réel.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le PIB nominal correspond au PIB réel.',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le PIB réel est supérieur le PIB nominal.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le PIB réel correspond au PIB nominal.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => 'Plus l’indice de Gini est élevé, plus ',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la répartition des revenus est inégale.',
			'it' => '@'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la répartition des revenus est régulière.',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la répartition des revenus est bien adaptée.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'la répartition des revenus est harmonique.',
			'it' => '@'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => 'La courbe de Lorenz est une représentation graphique qui permet de mesurer les inégalités de revenus. Cette affirmation est',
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
	'fr' => 'Le revenu national (RN) est la somme de tous les revenus du travail et de la fortune (salaires, intérêts, loyers, bénéfices, etc.), de source nationale ou étrangère, obtenus par des habitants en l’espace d’une année. Cette affirmation est',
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
	'fr' => 'Le Revenu national (RN) est la somme de tous les revenus du travail et de la fortune (salaires, intérêts, loyers, bénéfices, etc.), de source étrangère, obtenus par des travailleurs nationaux en une année. Cette affirmation est ',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => 'Le PIB est la somme de tous les revenus du travail et de la fortune (salaires, intérêts, loyers, bénéfices, etc.), de source nationale ou étrangère, obtenus par des travailleurs nationaux en l’espace d’une année. Cette affirmation est ',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => 'Quelle est la définition correcte du RN?',
	'it' => '@'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le revenu national (RN) est la somme de tous les revenus du travail et de la fortune (salaires, intérêts, loyers, bénéfices, etc.), de source nationale ou étrangère, obtenus par des travailleurs nationaux et étrangers en l’espace d’une année.',
			'it' => '@'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le revenu national (RN) est la somme de tous les revenus du travail et de la fortune (salaires, intérêts, loyers, bénéfices, etc.), de source nationale, obtenus par des travailleurs nationaux en l’espace d’une année.',
			'it' => '@'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le revenu national (RN) est la somme de tous les revenus du travail et de la fortune (salaires, intérêts, loyers, bénéfices, etc.), de source étrangère, obtenus par des travailleurs nationaux en l’espace d’une année.',
			'it' => '@'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '@',
			'fr' => 'Le revenu national (RN) est la somme de tous les revenus du travail et de la fortune (salaires, intérêts, loyers, bénéfices, etc.), de source nationale ou étrangère, obtenus par des habitants en l’espace d’une année.',
			'it' => '@'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => '@',
	'fr' => 'Le marché est le lieu de rencontre entre l’offre et la demande. Cette affirmation est ',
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
	
	$question = array(
		'de' => 'Die Kantonspolizei bietet mehrere Ausbildungslehrgänge an. Einer davon gehört NICHT dazu. Welcher?',
		'fr' => 'La police cantonale bernoise offre plusieurs formations. L’une d’entre elles n’en fait PAS partie. Laquelle? La formation de:',
		'it' => 'La polizia cantonale di Berna offre parecchie occasioni di formazione, una delle seguenti non è compresa'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'Polizisten/Polizistin',
				'fr' => 'Policière / policier',
				'it' => 'agente di polizia'
			),
			'correct' => 'on'
		),
		1 => array(
			'answer' => array(
				'de' => 'Mitarbeiter/in Verkehrsdienst',
				'fr' => 'Collaboratrice/collaborateur service de la circulation',
				'it' => 'collaboratrice/collaboratore del servizio della circolazione'
			),
		),
		2 => array(
			'answer' => array(
				'de' => 'Botschaftsschützer/in',
				'fr' => 'Agent/e de la protection des ambassades',
				'it' => 'Agenti di protezione della ambasciate'
			),
		),
		3 => array(
			'answer' => array(
				'de' => 'Flughafenpolizist/-polizistin',
				'fr' => 'Policière / policier des aéroports',
				'it' => 'Agenti di polizia aeroportuale'
			),
			'correct' => 'on'
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][7]);
	
	$question = array(
		'de' => 'Der Polizeidienst ist ein Männerberuf. Frauen sind in diesem harten Gewerbe benachteiligt. Diese Aussage ist',
		'fr' => 'Le service de police est un métier d’hommes. Les femmes sont discriminées dans cette dure profession. Cette affirmation est',
		'it' => 'Il servizio di polizia è una professione tipicamente maschile; le donne sono discriminate in questa dura professione.Questa affermazione è:'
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
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][7]);
	
	$question = array(
		'de' => 'Welche Voraussetzung für eine Bewerbung im Polizeiberuf ist UNZUTREFFEND?',
		'fr' => 'Laquelle des conditions d’engagement au service de police est INCORRECTE?',
		'it' => 'Quale tra le seguenti condizioni di assunzione non è corretta?'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'Mindestalter bei Ausbildungsbeginn: 18 Jahre',
				'fr' => 'Age minimal: 18 ans au début de la formation',
				'it' => 'Età minima di 18 anni all’inizio della formazione'
			),
			'correct' => 'on'
		),
		1 => array(
			'answer' => array(
				'de' => 'Schweizer Bürger',
				'fr' => 'Citoyenneté suisse',
				'it' => 'cittadinanza svizzera'
			),
		),
		2 => array(
			'answer' => array(
				'de' => 'Abgeschlossene Berufslehre',
				'fr' => 'Apprentissage terminé',
				'it' => 'Aver terminato un apprendistato'
			),
		),
		3 => array(
			'answer' => array(
				'de' => 'Absolvierte Rekrutenschule',
				'fr' => 'Ecole de recrues terminée',
				'it' => 'Scuola reclute terminata'
			),
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][7]);
	
	$question = array(
		'de' => 'Die Ausbildung zum Polizisten / zur Polizistin dauert:',
		'fr' => 'La formation de policière / policier dure:',
		'it' => 'La formazione quale agente di polizia dura:'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => '6 Monate',
				'fr' => '6 mois',
				'it' => '6 mesi'
			),
		),
		1 => array(
			'answer' => array(
				'de' => '12 Monate',
				'fr' => '12 mois',
				'it' => '12 mesi'
			),
			'correct' => 'on'
		),
		2 => array(
			'answer' => array(
				'de' => '18 Monate',
				'fr' => '18 mois',
				'it' => '18 mesi'
			),
		),
		3 => array(
			'answer' => array(
				'de' => '24 Monate',
				'fr' => '24 mois',
				'it' => '24 mesi'
			),
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][7]);
	
	$question = array(
		'de' => 'Was macht den Polizeiberuf besonders attraktiv?',
		'fr' => 'Qu’est-ce qui rend le métier de policière / policier particulièrement attrayant?',
		'it' => 'Cosa rende piuttosto attraente la professione di agente di polizia?'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'Voller Lohn während der Ausbildung',
				'fr' => 'Salaire complet pendant la formation',
				'it' => 'Stipendio durante la formazione'
			),
			'correct' => 'on'
		),
		1 => array(
			'answer' => array(
				'de' => 'Hohe Arbeitsplatzsicherheit',
				'fr' => 'Haute sécurité de l’emploi',
				'it' => 'Sicurezza dell’impiego'
			),
			'correct' => 'on'
		),
		2 => array(
			'answer' => array(
				'de' => 'Gute Sozialleistungen',
				'fr' => 'Bonnes prestations sociales',
				'it' => 'Buone prestazioni sociali'
			),
			'correct' => 'on'
		),
		3 => array(
			'answer' => array(
				'de' => 'Aufstiegs- und Spezialisierungsmöglichkeiten',
				'fr' => 'Perspectives de carrière et de spécialisation',
				'it' => 'Prospettive di carriera e di specializzazione'
			),
			'correct' => 'on'
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][7]);
	
	$question = array(
		'de' => '„Ich kann mir die lange Ausbildungszeit zur Polizistin nicht leisten, denn ich bin auf meinen Lohn angewiesen.“  Diese Aussage ist',
		'fr' => '„Je ne peux pas me permettre la longue formation de policière / policier, car je dépends de mon salaire.“ Cette affirmation est',
		'it' => 'Non posso permettermi una formazione di agente di polizia in quanto dipendo dal mio salario. Questa affermazione è'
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
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][7]);
	
	$question = array(
		'de' => 'Welches Fach ist NICHT Bestandteil der Polizei-Ausbildung bei der Berner Kapo?',
		'fr' => 'Laquelle des matières ci-dessous ne fait PAS partie de la formation de la Police cantonale bernoise?',
		'it' => 'Quale, delle materie che seguono, non fa parte della formazione nella Polizia di Berna?'
	);
	$answertype = 2;
	$answers = array(
		0 => array(
			'answer' => array(
				'de' => 'Recht',
				'fr' => 'Droit',
				'it' => 'Diritto'
			),
		),
		1 => array(
			'answer' => array(
				'de' => 'Englisch',
				'fr' => 'Anglais',
				'it' => 'Inglese'
			),
			'correct' => 'on'
		),
		2 => array(
			'answer' => array(
				'de' => 'Verkehr',
				'fr' => 'Circulation',
				'it' => 'Circolazione'
			),
		),
		3 => array(
			'answer' => array(
				'de' => 'Sport und Gesundheit',
				'fr' => 'Sport et santé',
				'it' => 'Sport e salute'
			),
		)
	);
	populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][7]);
	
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
	populate_category_image($topic_ids[1]['subs'][1],
		$file_de,
		null,
		null);
		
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
	populate_category_image($topic_ids[2]['subs'][2],
		$file_de,
		$file_fr,
		null);
	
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
		
	_log('populating category images: DONE');
}

?>
