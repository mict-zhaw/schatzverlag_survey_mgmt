<?php

// topic-id: $topic_ids[2]
// subtopic-id: $topic_ids[2]['subs'][7]


$question = array(
	'de' => 'Die AFG ist Teil des Tertiären Sektors. Diese Aussage ist',
	'fr' => 'AFG est une entreprise du secteur tertiaire. Cette affirmation est ',
	'it' => 'AFG è un’industria del settore terziario. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => 'Das Kürzel AFG steht für Arbonia Forster Holding AG. Diese Aussage ist',
	'fr' => 'L\'abréviation AFG signifie Arbonia Forster Holding AG. Cette affirmation est...',
	'it' => 'L’abbreviazione AFG significa Arbonia Forster AG. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => 'Die AFG erobert neue Märkte in Osteuropa, Russland sowie im Nahen und Fernen Osten. Diese Aussage ist',
	'fr' => 'AFG conquiert de nouveaux marchés en Europe de l\'Est ainsi qu\'au Proche-Orient et en Extrême-Orient. Cette affirmation est',
	'it' => 'AFG conquista nuovi mercati nell’Europa dell’est, così come nel Vicino Oriente e pure in Estremo Oriente. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => 'Welche Industrie gehört NICHT zu den Zielkunden der AFG?',
	'fr' => 'Quelle industrie ne fait pas partie des clients cibles de AFG?',
	'it' => 'Quale industria non fa parte di AFG?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Autoindustrie',
			'fr' => 'Industrie automobile',
			'it' => 'Industria automobilistica'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Schwerindustrie',
			'fr' => 'Industrie lourde',
			'it' => 'Industria pesante'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Papierindustrie',
			'fr' => 'Industrie du papier',
			'it' => 'Industria della carta'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Baubranche',
			'fr' => 'Construction',
			'it' => 'Costruzioni'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => 'Zu den Heimmärkten der AFG zählen die Schweiz und Deutschland. Diese Aussage ist',
	'fr' => 'La Suisse et l\'Allemagne font partie des marchés domestiques de AFG. Cette affirmation est',
	'it' => 'Svizzera e Germania fanno parte del mercato domestico di AFG. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => 'Bei der Wahl eines Produktionsstandortes spielt das folgende Kriterium eine unbedeutende Rolle:',
	'fr' => 'Lors du choix d\'un site d\'implantation, le critère suivant joue un rôle mineur :',
	'it' => 'Prima di installarsi in un nuovo paese, quale criterio viene preso in minor considerazione:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Geografische Lage',
			'fr' => 'la situation géographie',
			'it' => 'la situazione geografica'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Infrastruktur',
			'fr' => 'l\'infrastructure',
			'it' => 'l’infrastruttura'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Kultur',
			'fr' => 'la culture',
			'it' => 'la cultura'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Klima',
			'fr' => 'le climat',
			'it' => 'il clima'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => '"Corporate Citizenship" heisst, dass ein Unternehmen, genauso wie ein Bürger, nicht nur Rechte, sondern auch Pflichten gegenüber der Allgemeinheit hat. Das Unternehmen soll sich verantwortungsbewusst verhalten. Diese Aussage ist',
	'fr' => 'Corporate Citizenship signifie que, tout comme un citoyen, une entreprise n\'a pas seulement des droits, mais aussi des obligations envers la communauté. Elle doit se comporter de manière responsable. Cette affirmation est',
	'it' => ' Corporate Citizenship significa che, analogamente a un cittadino, anche un’impresa non ha solo dei diritti ma obblighi verso la comunità. Essa deve comportarsi in modo responsabile. Questa affermazione è:  '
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => '"Synergie" heisst Schaffen von Mehrwert, d.h. die Summe ist wertvoller als die einzelnen Teile (1 + 1 = 3). Diese Aussage ist',
	'fr' => 'Le mot synergie implique la création de plus-value: la somme a plus de valeur que les parties prises isolément (1 + 1 = 3). Cette affirmation est',
	'it' => 'La parola sinergia implica creazione di plus valore: il totale vale più della somma  delle singole parti prese separatamente (1 + 1 = 3). Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => 'Eine Holding ist ein Zusammenschluss von wirtschaftlich und rechtlich selbständigen Unternehmensbereichen. Diese Aussage ist',
	'fr' => 'Un(e) holding est un regroupement de divisions d\'entreprises indépendantes du point de vue économique et juridique. Cette affirmation est',
	'it' => 'Una holding è l’unione di divisioni d’impresa indipendenti dal punto di vista economico e giuridico. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => 'Welcher der folgenden Geschäftsbereiche ist KEIN Teil der AFG?',
	'fr' => 'Lequel de ces domaines ne fait PAS partie des activités de AFG?',
	'it' => 'Quale, tra i seguenti settori, fa parte di AFG?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Küchen und Kühlen',
			'fr' => 'Cuisines et réfrigération',
			'it' => 'cucine e frigoriferi'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Fenster und Türen',
			'fr' => 'Fenêtres et portes',
			'it' => 'porte e finestre'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Stahltechnik',
			'fr' => 'Techniques du traitement de l\'acier',
			'it' => 'tecniche di trattamento dell’acciaio'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Schalungstechnik',
			'fr' => 'Techniques de coffrage',
			'it' => 'tecnica di casseratura'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => 'Welche der folgenden Marken gehört NICHT zur AFG-Gruppe?',
	'fr' => 'Laquelle des marques suivantes ne fait PAS partie du Groupe AFG?',
	'it' => 'Quale tra le marche seguenti non fa parte del gruppo AFG?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Piatti',
			'fr' => 'Piatti',
			'it' => 'Piatti'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'EgoKiefer',
			'fr' => 'EgoKiefer',
			'it' => 'EgoKiefer'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Bauknecht',
			'fr' => 'Bauknecht',
			'it' => 'Bauknecht'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Miele Die Küche',
			'fr' => 'Miele Cuisines',
			'it' => 'Cucine Miele'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => 'Der Geschäftsbereich "Heiztechnik und Sanitär" ist Teil des Technologiebereiches der AFG. Diese Aussage ist',
	'fr' => 'Le domaine Technique de chauffage et sanitaires fait partie de la division Technologie des surfaces. Cette affirmation est',
	'it' => 'Il settore tecnico di riscaldamento e sanitario fa parte della divisione tecnologica delle superfici. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => 'Um wieviel Prozent hat Forster, der Küchenbereich der AFG, in seinem gesamten Kühlschranksortiment in den letzten anderthalb Jahrzehnten den Energieverbrauch gesenkt?',
	'fr' => 'De combien de pourcent Forster, le domaine Cuisines de AFG, a-t-il diminué la consommation d\'énergie de tout son assortiment de réfrigérateurs ces quinze dernières années?',
	'it' => 'Negli ultimi quindici anni, di quale percentuale è diminuito il consumo di energia in Forster, nel settore cucine di AFG, in tutto l’assortimento di refrigerazione?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '10%',
			'fr' => '10%',
			'it' => '10%'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '20%',
			'fr' => '20%',
			'it' => '20%'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '50%',
			'fr' => '50%',
			'it' => '50%'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '80%',
			'fr' => '80%',
			'it' => '80%'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => 'Welcher der folgenden Faktoren bei einem Standortentscheid ist NICHT Teil der Infrastruktur?',
	'fr' => 'Lequel des facteurs suivants ne fait PAS partie de l\'infrastructure lors du choix de l\'emplacement d\'un site?',
	'it' => 'Quale, tra i fattori seguenti, non fa parte delle infrastrutture al momento della scelta di un luogo per l’insediamento?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Gute Verkehrsverbindungen',
			'fr' => 'bon réseau routier',
			'it' => 'buoni collegamenti stradali'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Stabile Energieversorgung',
			'fr' => 'approvisionnement en énergie stable',
			'it' => 'approvvigionamento energetico stabile'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Schnelle Kommunikationseinrichtungen',
			'fr' => 'installations de communication rapides',
			'it' => 'installazioni di comunicazione rapide'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Geringes Währungsrisiko',
			'fr' => 'risques de change bas',
			'it' => 'rischio di cambio basso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => 'Nachdem die Geschäftsleitung der AFG ein Projekt für ein neues, innovatives Produkt bewilligt hatte, wird es in vier Phasen unterteilt: Entwurfsphase, Entwicklungsphase, 0-Serienphase und Serienphase. Diese Aussage ist',
	'fr' => 'Après que la direction de AFG a autorisé un projet pour un nouveau produit novateur, le projet en question se subdivise en 4 phases: phase de conception, phase de développement, phase de produits O et phase de production en série. Cette affirmation est',
	'it' => 'Appena la direzione AFG ha autorizzato un progetto per un nuovo prodotto innovativo, il progetto viene immediatamente suddiviso in 4 fasi: la fase di concetto, la fase di sviluppo, quella della produzione e l’ultima di produzione in serie. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);

$question = array(
	'de' => 'Welcher der folgenden AFG-Unternehmensbereiche profitiert in der Regel als erster von einer konjunkturellen Erholung?',
	'fr' => 'Laquelle des divisions suivantes de AFG profite-t-elle en général en premier d\'un redressement économique?',
	'it' => 'Quale, tra le divisioni seguenti, approfitta di solito per prima di una ripresa economica?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Stahltechnik',
			'fr' => 'Techniques du traitement de l\'acier',
			'it' => 'La tecnica del trattamento dell’acciaio'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Oberflächentechnologie',
			'fr' => 'Technologie des surfaces',
			'it' => 'Tecnologia delle superfici'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Fenster und Türen',
			'fr' => 'Fenêtres et portes',
			'it' => 'Finestre e porte'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Küchen und Kühlen',
			'fr' => 'Cuisines et réfrigération',
			'it' => 'Cucine e refrigerazione'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][7]);
