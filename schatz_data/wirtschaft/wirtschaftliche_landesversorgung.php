<?php

// topic-id: $topic_ids[2]
// subtopic-id:  $topic_ids[2]['subs'][1]


$question = array(
	'de' => 'Die wirtschaftliche Landesversorgung der Schweiz kümmert sich NICHT um:',
	'fr' => 'L’approvisionnement économique du pays ne se charge pas:',
	'it' => 'L’approvvigionamento  economico del paese non si preoccupa :'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'das Aufrechterhalten von Transport / Logistik wichtiger Güter',
			'fr' => 'du maintien du transport et de la logistique de biens importants ',
			'it' => 'del mantenimento del trasporto e della logistica di beni importanti',
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'die Versorgungssicherheit lebenswichtiger Gütern',
			'fr' => 'de la garantie de l’approvisionnement en biens d’importance vitale ',
			'it' => 'della garanzia dell’approvvigionamento di beni di importanza vitale,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'eine funktionierende Informationsinfrastruktur',
			'fr' => 'du maintien d’une infrastructure de renseignements intacte ',
			'it' => 'del mantenimento intatto di una infrastruttura di informazione,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'die Landesverteidigung im Angriffsfall',
			'fr' => 'de la défense du pays en cas d’attaque',
			'it' => 'della difesa del paese in caso di attacco, '
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][1]);

$question = array(
	'de' => 'Unsere wirtschaftliche Landesversorgung ist nach dem Milizsystem organisiert. Diese Aussage ist',
	'fr' => 'Notre approvisionnement économique fonctionne selon le principe de milice. Cette affirmation est',
	'it' => 'Il nostro approvvigionamento economico funziona secondo il principio di milizia. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][1]);

$question = array(
	'de' => 'Rund 300 Fachkräfte aus der Privatwirtschaft stellen freiwillige und nebenamtlich ihre Dienste für die wirtschaftliche Landesversorgung zur Verfügung, und zwar maximal während',
	'fr' => 'Environ 300 cadres spécialisés issus de l\'économie et de l\'administration travaillent à temps partiel pour l\'approvisionnement du pays, et ceci pendant ',
	'it' => 'Circa 300 persone, quadri specializzati provenienti dall\’economia e dall\’amministrazione lavorano a tempo parziale per l\’approvvigionamento del paese durante:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'einem Tag pro Jahr',
			'fr' => 'un jour par année',
			'it' => 'un giorno all\’anno,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'einer Woche pro Jahr',
			'fr' => 'une semaine par année',
			'it' => 'una settimana all\’anno'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'einem Monat pro Jahr',
			'fr' => 'un mois par année',
			'it' => 'un mese all\’anno'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'zwei Monate pro Jahr',
			'fr' => 'deux mois par année',
			'it' => 'due mesi all\’anno'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][1]);

$question = array(
	'de' => 'In der Schweiz gibt es KEIN Pflichtlager für:',
	'fr' => 'La Suisse ne dispose pas de stocks obligatoires pour:',
	'it' => 'La Svizzera non dispone di riserve obbligatorie di:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Stahl',
			'fr' => 'L’acier',
			'it' => 'acciaio,'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Erdöl',
			'fr' => 'Le pétrole',
			'it' => 'petrolio',
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Medikamente',
			'fr' => 'Les médicaments',
			'it' => 'medicinali',
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Nahrungsmittel',
			'fr' => 'Les denrées alimentaires',
			'it' => 'generi alimentari',
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][1]);

$question = array(
	'de' => 'Unser System der wirtschaftlichen Landesversorgung ist günstig. Pro Jahr fallen Kosten von weniger als zwanzig Franken pro Schweizer Einwohner an. Diese Aussage ist',
	'fr' => 'Notre système d\'approvisionnement économique coûte moins de vingt francs par année et par habitant. Cette affirmation est',
	'it' => 'Il nostro sistema di approvvigionamento economico costa meno di venti franchi all\’anno per abitante. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][1]);

$question = array(
	'de' => 'Welcher Faktor fällt hinsichtlich der Störanfälligkeit und Verletzlichkeit der Schweiz gegenüber Versorgungsenpässen kaum ins Gewicht?',
	'fr' => 'Quel facteur est relativement négligeable pour la Suisse en termes d’approvisionnement?',
	'it' => 'Quale fattore è relativamente trascurabile per la Svizzera in termini di approvvigionamento?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'die Binnenlage',
			'fr' => 'la situation politique interne ',
			'it' => 'la situazione politica interna',
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'die Rohstoffarmut',
			'fr' => 'le manque de matières premières',
			'it' => 'l’assenza di materie prime',
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'die schwierige Topografie',
			'fr' => 'la topographie difficile',
			'it' => 'la topografia difficile,'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'die Technologieabhängigkeit',
			'fr' => 'la dépendance des moyens technologiques',
			'it' => 'la dipendenza di mezzi tecnologici'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][1]);

$question = array(
	'de' => 'Welche Aussage trifft zu? - Die Schweiz sorgt für genügend Vorräte in Form von Pflichtlagern,',
	'fr' => 'Quelle affirmation est juste? La Suisse dispose de réserves dans les stocks obligatoires',
	'it' => 'Quale affermazione è corretta? La Svizzera dispone di riserve negli accantonamenti obbligatori,'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'damit der Markt während drei Monaten zu 80% mit lebenswichtigen Gütern versorgt werden kann.',
			'fr' => 'afin que le marché puisse être approvisionné en biens vitaux à  80% pendant trois mois.',
			'it' => 'affinché il mercato disponga di riserve di beni vitali almeno per l\’80 % per tre mesi,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'damit der Markt während sechs Monaten zu 80% mit lebenswichtigen Gütern versorgt werden kann.',
			'fr' => 'afin que le marché puisse être approvisionné en biens vitaux à  80% pendant six mois.',
			'it' => 'affinché il mercato disponga di riserve di beni vitali per almeno l\’80 % durante sei mesi, ' 
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'damit der Markt während sechs Monaten zu 100% mit lebenswichtigen Gütern versorgt werden kann.',
			'fr' => 'afin que le marché puisse être approvisionné en biens vitaux à  100% pendant six mois.',
			'it' => 'affinché il mercato disponga di riserve di beni vitali al 100 % durante sei mesi, '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'damit der Markt während einem Jahr zu 100% mit lebenswichtigen Gütern versorgt werden kann.',
			'fr' => 'afin que le marché puisse être approvisionné en biens vitaux à  100% pendant une année.',
			'it' => 'affinché il mercato disponga di riserve di beni vitali al 100 % per 1 anno,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][1]);

$question = array(
	'de' => 'Vom Standpunkt der Versorgungssicherheit ist  die Achillesferse der Schweiz ',
	'fr' => 'Du point de vue de la sécurité de l’approvisionnement, le point faible de la Suisse est',
	'it' => 'Dal punto di vista della sicurezza dell’approvvigionamento, il punto debole della Svizzera e:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'der Finanzplatz',
			'fr' => 'la place financière',
			'it' => 'la piazza finanziaria,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'der Lebensmittelbedarf',
			'fr' => 'le besoin en denrées alimentaires',
			'it' => 'il bisogno di generi alimentari,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'der Energieverbrauch',
			'fr' => 'la consommation d’énergie',
			'it' => 'il consumo di energia,'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'der Wasserverbrauch',
			'fr' => 'la consommation d’eau',
			'it' => 'il consumo di acqua,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][1]);
