<?php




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
