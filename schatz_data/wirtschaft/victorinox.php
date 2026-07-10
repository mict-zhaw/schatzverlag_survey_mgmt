<?php

// topic-id: $topic_ids[2]
// subtopic-id: $topic_ids[2]['subs'][10]


$question = array(
	'de' => 'Die Firma Victorinox hat ihren Sitz in Ibach, Schwyz, beschäftigt weltweit über 1800 Personen und erzielt einen Jahresumsatz von rund 500 Mio Franken. Diese Aussage ist',
	'fr' => 'L\'entreprise Victorinox a son siège à Ibach (Schwyz), occupe plus de 1800 personnes au niveau mondial et réalise un chiffre d\'affaires de près de CHF 500 millions. Cette affirmation est',
	'it' => 'La ditta Victorinox ha la propria sede a Ibach (Svitto), occupa più di 1800 persone a livello mondiale e realizza una cifra d’affari di quasi 500 milioni. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'Juste',
			'it' => 'giusta'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'Fausse',
			'it' => 'sbagliata'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][10]);

$question = array(
	'de' => 'Die Victorinox ist die grösste Messerschmiede Europas. Diese Aussage ist',
	'fr' => 'Victorinox est la plus grande coutellerie d\'Europe. Cette affirmation est',
	'it' => 'Victorinox è la più grande fabbrica di coltelli d’Europa. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'Juste',
			'it' => 'giusta'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'Fausse',
			'it' => 'sbagliata'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][10]);

$question = array(
	'de' => 'Welche Produktegruppe ist KEIN Bestandteil des Victorinox-Sortiments?',
	'fr' => 'Quel groupe de produits ne fait PAS partie de l\'assortiment de Victorinox?',
	'it' => 'Quale gruppo di prodotti non fa parte dell’assortimento di Victorinox?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Parfüms',
			'fr' => 'des parfums',
			'it' => 'profumi'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Uhren',
			'fr' => 'des montres',
			'it' => 'orologi'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Reisegepäck',
			'fr' => 'une ligne de bagages',
			'it' => 'linea di bagagli'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Sonnenbrillen ',
			'fr' => 'des lunettes de soleil',
			'it' => 'occhiali da sole'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][10]);

$question = array(
	'de' => 'Victorinox-Mitarbeiter mit einer Behinderung sind in der Regel sehr motiviert, engagiert und dankbar. Dies wirkt sich positiv auf das ganze Arbeitsumfeld aus. Diese Aussage ist',
	'fr' => 'Les collaborateurs de Victorinox qui vivent avec un handicap sont en général très motivés, engagés et reconnaissants, ce qui a un impact positif sur toute l\'atmosphère de travail. Cette affirmation est',
	'it' => 'I collaboratori di Victorinox che vivono con un andicap sono di solito molto motivati, impegnati e riconoscenti, questo ha un impatto positivo sull’ambiente di lavoro. Questa affermazione è'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'Juste',
			'it' => 'giusta'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'Fausse',
			'it' => 'sbagliata'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][10]);

$question = array(
	'de' => 'In welchem Leistungsbereich spielen ökologische Gesichtspunkte eine untergeordnete Rolle?',
	'fr' => 'Dans quel domaine les aspects écologiques jouent-ils un rôle mineur ?',
	'it' => 'In quale ambito gli aspetti ecologici hanno minore importanza?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'in der Gestaltung',
			'fr' => 'design',
			'it' => 'nel design'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'in der Materialauswahl',
			'fr' => 'choix des matériaux',
			'it' => 'nella scelta dei materiali'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'in der Produktion',
			'fr' => 'production',
			'it' => 'nella produzione'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'in der Verpackung',
			'fr' => 'emballage',
			'it' => 'nell’imballaggio'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][10]);

$question = array(
	'de' => 'Welcher "typisch schweizerische" Wert spielt für Victorinox eine vergleichsweise unwichtige Rolle?',
	'fr' => 'Laquelle de ces valeurs typiquement suisses joue un rôle comparativement mineur pour Victorinox ?',
	'it' => 'Quale,tra questi valori tipicamente svizzeri, ha meno importanza per Victorinox?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Zuverlässigkeit',
			'fr' => 'la fiabilité',
			'it' => 'l’affidabilità'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Kompromissbereitschaft',
			'fr' => 'le consensus',
			'it' => 'il consenso'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Genauigkeit',
			'fr' => 'la précision',
			'it' => 'la precisione'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Kostenbewusstsein',
			'fr' => 'les coûts',
			'it' => 'i costi'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][10]);

$question = array(
	'de' => 'Welches war KEIN Bestandteil des ersten Schweizer Soldatenmessers von Victorinox?',
	'fr' => 'Un élément ne faisait PAS partie du premier couteau d\'armée suisse de Victorinox. Lequel ?',
	'it' => 'Quale dei seguenti accessori non era previsto nel primo coltello per l’esercito svizzero Victorinox:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Dosenöffner',
			'fr' => 'l\'ouvre-boîte',
			'it' => 'l’apribottiglie'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Schraubendreher',
			'fr' => 'le tournevis',
			'it' => 'il cacciavite'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Korkenzieher',
			'fr' => 'le poinçon alésoir',
			'it' => 'il punteruolo'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Lochahle',
			'fr' => 'le tire-bouchon',
			'it' => 'il cavatappi'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][10]);

$question = array(
	'de' => 'Das erste Schweizer Offiziersmesser war nie offizieller Ausrüstungsgegenstand der Schweizer Armee. Diese Aussage ist',
	'fr' => 'Le premier couteau d\'officier n\'a jamais fait partie de l\'équipement officiel de l\'armée suisse. Cette affirmation est',
	'it' => 'Il primo coltello per ufficiali non ha mai fatto parte dell’equipaggiamento dell’armata svizzera. Questa affermazione è'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'Juste',
			'it' => 'giusta'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'Fausse',
			'it' => 'sbagliata'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][10]);

$question = array(
	'de' => 'Die Victorinox hat seit Ihrer Gründung vor über 125 Jahren nie Mitarbeiter entlassen. Diese Aussage ist',
	'fr' => 'Depuis sa fondation il y a plus de 125 ans, Victorinox n\'a jamais licencié de collaborateurs. Cette affirmation est',
	'it' => 'Dalla sua fondazione, oltre 125 anni fa, Victorinox non ha mai licenziato collaboratori. Questa affermazione è'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'Juste',
			'it' => 'giusta'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'Fausse',
			'it' => 'sbagliata'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][10]);

$question = array(
	'de' => 'Welches ist der jüngste Unternehmenspreis, den Victoinox erhalten hat?',
	'fr' => 'Quel est le dernier prix que l\'entreprise Victorinox a obtenu?',
	'it' => 'Qual è l’ultimo premio assegnato alla ditta Victorinox?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'den Fairness-Preis',
			'fr' => 'le prix Fairness',
			'it' => 'il premio Fairness'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'den Firmenpreis der Schweizerischen Umweltstiftung',
			'fr' => 'le prix de la « Schweizerische Umweltstiftung »',
			'it' => 'il premio della Fondazione svizzera per la protezione dell’ambiente'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'den European Quality Award',
			'fr' => 'l`European Quality Award',
			'it' => 'Il premio europeo Quality Award'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'einen Innovationspreis',
			'fr' => 'un prix consacré à l`innovation',
			'it' => 'un premio destinato all’innovazione'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][10]);

