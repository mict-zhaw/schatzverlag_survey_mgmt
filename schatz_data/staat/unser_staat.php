<?php

// topic-id: $topic_ids[1]
// subtopic-id: $topic_ids[1]['subs'][1]

/*
 * Deaktiviert weil nicht vollständig übersetzt.
$question = array(
	'de' => 'Der Ständerat ist die kleine Kammer auf Bundesebene, d.h. diese Parlamentarier vertreten in erster Linie die Interessen ihrer Kantone. Diese Aussage ist',
	'fr' => '@',
	'it' => 'Il Consiglio degli Stati è la camera piccola del Parlamento; i parlamentari difendono in prima linea gli interessi del proprio Cantone. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => '@',
			'it' => 'giusta'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => '@',
			'it' => 'sbagliata'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);
*/

$question = array(
	'de' => 'Die Bundespolitik wird geprägt durch wieviele Eidgenösssische Departemente?',
	'fr' => 'La politique fédérale est divisée en combien de départements? ',
	'it' => 'La politica federale è gestita da quanti dipartimenti?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '12 ',
			'fr' => '12',
			'it' => '12'
		),
	),
	1 => array(
		'answer' => array(
			'de' => ' 7',
			'fr' => '7',
			'it' => '7'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => ' 5',
			'fr' => '5',
			'it' => '5'
		),
	),
	3 => array(
		'answer' => array(
			'de' => ' 3',
			'fr' => '3',
			'it' => '3'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Das folgende Departement befasst sich mit dem Dossier "AHV / IV":',
	'fr' => 'Ce département s’occupe du dossier "AVS/AI": ',
	'it' => 'Quale Dipartimento si occupa del dossier “AVS / AI”'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'EDI, Eidgenössisches Departement des Innern',
			'fr' => 'DFI',
			'it' => 'DFI, Dipartimento degli interni '
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'EFD, Eidgenössisches Finanzdepartement',
			'fr' => 'DFF',
			'it' => 'DFD, Dipartimento delle finanze e dogane'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'EVD, Eidgenössisches Volkswirtschaftsdepartement',
			'fr' => 'DFE',
			'it' => 'DFE, Dipartimento federale dell’economia'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'EDA, Eidgenössisches Departement für auswärtige Angelegenheiten',
			'fr' => 'DFAE',
			'it' => 'FDAE. Dipartimento federale affari esteri'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Das folgende Departement ist Heimat der DEZA (Direktion für Entwicklung und Zusammenarbeit):',
	'fr' => 'Quel département englobe la Direction du développement et de la coopération (DDC)?',
	'it' => 'Quale dipartimento ingloba la Direzione dello sviluppo e della cooperazione?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'EDI, Eidgenössisches Departement des Innern',
			'fr' => 'DFI',
			'it' => 'DFI, Dipartimento federale degli interni'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'EFD, Eidgenössisches Finanzdepartement',
			'fr' => 'DFF',
			'it' => 'DFF, Dipartimento delle finanze e delle dogane'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'EVD, Eidgenössisches Volkswirtschaftsdepartement',
			'fr' => 'DFE',
			'it' => 'DFE, Dipartimento federale dell’economia'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'EDA, Eidgenössisches Departement für auswärtige Angelegenheiten',
			'fr' => 'DFAE',
			'it' => 'DFAE, Dipartimento federale affari esteri'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Das folgende Departement befasst sich mit dem Dossier "Landwirtschaft":',
	'fr' => 'Ce département s’occupe du dossier "agriculture":',
	'it' => 'Quale dipartimento si occupa del dossier "agricoltura":'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'EDI, Eidgenössische Departement des Innern',
			'fr' => 'DFI',
			'it' => 'DFI, Dipartimento federale degli interni'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'EFD, Eidgenössische Finanzdepartement',
			'fr' => 'DFF',
			'it' => 'DFD, Dipartimento finanze e dogane'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'EVD, Eidgenössische Volkswirtschaftsdepartement',
			'fr' => 'DFE',
			'it' => 'Dipartimento federale dell’economia'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'EDA, Eidgenössische Departement für auswertige Angelegenheiten',
			'fr' => 'DFAE',
			'it' => 'DFAE, Dipartimento federale degli affari esteri'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Welches Departement befasst sich mit Asylfragen?',
	'fr' => 'Quel département traite les questions d’asile? ',
	'it' => 'Quale dipartimento tratta i problemi d’asilo?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'VBS, Eidgenössische Departement für Verteidigung, Bevölkerungsschutz und Sport',
			'fr' => 'DDPS',
			'it' => 'DDPS, Dipartimento difesa, popolazione e sport'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'EVD, Eidgenössische Volkswirtschaftsdepartement',
			'fr' => 'DFE',
			'it' => 'DFE, Dipartimento federale dell’economia'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'UVEK, Eidgenössische Departement für Umwelt, Verkehr, Energie und Kommunikation',
			'fr' => 'DETEC',
			'it' => 'DATEC, Dipartimento federale ambiente, trasporti energia e comunicazioni'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'EJPD, Eidgenössische Justiz- und Polizeidepartement',
			'fr' => 'DFJP',
			'it' => 'DGP, Dipartimento giustizia e polizia'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Bei welchem Departement ist das Bundesamt für Sport in Magglingen angegliedert?',
	'fr' => 'À quel département est rattaché l’Office fédéral du sport à  Macolin?',
	'it' => 'A quale dipartimento è assegnato l’Ufficio federale dello sport di Macolin?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'VBS, Eidgenössisches Departement für Verteidigung, Bevölkerungsschutz und Sport',
			'fr' => 'DDPS',
			'it' => 'DDPS, Dipartimento difesa, popolazione e sport '
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'EDI, Eidgenössisches Departement des Innern',
			'fr' => 'DFE',
			'it' => 'DFI, Dipartimento federale degli interni'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'UVEK, Eidgenössisches Departement für Umwelt, Verkehr, Energie und Kommunikation',
			'fr' => 'DETEC',
			'it' => 'DATEC, Dipartimento federale ambiente, trasporti energia e comunicazioni '
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'EJPD, Eidgenössisches Justiz- und Polizeidepartement',
			'fr' => 'DFJP',
			'it' => 'DGP, Dipartimento giustizia e polizia'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Das Bundesamt für Zivilluftfahrt ist Teil des folgenden Departements:',
	'fr' => 'L’Office fédéral de l’aviation civile fait partie de quel département?',
	'it' => 'L’ufficio federale dell’aviazione civile fa parte di quale dipartimento?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'VBS, Eidgenössisches Departement für Verteidigung, Bevölkerungsschutz und Sport',
			'fr' => 'DDPS',
			'it' => 'DDPS, Dipartimento difesa, popolazione e sport '
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'EDI, Eidgenössisches Departement des Innern',
			'fr' => 'DFE',
			'it' => 'DFI, Dipartimento federale degli interni'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'UVEK, Eidgenössisches Departement für Umwelt, Verkehr, Energie und Kommunikation',
			'fr' => 'DETEC',
			'it' => 'DATEC, Dipartimento federale ambiente, trasporti energia e comunicazioni '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'EJPD, Eidgenössisches Justiz- und Polizeidepartement',
			'fr' => 'DFJP',
			'it' => 'DFGP, Dipartimento federale di giustizia e polizia'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Das Kürzel "VBS" steht für Verbund für Bevölkerungsschutz. Diese Aussage ist',
	'fr' => '"DDPS" est l’abbréviation de Département de la protection de la société. Cette affirmation est',
	'it' => 'DPS è l’abbreviazione del Dipartimento della protezione della popolazione; questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Das Kürzel "EJPD" steht für Eidgenössisches Justiz- und Polizeidepartement. Diese Aussage ist',
	'fr' => '"DFJP" est l’abbréviation de Département fédéral de justice et police. Cette affirmation est',
	'it' => 'DFGP è l’abbreviazione del Dipartimento federale di giustizia e polizia; questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Das Kürzel "UVEK" steht für Eidgenössisches Departement für Umwelt, Verkehr, Energie und Kontrolle des Amtes. Diese Aussage ist',
	'fr' => '"DETEC" est l\'abbréviation de Département fédéral de l\'environnement, des transports, de l\'énergie et du contrôle. Cette affirmation est',
	'it' => '”DATEC” è l’abbreviazione del Dipartimento federale dell’ambiente, dei trasporti, delle comunicazioni, delle energie e del controllo; questa affermazione è: '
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Der Bund hat die Aktienmehrheit bei der Swisscom. Diese Aussage ist',
	'fr' => 'La Confédération détient la majorité des actions Swisscom. Cette affirmation est',
	'it' => 'La Confederazione detiene la maggioranza delle azioni Swisscom. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);


$question = array(
	'de' => 'Was versteht man unter Pluralismus?',
	'fr' => 'Que signifie le pluralisme?',
	'it' => 'Cosa si intende per Pluralismo?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Zusammenarbeit über Grenzen suchen',
			'fr' => 'Solliciter la coopération à travers les frontières',
			'it' => 'Cercare la cooperazione oltre i confini'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Vielfältigkeit prägt die Gesellschaft',
			'fr' => 'La diversité caractérise la société',
			'it' => 'Sono le differenze che caratterizzano la società'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Grenzen setzten im Staat',
			'fr' => 'Fixer des limites à l\'Etat',
			'it' => 'Porre dei limiti allo Stato'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Freiheitsrechte für alle durchsetzen',
			'fr' => 'Appliquer les droits de la liberté pour tous',
			'it' => 'Diritto di libertà per tutti'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);


$question = array(
	'de' => 'Welches Gesetz gehört zum öffentlichen Recht?',
	'fr' => 'Quel droit appartient au droit public ?',
	'it' => 'Quale legge appartiene al diritto pubblico?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'ZGB (Zivilgesetzbuch)',
			'fr' => 'CCS (Code civil)',
			'it' => 'CCS (Codice civile svizzero)'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'BetmG (Betäubungsmittelgesetz)',
			'fr' => 'LStup (Loi sur les stupéfiants)',
			'it' => 'Legge sugli stupefacenti (LStup)'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'OR (Obligationenrecht)',
			'fr' => 'Code des Obligation (CO)',
			'it' => 'CO (Codice delle obbligazioni)'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Hausordnung im Wohnblock',
			'fr' => 'Règlement interne d’un immeuble',
			'it' => 'Regolamento interno di un immobile'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);


$question = array(
	'de' => 'Die stimmberechtigten Bürgerinnen und Bürger haben das Recht über Sachgeschäfte (z.B. Schulhausneubau) abzustimmen. Diese Aussage ist',
	'fr' => 'Les citoyens habilités à voter ont le droit de voter sur certaines affaires (p.ex. la construction d’une nouvelle école). Cette affirmation est ',
	'it' => 'I cittadini con diritto di voto possono votare su certi affari. (come p.es. la costruzione di una nuova scuola)'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Wie viele Sitze umfasst der Nationalrat (grosse Kammer)?',
	'fr' => 'Combien de sièges comprend le Conseil national (Chambre basse)',
	'it' => 'Quanti seggi ha il Consiglio Nazionale?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '100 Sitze',
			'fr' => '100 sièges',
			'it' => '100 seggi'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '200 Sitze',
			'fr' => '200 sièges',
			'it' => '200 seggi'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '225 Sitze',
			'fr' => '225 sièges',
			'it' => '225 seggi'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '280 Sitze',
			'fr' => '280 sièges',
			'it' => '280 seggi'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Das Stimm- und Wahlrecht beginnt mit folgendem Alter:',
	'fr' => 'Le droit de vote est octroyé dès l’âge suivant :',
	'it' => 'Il diritto di voto si consegue a:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'ab 16 Jahren',
			'fr' => 'à partir de 16 ans',
			'it' => '16 anni'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'ab 18 Jahren',
			'fr' => 'à partir de 18 ans',
			'it' => '18 anni'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'ab 20 Jahren',
			'fr' => 'à partir de 20 ans',
			'it' => '20 anni'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'ab 21 Jahren',
			'fr' => 'à partir de 21 ans',
			'it' => '21 anni'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Wahlrecht umfasst das Recht, Personen in Ämter zu wählen (aktiv) und sich selber wählen zu lassen (passiv). Diese Aussage ist',
	'fr' => 'Le droit de vote inclus le droit de voter pour quelqu\'un (actif) ou d\'être élu (passif). Cette affirmation est ',
	'it' => 'Il diritto di voto include il diritto di poter votare persone (attivo) e di poter essere votato (passivo). Giusto o sbagliato?'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Wie viele Mitglieder umfasst der Ständerat (kleine Kammer)?',
	'fr' => 'Combien de membres comprend le Conseil des Etats (Chambre haute) ?',
	'it' => 'Quanti seggi conta il Consiglio degli Stati?'  
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '10 Ratsmitglieder',
			'fr' => '10 sièges',
			'it' => '10 seggi'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '21 Ratsmitglieder',
			'fr' => '21 sièges',
			'it' => '21 seggi'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '46 Ratsmitglieder',
			'fr' => '46 sièges',
			'it' => '46 seggi'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '15 Ratsmitglieder',
			'fr' => '15 sièges',
			'it' => '15 seggi'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Die "Vereinigte Bundesversammlung" (Versammlung aller National- und Ständeräte) tagt einmal im Jahr. Diese Aussage ist',
	'fr' => 'L\'Assemblée fédérale (le Conseil national et le Conseil des Etats) se réunit une fois par année. Cette affirmation est',
	'it' => 'L’assemblea Federale(Consiglio Nazionale e Consiglio degli Stati) si riunisce una volta all\'anno. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Der Bundesrat (BR) wird gewählt durch:',
	'fr' => 'Le Conseil fédéral est élu par :',
	'it' => 'Il Consiglio Federale (CF) è eletto dal:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'die Behörden',
			'fr' => 'Les autorités',
			'it' => 'Autorità '
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'das Volk',
			'fr' => 'Le peuple',
			'it' => 'Popolo'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'die vereinigte Bundesversammlung',
			'fr' => 'L’Assemblée fédérale',
			'it' => 'Assemblea federale'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'den Ständerat (kleine Kammer)',
			'fr' => 'Le Conseil des Etats',
			'it' => 'Consiglio degli Stati'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Die ausführende Gewalt im Staat ist die Exekutive. Diese Aussage ist',
	'fr' => 'Le Conseil fédéral possède le pouvoir exécutif. Cette affirmation est',
	'it' => 'Il Consiglio federale rappresenta il potere esecutivo. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Wahlrecht umfasst das Recht, Personen in Ämter zu wählen (aktiv) und sich selber wählen zu lassen (passiv). Diese Aussage ist',
	'fr' => 'Le droit de vote inclus le droit de voter pour quelqu\'un (actif) ou d\'être élu (passif). Cette affirmation est ',
	'it' => 'Il diritto di voto include il diritto di poter votare persone (attivo) e di poter essere votato (passivo). Giusto o sbagliato?' 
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Für einen Staat braucht es drei unerlässliche Elemente. Welches Element gehört NICHT dazu?',
	'fr' => 'Un Etat a besoin de trois éléments essentiels. Quel élément n\'est pas inclus ?',
	'it' => 'Uno stato ha bisogno di tre elementi indispensabili. Quale elemento è estraneo?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'die Staatsgewalt',
			'fr' => 'Le pouvoir de l’Etat',
			'it' => 'Il potere'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'das Staatsvolk',
			'fr' => 'Le peuple',
			'it' => 'Il popolo'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'den Diktator',
			'fr' => 'Le dictateur',
			'it' => 'Il dittatore'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'das Staatsgebiet',
			'fr' => 'Le territoire national',
			'it' => 'Il territorio'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Die Schweiz ist ein',
	'fr' => 'La Suisse est',
	'it' => 'La Svizzera è una:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Staatenbund',
			'fr' => 'une confédération d\'Etats',
			'it' => 'Confederazione di Stati'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Bundesstaat',
			'fr' => 'un Etat fédéral',
			'it' => 'Stato federativo'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Zentralstaat',
			'fr' => 'un Etat central',
			'it' => 'Stato centrale'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Einheitsstaat',
			'fr' => 'un Etat unitaire',
			'it' => 'Stato unitario'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'In der UNO (Vereinte Nationen) haben alle Staaten dieser Welt die  Mitgliedschaft erworben. Diese Aussage ist',
	'fr' => 'Au sein de l’ONU (Nation Unies) basé à New York tous les pays du monde y sont membres. Cette affirmation est',
	'it' => 'Nell’ONU (Nazioni Unite) con sede a New York (NY) tutti gli stati di questo mondo sono membri. Giusto o sbagliato?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'juste',
			'it' => 'giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);



$question = array(
	'de' => 'Für eine Wahl braucht es das absolute Mehr. Was braucht es dazu?',
	'fr' => 'Pour une élection, il faut avoir la majorité absolue. Ce qui signifie?',
	'it' => 'Se per essere eletti occorre la maggioranza assoluta, significa che occorre:?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '25 % Stimmenanteil',
			'fr' => '25% des voix',
			'it' => 'il 25% dei voti'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'mindestens 50 % Stimmanteil',
			'fr' => 'au minimum 50% des voix',
			'it' => 'la metà dei voti'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'die Hälfte der Stimmen + 1 Stimme',
			'fr' => 'la moitié des voix + 1',
			'it' => 'la metà dei voti + 1'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '100 % der Stimmen',
			'fr' => '100% des voix',
			'it' => 'il 100% dei voti'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Panaschieren: Sie übernehmen einen Kandidaten einer anderen Liste auf die von Ihnen gewählte Parteiliste. Diese Aussage ist',
	'fr' => 'Panachage: vous acceptez un candidat d\'une liste différente de votre liste de parti choisie. Cette affirmation est',
	'it' => '”Panachage” significa concedere una preferenza a candidato di altro partito. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Hauptgedanke im Föderalismus ist Verantwortung an kleinere Strukturen zu übertragen, wo die Nähe zu den Betroffenen grösser ist: vom Bund an die Kantone, von den Kantonen an die Gemeinden. Diese Aussage ist',
	'fr' => 'La caractéristique principale du fédéralisme est de déléguer toute responsabilité à des entités plus petites, plus proches des citoyens: de la Confédération aux cantons, des cantons aux communes. Cette affirmation est',
	'it' => 'L\'idea centrale del federalismo consiste nel conferire responsabilità a strutture più piccole dove la vicinanza ai diretti interessati  è più grande: dalla Confederazione ai Cantoni, dai Cantoni ai Comuni. Giusto o sbagliato?'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Was heisst kumulieren beim Wählen?',
	'fr' => 'Cumul: ',
	'it' => 'Cosa significa “cumulare” in una votazione:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'einen Namen drei oder vier mal aufschreiben',
			'fr' => 'La possibilité d\'écrire plusieurs fois le nom d\'un candidat',
			'it' => 'La possibilità di scrivere più volte il nome di un candidato sulla lista'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'die Wahlliste leer lassen',
			'fr' => 'Laisser la liste électorale vide',
			'it' => 'Lasciare la lista vuota'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'einen Kandidaten auf dem Wahlzettel von Hand ein zweites Mal aufschreiben',
			'fr' => 'Ecrire deux fois le nom d\'un candidat sur la liste.',
			'it' => 'Scrivere due volte il nome di un candidato sulla lista'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'einen Kandidaten streichen',
			'fr' => 'Biffer un candidat',
			'it' => 'Cancellare un candidato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);


$question = array(
	'de' => 'Was bedeutet das "doppelte Mehr"?',
	'fr' => 'Que signifie la "double majorité"?',
	'it' => 'Cosa significa “doppia maggioranza”?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Mindestens die Hälfte der Stimmen erreichen',
			'fr' => 'Avoir au moins la moitié des voix',
			'it' => 'Avere almeno la metà dei voti'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Alle Bürger gehen an die Urne.',
			'fr' => 'Tous les citoyens se rendent aux urnes',
			'it' => 'Tutti i cittadini vanno alle urne'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Abstimmung wiederholen',
			'fr' => 'Répéter les élections',
			'it' => 'Ripetere le elezioni'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Volks- und Ständemehr',
			'fr' => 'La majorité des voix du peuple et des cantons',
			'it' => 'Maggioranza del popolo e dei Cantoni '
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Das obligatorische Referendum hat zum Ziel, eine Volksabstimmung zu lancieren auf der Stufe:',
	'fr' => 'Le référendum obligatoire a pour objectif de lancer une votation populaire pour modifier: ',
	'it' => 'Il referendum obbligatorio ha lo scopo di indire una votazione popolare per modificare:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Reglement',
			'fr' => 'Le règlement',
			'it' => 'dei regolamenti'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Bundesverfassung BV',
			'fr' => 'La Constitution fédérale',
			'it' => 'La Costituzione federale'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Budget',
			'fr' => 'Le budget',
			'it' => 'I conti dello Stato'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Verordnung',
			'fr' => 'Une ordonnance',
			'it' => 'un\’ordinanza'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Für das Zustandekommen eines fakultativen Referendums sind die Frist und Anzahl Unterschriften wichtig:',
	'fr' => 'Pour réaliser un référendum facultatif, le délai et la quantité de signatures récoltées sont importants:',
	'it' => 'Per lanciare un referendum facoltativo, i tempi e la quantità di firme da raccogliere sono importanti:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'in 50 Tagen mindestens 100\'000 Unterschriften sammeln',
			'fr' => 'En 50 jours en moins de 100\’000 signatures',
			'it' => '50 giorni e almeno di 100\'000 firme'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'in  100 Tagen mindestens 50\'000 Unterschriften sammeln',
			'fr' => 'En 100 jours en moins de 50\’000 signatures',
			'it' => '100 giorni e almeno 50\'000 firme'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'in 50 Tagen mindestens 50\'000 Unterschriften sammeln',
			'fr' => 'En 50 jours en moins de 50\’000 signatures',
			'it' => '50 giorni e almeno 50\'000 firme'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'in 100 Tagen mindestens 100\'000 Unteschriften sammeln',
			'fr' => 'En 100 jours en moins de 100\’000 signatures',
			'it' => '100 giorni e almeno 100\'000 firme'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Die Anzahl notwendiger Unterschriften und die Sammelfrist für eine Initiative auf Bundesebene lauten:',
	'fr' => 'Le nombre de signatures requises et la période de collecte pour une initiative au niveau fédéral sont:',
	'it' => 'Le firme necessarie e la durata massima per la loro raccolta per una iniziativa federale sono:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '100\'000 Unterschriften in 1 Jahr',
			'fr' => '100\’000 signatures en 1 an',
			'it' => '100\'000 firme in un anno'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '25\'000 Unterschriften in 3 Jahren',
			'fr' => '25\’000 signatures en 3 ans',
			'it' => '25\'000 firme in 3 anni'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '100\'000 Unterschriften in 1,5 Jahren ',
			'fr' => '100\’000 signatures en 1,5 ans',
			'it' => '100\'000 firme in un anno e mezzo'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '50\'000 Unterschriften in 1 Jahr',
			'fr' => '50\’000 signature en 1 an',
			'it' => '50\'000 firme in un anno'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);



$question = array(
	'de' => 'Mit einer Volksinitiative auf Bundesebene wird über folgende Vorlage abgestimmt:',
	'fr' => 'Avec une initiative populaire au niveau fédérale, on vote sur :',
	'it' => 'Per un\’iniziativa popolare a livello federale si vota su:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Reglement',
			'fr' => 'Le règlement',
			'it' => 'un regolamento'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Verordnung',
			'fr' => ' Une ordonnance',
			'it' => 'un\’ordinanza'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Gesetz',
			'fr' => 'Une loi',
			'it' => 'una legge'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Verfassung (BV)',
			'fr' => 'La Constitution',
			'it' => 'la Costituzione'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Unser Staat ist wie folgt aufgebaut:',
	'fr' => 'La structure étatique de la Suisse est:',
	'it' => 'La struttura della Svizzera è'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'föderalistisch',
			'fr' => 'Fédéraliste',
			'it' => 'federalista'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'zentralistisch',
			'fr' => 'Centraliste',
			'it' => 'centralista'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'diktatorisch',
			'fr' => 'Dictatoriale',
			'it' => 'dittatoriale'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'anarchistisch',
			'fr' => 'Anarchiste',
			'it' => 'anarchica'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Ziel eines fakultativen Referendums ist es, ein vom Parlament beschlossenes Gesetz dem Volk zur Abstimmung zu unterbreiten. Diese Aussage ist',
	'fr' => 'L’objectif d’un référendum facultatif est de proposer une loi votée par le Parlement au peuple. Cette affirmation est',
	'it' => 'Scopo di un referendum facoltativo è quello di sottoporre al voto popolare una legge approvata dal parlamento. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Der Bundespräsident ist für 5 Jahre gewählt und kann in wichtigen Fragen alleine entscheiden, d.h. das Kollegialprinzip im Bundesratsgremium gilt für ihn nicht. Diese Aussage ist',
	'fr' => 'Le président de la Confédération est élu pour 5 ans et peux décider seul sur des questions importantes, c’est-à-dire que le principe de la collégialité au Conseil fédéral ne s’applique pas à lui. Cette affirmation est ',
	'it' => 'Il presidente della Confederazione è eletto per 5 anni e può decidere autonomamente su questioni importanti; significa che a lui non si applica il principio della collegialità. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Konkordanzdemokratie heisst, dass alle führenden Parteien (von links bis rechts) in einer Regierung vertreten sind. Dies im Unterschied zur Konkurrenzdemokratie. Diese Aussage ist',
	'fr' => 'Dans une démocratie de concordance, toutes les forces politiques importantes (de gauche à droite) sont représentées dans un gouvernement, ce qui n\'est pas le cas dans une démocratie concurrentielle. Cette affirmation est',
	'it' => 'Concordanza significa che tutti i partiti di maggioranza (da destra a sinistra) sono presenti nel governo. Questa è anche la differenza con la democrazia maggioritaria. Giusto o sbagliato?'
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
			'it' => 'Giusto',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Welche der folgenden Eigenschaften gehört NICHT zu den unverzichtbaren Kriterien eines Staates?',
	'fr' => 'Laquelle des propriétés suivantes ne fait-elle PAS partie des critères indispensables d\'un Etat ?',
	'it' => 'Quali delle seguenti caratteristiche NON fanno parte dei criteri irrinunciabili di uno stato?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Territorium',
			'fr' => 'le territoire', 
                       'it' => 'il territorio'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Gesetzgebung',
			'fr' => 'la législation',
			'it' => 'la legislazione'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Souveränität',
			'fr' => 'la souveraineté',
			'it' => 'la sovranità'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Armee',
			'fr' => 'l\'armée',
			'it' => 'l\’esercito'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Unter "Souveränität" verstehen wir den Willen eines Staates zur Einheit, Unabhängigkeit und Freiheit. Diese Aussage ist',
	'fr' => 'Ce qui est important pour un Etat, c\'est la « souveraineté », c\'est-à-dire la volonté d\'union, d\'indépendance et de liberté. Cette affirmation est',
	'it' => 'La sovranità è importante per uno Stato e con questo si intende la volontà di essere uniti, di restare indipendenti e liberi. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Souveränität gegen Innen bedeutet, im Besitz der Staatsgewalt zu sein, d.h. zu bestimmen, was gilt. Diese Aussage ist',
	'fr' => 'La souveraineté vis-à-vis de l\'intérieur signifie être en possession du pouvoir de l\'Etat, c\'est-à-dire déterminer ce qui vaut. Cette affirmation est',
	'it' => 'Sovranità interna significa disporre del potere e avere la facoltà di definire le regole della convivenza. Giusto o sbagliato? '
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Souveränität gegen Innen bedeutet, dass ein Staat mit andern Staaten auf gleichberechtigter Ebene verhandeln, Verträge abschliessen und über Krieg oder Frieden entscheiden kann. Diese Aussage ist',
	'fr' => 'La souveraineté vis-à-vis de l\'intérieur signifie qu\'un Etat peut négocier, conclure des accords et décider de la paix ou de la guerre sur un pied d\'égalité avec d\'autres Etats. Cette affirmation est',
	'it' => 'Sovranità interna significa che uno stato può trattare con altri stati, stipulare contratti e decidere per la pace o la guerra. Giusto o sbagliato?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'juste',
			'it' => 'giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Wenn die Staatsgewalt von einer gewählten Gruppe ausgeübt wird, sprechen wir  ',
	'fr' => 'Lorsque le pouvoir est exercé par un groupe élu, l\'on parle',
	'it' => 'Quando il potere è esercitato da persone regolarmente elette si parla di: '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'von einer Diktatur',
			'fr' => 'd\'une dictature',
			'it' => 'dittatura'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'von einer Monarchie',
			'fr' => 'd\'une monarchie',
			'it' => 'monarchia'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'vom Parlament',
			'fr' => 'd\'un parlement',
			'it' => 'parlamento'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'von einer Anarchie',
			'fr' => 'd\'une anarchie',
			'it' => 'anarchia'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Demokratie bedeutet, dass die Staatsgewalt beim Volk liegt. Diese Aussage ist',
	'fr' => 'L\'on parle de démocratie lorsque le pouvoir se trouve entre les mains du peuple. Cette affirmation est',
	'it' => 'Democrazia significa che il potere è nelle mani del popolo. Giusto o sbagliato?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'it' => 'giusto',
			'fr' => 'juste',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Gewaltentrennung bedeutet, dass die Staatsgewalt in eine Exekutive, Legislative und Gesetzgebung unterteilt wird. Diese Aussage ist',
	'fr' => 'L\'on parle de séparation des pouvoirs lorsque le pouvoir est subdivisé en exécutif, législatif et législation. Cette affirmation est',
	'it' => 'Divisione dei poteri significa che esiste una suddivisione in esecutivo, legislativo e giudiziario. Giusto o sbagliato?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'juste',
			'it' => 'giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => '"Gesetze erlassen" ist Aufgabe der',
	'fr' => 'Edicter des lois est la tâche',
	'it' => 'Fare le leggi è compito del potere:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Legislative',
			'fr' => 'du pouvoir législatif',
			'it' => 'legislativo'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Exekutive',
			'fr' => 'du pouvoir exécutif',
			'it' => 'esecutivo'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Judikative',
			'fr' => 'du pouvoir judiciaire',
			'it' => 'giudiziario'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Alternative',
			'fr' => 'du pouvoir alternatif',
			'it' => 'alternativo'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => '"Gesetze anwenden" ist Aufgabe der',
	'fr' => 'L\'application des lois est la tâche',
	'it' => '"L’applicazione delle leggi" è compito del potere:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Legislative',
			'fr' => 'du pouvoir législatif',
			'it' => 'legislativo'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Exekutive',
			'fr' => 'du pouvoir exécutif',
			'it' => 'esecutivo'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Judikative',
			'fr' => 'du pouvoir judiciaire',
			'it' => 'giudiziario'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Alternative',
			'fr' => 'du pouvoir alternatif',
			'it' => 'alternativo'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => '"Recht sprechen" ist Aufgabe der',
	'fr' => 'L\'administration de la justice est la tâche ',
	'it' => 'l’amministrazione della giustizia è compito del potere:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Legislative',
			'fr' => 'du pouvoir législatif',
			'it' => 'legislativo'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Exekutive',
			'fr' => 'du pouvoir exécutif',
			'it' => 'giudiziario'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Judikative',
			'fr' => 'du pouvoir judiciaire',
			'it' => 'esecutivo'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Alternative',
			'fr' => 'du pouvoir alternatif',
			'it' => 'alternativo'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Der Gemeinderat oder Stadtrat erfüllt auf Gemeindeebene die Funktion der Exekutive. Diese Aussage ist',
	'fr' => 'L\'Assemblée communale ou le Grand conseil est l\'exécutif communal. Cette affirmation est',
	'it' => 'Il Consiglio comunale o l’Assemblea comunale adempiono, a livello comunale, alle funzioni dell\' esecutivo. Giusto o sbagliato? '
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'In modernen Staaten ist die Rechtsgebung wie folgt aufgebaut (Reihenfolge vom Allgemeinen zum Speziellen):',
	'fr' => 'Dans un Etat moderne, la législation est constituée de la manière suivante (allant du général aux spécifications) :',
	'it' => 'Negli stati moderni la gerarchia del diritto è la seguente:( dal generale al particolare):'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Gesetz, Verordnung, Verfassung, Reglement',
			'fr' => 'lois, ordonnances d\'exécution, Constitution, règlements',
			'it' => 'Leggi, Ordinanze, Costituzione, Regolamenti'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Reglement, Gesetz, Verordnung, Verfassung',
			'fr' => 'règlements, lois, ordonnances d\'application, Constitution',
			'it' => 'Regolamenti, Leggi, Ordinanze, Costituzione'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Verfassung, Gesetz, Verordnung, Reglement',
			'fr' => 'Constitution, lois, ordonnances d\'application, règlements',
			'it' => 'Costituzione, Leggi, Ordinanze, Regolamenti'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Verfassung, Gesetz, Reglement, Verordnung',
			'fr' => 'Constitution, lois, règlements, ordonnances d\'application',
			'it' => 'Costituzione, Leggi, Regolamenti, Ordinanze'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Wenn wir die Rechte und Pflichten der Bürgerinnen und Bürger in einem Staat erfahren wollen, werfen wir einen Blick in ',
	'fr' => 'Les droits et les obligations des citoyens d\'un Etat sont contenus dans',
	'it' => 'Se vogliamo conoscere diritti e doveri di ogni cittadino in uno stato diamo uno sguardo...  '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'die Verordnungen',
			'fr' => 'les ordonnances d\'application',
			'it' => 'alle ordinanze'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'die Gesetze',
			'fr' => 'les lois',
			'it' => 'alle leggi'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'die Verfassung',
			'fr' => 'la Constitution',
			'it' => 'alla Costituzione'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'die Reglemente',
			'fr' => 'les règlements',
			'it' => 'ai regolamenti'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Übernimmt der Stimmbürger legislative Aufgaben in grösserer Zahl, sprechen wir von einer direkten Demokratie. Diese Aussage ist',
	'fr' => 'Lorsque le citoyen assume de nombreuses tâches législatives, l\'on parle de démocratie directe. Cette affirmation est',
	'it' => 'Se all\'elettore vengono riservate parecchie funzioni di carattere legislativo si parla di democrazia diretta. Giusto o sbagliato? '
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Wie viele Ständeräte dürfen in den Halbkantonen OW, NW, BS, BL, AI und AR maximal gewählt werden?',
	'fr' => 'Combien de conseillers aux Etats peuvent être élus par un demi-canton (OW, NW, BS, BL, AI, AR) ?',
	'it' => 'Quanti consiglieri agli Stati possono essere eletti in ogni semi – Cantone? (OW, NW, BS, BL, AI, AR)'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '1',
			'fr' => '1',
			'it' => '1'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '2',
			'fr' => '2',
			'it' => '2'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '3',
			'fr' => '3',
			'it' => '3'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '4',
			'fr' => '4',
			'it' => '4'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'In der Schweiz werden Gesetze auf Bundesebene von der Vereinigten Bundesversammlung verabschiedet. Diese Aussage ist',
	'fr' => 'En Suisse, les lois fédérales sont approuvées par les deux Chambres réunies. Cette affirmation est',
	'it' => 'In Svizzera le leggi vengono votate dall\'Assemblea Federale (Consiglio degli Stati e Consiglio Nazionale, assieme) Giusto o sbagliato? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'juste',
			'it' => 'giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Auf allen Ebenen haben wir in der Schweiz Berufsparlamente. Diese Aussage ist',
	'fr' => 'La Suisse connaît à tous les niveaux des parlements professionnels. Cette affirmation est',
	'it' => ' La Svizzera ha, ad ogni livello, parlamentari professionisti. Questa affermazione è: '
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Aus wieviel Mitgliedern besteht der Schweizer Bundesrat?',
	'fr' => 'De combien de membres le Conseil fédéral suisse se compose-t-il ?',
	'it' => 'Da quanti membri è composto il Consiglio federale?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '3',
			'fr' => '3',
			'it' => '3'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '7',
			'fr' => '7',
			'it' => '7'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '9',
			'fr' => '9',
			'it' => '9'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '12',
			'fr' => '12',
			'it' => '12'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'In welchem Land herrscht Konkordanzdemokratie?',
	'fr' => 'Quel pays connaît la démocratie de concordance?',
	'it' => 'In quale Stato si attua la democrazia di concordanza?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'USA',
			'fr' => 'USA',
			'it' => 'USA',
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'D',
			'fr' => 'D',
			'it' => 'D'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'F',
			'fr' => 'F',
			'it' => 'F'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'CH',
			'fr' => 'CH',
			'it' => 'CH'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Der Bund darf nur Aufgaben übernehmen, die ihm ausdrücklich in der Bundesverfassung übertragen sind. Alle anderen staatlichen Aufgaben werden von den Kantonen geregelt. Diese Aussage ist',
	'fr' => 'La Confédération n\'assume que des tâches qui lui sont expressément déléguées par la Constitution \' toutes les autres tâches étatiques sont réglées par les cantons. Cette affirmation est',
	'it' => 'La Confederazione  può occuparsi soltanto dei compiti che le sono stati conferiti espressamente dalla Costituzione; tutti gli altri compiti vengono regolati dai Cantoni. Giusto o sbagliato? '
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Alle Schweizerinnen und Schweizer ab 20 Jahre haben das aktive und passive Wahlrecht. Diese Aussage ist',
	'fr' => 'Tous les citoyens suisses ont le droit de vote actif et passif à partir de 20 ans. Cette affirmation est',
	'it' => 'Tutti gli svizzeri hanno il diritto di voto (attivo e passivo) dal compimento del ventesimo anno. Giusto o sbagliato? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'juste',
			'it' => 'giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Unter "passivem Wahlrecht" wird das Recht "gewählt zu werden" verstanden. Diese Aussage ist',
	'fr' => 'Le droit de vote \'passif\' est celui d\'être élu. Cette affirmation est',
	'it' => 'Per “diritto passivo”si intende il diritto di essere eletti. Giusto o sbagliato?'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Wer wählen darf ist auch stimmberechtigt. Diese Aussage ist',
	'fr' => 'Celui qui a le droit d\'élire ses représentants a aussi le droit de voter sur des objets. Cette affirmation est',
	'it' => ' Chi ha il diritto di eleggere i propri rappresentanti gode pure del diritto di essere eletto. Giusto o sbagliato?'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Wann ist die Schweiz der UNO beigetreten?',
	'fr' => 'Quand la Suisse a-t-elle adhéré à l\'ONU?',
	'it' => 'Quando ha aderito la Svizzera all\’ONU?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '1945',
			'fr' => '1945',
			'it' => '1945'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '1968',
			'fr' => '1968',
			'it' => '1968'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '2002',
			'fr' => '2002',
			'it' => '2002'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '2005',
			'fr' => '2005',
			'it' => '2005'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Zu den Hauptaufgaben der UN gehören die Sicherung des Weltfriedens, der Schutz der Menschrechte und die Beachtung des Völkerrechts. Diese Aussage ist',
	'fr' => 'Le maintien de la paix au niveau mondial, la sauvegarde des droits humains et le respect du droit international public font partie des missions principales de l\'ONU. Cette affirmation est',
	'it' => 'Tra i compiti principali dell\’ONU vi sono: la garanzia della pace nel mondo, la protezione dei diritti dell\'uomo e il rispetto del diritto internazionale. Giusto o sbagliato? '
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Die Schweizer Post ist im Besitz des Bundes. Diese Aussage ist',
	'fr' => 'La Poste suisse appartient à la Confédération. Cette affirmation est',
	'it' => 'La Posta svizzera appartiene alla Confederazione. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Die meisten Elektrizitätswerke sind im Besitz des Bundes. Diese Aussage ist',
	'fr' => 'La plupart des centrales électriques appartiennent à  la Confédération. Cette affirmation est',
	'it' => 'La maggior parte delle centrali elettriche appartiene alla Confederazione. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Die Schweizerischen Bundesbahnen (SBB) gehören dem Bund. Diese Aussage ist',
	'fr' => 'Les Chemins de fer fédéraux (CFF) appartiennent à  la Confédération. Cette affirmation est',
	'it' => 'Le ferrovie federali appartengono alla Confederazione. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Bei einer der folgenden Personen handelt es sich NICHT um einen Bundesrat bzw. einer Bundesrätin. Bei welcher?',
	'fr' => 'Laquelle de ces personnes n\'est PAS membre du Conseil fédéral? ',
	'it' => 'Quale, tra le seguenti persone, non fa pare de Consiglio federale:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Didier Burkhalter',
			'fr' => 'Didier Burkhalter',
			'it' => 'Didier Burkhalter'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Simonetta Sommaruga',
			'fr' => 'Simonetta Sommaruga',
			'it' => 'Simonetta Sommaruga'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ueli Maurer',
			'fr' => 'Ueli Maurer',
			'it' => 'Ueli Maurer'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Christoph Blocher',
			'fr' => 'Christoph Blocher',
			'it' => 'Christoph Blocher'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Welcher der folgenden Bundesräte ist der amtsjüngste?',
	'fr' => 'Lequel des Conseillers fédéraux suivants est le/la plus jeune ?',
	'it' => 'Quale tra i seguenti Consiglieri federali è il più giovane'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Doris Leuthard',
			'fr' => 'Doris Leuthard',
			'it' => 'Doris Leuthard'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Alain Berset',
			'fr' => 'Alain Berset',
			'it' => 'Alain Berset'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Didier Burkhalter',
			'fr' => 'Didier Burkhalter',
			'it' => 'Didier Burkhalter'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ueli Maurer',
			'fr' => 'Ueli Maurer',
			'it' => 'Ueli Maurer'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Bei welcher der folgenden Persönlichkeiten handelt es sich um eine Bundesrätin?',
	'fr' => 'Laquelle de ces personnalités est membre du Conseil fédéral?',
	'it' => 'Quale tra le seguenti personalità, è membro del Consiglio federale?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Corina Casanova',
			'fr' => 'Corina Casanova',
			'it' => 'Corina Casanova'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Doris Leuthard',
			'fr' => 'Doris Leuthard',
			'it' => 'Doris Leuthard'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Corine Mauch',
			'fr' => 'Corine Mauch',
			'it' => 'Corine Mauch'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Marina Carobbio',
			'fr' => 'Marina Carobbio',
			'it' => 'Marina Carobbio'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Bei welchem der folgenden Politiker handelt es sich um einen Bundesrat?',
	'fr' => 'Lequel de ces politiciens est membre du Conseil fédéral?',
	'it' => 'Quale, tra i seguenti politici, è membro del Consiglio federale:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Filippo Leutenegger',
			'fr' => 'Filippo Leutenegger',
			'it' => 'Filippo Leutenegger'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ueli Maurer',
			'fr' => 'Ueli Maurer',
			'it' => 'Ueli Maurer'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Christian Levrat',
			'fr' => 'Christian Levrat',
			'it' => 'Christian Levrat'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Fulvio Pelli',
			'fr' => 'Fulvio Pelli',
			'it' => 'Fulvio Pelli'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Alain Berset ist Vorsteher des folgenden Departements:',
	'fr' => 'Alain Berset est chef du département suivant:',
	'it' => 'Alain Berset è capo del dipartimento:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'EDI, Eidgenössisches Departement des Innern',
			'fr' => 'DFI',
			'it' => 'DFI'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'EFD, Eidgenössisches Finanzdepartement',
			'fr' => 'DFF',
			'it' => 'DFF'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'EVD, Eidgenössisches Volkswirtschaftsdepartement',
			'fr' => 'DFE',
			'it' => 'DFE'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'EDA, Eidgenössisches Departement für auswärtige Angelegenheiten',
			'fr' => 'DFAE',
			'it' => 'DFAE'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Didier Burkhalter ist Vorsteher des folgenden Departements:',
	'fr' => 'Didier Burkhalter est chef de ce département:',
	'it' => 'Didier Burkhalter è a capo del Dipartimento:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'EDI, Eidgenössisches Departement des Innern',
			'fr' => 'DFI',
			'it' => 'DFI'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'EFD, Eidgenössisches Finanzdepartement',
			'fr' => 'DFF',
			'it' => 'DFF'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'EVD, Eidgenössisches Volkswirtschaftsdepartement',
			'fr' => 'DFE',
			'it' => 'DFE'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'EDA, Eidgenössisches Departement für auswärtige Angelegenheiten',
			'fr' => 'DFAE',
			'it' => 'DFAE'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Ueli Maurer steht folgendem Departement vor:',
	'fr' => 'Ueli Maurer est à  la tête de ce département:',
	'it' => 'Ueli Maurer è alla testa di quale Dipartimento?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'VBS, Eidgenössisches Departement für Verteidigung, Bevölkerungsschutz und Sport',
			'fr' => 'DDPS',
			'it' => 'DDPS'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'EVD, Eidgenössisches Volkswirtschaftsdepartement',
			'fr' => 'DFE',
			'it' => 'DFE'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'UVEK, Eidgenössisches Departement für Umwelt, Verkehr, Energie und Kommunikation',
			'fr' => 'DETEC',
			'it' => 'DATEC'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'EJPD, Eidgenössisches Justiz- und Polizeidepartement',
			'fr' => 'DFJP',
			'it' => 'DFGP'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Motion: Der Bundesrat erhält von den eidgenössischen Räten den Auftrag, ein Gesetz auszuarbeiten. Diese Aussage ist',
	'fr' => 'Motion: Le Conseil fédéral reçoit du Parlement la tâche de rédiger une loi. Cette affirmation est',
	'it' => 'Il Parlamento affida al Consiglio federale il compito di elaborare una nuova legge. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Bei einem Gegenentwurf des Parlaments zu einem Initiativtext werden dem Volk drei Fragen auf dem Stimmzettel vorgelegt:
1.) Initiativtext, 2.) Gegenentwurf, 3.) Stichfrage, welcher Vorlage den Vorrang zu geben ist, wenn Initiativtext und Gegenentwurf angenommen werden.
Diese Aussage ist',
	'fr' => 'Lorsque le Parlement présente un contre-projet, le texte d’initiative comporte trois questions : 
1.) Le texte de l\'initiative, 2.) le contre-projet, 3.) la question subsidiaire détermine lequel des deux textes entrera en vigueur s’ils ont tous deux recueillis la majorité',
	'it' => 'Quando il parlamento presenta un controprogetto, il testo dell’iniziativa presenta tre domande:
1.	Il testo dell\’iniziativa,2. il controprogetto, 3.la domanda sussidiaria con la quale si attribuisce la preferenza nel caso in cui le due proposte raggiungano entrambe la maggioranza'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Das Parlament kann dem Volk einem Gegenentwurf zu einer Volksinitiative unterbreiten. Diese Aussage ist',
	'fr' => 'Le Parlement peut proposer au peuple une contre-proposition à l\'initiative. Cette affirmation est', 
	'it' => 'Il Parlamento può sottoporre al popolo un controprogetto a una iniziativa. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Eine Änderung unserer Bundesverfassung (BV) kann über eine Volksinitiative und über ein obligatorisches Referendum erreicht werden. Diese Aussage ist',
	'fr' => 'Une modification de la Constitution fédérale (CF) peut être réalisée par une initiative populaire et un référendum obligatoire. Cette affirmation est',
	'it' => 'Una modifica della Costituzione Federale si raggiunge per mezzo di un\’iniziativa popolare e di un referendum obbligatorio. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Konkurrenzdemokratie: Eine Partei allein oder mehrere Parteien zusammen bilden eine Koalition und wollen damit die Mehrheit im Parlament erreichen mit dem Ziel, die Regierung zu stellen. Diese Aussage ist',
	'fr' => 'Politique de la concurrence: Un ou plusieurs partis forment une coalition et veulent ainsi obtenir une majorité au parlement, ceci dans le but de constituer un gouvernement. p. ex. Allemagne, Italie',
	'it' => 'Democrazia della concorrenza significa che un solo partito o più partiti si coalizzano per raggiungere la maggioranza parlamentare e poter governare, p.e. Italia, Germania. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusta'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliata'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Wer erlässt in einem Kanton sicher keine Gesetze?',
	'fr' => 'Quel organe cantonal n\'édicte en aucun cas des lois?',
	'it' => 'Quale organo Cantonale non può emanare alcuna legge?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Regierungsrat',
			'fr' => 'le Conseil d\'Etat',
			'it' => 'Il governo cantonale'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Kantonsrat',
			'fr' => 'le Conseil cantonal',
			'it' => 'Il Consiglio cantonale'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Der grosse Rat',
			'fr' => 'le Grand conseil',
			'it' => 'Il Gran Consiglio'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Die Landsgemeinde',
			'fr' => 'la Landsgemeinde',
			'it' => 'La Landsgemeinde'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Der Regierungsrat heisst in einigen Kantonen Staatsrat. Diese Aussage ist',
	'fr' => 'Dans quelques cantons, le Gouvernement s\'appelle le Conseil d\'Etat. Cette affirmation est',
	'it' => 'Il Governo cantonale in altri cantoni si chiama diversamente, p. es. Consiglio di Stato. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Ein Vermittler oder eine Friedensrichterin erfüllen die judikative Funktion auf Kantonsebene. Diese Aussage ist',
	'fr' => 'Un médiateur ou un juge de paix remplit une fonction judiciaire au niveau cantonal. Cette affirmation est',
	'it' => 'Un giudice di pace o un mediatore adempiono la funzione  di potere giudiziario a livello cantonale. Giusto o sbagliato?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'juste',
			'it' => 'giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Der Unterschied zwischen der direkten und der parlamentarischen Demokratie besteht darin, dass die Souveränität entweder beim Volk oder beim Parlament liegt. Diese Aussage ist',
	'fr' => 'La différence entre une démocratie directe et une démocratie parlementaire est que le pouvoir se trouve soit entre les mains du peuple, soit entre les mains du parlement. Cette affirmation est',
	'it' => 'La differenza tra la democrazia diretta e quella parlamentare consiste nel fatto che la sovranità è delegata al parlamento o è detenuta dal popolo. Giusto o sbagliato? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'juste',
			'it' => 'giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Welcher der folgenden Kantone stellt nur je einen National- und Ständerat?',
	'fr' => 'Lequel des cantons suivants n\'a qu\'un conseiller national et qu\'un conseiller aux Etats?',
	'it' => 'Quale dei seguenti cantoni può eleggere solo un Consigliere nazionale ed un Consigliere agli Stati? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Glarus',
			'fr' => 'Glaris',
			'it' => 'Glarona'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Genf',
			'fr' => 'Genève',
			'it' => 'Ginevra'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Graubünden',
			'fr' => 'le canton des Grisons',
			'it' => 'Grigioni '
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Sankt Gallen',
			'fr' => 'St-Gall',
			'it' => 'San Gallo'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Welcher Funktionsträger wird NICHT von der Vereinigten Bundesversammlung gewählt?',
	'fr' => 'Quelle personne n\'est pas élue par les Chambres réunies ?',
	'it' => 'Quale carica NON viene eletta dall\'Assemblea Federale? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Bundeskanzler',
			'fr' => 'le Chancelier de la Confédération',
			'it' => 'Cancelliere Federale'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Bundesrichter',
			'fr' => 'un juge fédéral',
			'it' => 'Giudice Federale'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Bundesrat',
			'fr' => 'un conseiller fédéral',
			'it' => 'Consigliere Federale'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Bundesweibel',
			'fr' => 'l\'huissier fédéral',
			'it' => 'Usciere Federale'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Alle Gesetzgebungsvorhaben auf  Bundesebene werden in beiden Kammern behandelt und müssen von beiden Kammern angenommen werden. Im sogenannten Differenzbereinigungsverfahren werden allenfalls unterschiedliche Beschlüsse zu einem Konsens geführt. Diese Aussage ist',
	'fr' => 'Tous les projets de lois au niveau fédéral sont traités dans les deux Chambres et doivent être approuvés par l\'une et l\'autre. En cas de différents éventuels, une procédure d\'élimination des divergences tente de résoudre les conflits. Cette affirmation est',
	'it' => 'Tutte le leggi a livello federale vengono trattate da entrambe  le camere e devono essere accettate in ognuna. In caso di divergenze tra le camere viene creata una commissione arbitrale dove si tenta di trovare il consenso. Questa affermazione è: giusto o sbagliata? '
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Die folgenden Bundesräte führen 2012 die anschliessend aufgezählten Departemente: Burkhalter, Berset, Leuthard, Maurer.',
	'fr' => 'En 2012, les conseillers fédéraux Burkhalter, Berset, Leuthard, Maurer sont à la tête des départements suivants :',
	'it' => 'Nel 2012 i seguenti Consiglieri Federali sono a capo dei seguenti dipartimenti:  Burkhalter, Berset, Leuthard, Maurer.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'EDA, EDI, EVD, EFD',
			'fr' => 'DFAE, DFI, DFE, DFF',
			'it' => 'DFAE, DFI, DFE, DFF'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'EDA, UVEK, EJPD, VBS',
			'fr' => 'DFAE, DETEC, DFJP, DDPS',
			'it' => 'DFAE, DATEC, DFGP, DDPS'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'EDA, EDI, UVEK, VBS',
			'fr' => 'DFAE, DFI, DFE, DDPS',
			'it' => 'DFAE, DFI, DFE, DDPS'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'EDA, EVD, VBS, EDI',
			'fr' => 'DFAE, DFE, DDPS, DFI',
			'it' => 'DFAE, DFE, DDPS, DFI'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Das Schweizer Staatsoberhaupt ist der Bundespräsident. Diese Aussage ist',
	'fr' => 'Le chef de l\'Etat suisse est le président de la Confédération. Cette affirmation est',
	'it' => 'A capo della Svizzera c\’è il presidente della Confederazione. Giusto o sbagliato?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'juste',
			'it' => 'giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'sbagliato',
                        'it' => 'Falso'
                ),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Hauptvorteile des Föderalismus sind der intensive (Standort-)Wettbewerb  der Kantone und der geringere Verwaltungsaufwand. Diese Aussage ist',
	'fr' => 'Les avantages principaux du fédéralisme sont la concurrence intense entre les différents cantons et des charges administratives plus basses. Cette affirmation est',
	'it' => 'I vantaggi principali del federalismo sono la forte concorrenza (di luogo) dei cantoni e la ridotta burocrazia. Giusto o sbagliato?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'juste',
			'it' => 'giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Wenn ein Stimmbürger bei Nationalratswahlen eine eigene Liste mit Kandidatennamen aus unterschiedlichen Parteien zusammenstellt, nennt man dies',
	'fr' => 'Le procédé utilisé par le citoyen qui compose sa propre liste de candidats de partis différents pour l\'élection des conseillers nationaux s\'appelle',
	'it' => 'Il procedimento utilizzato da un cittadino che allestisce una propria scheda con nomi di candidati di vari partiti nell\’elezione del consiglio Nazionale si chiama:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Kumulieren',
			'fr' => 'le cumul',
			'it' => 'cumulare'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Panaschieren',
			'fr' => 'le panachage',
			'it' => 'panachage'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Multiplizieren',
			'fr' => 'la multiplication',
			'it' => 'moltiplicare'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Integrieren',
			'fr' => 'l\'intégration',
			'it' => 'integrare'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Wann braucht es KEIN Volks- und Ständemehr?',
	'fr' => 'Quand une majorité du peuple et des Etats n\'est-elle PAS requise?',
	'it' => 'Quando non è necessaria la maggioranza del popolo e quella dei Cantoni?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Bei Verfassungsänderungen',
			'fr' => 'modifications constitutionnelles',
			'it' => 'modifica della Costituzione'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Bei obligatorischen Referenden',
			'fr' => 'référendums obligatoires',
			'it' => 'nei referendum obbligatori'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Beim Beitritt zu internatinalen Organisationen',
			'fr' => 'adhésion à des organisations internationales',
			'it' => 'Per l\'adesione a organizzazioni internazionali'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Bei Gesetzesänderungen',
			'fr' => 'modifications de lois',
			'it' => 'per modifiche di leggi'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Referenden werden oft als "Motor der Politik" bezeichnet. Diese Aussage ist',
	'fr' => 'Les référendums sont souvent qualifiés de « moteurs de la politique ». Cette affirmation est',
	'it' => 'I referendum vengono chiamati spesso il motore della politica?, questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Welche Partei ist gemäss ihrer Wählerstärke auf Bundesebene die grösste?',
	'fr' => 'Lequel de ces partis est le plus grand au niveau fédéral en termes d\'électeurs?',
	'it' => 'Quale partito è la prima forza elettorale a livello federale ? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'SVP',
			'fr' => 'UDC',
			'it' => 'UDC'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'SP',
			'fr' => 'PSS',
			'it' => 'PS'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'CVP',
			'fr' => 'PDC',
			'it' => 'PPD'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'FDP',
			'fr' => 'PLR',
			'it' => 'PLR'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Welche Partei ist die älteste der Schweiz?',
	'fr' => 'Lequel de ces partis est le plus ancien de la Suisse?',
	'it' => 'Quale partito è la seconda forza elettorale a livello federale? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'SVP',
			'fr' => 'UDC',
			'it' => 'UDC'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'SP',
			'fr' => 'PSS',
			'it' => 'PS'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'CVP',
			'fr' => 'PDC',
			'it' => 'PPD'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'FDP',
			'fr' => 'PLR',
			'it' => 'PLR'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Welche Partei ist auf Bundesebene die jüngste?',
	'fr' => 'Lequel de ces partis est le plus jeune au niveau fédéral?',
	'it' => 'Quale partito a livello federale è il più giovane? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'GLP',
			'fr' => 'PVL',
			'it' => 'PES'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'SP',
			'fr' => 'PSS',
			'it' => 'PS'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'CVP',
			'fr' => 'PDC',
			'it' => 'PPD'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'BDP',
			'fr' => 'PBD',
			'it' => 'PBD'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Welche dieser Nationen hat KEIN Vetorecht im UN-Sicherheitsrat?',
	'fr' => 'Laquelle de ces nations n\'a PAS le droit de veto au Conseil de sécurité de l\'ONU?',
	'it' => 'Quale di queste nazioni NON ha diritto di veto nel consiglio di sicurezza dell\'ONU? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Frankreich',
			'fr' => 'la France',
			'it' => 'Francia'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Grossbritannien',
			'fr' => 'la Grande-Bretagne',
			'it' => 'Inghilterra'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Deutschland',
			'fr' => 'l\'Allemagne',
			'it' => 'Germania'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'China',
			'fr' => 'la Chine',
			'it' => 'Cina'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);

$question = array(
	'de' => 'Welches ist eine Sonderorganisation der UNO?',
	'fr' => 'Lequel des organismes suivants est une institution spécialisée du système des Nations Unies ?',
	'it' => 'Quale delle seguenti organizzazioni è specifica dell\'ONU?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'UNICEF',
			'fr' => 'UNICEF',
			'it' => 'UNICEF'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'UNESCO',
			'fr' => 'UNESCO',
			'it' => 'UNESCO'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'UNHCR',
			'fr' => 'UNHCR',
			'it' => 'UNHCR'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'UNEP',
			'fr' => 'UNEP',
			'it' => 'UNEP'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][1]);




