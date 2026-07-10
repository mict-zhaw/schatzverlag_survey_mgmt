<?php

// topic-id: $topic_ids[2]
// subtopic-id: $topic_ids[2]['subs'][4]


$question = array(
	'de' => 'Welche der Säulen unseres Vorsorgesystems funktioniert nach dem Umlageverfahren?',
	'fr' => 'Quel pilier de notre système de prévoyance fonctionne selon le principe de la répartition?',
	'it' => 'Quale pilastro del nostro sistema di previdenza funziona secondo il principio della ripartizione?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '1. Säule',
			'fr' => '1er pilier',
			'it' => '1° pilastro'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '2. Säule',
			'fr' => '2ème pilier',
			'it' => '2° pilastro'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '3. Säule',
			'fr' => '3e pilier',
			'it' => '3° pilastro'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '4. Säule',
			'fr' => '4e pilier',
			'it' => '4° pilastro'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][4]);

$question = array(
	'de' => 'Die Private Vorsorge wird in der Schweiz bezeichnet als:',
	'fr' => 'La prévoyance privée en Suisse est appelée:',
	'it' => 'La previdenza privata in Svizzera è detta:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '1. Säule',
			'fr' => '1er pilier',
			'it' => '1° pilastro'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '2. Säule',
			'fr' => '2ème pilier',
			'it' => '2° pilastro'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '3. Säule',
			'fr' => '3e pilier',
			'it' => '3° pilastro'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '4. Säule',
			'fr' => '4e pilier',
			'it' => '4°pilastro'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][4]);

$question = array(
	'de' => 'Welche der folgenden Säulen unseres Altersvorsorgesystems ist freiwillig?',
	'fr' => 'Quel pilier de notre système de prévoyance est facultatif? ',
	'it' => 'Quale pilastro del nostro sistema di previdenza è facoltativo?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '1. Säule',
			'fr' => '1er pilier',
			'it' => '1° pilastro'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '2. Säule',
			'fr' => '2ème pilier',
			'it' => '2° pilastro'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '3. Säule',
			'fr' => '3e pilier',
			'it' => '3° pilastro'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '4. Säule',
			'fr' => '4e pilier',
			'it' => '4° pilastro'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][4]);

$question = array(
	'de' => '"Finanziert im Kapitaldeckungsverfahren" in der zweiten Säule besagt, dass jeder Versicherte aus Arbeitnehmer- und Arbeitgeberbeiträgen seinen eigenen Kapitalstock erspart. Diese Aussage ist',
	'fr' => '"Financé par un capital de couverture" dans le deuxième pilier signifie que chaque assuré constitue son propre capital avec les cotisations de l\'employeur et de l\'employé. Cette affirmation est',
	'it' => 'Finanziato da un capitale di copertura, nel secondo pilastro, significa che ogni assicurato costituisce il proprio capitale con i contributi suoi e con quelli del datore di lavoro. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][4]);

$question = array(
	'de' => 'Pensionskassen sind Teil der',
	'fr' => 'Les caisses de pension font partie du',
	'it' => 'Le casse pensioni fanno parte del'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '1. Säule',
			'fr' => '1er pilier',
			'it' => '1° pilastro'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '2. Säule',
			'fr' => '2ème pilier',
			'it' => '2° pilastro'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '3. Säule',
			'fr' => '3e pilier',
			'it' => '3° pilastro'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '4. Säule',
			'fr' => '4e pilier',
			'it' => '4° pilastro'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][4]);

$question = array(
	'de' => 'Welches ist die Hauptaufgabe der Pensionskassen?',
	'fr' => 'Quel est le devoir principal des caisses de pension?',
	'it' => 'Quale è il compito principale delle casse pensioni?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Das wachsende Alterskapital bis zum Gebrauch anlegen und verwalten',
			'fr' => 'Constituer et gérer le capital vieillesse croissant jusqu’à  l’utilisation ',
			'it' => 'Costituire e gestire il capitale di vecchiaia fino al momento dell’utilizzo'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Die Pensionierten unter Achtung der Menschenwürde betreuen.',
			'fr' => 'De prendre en charge les retraités en respectant la dignité humaine',
			'it' => 'Gestire le pensioni nel rispetto della dignità umana'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Interessen von  Rentnerinnen und Rentnern vertreten.',
			'fr' => 'Défendre les intérêts des retraités',
			'it' => 'Difendere gli interessi dei pensionati'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Die Beteiligungen, vor allem in Form von Aktien, aktiv bewirtschaften.',
			'fr' => 'Exploiter les participations activement, surtout les participations en actions',
			'it' => 'Gestire gli investimenti attivamente, specialmente quelli azionari'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][4]);

