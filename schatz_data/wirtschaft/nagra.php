<?php

// topic-id: $topic_ids[2]
// subtopic-id: $topic_ids[2]['subs'][6]


$question = array(
	'de' => 'Im folgenden Bereich entsteht KEIN radioaktiver Abfall:',
	'fr' => 'Le domaine suivant ne produit PAS des déchets radioactifs',
	'it' => 'Il seguente ambito non produce scorie radioattive:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Stromerzeugung',
			'fr' => 'production d‘électricité',
			'it' => 'produzione di elettricità'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Landwirtschaft',
			'fr' => 'agriculture',
			'it' => 'agricoltura'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Forschung',
			'fr' => 'recherche',
			'it' => 'ricerca'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Medizin',
			'fr' => 'médecine',
			'it' => 'medicina'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][6]);

$question = array(
	'de' => 'Das Zwischenlager für radioaktive Abfälle der Schweiz befindet sich in Würenlingen (AG). Diese Aussage ist',
	'fr' => 'Le dépôt intermédiaire pour les déchets radioactifs se retrouve à Würenlingen (AG)',
	'it' => 'Il deposito per le scorie radioattive si trova a Würenlingen (AG). Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'giusta'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'juste',
			'it' => 'sbagliata'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][6]);

$question = array(
	'de' => '"Exponentioneller Verlauf" des radioaktiven Zerfalls bedeutet, dass der Prozess zu Beginn sehr langsam und dann immer schneller erfolgt. Diese Aussage ist',
	'fr' => 'La "progression exponentielle" de la désintégration nucléaire signifie, que processus démarre très lentement, pour accélérer de plus en plus par la suite. Cette affirmation est',
	'it' => '"Progressione esponenziale della disintegrazione nucleare" significa che il processo si avvia molto lentamente e poi accelera col tempo sempre più in fretta. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'giusta'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'juste',
			'it' => 'sbagliata'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][6]);

$question = array(
	'de' => 'Die Zeit, die ein radioaktives Element benötigt, um 50% seines Zerfalls hinter sich zu lassen, nennt man:',
	'fr' => 'Le temps, qu\'un élément radioactif a besoin pour se désintégrer à 50%, se nomme',
	'it' => 'Il tempo necessario a un elemento radioattivo per disintegrarsi del 50 % è chiamato:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Halbzeit',
			'fr' => 'mi-temps',
			'it' => 'mezzo tempo,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Zerfallszeit',
			'fr' => 'temps de déclin',
			'it' => 'tempo di declino,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Strahlungszeit',
			'fr' => 'temps d‘irradiation',
			'it' => 'tempo di irradiazione,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Halbwertszeit',
			'fr' => 'demi-vie',
			'it' => 'mezza vita,'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][6]);

