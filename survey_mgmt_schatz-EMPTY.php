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
        'name' => __('Difficulty Levels', 'survey_mgmt'),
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