$question = array(
	'de' => 'Die Personalvorsorgestiftung der Ärzte und Tierärzte (PAT-BVG) ist eine Pensionskasse, die die Gelder ihrer selbständigerwerbenden Mitglieder verwaltet. Diese Aussage ist',
	'fr' => 'La fondation de prévoyance pour le personnel des médecins et vétérinaires (PAT-LPP) est une caisse de pension qui gère les avoirs de ses membres indépendants. Cette affirmation est',
	'it' => 'La fondazione di previdenza per il personale medico e veterinario (PAT-LPP) è una cassa pensione che gestisce gli averi dei membri indipendenti. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][4]);

$question = array(
	'de' => 'Der Koordinationsabzug wird vorgenommen, um Kleinverdiener wie Studierende und Schüler nicht mit einer Pensionskasse zu belasten. Diese Aussage ist',
	'fr' => 'La déduction de coordination est effectuée pour éviter aux petits salaires et aux étudiants d’être surchargés par une caisse de pension. Cette affirmation est ',
	'it' => 'La deduzione di coordinamento viene praticata per evitare ai salari modesti e agli studenti di essere sovraccaricati da una cassa pensione. Questa affermazione è'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][4]);

$question = array(
	'de' => 'Der Deckungsgrad einer Pensionskasse besagt, zu wieviel Prozent das Vermögen dieser Kasse ausreicht, um allen zukünftigen Verpflichtungen der Mitglieder nachzukommen. Diese Aussage ist',
	'fr' => 'Le taux de couverture d’une caisse de pension indique jusqu’à  quel pourcentage le patrimoine de la caisse suffit pour couvrir tous les engagements futurs des membres. Cette affirmation est',
	'it' => 'Il tasso di copertura di una cassa pensione indica fino a quale percentuale il patrimonio della cassa è sufficiente per coprire tutti gli impegni futuri dei membri. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][4]);

$question = array(
	'de' => 'Bei welcher der Säulen unseres Vorsorgesystems ist die steigende Lebenserwartung ein Problem?',
	'fr' => 'Pour quel pilier de notre système de prévoyance le vieillissement de la société pose-t-il problème? ',
	'it' => 'A quale pilastro del nostro sistema di previdenza l’invecchiamento della società crea problemi?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '1. Säule',
			'fr' => '1er pilier',
			'it' => '1° pilastro'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '2. Säule',
			'fr' => '2ème pilier',
			'it' => '2° pilastro'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '3. Säule',
			'fr' => '3e pilier',
			'it' => '3° pilastro'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '4. Säule',
			'fr' => '4e pilier',
			'it' => '4° pilastro'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][4]);

$question = array(
	'de' => 'Bei welcher der Säulen unseres Vorsorgesystems ist die Überalterung der Gesellschaft ein Problem?',
	'fr' => 'Pour quel pilier de notre système de prévoyance l’augmentation de l’espérance de vie pose-t-elle problème?',
	'it' => 'A quale pilastro del nostro sistema di previdenza l’aumento della speranza di vita crea problemi?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '1. Säule',
			'fr' => '1er pilier',
			'it' => '1° pilastro'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '2. Säule',
			'fr' => '2ème pilier',
			'it' => '2° pilastro'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '3. Säule',
			'fr' => '3e pilier',
			'it' => '3° pilastro'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '4. Säule',
			'fr' => '4e pilier',
			'it' => '4° pilastro'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][4]);

$question = array(
	'de' => 'Bei welcher der Säulen unseres Vorsorgesystems ist die ungleiche Vermögensverteilung ein Problem?',
	'fr' => 'Pour quel pilier de notre système de prévoyance la répartition inégale du patrimoine pose-t-elle problème?',
	'it' => 'A quale pilastro del nostro sistema di previdenza la ripartizione disuguale del patrimonio crea problemi?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '1. Säule',
			'fr' => '1er pilier',
			'it' => '1° pilastro'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '2. Säule',
			'fr' => '2ème pilier',
			'it' => '2° pilastro'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '3. Säule',
			'fr' => '3e pilier',
			'it' => '3° pilastro'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '4. Säule',
			'fr' => '4e pilier',
			'it' => '4° pilastro'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][4]);

