<?php

// topic-id: $topic_ids[2]
// subtopic-id: $topic_ids[2]['subs'][0]


$question = array(
	'de' => 'Ein Bedürfnis ist ein Mangelgefühl.  Diese Aussage ist',
	'fr' => 'Un besoin est la sensation d’un manque. Cette affirmation est',
	'it' => 'Un bisogno è la sensazione di qualcosa che manca. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Versicherungen und Banken sind Teil des sekundären Sektors.  Diese Aussage ist',
	'fr' => 'Les assurances et les banques font partie du secteur secondaire. Cette affirmation est ',
	'it' => 'Assicurazioni e banche appartengono al settore secondario. Questa affermazione è: '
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Das ökonomische Prinzip besagt, dass',
	'fr' => 'Le principe économique implique ',
	'it' => 'Il principio economico implica:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Mitteleinsatz im Verhältnis zum Ergebnis gross sein soll',
			'fr' => 'qu\'il faut beaucoup de ressources pour atteindre un résultat. ',
			'it' => 'che occorrono molte risorse per ottenere un risultato.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Input und Output in einem vernünftigen Verhältnis stehen sollen',
			'fr' => 'que le rapport entre l\'input et l\'output doit être raisonnable.',
			'it' => 'che il rapporto input e output sia ragionevole.'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Das anzustrebende Ergebnis jeden Mitteleinsatz rechtfertigt',
			'fr' => 'que le résultat visé justifie toutes les ressources employées.',
			'it' => 'che l’obiettivo da raggiungere giustifichi tutte le risorse impiegate.'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Der Input im Idealfall exakt dem gewollten Output entspricht',
			'fr' => 'que, dans un cas idéal, l\'input correspond à l\'output.',
			'it' => 'che, nel caso ideale, l’input corrisponda all\’output.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Wir sprechen vom Maximierungsprinzip, wenn',
	'fr' => 'On parle de principe de maximisation lorsque ',
	'it' => 'Si parla del principio di massimizzazione quando:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der minimierte Input dem maximalen Output entspricht',
			'fr' => 'l’input minimisé correspond à  l’output maximisé.',
			'it' => 'l\’input minimo corrisponde all\’output massimizzato'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Wir den Input maximieren und den Output minimieren',
			'fr' => 'nous maximisons l’input et minimisons l’output.',
			'it' => 'noi massimizziamo l\’input e minimizziamo l\’output'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Wir den Output bei einem gegebenem Input maximieren',
			'fr' => 'nous maximisons le résultat à  partir d’une quantité de ressources donnée.',
			'it' => 'massimizziamo il risultato partendo da una data quantità di risorse'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Wir sowohl den Output als auch den Input maximieren',
			'fr' => 'nous maximisons l’input et l’output.',
			'it' => 'massimizziamo sia l\’input che l\output'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Ein Koch hat sich für seinen Beruf ein teures Messerset angeschafft.  Dieses Set ist für den Koch ein',
	'fr' => 'Un cuisinier s\'est acheté un ensemble de couteaux. Pour lui cet ensemble est un ',
	'it' => 'Un cuoco acquista un insieme di coltelli. Per lui si tratta di:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Investitionsgut',
			'fr' => 'bien de production',
			'it' => 'beni di produzione,'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Konsumgut',
			'fr' => 'bien de consommation',
			'it' => 'beni di consumo,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Verbrauchsgut',
			'fr' => 'bien de consommation non durable',
			'it' => 'beni di consumo deperibili,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Gebrauchsgut',
			'fr' => 'bien de consommation durable ',
			'it' => 'beni di consumo durevoli'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Der Strukturwandel im Bezug auf die Wirtschaftssektoren besagt, dass',
	'fr' => 'L’évolution structurelle des secteurs d’activité signifie que',
	'it' => '”Evoluzione strutturale dei settori di attività” significa che:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Immer mehr Leute im Primären Sektor arbeiten, und immer weniger in den anderen',
			'fr' => 'de plus en plus de personnes travaillent dans le secteur primaire, et de moins en moins dans les autres secteurs.',
			'it' => 'sempre più persone lavorano nel settore primario  e sempre meno negli altri,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Immer mehr Leute im Sekundären Sektor arbeiten, und immer weniger in den anderen',
			'fr' => 'de plus en plus de personnes travaillent dans le secteur secondaire, et de moins en moins dans les autres secteurs.',
			'it' => 'sempre più persone lavorano nel settore secondario abbandonando gli altri,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Immer mehr Leute im Tertiären Sektor arbeiten, und immer weniger in den anderen',
			'fr' => 'de plus en plus de personnes travaillent dans le secteur tertiaire, et de moins en moins dans les autres secteurs.',
			'it' => 'sempre più persone lavorano nel settore terziario  abbandonando gli altri,'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Immer mehr Leute im Quartären Sektor arbeiten, und immer weniger in den anderen',
			'fr' => 'de plus en plus de personnes travaillent dans le secteur quaternaire, et de moins en moins dans les autres secteurs.',
			'it' => 'sempre più persone lavorano nel settore quaternario abbandonando gli altri,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Ein Unternehmen ist der Zusammenschluss von Menschen mit dem Ziel,  für sich Güter und Dienstleistungen bereitzustellen. Diese Definition ist ',
	'fr' => 'Une entreprise est un groupement de plusieurs individus ayant pour but de mettre des biens ou des services à  la disposition de eux-mêmes. Cette affirmation est ',
	'it' => 'Impresa è un gruppo di persone avente lo scopo di mettere a disposizione di terzi beni e servizi per se stessi. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Eine der folgenden Grössen ist KEIN Produktionsfaktor. Welche?',
	'fr' => 'Qu’est-ce qui n’est PAS un facteur de production? ',
	'it' => 'Quale tra i seguenti non è un fattore di produzione?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Arbeit',
			'fr' => 'Travail',
			'it' => 'lavoro'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Wissen',
			'fr' => 'Savoir-faire',
			'it' => 'saper fare'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Kapital',
			'fr' => 'Capital',
			'it' => 'capitale'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Energie',
			'fr' => 'Énergie',
			'it' => 'energia'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Unter "Wertschöpfung" verstehen wir die Steuerpolitik eines Landes. Diese Politik regelt, wie Werte "abgeschöpft" werden. Diese Aussage ist',
	'fr' => 'Par "création de valeur" on entend la politique fiscale d\'un pays. Cette affirmation est ',
	'it' => 'Per “creazione di valore” si intende la politica fiscale di un paese. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Was zählt NICHT zum Sachkapital?',
	'fr' => 'Qu’est-ce qui ne fait PAS partie du capital physique?',
	'it' => 'Che cosa non fa parte del capitale fisico?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Maschinen',
			'fr' => 'machines',
			'it' => 'macchinari'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Anlagen',
			'fr' => 'installations',
			'it' => 'installazioni'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Buchgeld',
			'fr' => 'argent comptable',
			'it' => 'denaro contabile'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Werkzeuge',
			'fr' => 'outils',
			'it' => 'utensili'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Das Kürzel "SBB" steht im Prozesswesen für "schneller, besser, billiger". Diese Aussage ist',
	'fr' => 'Dans le domaine des processus opérationnels l’abréviation „PQR“ signifie, „prix, qualité, rapidité“',
	'it' => 'Nel campo del processo operativo, l\'abbreviazione “PQV” significa “prezzo, qualità, velocità”. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Bitte ergänzen Sie: Ein Prozess ist ein Zusammenzug verschiedener Aktivitäten,',
	'fr' => 'Veuillez compléter: "Un processus est un enchaînement de différentes activités,',
	'it' => 'Vogliate completare: un processo è una successione di differenti attività : '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'um der Unternehmung Gewinne zu verschaffen.',
			'fr' => 'dans le but de créer des bénéfices à  l’entreprise."',
			'it' => 'allo scopo di creare benefici all’impresa,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'um für den Kunden etwas von Wert zu schaffen.',
			'fr' => 'dans le but de créer une valeur pour le client."',
			'it' => 'allo scopo di creare un valore per il cliente,'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'um die Mitarbeiter zu beschäftigen.',
			'fr' => 'dans le but d’occuper les travailleurs."',
			'it' => 'allo scopo di creare posti di lavoro,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'um den Fortbestand des Unternehmens zu sichern.',
			'fr' => 'dans le but d’assurer l’existence de l’entreprise."',
			'it' => 'allo scopo di assicurare l’esistenza dell’impresa.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Ein Organigramm gibt Antwort auf die Frage: "Wie muss ich es tun?". Diese Aussage ist',
	'fr' => 'Un organigramme répond à  la question "Comment dois-je le faire?" Cette affirmation est ',
	'it' => 'Un organigramma risponde alla domanda: come lo devo fare? Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Unternehmungsorganisation ist nötig, weil wir Arbeitsteilung haben. Wir müssen die verschiedenen Tätigkeiten aufeinander abstimmen. Diese Aussage ist',
	'fr' => 'L\'organisation de l\'entreprise est nécessaire à cause de la division du travail. Les différentes activités doivent être coordonnées. Cette affirmation est',
	'it' => 'L\’organizzazione dell’impresa è necessaria a causa della divisione del lavoro. Le diverse attività devono essere coordinate. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Ein Unternehmen muss, um langfristig überleben zu können, Gewinne erwirtschaften. Diese Aussage ist',
	'fr' => 'Afin de survivre à  long terme, une entreprise doit réaliser des profits. Cette affirmation est ',
	'it' => 'Per poter sopravvivere a lungo, l’impresa deve realizzare profitti. Questa affermazione é:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Welche Grösse zählt in der Regel NICHT zu den Anspruchsgruppen einer Unternehmung',
	'fr' => 'Qui ne fait PAS partie des parties prenantes d’une entreprise?',
	'it' => 'Chi non fa parte dei beneficiare di un\’impresa?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Kunden',
			'fr' => 'Clients',
			'it' => 'clienti'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Lieferanten',
			'fr' => 'Fournisseurs',
			'it' => 'fornitori'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Eigentümer',
			'fr' => 'Propriétaires',
			'it' => 'proprietari'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Haushalte',
			'fr' => 'Ménages',
			'it' => 'famiglie'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Eine Umweltanalyse befasst sich mit den Gegebenheiten innerhalb und ausserhalb eines Unternehmens. Diese Aussage ist',
	'fr' => 'Une analyse de l\'environnement a pour but de déceler les tendances qui pourraient avoir une influence sur l\'entreprise. Cette affirmation est',
	'it' => 'Un\’analisi del territorio ha lo scopo di determinare gli elementi che possono influire in favore o contro l’impresa. Questa affermazione è: '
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'In wie viele Bereiche gliedert das St. Galler Unternehmungsmodell die Umwelt einer Organisation?',
	'fr' => 'En combien de domaines le modèle de St-Gall divise-t-il l’environnement d’une entreprise? ',
	'it' => 'In quante parti divide l’ambiente di un\’impresa il modello di S. Gallo?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'In zwei',
			'fr' => 'Deux',
			'it' => 'due'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'In vier',
			'fr' => 'Quatre',
			'it' => 'quattro'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'In fünf',
			'fr' => 'Cinq',
			'it' => 'cinque'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'In sieben',
			'fr' => 'Sept',
			'it' => 'sette'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Welche der folgenden Grössen ist KEIN Bestandteil des Geldstroms im volkswirtschaftlichen Kreislauf?',
	'fr' => 'Laquelle de ces valeurs ne fait PAS partie du flux financier dans le circuit économique?',
	'it' => 'Quale, dei seguenti valori, non fa parte del flusso finanziario nel circuito economico?:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Lohn',
			'fr' => 'Salaire',
			'it' => 'salario'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Zins',
			'fr' => 'Intérêts',
			'it' => 'interessi'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Miete',
			'fr' => 'Loyers',
			'it' => 'affitti'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Kapital',
			'fr' => 'Capital',
			'it' => 'capitale'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Die Produktionsfaktoren sind Teil des Güterstroms im volkswirtschaftlichen Kreislauf und fliessen von den Unternehmen zu den Haushalten. Diese Aussage ist',
	'fr' => 'Les facteurs de production font partie des flux réels dans le circuit économique et vont des entreprises vers les ménages. Cette affirmation est ',
	'it' => 'I fattori di produzione fanno parte dei flussi reali nel circuito economico e vanno dalle imprese alle famiglie. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Die beiden Pole im einfachen volkswirtschaftlichen Kreislauf sind die Unternehmen einerseits und die Familien andererseits. Diese Aussage ist',
	'fr' => 'Les deux pôles dans le circuit économique simplifié sont, d’une part, les entreprises et, d’autre part, les familles. Cette affirmation est ',
	'it' => 'Nel circuito economico semplice i due poli presenti sono le imprese da una parte e le famiglie dall\’altra. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Welches ist die korrekte Definition des BIP?',
	'fr' => 'Quelle est la définition juste du PIB?',
	'it' => 'Qual è la definizione esatta di PIL?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Das BIP gibt alle neu zur Verfügung stehenden Güter und Dienstleistungen zu ihren Marktpreisen an, die von Inländern innerhalb einer definierten Periode im In- und Ausland hergestellt werden.',
			'fr' => 'Le PIB est un indicateur de tous les biens et services nouvellement crées, à  leur prix de marché, produits durant une période définie par des travailleurs nationaux à  l’intérieur du pays ainsi qu’à  l’étranger.',
			'it' => 'Il PIL è un indicatore di tutti i beni e servizi prodotti, a prezzo di mercato e in un periodo determinato, da operatori nazionali sia all’interno che all\’esterno di un paese.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Das BIP gibt alle neu zur Verfügung stehenden Güter und Dienstleistungen zu ihren Marktpreisen an, die von hier wohnhaften Einwohnern innerhalb einer definierten Periode im Inland hergestellt werden.',
			'fr' => 'Le PIB est un indicateur de tous les biens et services nouvellement crées, à  leur prix de marché, produits durant une période définie par des agents résidant dans un pays dans ce pays.',
			'it' => 'Il PIL è un indicatore di tutti i beni e servizi prodotti, a prezzo di mercato e in un periodo definito, da agenti di un paese e ivi residenti.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Das BIP gibt alle neu zur Verfügung stehenden Güter und Dienstleistungen zu ihren Marktpreisen an, die im Inland innerhalb einer definierten Periode von In- und Ausländern hergestellt werden.',
			'fr' => 'Le PIB est un indicateur de tous les biens et services nouvellement crées, à  leur prix de marché, produits durant une période définie par des agents résidant dans un pays.',
			'it' => 'Il PIL è un indicatore di tutti i beni e servizi prodotti, a prezzo di mercato e in un dato periodo, da agenti residenti in un paese.'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Das BIP gibt alle neu zur Verfügung stehenden Güter und Dienstleistungen zu ihren Marktpreisen an, die im Ausland innerhalb einer definierten Periode von In- und Ausländern hergestellt werden.',
			'fr' => 'Le PIB est un indicateur de tous les biens et services nouvellement crées, à  leur prix de marché, produits durant une période définie par des travailleurs nationaux et étrangers à  l’extérieur du pays.',
			'it' => 'Il PIL è un indicatore di tutti i beni e servizi prodotti , a prezzo di mercato e in un determinato periodo, da lavoratori nazionali ed esteri residenti in un paese'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Welche Aussage trifft zu?',
	'fr' => 'Quelle affirmation est juste?',
	'it' => 'Quale delle seguenti affermazioni è giusta?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Das nominelle BIP übertrifft betragsmässig das reale BIP.',
			'fr' => 'Le PIB nominal est supérieur le PIB réel.',
			'it' => 'Il PIL nominale è superiore al PIL reale,'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Das nominelle BIP entspricht betragsmässig dem realen BIP.',
			'fr' => 'Le PIB nominal correspond au PIB réel.',
			'it' => 'Il PIL nominale corrisponde al PIL reale,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Das reale BIP übertrifft  betragsmässig das nominelle BIP.',
			'fr' => 'Le PIB réel est supérieur le PIB nominal.',
			'it' => 'Il PIL reale è superiore al PIL nominale'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Das reale BIP entspricht betragsmässig dem nominellen BIP.',
			'fr' => 'Le PIB réel correspond au PIB nominal.',
			'it' => 'Il PIL reale corrisponde al PIL nominale'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Je höher der sogenannte Gini-Index, desto',
	'fr' => 'Plus l’indice de Gini est élevé, plus ',
	'it' => 'Più l’indice di Gini è alto e più:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Uneinheitlicher ist die Einkommensverteilung',
			'fr' => 'la répartition des revenus est inégale.',
			'it' => 'la ripartizione degli utili è disuguale'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Gleichmässiger ist die Einkommensverteilung',
			'fr' => 'la répartition des revenus est régulière.',
			'it' => 'la ripartizione degli utili è equa'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Angemessener ist die Einkommensverteilung',
			'fr' => 'la répartition des revenus est bien adaptée.',
			'it' => 'la ripartizione degli utili è ben ripartita'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Harmonischer ist die Einkommensverteilung',
			'fr' => 'la répartition des revenus est harmonique.',
			'it' => 'la ripartizione degli utili è armoniosa'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Die Lorenzkurve zeigt, wieviel Prozent der Haushalte wieviel Prozent des Einkommens erzielen. Diese Aussage ist',
	'fr' => 'La courbe de Lorenz est une représentation graphique qui permet de mesurer les inégalités de revenus. Cette affirmation est',
	'it' => 'La curva di Lorenz è una rappresentazione grafica che permette di misurare le disuguaglianze del reddito. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Das Volkseinkommen (VE) ist die Summe aller von Inländern im Laufe eines Jahres aus dem In- und Ausland bezogenen Erwerbs- und Vermögenseinkommen, wie Löhne, Zinsen, Mieten, Pachten und Gewinne. Diese Aussage ist',
	'fr' => 'Le revenu national (RN) est la somme de tous les revenus du travail et de la fortune (salaires, intérêts, loyers, bénéfices, etc.), de source nationale ou étrangère, obtenus par des habitants en l’espace d’une année. Cette affirmation est',
	'it' => 'Il Reddito Nazionale (RN) è la somma di tutti i redditi provenienti dal lavoro, dalla sostanza (salari, interessi, pigioni, benefici, ecc.), di fonti nazionali o estere ottenuti dai cittadini in un anno; questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Das Volkseinkommen (VE) ist die Summe aller von Inländern im Laufe eines Jahres aus dem Ausland bezogenen Erwerbs- und Vermögenseinkommen, wie Löhne, Zinsen, Mieten, Pachten und Gewinne. Diese Aussage ist',
	'fr' => 'Le Revenu national (RN) est la somme de tous les revenus du travail et de la fortune (salaires, intérêts, loyers, bénéfices, etc.), de source étrangère, obtenus par des travailleurs nationaux en une année. Cette affirmation est ',
	'it' => 'Il Reddito Nazionale (RN) è la somma di tutti i redditi del lavoro e della sostanza (salari, interessi, pigioni, benefici, ecc.), da fonte straniera, ottenuti da lavoratori nazionali in un anno. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Das BIP ist die Summe aller von Inländern im Laufe eines Jahres aus dem In- und Ausland bezogenen Erwerbs- und Vermögenseinkommen, wie Löhne, Zinsen, Mieten, Pachten und Gewinne. Diese Aussage ist',
	'fr' => 'Le PIB est la somme de tous les revenus du travail et de la fortune (salaires, intérêts, loyers, bénéfices, etc.), de source nationale ou étrangère, obtenus par des travailleurs nationaux en l’espace d’une année. Cette affirmation est ',
	'it' => 'Il Prodotto interno lordo (PIL) è la somma di tutti i redditi del lavoro e della sostanza (salari, interessi, pigioni, benefici, ecc.), da fonte nazionale o estera ottenuti da lavoratori nazionali nell’arco di un anno. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Welches ist die korrekte Definition des VE?',
	'fr' => 'Quelle est la définition juste du RN?',
	'it' => 'Qual è la definizione di Reddito Nazionale?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Das Volkseinkommen (VE) ist die Summe aller von In- und Ausländern im Laufe eines Jahres aus dem In- und Ausland bezogenen Erwerbs- und Vermögenseinkommen, wie Löhne, Zinsen, Mieten, Pachten und Gewinne.',
			'fr' => 'Le revenu national (RN) est la somme de tous les revenus du travail et de la fortune (salaires, intérêts, loyers, bénéfices, etc.), de source nationale ou étrangère, obtenus par des travailleurs nationaux et étrangers en l’espace d’une année.',
			'it' => 'Il Reddito Nazionale (RN) è la somma di tutti i redditi del lavoro e della sostanza (salari, interessi, pigioni, benefici, ecc.), di fonte nazionale o estera, ottenuti da lavoratori nazionali ed esteri nello spazio di un anno. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Das Volkseinkommen (VE) ist die Summe aller von Inländern im Laufe eines Jahres aus dem Inland bezogenen Erwerbs- und Vermögenseinkommen, wie Löhne, Zinsen, Mieten, Pachten und Gewinne.',
			'fr' => 'Le revenu national (RN) est la somme de tous les revenus du travail et de la fortune (salaires, intérêts, loyers, bénéfices, etc.), de source nationale, obtenus par des travailleurs nationaux en l’espace d’une année.',
			'it' => 'Il Reddito Nazionale (RN) è la somma di tutti i redditi del lavoro e della sostanza (salari, interessi, pigioni, benefici, ecc.), di fonte nazionale, ottenuti dai lavoratori locali nello spazio di un anno '
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Das Volkseinkommen (VE) ist die Summe aller von Inländern im Laufe eines Jahres aus dem Ausland bezogenen Erwerbs- und Vermögenseinkommen, wie Löhne, Zinsen, Mieten, Pachten und Gewinne.',
			'fr' => 'Le revenu national (RN) est la somme de tous les revenus du travail et de la fortune (salaires, intérêts, loyers, bénéfices, etc.), de source étrangère, obtenus par des travailleurs nationaux en l’espace d’une année.',
			'it' => ' Il Reddito Nazionale (RN) è la somma di tutti i redditi del lavoro e della sostanza (salari, interessi, pigioni, benefici, ecc.), da fonte straniera, ottenuti da lavoratori nazionali in un anno '
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Das Volkseinkommen (VE) ist die Summe aller von Inländern im Laufe eines Jahres aus dem In- und Ausland bezogenen Erwerbs- und Vermögenseinkommen, wie Löhne, Zinsen, Mieten, Pachten und Gewinne.',
			'fr' => 'Le revenu national (RN) est la somme de tous les revenus du travail et de la fortune (salaires, intérêts, loyers, bénéfices, etc.), de source nationale ou étrangère, obtenus par des habitants en l’espace d’une année.',
			'it' => 'Il Reddito Nazionale (RN) è la somma di tutti i redditi provenienti dal lavoro, dalla sostanza (salari, interessi, pigioni, benefici, ecc.), di fonti nazionali o estere ottenuti dai cittadini in un anno.'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Markt ist der Ort des Zusammentreffens von Angebot und Nachfrage. Diese Aussage ist',
	'fr' => 'Le marché est le lieu de rencontre entre l’offre et la demande. Cette affirmation est ',
	'it' => 'Il mercato è il luogo d\’incontro tra la domanda e l’offerta. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Ist das Angebot grösser als die Nachfrage, sinkt in einem freien, dem Wettbewerb ausgesetzten Markt der Preis. Diese Aussage ist ',
	'fr' => 'Dans un marché libre, lorsque l\'offre est supérieure à la demande, le prix baisse. Cette affirmation est',
	'it' => 'In un mercato libero, quando l’offerta supera la domanda, il prezzo diminuisce. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Ist die Nachfrage grösser als das Angebot, steigt in einem freien, dem Wettbewerb ausgesetzten Markt der Preis. Diese Aussage ist ',
	'fr' => 'Dans un marché libre, lorsque la demande est supérieure à  l\'offre, le prix augmente. Cette affirmation est',
	'it' => 'In un mercato libero, quando la domanda è superiore all\’offerta, il prezzo aumenta. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Führt eine geringe Preisänderung zu einer markanten Zu- oder Abnahme der nachgefragten Menge, spricht man von',
	'fr' => 'Si une légère modification du prix conduit à  une hausse ou une baisse importante de la quantité demandée, on parle  ',
	'it' => 'Se una leggera modifica del prezzo porta a un rialzo o ribasso importante della quantità di domanda, si parla di:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'einem unelastischen Angebot',
			'fr' => 'd’offre inélastique ',
			'it' => 'offerta inelastica (rigida)'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'einem elastischen Angebot',
			'fr' => 'd’offre élastique',
			'it' => 'offerta elastica'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'einer unelastischen Nachfrage',
			'fr' => 'de demande inélastique ',
			'it' => 'domanda inelastica (rigida)'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'einer elastischen Nachfrage',
			'fr' => 'de demande élastique',
			'it' => 'domanda elastica'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Die Preiselastizität der Nachfrage / des Angebots gibt an, wie stark sich eine Preisänderung auf die Nachfrage bzw. auf das Angebot auswirkt. Diese Aussage ist',
	'fr' => 'L’élasticité de l’offre / de la demande indique dans quelle mesure une variation de prix se répercute sur l’offre / la demande. Cette affirmation est ',
	'it' => 'L\’elasticità dell\’offerta / della domanda indica in quale misura una variazione di prezzo si ripercuote sull\’offerta / domanda. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Ist der Güterstrom grösser als der Geldstrom, entsteht',
	'fr' => 'Si les flux réels sont supérieurs aux flux monétaires, il se crée',
	'it' => 'Se i flussi reali sono superiori ai flussi monetari, siamo di fronte a:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Inflation',
			'fr' => 'une inflation',
			'it' => 'un\’inflazione'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Deflation',
			'fr' => 'une déflation',
			'it' => 'una deflazione'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Stagflation',
			'fr' => 'une stagflation',
			'it' => 'una stagflazione'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Irritation',
			'fr' => 'une irritation',
			'it' => 'una irritazione'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Ist der Güterstrom kleiner als der Geldstrom, entsteht',
	'fr' => 'Si les flux réels sont inférieurs aux flux monétaires, il se crée',
	'it' => 'Se i flussi reali sono inferiori ai flussi monetari, siamo di fronte a'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Inflation',
			'fr' => 'une inflation',
			'it' => 'un\’inflazione'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Deflation',
			'fr' => 'une déflation',
			'it' => 'una deflazione'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Stagflation',
			'fr' => 'une stagflation',
			'it' => 'una stagflazione'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Irritation',
			'fr' => 'une irritation',
			'it' => 'una irritazione'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Inflation bezeichnet einen andauernden Anstieg des Preisniveaus. Der Wert des Geldes sinkt. Diese Aussage ist',
	'fr' => 'Par" inflation" on entend une augmentation générale et durable du niveau des prix. Elle se traduit par une dépréciation de la monnaie. Cette affirmation est',
	'it' => 'Per “inflazione” si intende un aumento generale e duraturo dei prezzi. In pratica si tratta di un deprezzamento della moneta. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Deflation bezeichnet einen andauernden Rückgang der Preise für Güter und Dienste. Die Kaufkraft des Geldes nimmt ab. Diese Aussage ist',
	'fr' => 'Par "déflation" on entend un recul général et durable des prix des biens et services. Elle se traduit par une dépréciation de la monnaie. Cette affirmation est',
	'it' => 'Per “deflazione” si intende una diminuzione generale e duratura dei prezzi di beni e servizi. Corrisponde a un deprezzamento della moneta. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Für die Stabilität des Geldwertes sorgt / sorgen bei uns',
	'fr' => 'Qui chez nous s’occupe de la stabilité de la valeur monétaire?',
	'it' => 'Chi si occupa in Svizzera della stabilità del valore della moneta?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Bund, Kantone und Gemeinden',
			'fr' => 'Confédération, cantons et communes ',
			'it' => 'Confederazione, Cantoni e comuni'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Unternehmungen und Haushalte',
			'fr' => 'entreprises et ménages ',
			'it' => 'Imprese e famiglie'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'die Raiffeisen- und Regionalbanken',
			'fr' => 'la banque Raiffeisen et les banques régionales ',
			'it' => 'la Banca Raiffeisen e le banche regionali'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'die Schweizerische Nationalbank',
			'fr' => 'la Banque Nationale Suisse ',
			'it' => 'la Banca Nazionale svizzera'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Der Staat (Bund, Kantone und Gemeinden) erfüllt eine der folgenden Aufgaben nicht direkt, sondern hat diese delegiert. Welche?',
	'fr' => 'L\'État a délégué une des tâches suivantes. Laquelle? ',
	'it' => 'Lo Stato delega uno dei compiti seguenti:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Erteilen von öffentlichen Aufträgen',
			'fr' => 'l\'attribution de contrats publics ',
			'it' => 'la delibera dei contratti pubblici'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Regulierung der Geldmenge',
			'fr' => 'la régulation de la masse monétaire ',
			'it' => 'la regolazione della massa monetaria'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Ausschütten von Subventionen',
			'fr' => 'le versement de subventions ',
			'it' => 'il versamento di sovvenzioni'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Gewährung von Direktzahlungen',
			'fr' => 'l\'octroi de paiements directs ',
			'it' => 'la concessione dei pagamenti diretti'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Die wirtschaftliche Funktion der Versicherungen ist die des Risikoausgleichs nach dem Grundsatz der kollektiven Risikoübernahme. Diese Aussage ist ',
	'fr' => 'Le rôle économique des assurances consiste en la prise en charge des risques selon le principe de la mutualisation. Cette affirmation est',
	'it' => 'Lo scopo economico principale delle assicurazioni consiste nella presa a carico dei rischi secondo il principio della mutualità. Questa affermazione è '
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Ein Versicherungsvertrag entsteht wie im Vertragswesen üblich, d.h. die Versicherungsfirma unterbreitet dem Interessenten eine Offerte, und falls dieser akzeptiert, ist der Vertrag zustande gekommen. Diese Aussage ist',
	'fr' => 'Un contrat d\'assurance se forme comme un contrat usuel, c\'est-à-dire que l\'assureur soumet une offre à l\'intéressé et si ce dernier accepte, le contrat est créé. Cette affirmation est',
	'it' => 'Un contratto d\’assicurazione si crea come un qualsiasi altro contratto; ciò significa che l\’assicuratore sottopone un\’offerta all\’assicurato e se questi l\’accetta il contratto è concluso. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Wenn Sie bei Ihrer Bank Schweizer Franken in Fremdwährung umtauschen, handelt es sich bei diesem Austausch aus der Sicht der Bank um ein',
	'fr' => 'Les opérations de change représentent pour une banque  ',
	'it' => 'Le operazioni di cambio rappresentano per una banca:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Aktivgeschäft',
			'fr' => 'des opérations actives',
			'it' => 'delle operazioni attive'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Passivgeschäft',
			'fr' => 'des opérations passives',
			'it' => 'delle operazioni passive'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Indifferentes Geschäft',
			'fr' => 'des opérations bancaires hors bilan',
			'it' => 'delle operazioni extra bilancio'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Fluktuierendes Geschäft',
			'fr' => 'des opérations fluctuantes',
			'it' => 'delle operazioni fluttuanti'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Die Entgegennahme von Geldern, welche der Bank zur Aufbewahrung anvertraut werden, nennt man',
	'fr' => 'Pour la banque, les dépôts des clients sont',
	'it' => 'Per la banca, i depositi dei clienti sono:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Aktivgeschäft',
			'fr' => 'des opérations actives',
			'it' => 'operazioni attive'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Passivgeschäft',
			'fr' => 'des opérations passives',
			'it' => 'operazioni passive'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Indifferentes Geschäft',
			'fr' => 'des opérations bancaires hors bilan',
			'it' => 'operazioni bancarie extra bilancio'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Fluktuierendes Geschäft',
			'fr' => 'des opérations fluctuantes',
			'it' => 'operazioni fluttuanti'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Gewährt die Bank einen Kredit gegen Verzinsung, so spricht man vom',
	'fr' => 'Si la banque accorde un crédit en demandant un intérêt, on appelle cela ',
	'it' => 'Se la banca accorda un credito chiedendo un interesse, questa sarà:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Aktivgeschäft',
			'fr' => 'opération active',
			'it' => 'operazione attiva'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Passivgeschäft',
			'fr' => 'opération passive',
			'it' => 'operazione passiva'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Indifferenten Geschäft',
			'fr' => 'opération bancaire hors bilan',
			'it' => 'operazione bancaria extra bilancio'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Fluktuierenden Geschäft',
			'fr' => 'opération fluctuante',
			'it' => 'operazione fluttuante'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Banken übernehmen wichtige volkswirtschaftliche Funktionen.  Welche der nachfolgend aufgeführten gehört NICHT dazu?',
	'fr' => 'Les banques remplissent des fonctions importantes dans le circuit économique. Qu’est-ce qui ne fait PAS partie de ces fonctions?',
	'it' => 'Le banche adempiono a funzioni importanti nel circuito economico. Quale non fa parte di queste funzioni?:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Stabilisierungsfunktion',
			'fr' => 'Stabilisation',
			'it' => 'funzione di stabilizzazione'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Verteilungsfunktion',
			'fr' => 'Distribution',
			'it' => 'distribuzione'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ballungsfunktion',
			'fr' => 'Concentration',
			'it' => 'concentrazione'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Vertrauensfunktion',
			'fr' => 'Confiance',
			'it' => 'confidenza'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Banken sind Mittler zwischen Anlegern und Kreditsuchenden; man spicht hier von der Ballungsfunktion. Diese Aussage ist',
	'fr' => 'Les banques sont les intermédiaires entre les investisseurs et les preneurs de crédits. On parle de concentration. Cette affirmation est ',
	'it' => 'Le banche fungono da tramite tra investitori e prenditori di credito. Si parla di concentrazione. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'just',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Banken schaffen einen Ausgleich zwischen den vielen kleinen Einlagen und den Grosskrediten; man spricht hier von der Ballungsfunktion. Diese Aussage ist',
	'fr' => 'Les banques opèrent une compensation entre les nombreux petits dépôts et les gros crédits. On parle de concentration. Cette affirmation est',
	'it' => 'Le banche effettuano una compensazione tra numerosi piccoli depositi e i grossi crediti. Si parla di concentrazione. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Der wichtigste Konjunktur-Indikator ist',
	'fr' => 'Quel est le principal indicateur de la conjoncture? ',
	'it' => 'Qual è il principale indicatore della congiuntura?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'der BSP-Verlauf',
			'fr' => 'L\'évolution du PNB',
			'it' => 'l\’evoluzione del PNL'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'der VE-Verlauf',
			'fr' => 'l\'évolution du RN',
			'it' => 'l\’evoluzione del RN'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'der Gini-Verlauf',
			'fr' => 'L\'évolution du Gini',
			'it' => 'l\’evoluzione del Gini'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'der BIP-Verlauf',
			'fr' => 'L\'évolution du PIB',
			'it' => 'l\’evoluzione del PIL'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Ein Konjunkturzyklus weist vier Phasen auf:  Aufschwung (Expansion), Höhepunkt (Hochkonjunktur), Abschwung (Rezession) und Tiefpunkt (Depression). Diese Aussage ist',
	'fr' => 'Un cycle conjoncturel consiste en quatre phases: l’essor (expansion), conjoncture haute (boom), ralentissement (récession) puis une dépression. Cette affirmation est ',
	'it' => 'Un ciclo congiunturale si compone di quattro fasi: l\’espansione, l\’alta congiuntura (il boom), la recessione e la depressione. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Die Konjunkturpolitik ist darauf ausgerichtet, die Konjunktur zu glätten und ein möglichst gleichmässiges Wirtschaftswachstum zu bewirken. Diese Aussage ist',
	'fr' => 'Par politique conjoncturelle on désigne les mesures visant à lisser la conjoncture et à promouvoir une croissance aussi régulière que possible. Cette affirmation est',
	'it' => 'Per politica congiunturale si intendono quelle misure tendenti a calmare l’economia e a promuoverne una crescita il più regolare possibile. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Welches der nachfolgend aufgeführten Ziele ist NICHT Teil des "magischen Sechsecks" der Konjunkturpolitik?',
	'fr' => 'Lequel de ces buts ne fait PAS partie de l\'Hexagone magique de la politique conjoncturelle? ',
	'it' => 'Quale tra i seguenti scopi NON fa parte dell’esagono magico?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Preisstabilität',
			'fr' => 'La stabilité des prix',
			'it' => 'la stabilità dei prezzi'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Wohlfahrt',
			'fr' => 'La protection sociale',
			'it' => 'la protezione sociale'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Vollbeschäftigung',
			'fr' => 'Le plein emploi',
			'it' => 'il pieno impiego'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Wirtschaftswachstum',
			'fr' => 'La croissance économique',
			'it' => 'la crescita economica'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Der Kapitalverkehr gleicht die Saldi der Ertragsbilanz aus. Diese Aussage ist',
	'fr' => 'Les opérations en capital équilibrent les soldes des transactions courantes. Cette affirmation est',
	'it' => 'Le operazioni in capitale stabilizzano i saldi della transazioni correnti. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Der Begriff "Weichwährung" wird verwendet für:',
	'fr' => 'On appelle devises semi-convertibles:',
	'it' => 'Si dicono di divise semi – convertibili:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'frei konvertierbare Devisen',
			'fr' => 'les devises librement convertibles ',
			'it' => 'le divise liberamente convertibilli'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'stark nachgebende Devisen',
			'fr' => 'les devises qui s’affaiblissent fortement',
			'it' => 'le divise che si indeboliscono fortemente'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'beschränkt konvertierbare Devisen',
			'fr' => 'les devises pas toujours échangeables ',
			'it' => 'le divise non sempre convertibili'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'nicht konvertierbare Währungen',
			'fr' => 'les devises non convertibles ',
			'it' => 'le divise non convertibili'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Die Abwertung einer Währung bedeutet einen Verlust der Wettbewerbsfähigkeit der inländischen Unternehmen. Diese Aussage ist',
	'fr' => 'La dévalorisation d’une monnaie entraîne toujours une perte de compétitivité des entreprises nationales. Cette affirmation est ',
	'it' => 'La svalutazione di una moneta presuppone sempre una perdita di competitività delle imprese nazionali. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Der folgende Faktor hat in der Regel KEINEN Einfluss auf den Wechselkurs einer Währung:',
	'fr' => 'Ce facteur n’a généralement PAS d’influence sur le cours de change d’une monnaie:',
	'it' => 'Quale fattore ha poca influenza sul corso di cambio di una moneta?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Markterwartungen',
			'fr' => 'Les expectatives du marché ',
			'it' => 'le aspettative del mercato,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Zinspolitik',
			'fr' => 'La politique des taux d’intérêts',
			'it' => 'la politica dei tassi di interesse,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Weltpolitische Lage',
			'fr' => 'La situation politique au niveau mondial',
			'it' => 'la situazione politica a livello mondiale,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Klima',
			'fr' => 'Le climat',
			'it' => 'il clima.'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'In einer Schweizer Wechselstube sehe ich die folgenden USD-Kurse angegeben: Ankauf 0.914, Verkauf 0.951. Für 50 Schweizer Franken kriege ich in diesem Fall wieviele US-Dollar?',
	'fr' => 'Dans un bureau de change suisse sont affichés les cours suivant pour USD: Achat: 0.914, Vente 0.951. Combien de dollars américains obtient-on pour CHF 50? ',
	'it' => 'In un ufficio di cambio appaiono le seguenti indicazioni: $ USA, acquisto 0.914, vendita 0.951. Quanti $ USA si ottengono con 50 CHFR:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'US$ 54.70',
			'fr' => 'US$ 54.70',
			'it' => '$ USA 54.70'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'US$ 52.58',
			'fr' => 'US$ 52.58',
			'it' => '$ USA 52.58'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'US$ 45.7',
			'fr' => 'US$ 45.70',
			'it' => '$ USA 45.70'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'US$ 47.55',
			'fr' => 'US$ 47.55',
			'it' => '$ USA 47.55'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Dank weltweiten Handel (Globalisierung)  gehen Armut und Hunger insgesamt zurück, d.h. der globale Wohlstand wird gefördert. Diese Aussage ist',
	'fr' => 'Grâce au marché mondial (globalisation), la pauvreté et la famine ont tendance à diminuer, élevant ainsi le niveau de vie global. Cette affirmation est ',
	'it' => 'Grazie alla mondializzazione dei mercati (globalizzazione) povertà e miseria hanno la tendenza a diminuire, elevato è invece il tenore di vita globale. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Globalisierung fördert den Wohlstand insgesamt, doch erfolgt dessen Verteilung in manchen Ländern einseitig. Diese Aussage ist',
	'fr' => 'La globalisation promeut la prospérité de manière générale, mais la répartition de cette dernière se fait de manière très inégale dans certains pays. Cette affirmation est',
	'it' => 'La globalizzazione promuove la prosperità in modo generale ma la sua ripartizione viene fatta in modo molto disuguale in alcuni paesi. Questa affermazione è: '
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Welche der folgenden internationalen Organisationen hat sich dem Abbau von Handelshemmnissen verschrieben?',
	'fr' => 'Quelle organistion a pour but le démantèlement des restrictions au commerce?',
	'it' => 'Quale organizzazione ha il compito di smantellare ogni limitazione al commercio?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'UNO',
			'fr' => 'ONU',
			'it' => 'ONU'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'IWF',
			'fr' => 'FMI',
			'it' => 'FMI'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'WTO',
			'fr' => 'OMC',
			'it' => 'OMC'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Weltbank',
			'fr' => 'Banque mondiale',
			'it' => 'Banca mondiale'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Hat ein Staat wirtschaftliche Probleme und benötigt einen grösseren Kredit, um seine internationale Zahlungsfähigkeit zu bewahren, wendet er sich an:',
	'fr' => 'Lorsqu’un État a des problèmes économiques et nécessite un grand crédit pour assurer sa solvabilité internationale, il s’adresse à :',
	'it' => 'Quando uno stato ha problemi economici gravi e necessità di un credito straordinario per assicurare la sua stabilità si rivolge a:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'UNO',
			'fr' => 'ONU',
			'it' => 'ONU'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'IWF',
			'fr' => 'FMI',
			'it' => 'FMI'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'WTO',
			'fr' => 'OMC',
			'it' => 'OMC'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Weltbank',
			'fr' => 'Banque mondiale',
			'it' => 'Banca mondiale'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Standortwettbewerb ist die Konkurrenz von Standorten um die Produktionsfaktoren Boden, Arbeit, Kapital. Diese Aussage ist',
	'fr' => 'La concurrence des sites économiques est la compétition entre les sites pour attirer les facteurs de production sol, travail, capital',
	'it' => 'La concorrenza tra regioni economiche è la competizione tra siti per attirare fattori di produzione, spazio, lavoro e capitale. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Standortwettbewerb ist die Konkurrenz von Standorten um die mobilen Produktionsfaktoren Arbeit, Kapital und Wissen. Diese Aussage ist',
	'fr' => 'La concurrence entre sites économiques a pour objectif d\'attirer les facteurs de production mobiles (travail, capital et savoir-faire). Cette affirmation est',
	'it' => 'La concorrenza tra regioni economiche è la competizione tra siti per attirare i fattori di produzione mobili (lavoro, capitale e imprenditorialità). Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Einer der folgenden Faktoren ist KEINE Stärke der Schweiz im internationalen Wettbewerb:',
	'fr' => 'Un de ces facteurs n’est pas un point fort de la Suisse dans la compétition internationale. Lequel? ',
	'it' => 'Uno di questi fattori non è un punto forte per la Svizzera nella competizione internazionale. Quale?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Moderne Infrastruktur',
			'fr' => 'Infrastructures modernes',
			'it' => 'infrastrutture moderne'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Gute Arbeitsmoral',
			'fr' => 'Bon état d’esprit au travail',
			'it' => 'ottimo spirito sul lavoro,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Hohe Lebensqualität',
			'fr' => 'Très bonne qualité de vie',
			'it' => 'ottima qualità di vita,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Viele Rohstoffe',
			'fr' => 'Abondance en matières premières',
			'it' => 'abbondanza di materie prime,'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Die Europäische Union (EU) ist ein Staatenverbund von 27 Ländern mit rund 500 Millionen Einwohnern. Diese Aussage ist',
	'fr' => 'L’Union européenne (UE) une confédération d’États de 27 États regroupant près de 500 millions d’habitants. Cette affirmation est',
	'it' => 'L\’Unione Europea (UE) è una Confederazione di 27 Stati che conta 500 milioni di abitanti. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Innerhalb der EU gelten die so genannten vier Freiheiten. Welche der nachfolgend aufgezählten gehört NICHT dazu?',
	'fr' => 'Au sein de l’UE s’appliquent les quatre libertés de circulation. Laquelle n’en fait PAS partie?',
	'it' => 'Nell’ambito della UE si applicano le quattro libertà di circolazione. Quale non ne fa parte:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Freier Personenverkehr',
			'fr' => 'Libre circulation des personnes',
			'it' => 'libera circolazione delle persone'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Freier Warenverkehr',
			'fr' => 'Libre circulation des biens',
			'it' => 'libera circolazione delle merci'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Freier Kapitalverkehr',
			'fr' => 'Libre circulation des capitaux',
			'it' => 'libera circolazione dei capitali'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Freier Strassenverkehr',
			'fr' => 'Libre circulation routière',
			'it' => 'libera circolazione stradale'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Welches der folgenden Abkommen ist KEIN Teil der Bilateralen Verträge I mit der EU?',
	'fr' => 'Lequel des ces domaines n\'a PAS fait l\'objet des accords bilatéraux I avec l\'UE?',
	'it' => 'Quale tra i seguenti ambiti non è stato oggetto degli accordi bilaterali I con l\’ UE:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Zinsbesteuerung',
			'fr' => 'La fiscalité de l\'épargne',
			'it' => 'fiscalità del risparmio,'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Personenverkehr',
			'fr' => 'La circulation des personnes ',
			'it' => 'circolazione delle persone,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Landwirtschaft',
			'fr' => 'L\'agriculture',
			'it' => 'agricoltura,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Luftverkehr',
			'fr' => 'Le transport aérien',
			'it' => 'trasporto aereo'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Welches der folgenden Abkommen ist KEIN Teil der Bilateralen Verträge II mit der EU?',
	'fr' => 'Lequel des ces domaines n\'a PAS fait l\'objet des accords bilatéraux II avec l\'UE:',
	'it' => 'Quale di questi ambiti non è stato oggetto degli accordi bilaterali II con l\’UE:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Zinsbesteuerung',
			'fr' => 'La fiscalité de l\'épargne',
			'it' => 'la fiscalità del risparmio'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Personenverkehr',
			'fr' => 'La circulation des personnes',
			'it' => 'la circolazione delle persone,'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Umwelt',
			'fr' => 'L\'environnement',
			'it' => 'l’ambiente,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Bildung',
			'fr' => 'La formation',
			'it' => 'la formazione,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Die Versicherten haben in der Grundversicherung einen prozentualen Anteil bei ambulanter und stationärer Behandlung zu bezahlen. Diesen Anteil  nennt man:',
	'fr' => 'Les assurés ont à payer dans l\'assurance de base, une participation pour les soins ambulatoires et pour les frais d’hospitalisation. Cette part ce nomme :',
	'it' => 'Gli assicurati devono pagare, nell’assicurazione di base, una partecipazione ai costi per trattamento ambulatoriale e ospedaliero. Questa partecipazione si chiama:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Franchise',
			'fr' => 'franchise',
			'it' => 'franchigia,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Provision',
			'fr' => 'provision',
			'it' => 'spesa,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Selbstbehalt',
			'fr' => 'quote-part',
			'it' => 'quota parte,'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Prämie',
			'fr' => 'primes',
			'it' => 'premio,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Bei einer wöchentlichen Arbeitszeit von mindestens 8 Stunden sind mit dem UFG auch Unfälle in der Freizeit mitversichert. Diese Aussage ist',
	'fr' => 'Les travailleurs occupés à temps partiel dont la durée de travail atteint un minimum de huit heures hebdomadaires sont également assurés contre les accidents survenant pendant le temps libre. Cette affirmation est',
	'it' => 'I lavoratori occupati a tempo parziale per almeno 8 ore settimanali sono pure assicurati contro gli infortuni che accadono loro al di fuori dell\’orario lavorativo. Questa affermazione è: '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'juste',
			'it' => 'giusta,'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'sbagliata,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Unfall ist die plötzliche, nicht beabsichtigte schädigende Einwirkung eines ungewöhnlichen äusseren Faktors auf den menschlichen Körper, die eine Beeinträchtigung  der körperlichen, geistigen oder psychischen Gesundheit oder den Tod zur Folge hat. Diese Aussage ist',
	'fr' => 'Est réputé accident toute atteinte dommageable, soudaine et involontaire, portée au corps humain par une cause extérieure extraordinaire qui compromet la santé physique, mentale ou psychique ou qui entraîne la mort.',
	'it' => 'È ritenuto infortunio ogni danno, improvviso e involontario, subito dal corpo umano per causa esterna e straordinaria che comprometta la salute fisica, mentale o psichica  o che porti alla morte una persona. Questa affermazione è:  '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'juste',
			'it' => 'giusta,'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'sbagliata,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Sie wollen kommendes Wochenende nach Pristina fliegen, um Verwandte zu besuchen, und suchen nun den günstigsten Flug im Internet. Ihre Handlung ist ein Beispiel für',
	'fr' => 'Lorsque vous envisagez de prendre l\'avion pour faire un voyage à Paris, vous recherchez le vol le moins cher sur Internet. Votre comportement est un exemple ',
	'it' => 'Prima di intraprendere un viaggio in aereo per Roma, si cerca in Internet il volo meno caro. Questo comportamento è un esempio di:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Das Maximierungsprinzip',
			'fr' => 'du principe de maximisation',
			'it' => 'principio di massimizzazione,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Das Minimierungsprinzip',
			'fr' => 'du principe de minimisation',
			'it' => 'principio di minimizzazione,'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Das Mini-Maxi-Prinzip',
			'fr' => 'du principe mini-max',
			'it' => 'principio mini – max,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Das Optimierungsprinzip',
			'fr' => 'du principe d\'optimisation',
			'it' => 'principio di ottimizzazione'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Personal Computer decken bei uns heutzutage das folgende Bedürfnis ab',
	'fr' => 'Les ordinateurs personnels couvrent aujourd’hui le besoin suivant:',
	'it' => 'Gli ordinatori privati soddisfano oggi il seguente bisogno:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Luxusbedürfnis',
			'fr' => 'besoin de luxe ',
			'it' => 'bisogno di lusso,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Kollektivbedürfnis',
			'fr' => 'besoin collectif',
			'it' => 'bisogno collettivo,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Existenzbedürfnis',
			'fr' => 'besoin primaire',
			'it' => 'bisogno primario,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Kulturbedürfnis',
			'fr' => 'besoin culturel',
			'it' => 'bisogno culturale,'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Eine der folgenden Eigenschaften gehört in der Regel NICHT zu einer Dienstleistung',
	'fr' => 'Une des propriétés suivantes n’est, en principe, PAS attribuable à  un service ',
	'it' => 'Una delle seguenti proprietà NON si può attribuire a un servizio:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Nicht lagerbar',
			'fr' => 'non stockable',
			'it' => 'non immagazzinabile,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Erzeugung zeitgleich mit Verbrauch',
			'fr' => 'production en même temps que la consommation ',
			'it' => 'prodotta mentre si consuma,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Verhandelbar',
			'fr' => 'négociable',
			'it' => 'negoziabile,'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Immateriell',
			'fr' => 'immatériel ',
			'it' => 'immateriale,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Welches der folgenden Güter / welche der folgenden Dienstleistungen deckt KEIN Kollektivbedürfnis ab',
	'fr' => 'Lequel des biens suivants ne couvre PAS un besoin collectif? ',
	'it' => 'Quale, tra i beni seguenti, non soddisfa un bisogno collettivo?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Multiplex-Kino',
			'fr' => 'cinéma multiplexe',
			'it' => 'un cinema multisala,'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Mehrzweckhalle',
			'fr' => 'salle polyvalente',
			'it' => 'una sala polivalente,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Schienennetz',
			'fr' => 'réseau ferroviaire',
			'it' => 'una rete ferroviaria,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Bildungssystem',
			'fr' => 'système de formation',
			'it' => 'un sistema formativo,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Acht Arbeitskräfte stellen in Achtstundentagen pro Woche (à 5 Arbeitstage) in Handarbeit 5760 Paar Ski her. Die Arbeitsproduktivität beträgt',
	'fr' => 'A raison de huit heures par jour et de cinq jours par semaine, huit travailleurs produisent 5\'760 paires de ski. La productivité par heure de travail est de  ',
	'it' => 'Lavorando otto ore al giorno e cinque giorni la settimana, otto lavoratori producono 5\’760 paia di sci. La produttività per ora di lavoro sarà di:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '720 Paar pro Stunde',
			'fr' => '720 paires',
			'it' => '720 paia,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '90 Paar pro Stunde',
			'fr' => '90 paires',
			'it' => '90 paia,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '18 Paar pro Stunde',
			'fr' => '18 paires',
			'it' => '18 paia,'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '2,25 Paar pro Stunde',
			'fr' => '2,25 paires',
			'it' => '2,25 paia,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Der Strukturwandel in Bezug auf die Wirtschaftssektoren ist auf die fortschreitende Automatisierung zurückzuführen. Im primären und sekundären Sektor kann mit weniger Arbeitskräften immer mehr produziert werden. Somit stehen mehr Arbeitskräfte für den Dienstleistungssektor zur Verfügung, wo Automatisierung nicht so gut möglich ist. Diese Aussage ist',
	'fr' => 'L\'évolution structurelle est due à l\'automatisation croissante. Dans les secteurs primaire et secondaire, on produit davantage avec un engagement de moyens humains toujours plus réduit; un nombre croissant d\'actifs sont alors disponibles pour le tertiaire, dans lequel l\'automatisation est moins facile à instaurer. Cette affirmation est',
	'it' => 'L\’evoluzione strutturale è dovuta alla crescente automazione. Nei settori primario e secondario si produce di più riducendo la manodopera; un numero crescente di persone attive è quindi disponibile per il terziario, dove l’automazione è meno facile da introdurre. Questa affermazione e:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'juste',
			'it' => 'giusta,'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Je mehr in einer Volkswirtschaft gespart und je weniger investiert wird, umso gesünder ist sie. Diese Aussage ist',
	'fr' => 'Dans un système économique, plus on épargne et moins on investit, plus le système est sain. Cette affirmation est',
	'it' => 'In un sistema economico più si risparmia e meno si investe e più il sistema è sano. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Der Strukturwandel hat den grössten Einfluss auf den folgenden Produktionsfaktor:',
	'fr' => 'L’évolution structurelle a la plus grande influence sur le facteur de production suivant :',
	'it' => 'L\’evoluzione strutturale ha maggior  influsso sul fattore di produzione:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Boden',
			'fr' => 'sol',
			'it' => 'terra,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Arbeit',
			'fr' => 'travail',
			'it' => 'lavoro,'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Kapital',
			'fr' => 'capital',
			'it' => 'capitale,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Wissen',
			'fr' => 'savoir-faire',
			'it' => 'capacità imprenditoriale.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Staatliche Regulierungen sind AM WENIGSTEN nötig bei folgendem Produktionsfaktor:',
	'fr' => 'Des réglementations étatiques sont LE MOINS nécessaires dans ce facteur de production:',
	'it' => 'Regolamentazioni statali sono le meno necessarie nel fattore di produzione:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Arbeit',
			'fr' => 'Travail',
			'it' => 'lavoro,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Boden',
			'fr' => 'Sol',
			'it' => 'terra,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Kapital',
			'fr' => 'Capital',
			'it' => 'capitale,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Wissen',
			'fr' => 'Savoir-faire',
			'it' => 'capacità imprenditoriale.'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Herr Müller arbeitet in der Qualitätskontrolle des Industriebetriebs X AG. Seine Aufgabe ist Teil des ',
	'fr' => 'Monsieur Dupont travaille dans le contrôle de qualité de l’entreprise X SA. Son travail fait partie ',
	'it' => 'Il Signor Bianchi lavora al controllo della qualità presso l\’impresa X S.A.. Il suo lavoro fa parte del:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Unterstützungsprozesses',
			'fr' => 'des processus de support',
			'it' => 'processo di supporto,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Geschäftsprozesses',
			'fr' => 'des processus opérationnels',
			'it' => 'processo operativo,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Managementprozesses',
			'fr' => 'des processus de management',
			'it' => 'processo di management,'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Förderungsprozesses',
			'fr' => 'des processus de promotion',
			'it' => 'processo di promozione.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Was Unternehmen für die Produktionsfaktoren zahlen (in Form von Mieten, Löhnen und Zinsen), muss weniger sein als was sie für ihre Güter und Dienste einnehmen. Die Differenz nennen wir',
	'fr' => 'Ce que les entreprises paient pour les facteurs de production (sous la forme de loyers, salaires et intérêts)  doit représenter moins que ce qu’elles obtiennent pour leurs biens et leurs services. La difference se nomme',
	'it' => 'Quanto le imprese pagano per i fattori di produzione (affitti, salari e interessi) deve rappresentare una cifra inferiore a quella che ottengono per beni e servizi forniti ai clienti. La differenza si chiama:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Gewinn',
			'fr' => 'profit',
			'it' => 'profitto,'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Verlust',
			'fr' => 'perte',
			'it' => 'perdita,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Negativ-Gewinn',
			'fr' => 'benefice-negatif',
			'it' => 'beneficio – negativo,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Schwarze Null',
			'fr' => 'seuil de rentabilité',
			'it' => 'soglia di redditività.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Welche der aufgeführten Anspruchsgruppen ist am ehesten an einem "fairen Verhalten" einer Unternehmung interessiert?',
	'fr' => 'Laquelle de ces parties prenantes est la plus intéressée à l\'attitude loyale d\'une entreprise?  ',
	'it' => 'Quale, tra le seguenti parti beneficiarie, è la più interessata a un\’attitudine leale dell’impresa:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Eigentümer',
			'fr' => 'les propriétaires',
			'it' => 'i proprietari,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Konkurrenz',
			'fr' => 'la concurrence',
			'it' => 'la concorrenza,'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Staat',
			'fr' => 'l\'Etat',
			'it' => 'lo Stato,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Öffentlichkeit',
			'fr' => 'la société',
			'it' => 'la società.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Das Volkseinkommen (VE) entspricht im einfachen volkswirtschaftlichem Kreislauf der Grösse',
	'fr' => 'Le revenu national (RN) correspond, dans le circuit économique simplifié, ',
	'it' => 'Il Reddito Nazionale corrisponde, nel circuito economico semplice:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'des Entgelts für die Produktionsfaktoren',
			'fr' => 'aux coûts des facteurs de production ',
			'it' => 'al costo dei fattori di produzione,'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'der Produktionsfaktoren selbst',
			'fr' => 'aux facteurs de productions eux-mêmes',
			'it' => 'ai fattori di produzione medesimi,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'des Entgelts für Güter und Dienste',
			'fr' => 'des coûts pour biens et services ',
			'it' => 'ai costi per beni e servizi,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'der Güter und Dienste selbst',
			'fr' => 'aux biens et services eux- mêmes ',
			'it' => 'ai beni e servizi stessi.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Das Bruttosozialprodukt (BSP) gibt alle neu zur Verfügung stehenden Güter und Dienstleistungen zu ihren Marktpreisen an, die im Inland innerhalb einer definierten Periode von In- und Ausländern hergestellt werden. Diese Aussage ist',
	'fr' => 'Le produit national brut (PNB) est un indicateur de tous les biens et services nouvellement créés, à leur prix de marché, produits durant une période définie par des agents suisse et étrangers résidant dans un pays',
	'it' => 'Il Prodoto Nazionale Lordo è l\’indicatore di tutti i beni e servizi, al loro prezzo di mercato, prodotti durante un periodo definito da agenti svizzeri o stranieri residenti in un paese.'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Das Bruttoinlandprodukt (BIP) gibt alle neu zur Verfügung stehenden Güter und Dienstleistungen zu ihren Marktpreisen an, die im Inland innerhalb einer definierten Periode von In- und Ausländern hergestellt werden. Diese Aussage ist',
	'fr' => 'Le produit intérieur brut (PIB) est un indicateur de tous les biens et services nouvellement créés, à leur prix de marché, produits durant une période définie par des agents suisse et étrangers résidant dans un pays',
	'it' => 'Il prodotto interno lordo (PIL) è l’indicatore di tutti i beni e servizi, a prezzo di mercato, prodotti in un determinato periodo da agenti svizzeri e stranieri residenti in un paese. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Das Bruttosozialprodukt (BSP) gibt alle neu zur Verfügung stehenden Güter und Dienstleistungen zu ihren Marktpreisen an, die von hier wohnhaften Einwohnern innerhalb einer definierten Periode im In- und Ausland hergestellt werden. Diese Aussage ist',
	'fr' => 'Le produit national brut (PNB) correspond à la production annuelle de biens et de services créés par un pays, que cette production se déroule sur le sol national ou à l\'étranger. Cette affirmation est ',
	'it' => 'Il prodotto nazionale lordo (PNL) corrisponde alla produzione annua di beni e servizi creati in un paese; questa produzione si svolge su suolo nazionale o all\’estero. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Unentgeltlich erbrachte Tätigkeiten (z.B. Kindererziehung oder Vereinsarbeit) fliessen nicht ins BIP. Diese Aussage ist',
	'fr' => 'Les activités fournies gratuitement (p.ex l’éducation des enfants ou le travail associatif) n’entrent pas dans le PIB. Cette affirmation est',
	'it' => 'Le attività offerte gratuitamente (p.s l’\’educazione dei bambini o il lavoro associativo) non entrano nel PIL. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Ein Verkehrsunfall erhöht das BIP. Diese Aussage ist',
	'fr' => 'Un accident de la circulation hausse le PIB. Cette affirmation est',
	'it' => 'Un incidente della circolazione fa aumentare il PIL. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Ungarn hat einen Gini-Index von 24,4 %, Mazedonien einen solchen von 28,2 %, d.h. die Einkommensverteilung ist in Mazedonien gleichmässiger als in Ungarn. Diese Aussage ist ',
	'fr' => 'La Hongrie a un indice de Gini de 24,4%, celui de la Macédoine est de 28,2%. Cela signifie que la répartition des revenus est plus égale en Macédoine qu\'en Hongrie. Cette affirmation est ',
	'it' => 'L\’Ungheria ha un indice Gini del 24,4%, la Macedonia del 28.2 %. Ciò significa che la ripartizione del reddito è migliore in Macedonia. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'R.B. ist in anerkannter Flüchtling, der in der Schweiz arbeitet und Teile seines Einkommens nach Hause schickt. Welche Aussage trifft zu?',
	'fr' => 'R.B. est un réfugié reconnu qui travaille en Suisse et envoie une partie de son revenu dans son pays. Quelle affirmation est juste?',
	'it' => 'R. B. è un rifugiato riconosciuto che lavora in Svizzera e spedisce una parte del proprio reddito al suo paese. Quale affermazione seguente è corretta:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Das Schweizer Volkseinkommen vermindert sich um diese Zahlungen.',
			'fr' => 'Le revenu national suisse est réduit à  hauteur de ces versements.',
			'it' => 'Il reddito nazionale svizzero è ridotto dei suoi versamenti,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Das Volkseinkommen seines Heimatlandes vergrössert sich um diese Zahlungen.',
			'fr' => 'Le revenu national de son pays d’origine est augmenté à  hauteur de ces versements.',
			'it' => 'Il reddito nazionale del suo paese viene aumentato dei suoi versamenti'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Das Schweizer Volkseinkommen vermindert sich auf Kosten des fremden VE\'s.',
			'fr' => 'Le reveneu national suisse est réduit au bénéfice du RN étranger.',
			'it' => 'Il reddito nazionale svizzero è ridotto in favore del RN straniero'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Beide Volkseinkommen bleiben davon unberührt.',
			'fr' => 'Aucun deux revenus nationaux n’est touché par ces versements',
			'it' => 'Nessuno dei due RN viene intaccato dai versamenti'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Welche Voraussetzung muss für die Bildung von Gleichgewichtspreisen nicht unbedingt gegeben sein?',
	'fr' => 'Quelle condition ne doit pas être remplie pour atteindre le prix d’équilibre?',
	'it' => 'Quale condizione non deve essere soddisfatta per raggiungere il prezzo di equilibrio:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'viele Anbieter',
			'fr' => 'beaucoup d’offreurs',
			'it' => 'molti offerenti,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'viele Nachfrager',
			'fr' => 'beaucoup de demandeurs',
			'it' => 'una grande domanda,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'ein Markt',
			'fr' => 'un marché',
			'it' => 'un mercato,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'viel Geld',
			'fr' => 'beaucoup d’argent',
			'it' => 'molto denaro,'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Wenn der Staat hohe Mindestlöhne festlegt, die über den Gleichgewichtslöhnen liegen, besteht die Gefahr ',
	'fr' => 'Si l\'Etat fixe un salaire minimal supérieur au salaire d\'équilibre, il y a un risque ',
	'it' => 'Se lo Stato fissa un salario minimo superiore al salario di equilibrio, c\’è rischio di:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'eines Angebotsüberhangs',
			'fr' => 'd\'un surplus de l\'offre',
			'it' => 'aumento dell’offerta,'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'eines Nachfrageüberhangs',
			'fr' => 'd\'un surplus de la demande',
			'it' => 'aumento della domanda,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'eines Arbeitskräftemangels',
			'fr' => 'd\'un manque de personnel',
			'it' => 'carenza di personale,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'einer Rezession',
			'fr' => 'd\'une récession',
			'it' => 'una recessione,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Wenn der Staat einen tiefen Benzinpreis vorschreibt, der unter dem Gleichgewichtspreis liegt, besteht die Gefahr',
	'fr' => 'Si l\'Etat fixe un prix d\'essence bas qui est inférieur au prix d\'équilibre il y a un risque',
	'it' => 'Se lo Stato stabilisce un prezzo della benzina più basso del prezzo di equilibrio, ci sarà rischio di:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'eines Angebotsüberhangs',
			'fr' => 'd\'un surplus de l\'offre',
			'it' => 'un aumento dell\’offerta,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'eines Nachfrageüberhangs',
			'fr' => 'd\'un surplus de la demande ',
			'it' => 'un aumento della domanda,'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'einer Benzinschwemme',
			'fr' => 'd\'un très net excédent d\'essence (pléthore d\'essence)',
			'it' => 'un\’enorme eccedenza di carburante,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'einer Rezession',
			'fr' => 'd\'une récession',
			'it' => 'una recessione.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Welcher Faktor hat KEINEN Einfluss auf die Nachfrageelastizität?',
	'fr' => 'Quel facteur n’influence PAS l’élasticité de la demande?',
	'it' => 'Quale fattore non influenza l\’elasticità della domanda?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Preisentwicklung der Ersatzprodukte',
			'fr' => 'L’évolution des prix des biens de substitution',
			'it' => 'L\’evoluzione dei prezzi dei beni di sostituzione,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Periodenlänge der Preisanpassung',
			'fr' => 'La longueur de la période d’adaptation du prix',
			'it' => 'La durata del periodo di adeguamento del prezzo,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'die allgemeine Konjunkturlage',
			'fr' => 'la conjoncture actuelle',
			'it' => 'la congiuntura attuale,'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'das Wohlstandsniveau',
			'fr' => 'la prospérité générale',
			'it' => 'la prosperità generale.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Welcher der folgenden Akteure hat bei einer Inflation einen Nachteil?',
	'fr' => 'Qui est désavantagé en cas d\'inflation?',
	'it' => 'Chi è svantaggiato in caso di inflazione:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Sparer',
			'fr' => 'l\'épargnant',
			'it' => 'il risparmiatore,'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Schuldner',
			'fr' => 'le débiteur',
			'it' => 'il debitore,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Staat',
			'fr' => 'l\'État',
			'it' => 'lo Stato,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Hauseigentümer',
			'fr' => 'le propriétaire d\'une maison',
			'it' => 'il proprietario di un immobile.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Welcher der folgenden Akteure profitiert von einer Deflation ?',
	'fr' => 'Qui profite d\'une déflation?',
	'it' => 'Chi approfitta di una deflazione:,'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Sparer',
			'fr' => 'l\'épargnant',
			'it' => 'il risparmiatore,'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Schuldner',
			'fr' => 'le débiteur',
			'it' => 'il debitore,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Staat',
			'fr' => 'l\'État',
			'it' => 'lo Stato,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Hauseigentümer',
			'fr' => 'le propriétaire d\'une maison',
			'it' => 'il proprietario di una casa'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Eine der folgenden Tätigkeiten ist KEINE Aufgabe des Investment Bankings:',
	'fr' => 'Laquelle des activités suivantes n\'est PAS une tâche de l\'Investment Banking?',
	'it' => 'Quale tra le seguenti attività non è un compito dell\’Investment Banking:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Handel mit Devisen und Wertschriften',
			'fr' => 'la négociation de titres et de monnaies étrangères',
			'it' => 'negoziare titoli e moneta straniera,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Beratung und Finanzierung von Firmenübernahmen',
			'fr' => 'la gestion de reprises et fusions d\'entreprises',
			'it' => 'consulenza e finanziamento di fusione di imprese,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Kreditvergabe an Unternehmungen und Private',
			'fr' => 'l\'octroi de crédits aux entreprises et aux particuliers',
			'it' => 'la concessione di crediti a imprese e privati,'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Arrangieren von Anleihen von Firmen und Staaten',
			'fr' => 'la gestion de prêts sous forme de titres provenant de sociétés et d\'États',
			'it' => 'la gestione di prestiti sotto forma di titoli provenienti da società e Stati,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'In folgender Konjunkturphase ist das Sparen in der Regel grösser als das Investieren',
	'fr' => 'Dans cette phase, l’épargne est généralement plus grande que l’investissement:',
	'it' => 'In questa fase, il risparmio supera generalmente gli investimenti:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Aufschwung',
			'fr' => 'Essor',
			'it' => 'crescita,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Rezession',
			'fr' => 'Récession',
			'it' => 'recessione,'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Boom',
			'fr' => 'Boom',
			'it' => 'boom,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Hochkonjunktur',
			'fr' => 'Conjoncture haute',
			'it' => 'alta congiuntura.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'In einer Rezession ist die Stimmung allgemein',
	'fr' => 'En phase de récession, le moral est généralement',
	'it' => 'In fase di recessione, il morale è generalmente:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Optimistisch',
			'fr' => 'optimiste',
			'it' => 'ottimista,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Euphorisch',
			'fr' => 'euphorique',
			'it' => 'euforico,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Unsicher',
			'fr' => 'incertain',
			'it' => 'incerto,'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Pessimistisch',
			'fr' => 'pessimiste',
			'it' => 'pessimista.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Die Nationalbank sollte in der folgenden Konjunkturphase die Zinsen senken',
	'fr' => 'La Banque nationale devrait baisser le taux d’intérêts en cas',
	'it' => 'La Banca Nazionale dovrebbe abbassare il tasso di interesse in caso di:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Aufschwung',
			'fr' => 'd’essor',
			'it' => 'crescita,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Hochkonjunktur',
			'fr' => 'de conjoncture haute',
			'it' => 'alta congiuntura,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Abschwung',
			'fr' => 'de récession',
			'it' => 'recessione,'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Tiefpunkt',
			'fr' => 'de dépression',
			'it' => 'depressione,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Der Staat sollte in der folgenden Konjunkturphase Überschüsse bilden',
	'fr' => 'L’État devrait constituer des excédents budgétaires en cas ',
	'it' => 'Lo Stato dovrebbe creare riserve finanziarie in caso di:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Aufschwung',
			'fr' => 'd’essor',
			'it' => 'crescita,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Hochkonjunktur',
			'fr' => 'de conjoncture haute',
			'it' => 'alta congiuntura,'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Abschwung',
			'fr' => 'de récession',
			'it' => 'recessione,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Tiefpunkt',
			'fr' => 'de dépression',
			'it' => 'depressione,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Die Ansicht, dass der Staat via Auftragsvergabe steuernd ins Wirtschaftsgeschehen eingreifen soll, nennt man',
	'fr' => 'La théorie selon laquelle l\'État doit intervenir activement dans la vie économique en agissant sur la demande est appelée ',
	'it' => 'La teoria secondo la quale lo Stato deve intervenire attivamente nella vita economica interferendo sulla domanda si chiama: '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Monetarismus',
			'fr' => 'le monétarisme',
			'it' => 'monetarismo,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Fiskalismus',
			'fr' => 'l\'étatisme',
			'it' => 'statalismo,'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Kapitalismus',
			'fr' => 'le capitalisme',
			'it' => 'capitalismo,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Kommunismus',
			'fr' => 'le communism',
			'it' => 'comunismo,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Die "angebotsorientierte Konjunkturpolitik" steht für den',
	'fr' => 'La "politique de l\'offre" est représentée par',
	'it' => 'La “politica dell\’offerta” è rappresentata da:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Fiskalismus',
			'fr' => 'l\'étatisme',
			'it' => 'statalismo,'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Monetarismus',
			'fr' => 'monétarisme',
			'it' => 'monetarismo,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Kapitalismus',
			'fr' => 'le capitalisme',
			'it' => 'capitalismo,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Kommunismus',
			'fr' => 'le communisme',
			'it' => 'comunismo,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => '"Service Public" fördert in erster Linie den Wohlstand. Diese Aussage ist',
	'fr' => 'Le “Service public“ favorise tout d’abord la prospérité (bien-être). Cette affirmation est',
	'it' => 'Il “Servizio pubblico” favorisce dapprima la prosperità. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => '"Service Public" fördert in erster Linie die Wohlfahrt. Diese Aussage ist',
	'fr' => 'Le “Service public“ favorise tout d’abord la protection sociale. Cette affirmation est',
	'it' => 'Il “Servizio pubblico” favorisce avantutto la protezione sociale. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Die folgende Bilanz ist NICHT Teil der Ertragsbilanz:',
	'fr' => 'Laquelle de ces balances ne fait PAS partie des soldes des transactions courantes:',
	'it' => 'Quale, tra le seguenti bilance, NON fa parte dei saldi delle transazioni correnti:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Handelsbilanz',
			'fr' => 'La balance commerciale',
			'it' => 'la bilancia commerciale,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Dienstleistungsbilanz',
			'fr' => 'La balance des services',
			'it' => 'la bilancia dei servizi,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Kapitalverkehrsbilanz',
			'fr' => 'La balance des paiements',
			'it' => 'la bilancia dei pagamenti,'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Bilanz der Arbeits- und Kapitaleinkommen',
			'fr' => 'La balance des revenus du travail et du capital',
			'it' => 'la bilancia dei redditi del lavoro e dei capitali'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Die folgende Bilanz der Schweizer Ertragsbilanz ist traditionellerweise defizitär:',
	'fr' => 'Cette balance des soldes des transactions courantes suisses est traditionnellement déficitaire:',
	'it' => 'Questa bilancia dei saldi delle transazioni correnti è tradizionalmente deficitaria in Svizzera:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Handelsbilanz',
			'fr' => 'La balance commerciale',
			'it' => 'la bilancia commerciale,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Dienstleistungsbilanz',
			'fr' => 'La balance des services',
			'it' => 'la bilancia dei servizi,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Bilanz der Arbeits- und Kapitaleinkommen',
			'fr' => 'La balance des revenus du travail et du capital',
			'it' => 'la bilancia dei redditi del lavoro e del capitale,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Bilanz der laufenden Uebertragungen',
			'fr' => 'La balance des transferts courants',
			'it' => 'la bilancia dei trasferimenti correnti'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Der Rentenbezug eines Schweizers, der in Spanien lebt, wird in unserer Ertragbilanz in folgender Teilbilanz erfasst:',
	'fr' => 'Dans les soldes des transactions courantes, les rentes versées à  un Suisse qui vit en Espagne figurera dans la balance suivante:',
	'it' => 'Nei saldi delle transazioni correnti, le rendite versate a uno svizzero che vive in Spagna figurano in quale bilancia:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Handelsbilanz',
			'fr' => 'La balance commerciale ',
			'it' => 'bilancia commerciale,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Dienstleistungsbilanz',
			'fr' => 'La balance des services',
			'it' => 'bilancia dei servizi,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Bilanz der Arbeits- und Kapitaleinkommen',
			'fr' => 'La balance des revenus du travail et du capital',
			'it' => 'bilancia dei redditi del lavoro e del capitale,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Bilanz der laufenden Übertragungen',
			'fr' => 'La balance des transferts courants',
			'it' => 'bilancia dei trasferimenti correnti'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Wenn der Schweizer Franken gegenüber dem Euro erstarkt, dann ist dies gut für',
	'fr' => 'Lorsque le franc suisse est fort face à l\'euro, cela avantage',
	'it' => 'Quando il franco svizzero è forte rispetto all\’euro, viene favorito:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'den Schweizer Exporteur',
			'fr' => 'l\'exportateur suisse',
			'it' => 'l\’esportatore svizzero'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'den Schweizer Importeur',
			'fr' => 'l\'importateur suisse',
			'it' => 'l\’importatore svizzero'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'die Schweizer Wettbewerbstärke',
			'fr' => 'la compétitivité suisse ',
			'it' => 'la competitività svizzera'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'den Schweizer Tourismus',
			'fr' => 'le tourisme suisse',
			'it' => 'il turismo svizzero'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Die Europäische Union (EU) ist ein Bundesstaat von 27 Ländern mit rund 500 Millionen Einwohnern. Diese Aussage ist',
	'fr' => 'L’Union européenne (UE) est un État fédéral de 27 États regroupant près de 500 millions d’habitants. Cette affirmation est',
	'it' => 'L\Unione europea (UE) è uno Stato federativo composto da quasi 500 milioni di abitanti. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);

$question = array(
	'de' => 'Die sieben Verträge  der Bilateralen I mit der EU wurden durch die "Guillotine-Klausel" miteinander verbunden. Diese Klausel besagt, dass beim Scheitern eines Abkommens alle anderen automatisch hinfällig werden. Diese Aussage ist',
	'fr' => 'Les sept accords bilatéraux I ont été assortis d’une "clause guillotine", selon laquelle, en cas d’échec ou dénonciation de l’un des accords, les autres accords devenaient également caducs automatiquement. Cette affirmation est',
	'it' => 'I sette accordi bilaterali I sono accompagnati da una “clausola ghigliottina”, secondo la quale, in caso di fallimento di un accordo, decadono automaticamente tutti gli altri. Questa affermazione è: '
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][0]);