$question = array(
	'de' => 'Halbwertszeiten reichen von Sekundenbruchteilen bis zu Millionen von Jahren. Diese Aussage ist',
	'fr' => 'La durée d\'une demi-vie va de quelques fractions de secondes à plusieurs millions d\'années. Cette affirmation est',
	'it' => 'La durata della mezza – vita va da qualche frazione di secondo a parecchi milioni di anni. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][6]);

$question = array(
	'de' => 'Das Schweizer Kernenergiegesetz hält fest, dass die radioaktiven Abfälle im In- und Ausland entsorgt werden dürfen. Diese Aussage ist',
	'fr' => 'Le loi sur l\'énergie nucléaire indique que les déchets doivent être éliminés en Suisse et à l\'étranger. Cette affirmation est',
	'it' => 'La legge sull\'energia nucleare recita che le scorie devono essere eliminate in Svizzera e all\'estero. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][6]);

$question = array(
	'de' => 'Der Nachweis, dass radioaktive Abfälle langfristig sicher in der Schweiz entsorgt werden können, wurde erbracht. Diese Aussage ist',
	'fr' => 'La preuve que les déchets radioactifs peuvent être évacués sûrement et à long terme en Suisse a été apportée. Cette affirmation est',
	'it' => 'La prova che le scorie radioattive possono essere smaltite in sicurezza e a lungo termine in Svizzera è stata dimostrata. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][6]);

$question = array(
	'de' => 'Eine internationale Forschungsstätte zum Thema nukleare Entsorgung befindet sich seit längerem im Felslabor:',
	'fr' => 'Un centre international de recherche sur l\'évacuation des déchets nucléaires, se trouve depuis longtemps  dans un laboratoire souterrain situé à :',
	'it' => 'Un centro internazionale di ricerca sullo smaltimento delle scorie nucleari si trova da molto tempo in un laboratorio sotterraneo situato sul:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Grimsel',
			'fr' => 'Grimsel',
			'it' => 'Grimsel'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Brünig',
			'fr' => 'Brünig',
			'it' => 'Brünig'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Furka',
			'fr' => 'Furka',
			'it' => 'Furka'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ceneri',
			'fr' => 'Ceneri',
			'it' => 'Ceneri'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][6]);

$question = array(
	'de' => 'Die Lagerkapazität im Zwischenlager für hochaktive Abfälle ist zur Zeit erst zu einem Fünftel ausgelastet. Diese Aussage ist',
	'fr' => 'La capacité de stockage des déchets radioactifs du dépôt intermédiare est actuellement utilisée à un cinquième. Cette affirmation est',
	'it' => 'La capacità di immagazzinamento delle scorie radioattive nel deposito intermedio è occupata attualmente da un quinto delle sue capacità. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][6]);

$question = array(
	'de' => 'Wieviel Prozent der gesamten radioaktiven Abfallmenge ist hochaktiv?',
	'fr' => 'Quel est le pourcentage de déchets hautement radioactifs sur la totalité de ce type de déchets ?',
	'it' => 'A quanto ammonta la percentuale delle scorie altamente radioattive sul totale di questo tipo di scorie:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'über 25%',
			'fr' => 'plus que 25%',
			'it' => 'oltre il 25 %'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '20%',
			'fr' => '20%',
			'it' => '20 %'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '10%',
			'fr' => '10%',
			'it' => '10 %'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'weniger als 5%',
			'fr' => 'moins de 5%',
			'it' => 'meno del 5 %'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][6]);

$question = array(
	'de' => 'Für 50 Jahre Strom aus Kernkraftwerken fällt eine Pro-Kopf-Abfallmenge von einem Kilogramm hochaktive Abfälle an. Diese Aussage ist',
	'fr' => 'En 50 ans d\'exploitation, les centrales nucléaires ont produit une quantité de déchets hautement radioactifs d\'un kilogramme par habitant',
	'it' => 'In 50 anni di utilizzo le centrali nucleari hanno prodotto una quantità di scorie altamente radioattive pari a un chilogrammo per abitante. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][6]);

$question = array(
	'de' => 'Das Kürzel "Nagra" steht für:',
	'fr' => 'L\'abréviation "Nagra" signifie en français:',
	'it' => 'L\'abbreviazione NAGRA significa:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Nationale Genossenschaft für die Lagerung radioaktiver Abfälle',
			'fr' => 'société coopérative nationale pour l\'entreposage de déchets radioactifs',
			'it' => 'società cooperativa nazionale per l\'immagazzinamento delle scorie radioattive,'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Nationale Gesellschaft für die Entsorgung radioaktiver Abfälle',
			'fr' => 'société coopérative nationale pour l\'évacuation de déchets radioactifs',
			'it' => 'società cooperativa nazionale per l\'evacuazione delle scorie radioattive,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Nationale Gesellschaft für Verbreitung radioaktiver Abfälle',
			'fr' => 'société coopérative nationale pour la distribution de déchets radioactifs',
			'it' => 'società cooperativa nazionale per la distribuzione delle scorie radioattive,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Nationale Genossenschaft für radioaktive Aufbereitung',
			'fr' => 'société coopérative nationale pour le traitement de déchets radioactifs',
			'it' => 'società cooperativa nazionale per il trattamento delle scorie radioattive.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][6]);

$question = array(
	'de' => 'Die Giftigkeit schwach- und mittelaktiver  Abfälle erreicht nach 30\'000 Jahren ein natürliches Niveau. Aus Sicherheitsgründen rechnet die Nagra aber mit:',
	'fr' => 'Au bout de 30\'000 ans environ, la radiotoxicité des déchets de faible et moyenne activité égale les valeurs mesurées dans la nature. Pour des raisons de sécurité la Nagra l\'estime à:',
	'it' => 'Nell\'arco di 30\'000 anni circa la radioattività delle scorie deboli e medio attive corrisponderà agli stessi valori misurati in natura. Per motivi di sicurezza la Nagra li stima in:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '35\'000 Jahren',
			'fr' => '35\'000 ans',
			'it' => '35\'000 anni'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '50\'000 Jahren',
			'fr' => '50\'000 ans',
			'it' => '50\'000 anni'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '80\'000 Jahren',
			'fr' => '80\'000 ans',
			'it' => '80\'000 anni'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '100\'000 Jahren',
			'fr' => '100\'000 ans',
			'it' => '100\'000 anni'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][6]);

$question = array(
	'de' => 'Die Giftigkeit hochaktiver Abfälle erreicht nach 200\'000 Jahren ein natürliches Niveau. Aus Sicherheitsgründen rechnet die Nagra aber mit:',
	'fr' => 'Au bout de 200\'000 ans environ, la radiotoxicité des déchets de haute activité égale les valeurs mesurées dans la nature. Pour des raisons de sécurité la Nagra l\'estime à:',
	'it' => 'Nell\'arco di 200\'000 anni la radioattività delle scorie altamente radioattive sarà uguale a quella misurata in natura. Per motivi di sicurezza la Nagra li stima in:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '250\'000 Jahren',
			'fr' => '250\'000 ans',
			'it' => '250\'000 anni'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '500\'000 Jahren',
			'fr' => '500\'000 ans',
			'it' => '500\'000 anni'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '1 Mio. Jahren',
			'fr' => '1 millions d‘années',
			'it' => '1 milione di anni'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'über 1 Mio. Jahren',
			'fr' => 'plus de 1 million d\'années ',
			'it' => 'oltre un milione di anni'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][6]);

$question = array(
	'de' => 'Welcher Eigenschaft muss die Lagerung der radioaktiven Abfälle gemäss Kernenergiegesetz NICHT genügen:',
	'fr' => 'Quelle propriété de l\'évacuation des déchets radioactifs n\'est PAS contenue dans la loi sur l\'énergie nucléaire :',
	'it' => 'Quale proprietà dell\'evacuazione delle scorie radioattive non è contemplata nella legge sull\'energia nucleare:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'sicher',
			'fr' => 'sécuritaire',
			'it' => 'sicurezza'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'kontrollierbar',
			'fr' => 'contrôlable',
			'it' => 'controllabile'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'rückholbar',
			'fr' => 'récupérable',
			'it' => 'recuperabile'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'wirtschaftlich',
			'fr' => 'économique',
			'it' => 'economica'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][6]);

$question = array(
	'de' => 'Wann soll das Lager für hochaktive Abfälle frühstens den Betrieb aufnehmen?',
	'fr' => 'Quand débutera au plus tôt, la mise en service du dépôt destiné au stockage des déchets hautement radioactifs :',
	'it' => 'Quando si potrà utilizzare al più presto il deposito destinato alle scorie altamente radioattive:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '2020',
			'fr' => '2020',
			'it' => '2020'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '2030',
			'fr' => '2030',
			'it' => '2030'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '2040',
			'fr' => '2040',
			'it' => '2040'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '2050',
			'fr' => '2050',
			'it' => '2050'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][6]);

$question = array(
	'de' => 'Wann soll das Lager für schwach- bis mittelaktive Abfälle frühstens den Betrieb aufnehmen?',
	'fr' => 'Quand débutera au plus tôt, la mise en service du dépôt destiné au stockage des déchets de faible et de moyenne radioactivité :',
	'it' => 'Quando si potrà utilizzare al più presto il deposito destinato all\'immagazzinamento delle scorie di debole e media radioattività:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '2020',
			'fr' => '2020',
			'it' => '2020'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '2030',
			'fr' => '2030',
			'it' => '2030'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '2040',
			'fr' => '2040',
			'it' => '2040'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '2050',
			'fr' => '2050',
			'it' => '2050'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][6]);
