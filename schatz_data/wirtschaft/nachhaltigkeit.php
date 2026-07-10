<?php

// topic-id: $topic_ids[2]
// subtopic-id: $topic_ids[2]['subs'][9]



$question = array(
	'de' => 'Ökologie meint die "Lehre vom Haushalt der Natur" und Ökonomie das "Gesetz des Haushaltens". Diese Aussage ist',
	'fr' => 'L\'écologie se réfère aux « principes de la gestion de la nature »  et l\'économie aux « principes de la gestion ». Cette affirmation est',
	'it' => 'L’ecologia considera “i principi della gestione della natura”, l’economia  “i principi della gestione”. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => 'Nachhaltig ist ein Verhalten dann, wenn es auf Dauer ausgeübt werden kann, ohne die Chancen zukünftiger Generationen zu gefährden, sich gleich oder ähnlich zu verhalten. Diese Aussage ist',
	'fr' => 'Un comportement n\'est qualifié de durable que lorsqu\'il permet à long terme le même comportement aux générations futures sans mettre leurs chances en danger. Cette affirmation est',
	'it' => 'Un comportamento non può essere considerato duraturo salvo che permetta a lungo termine lo stesso comportamento alle generazioni future, senza compromettere le loro possibilità. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => ' Welcher Bereich wird in der Regel NICHT vom Begriff der Nachhaltigkeit abgedeckt?',
	'fr' => 'Quel domaine n\'est généralement PAS concerné par le concept de durabilité ?',
	'it' => 'Quale àmbito non viene generalmente considerato nel concetto di durabilità? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ökologische Nachhaltigkeit',
			'fr' => 'Durabilité écologique',
			'it' => 'Durabilità ecologica'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ökonomische Nachhaltigkeit',
			'fr' => 'Durabilité économique',
			'it' => 'Durabilità economica'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Soziale Nachhaltigkeit',
			'fr' => 'Durabilité sociale',
			'it' => 'Durabilità sociale'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Technische Nachhaltigkeit',
			'fr' => 'Durabilité technique',
			'it' => 'Durabilità tecnica'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => 'Indikatoren sind Messgrössen, die den Erfüllungsgrad in Bezug auf einen definierten Bereich angeben. Diese Aussage ist',
	'fr' => 'Les indicateurs sont des grandeurs de mesure qui indiquent le degré atteint dans un domaine défini. Cette affirmation est',
	'it' => 'Gli indicatori sono grandezze di misura che indicano il grado raggiunto in un determinato settore. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => 'Gründe für die zunehmende Rohstoffverknappung sind das Bevölkerungswachstum und der sinkende Lebensstandard. Diese Aussage ist',
	'fr' => 'Les raisons de la raréfaction croissante des matières premières sont l\'augmentation de la population et la baisse du niveau de vie. Cette affirmation est',
	'it' => 'Le cause della scarsità delle materie prime sono l’aumento della popolazione e l’abbassamento del livello di vita. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => 'Wie nennen wir Rohstoffe anorganischen oder fossilen Ursprungs, die im Bergbau gefördert werden und mengenmässig begrenzt sind?',
	'fr' => 'Comment appelle-t-on les matières premières d\'origine anorganique ou fossile extraites des mines et quantitativement limitées ?',
	'it' => 'Come si chiamano le materie prime di origine inorganica o fossile estratte nelle miniere in quantità limitata?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Industrierohstoffe',
			'fr' => 'matières premières industrielles',
			'it' => 'materie prime industriali'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Agrarrohstoffe',
			'fr' => 'matières premières agricoles',
			'it' => 'materie prime agricole'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Basisrohstoffe',
			'fr' => 'matières premières de base',
			'it' => 'materie prime di base'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Spezialrohstoffe',
			'fr' => 'matières premières spéciales',
			'it' => 'materie prime speciali'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => 'Das Problem bei den Agrarrohstoffen besteht in deren Übernutzung. Diese Aussage ist',
	'fr' => 'Le problème des matières premières agricoles est qu\'elles sont surexploitées. Cette affirmation est',
	'it' => 'Il problema delle materie prime agricole è che sono sfruttate eccessivamente. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => 'Welches ist KEINE schädliche Emission im ökologischen Sinn?',
	'fr' => 'Laquelle de ces émissions n\'est PAS nocive dans un sens écologique?',
	'it' => 'Quale tra le seguenti emissioni non è nociva nel senso ecologico?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Bodenverschmutzung',
			'fr' => 'la pollution du sol',
			'it' => 'l\'inquinamento del suolo'
    ),
	),
	1 => array(
		'answer' => array(
			'de' => 'Luftverschmutzung',
			'fr' => 'la pollution de l\'air',
			'it' => 'l’inquinamento dell’aria'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Geistige Verschmutzung',
			'fr' => 'la pollution de l\'esprit',
			'it' => 'l’inquinamento dello spirito'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Gewässerverschmutzung',
			'fr' => 'la pollution des eaux',
			'it' => 'l’inquinamento delle acque'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => 'Der ökologische Fussabdruck misst den Ressourcenverbrauch von Unternehmen. Diese Aussage ist',
	'fr' => 'L\'empreinte écologique mesure la consommation des ressources des entreprises. Cette affirmation est',
	'it' => 'l’impronta ecologica misura il consumo delle risorse delle imprese. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => 'Die Fähigkeit unsers Lebensraums, Rohstoffe zu erzeugen und Schadstoffe abzubauen, wird als Biokapazität bezeichnet. Diese Aussage ist',
	'fr' => 'La biocapacité désigne la capacité de notre espace vital de produire des matières premières et de résorber les matières nuisibles. Cette affirmation est',
	'it' => 'La biocapacità designa la capacità del nostro spazio vitale di produrre materie prime e di riassorbire le materie nocive. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => 'Wie hoch ist der Anteil des Energieverbrauchs am ökologischen Fussabdruck pro Kopf in der Schweiz?',
	'fr' => 'L\'empreinte écologique en Suisse est élevée. Quelle en est la part de consommation d\'énergie par tête?',
	'it' => 'L’impronta ecologica in Svizzera è alta. Quanta energia viene consumata per abitante?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'ein Zehntel',
			'fr' => 'un dixième',
			'it' => 'un decimo'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'ein Drittel',
			'fr' => 'un tiers',
			'it' => 'un terzo'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'die Hälfte',
			'fr' => 'la moitié',
			'it' => 'la metà'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'drei Viertel',
			'fr' => 'les trois quarts',
			'it' => 'i tre quarti'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => 'Eine Ökobilanz zeigt die Umweltbelastung, die durch Herstellung, Anwendung und Entsorgung eines Produktes entsteht. Diese Aussage ist
',
	'fr' => 'Un écobilan montre la charge environnementale due à la fabrication, l\'utilisation et l\'élimination d\'un produit. Cette affirmation est',
	'it' => 'Un ecobilancio mostra il carico ambientale dovuto alla fabbricazione, all’utilizzo e all’eliminazione di un prodotto. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => 'Die aseptische Technologie sorgt dafür, dass sich Nahrungsmittel ohne Kühlung lange halten. Diese Aussage ist',
	'fr' => 'La technologie aseptique permet de conserver longtemps des denrées alimentaires sans réfrigération. Cette affirmation est',
	'it' => 'La tecnologia asettica permette di conservare a lungo derrate alimentari senza congelarle. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => 'Unter "Klimawandel" wird die aktuelle Veränderung des Klimas in Form einer globalen Erkaltung verstanden (neue Eiszeit). Diese Aussage ist',
	'fr' => 'Par « changement climatique », l\'on désigne la modification climatique actuelle (nouvelle période glaciaire). Cette affirmation est',
	'it' => 'Per cambiamento climatico si intende la modifica climatica attuale (nuovo periodo glaciale). Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => 'Die Forderung, nicht über seine Verhältnisse zu Leben, gehört zum folgenden Aspekt der Nachhaltigkeit:',
	'fr' => 'Le fait de ne pas vivre au-dessus de ses moyens fait partie de l\'aspect suivant de la durabilité:',
	'it' => 'Il fatto di non vivere al di sotto dei propri mezzi appartiene al seguente aspetto della longevità'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ökologische Nachhaltigkeit',
			'fr' => 'Durabilité écologique',
			'it' => 'durata ecologica'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ökonomische Nachhaltigkeit',
			'fr' => 'Durabilité économique',
			'it' => 'durata economica'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Soziale Nachhaltigkeit',
			'fr' => 'Durabilité sociale',
			'it' => 'durata sociale'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Technische Nachhaltigkeit',
			'fr' => 'Durabilité technique',
			'it' => 'durata tecnica'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => 'Welche Messgrösse ist KEIN Indikator der ökologischen Nachhaltgkeit, wie sie im "Cercle Indicateurs" verwendet wird?',
	'fr' => 'Quelle mesure de grandeur n\'est PAS un indicateur de la durabilité écologique telle qu\'elle est utilisée dans le "Cercle Indicateurs"?',
	'it' => 'Quale misura di grandezza non è un indicatore della durata ecologica così come usata nel “Cercle Indicateurs“?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Stromverbrauch',
			'fr' => 'la consommation d\'électricité',
			'it' => 'il consumo di elettricità'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Arbeitslosenquote',
			'fr' => 'le taux de chômage',
			'it' => 'il tasso di disoccupazione'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Überbaute Fläche',
			'fr' => 'la surface bâtie',
			'it' => 'la superficie edificata'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Abfallmenge pro Kopf',
			'fr' => 'la quantité de déchets par habitant',
			'it' => 'la quantità di rifiuti per abitante'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => 'Welche Messgrösse ist KEIN Indikator der ökonomischen Nachhaltgkeit, wie sie im "Cercle Indicateurs" verwendet wird?',
	'fr' => 'Quelle mesure de grandeur n\'est PAS un indicateur de la durabilité économique telle qu\'elle est utilisée dans le \'Cercle Indicateurs\'?',
	'it' => 'Quale misura di grandezza non misura la durata economica così come indicata nel “Cercle Indicateurs”?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Steuerbares Einkommen',
			'fr' => 'le revenu imposable',
			'it' => 'il reddito imponibile'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Mietpreise',
			'fr' => 'le niveau de loyers',
			'it' => 'il livello degli affitti '
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Arbeitslosenquote',
			'fr' => 'le taux de chômage',
			'it' => 'il tasso di disoccupazione'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Gini-Koeffizient',
			'fr' => 'le coefficient de Gini',
			'it' => 'il coefficiente di Gini'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => 'Unter dem ökologischen Fussabdruck wird die Erdfläche verstanden, die notwendig ist, um den Lebensstil und Lebensstandard eines Menschen (unter heutigen Produktionsbedingungen) dauerhaft zu ermöglichen. Diese Aussage ist',
	'fr' => 'L\'empreinte écologique correspond à la superficie géographique nécessaire à assurer de façon durable le style et le niveau de vie d\'un être humain (dans les conditions de production actuelles). Cette affirmation est',
	'it' => 'L’impronta ecologica corrisponde alla superficie geografica necessaria ad assicurare in modo durevole la qualità e il livello di vita di un essere umano(in condizioni di produzione attuale. Questa affermazione e:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => 'Bitte ergänzen Sie: Nachhaltigkeit ist dann gegeben, wenn',
	'fr' => 'Complétez: Il y a durabilité lorsque',
	'it' => 'Completare: c’è durabilità quando:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'die Biokapazität den ökologischen Fussadruck übersteigt.',
			'fr' => 'la biocapacité est supérieure à l\'empreinte écologique.',
			'it' => 'la biocapacità è superiore all’impronta ecologica'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'die Biokapazität den ökologischen Fussadruck unterbietet.',
			'fr' => 'la biocapacité est inférieure à l\'empreinte écologique.',
			'it' => 'la biocapacità è inferiore all’impronta ecologica'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'der ökologische Fussabdruck die Biokapazität übersteigt.',
			'fr' => 'l\'empreinte écologique est supérieure à la biocapacité.',
			'it' => 'l’impronta ecologica è superiore alla biocapacità'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'sich Biokapazität und ökologischer Fussabruck im Einklang bewegen.',
			'fr' => 'la biocapacité et l\'empreinte écologique sont en harmonie.',
			'it' => 'la biocapacità e l’impronta ecologica sono in armonia'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => 'Der ökologische Fussabdruck pro Einwohner in der Schweiz übersteigt zur Zeit die Biokapazität um:',
	'fr' => 'Actuellement, l\'empreinte écologique par habitant de la Suisse dépasse la biocapacité du :',
	'it' => 'Attualmente l’impronta ecologica per abitante in Svizzera supera la biocapacità del'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'das Zweifach',
			'fr' => 'double.',
			'it' => 'doppio'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'das Dreifache',
			'fr' => 'triple.',
			'it' => 'triplo'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'das Vierfache',
			'fr' => 'quadruple.',
			'it' => 'quadruplo'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'das Fünffache',
			'fr' => 'quintuple.',
			'it' => 'quintuplo'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);

$question = array(
	'de' => 'Die gängige Klimatheorie lautet: Kohlendioxid (CO2) wird in der Atmosphäre angereichert. Dies verändert den Strahlungsantrieb der Atmosphäre und sorgt so dafür, dass weniger Wärme von der Erdoberfäche ins Weltall abgestrahlt werden kann. Dadurch steigen die Temperaturen. Diese Aussage ist',
	'fr' => 'Selon la théorie climatique actuelle, le dioxyde de carbone (CO2) est enrichi dans l\'atmosphère, ce qui modifie son forçage radiatif, diminuant de la sorte la diffusion de la chaleur terrestre vers l\'univers. Les températures moyennes augmentent donc. Cette affirmation est',
	'it' => 'Secondo l’attuale teoria sul clima, il diossido di carbonio()CO2)è arricchito nell’atmosfera, ciò che ne modifica la potenza radiativa,ostacolando l’espansione del calore terrestre verso l’universo. Le temperature medie, di conseguenza, aumentano. Questa affermazione è: '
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][9]);