$question = array(
	'de' => 'Der Koordinationsabzug wird vorgenommen, weil ein Teil der Altersvorsorge mittels AHV abgedeckt wird. Diese Aussage ist',
	'fr' => 'La déduction de coordination est effectuée parce qu\'une partie de la prévoyance est couverte par l\'AVS. Cette affirmation est ',
	'it' => 'La deduzione di coordinamento è effettuata in quanto una parte della previdenza è coperta dall’ AVS. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][4]);

$question = array(
	'de' => 'Welche der folgenden Aussagen im Zusammenhang mit Pensionskassen ist falsch?',
	'fr' => 'Quelle affirmation en rapport avec les caisses de pensions est fausse?',
	'it' => 'Quale affermazione relativa alle casse pensioni è sbagliata?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ein Mindestzinssatz legt fest, wie hoch das angesparte Kapital jährlich mindestens zu verzinsen ist.',
			'fr' => 'Un taux d’intérêt minimal permet d’établir quel sera le taux d’intérêt  annuel minimal du capital épargné.',
			'it' => 'Un tasso di interesse minimo permette di stabilire quale sarà il tasso di interesse annuo minimo del capitale risparmiato'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Dieser Mindestzinssatz wird jeweils vom Bundesrat festgesetzt und ist für Pensionskassen verbindlich.',
			'fr' => 'Ce taux d’intérêt minimal est fixé par le Conseil fédéral et lie les caisses de pension.',
			'it' => 'Questa tasso di interesse minimo è fissato dal Consiglio federale ed è vincolante per le casse pensioni'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Umwandlungssatz definiert, wieviel Prozent des angesparten Kapitals bei der Pensionierung jährlich als Rente ausbezahlt wird.',
			'fr' => 'Le taux de conversion définit quel pourcentage du capital vieillesse épargné est versé annuellement sous forme de rente au moment la retraite',
			'it' => 'Il tasso di conversione definisce la percentuale del capitale di vecchiaia accumulato che sarà versato annualmente sotto forma di rendita al momento del pensionamento'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Dieser Umwandlungssatz wird jeweils vom Bundesrat festgesetzt und ist für Pensionskassen verbindlich.',
			'fr' => 'Ce taux de conversion est fixé par le Conseil fédéral et lie les caisses de pension.',
			'it' => 'Questo tasso di conversione è fissato dal Consiglio federale ed è vincolante per le casse pensioni'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][4]);

$question = array(
	'de' => 'Welche der folgenden Massnahmen ist KEIN taugliches Mittel, die Renten bei steigender Lebenserwartung zu sichern?',
	'fr' => 'Qu\'est-ce qui n\'est PAS un bon moyen pour assurer les rentes au vu de l\'allongement de l\'espérance de vie?',
	'it' => 'Quale tra i seguenti esposti non è interessante per assicurare le rendite di fronte a un allungamento della speranza di vita'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Die Lohnabzüge werden erhöht.',
			'fr' => 'augmentation des cotisations sociales',
			'it' => 'aumento dei contributi'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Die Lebensarbeitszeit wird verlängert.',
			'fr' => 'augmentation du temps de travail',
			'it' => 'aumento della durata di lavoro'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Das Rentenkapital wird risikoreicher angelegt.',
			'fr' => 'augmentation des risques dans le placement du capital des rentes',
			'it' => 'aumento del rischio nel collocamento dei capitali di rendita'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Umwandlungssatz und Mindestzinssatz werden gesenkt.',
			'fr' => 'baisse du taux de conversation et du taux d\'intérêt minimal.',
			'it' => 'tassi di conversione e di interesse minimo troppo bassi'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][4]);

$question = array(
	'de' => 'Der Deckungsbeitrag bei Pensionskassen sollte langfristig unter 100 % sein. Diese Aussage ist',
	'fr' => 'À long terme, le taux de couverture d’une caisse de pension devrait être inférieur à  100%. Cette affirmation est',
	'it' => 'Nel lungo periodo il tasso di copertura di una cassa pensione dovrebbe essere inferiore al 100%. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][4]);
