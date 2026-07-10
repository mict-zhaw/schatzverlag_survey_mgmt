<?php

// topic-id: $topic_ids[2]
// subtopic-id: $topic_ids[2]['subs'][2]


$question = array(
	'de' => 'Welches ist KEIN Element des Risiko-Managements?',
	'fr' => 'Qui n\'est PAS un élément de gestion des risques?',
	'it' => 'Quale tra i seguenti non è un elemento della gestione dei rischi?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Risiko erkennen ',
			'fr' => 'Identifier les risques',
			'it' => 'riconoscere il rischio'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Risiko einschätzen',
			'fr' => 'L\'évaluation des risques',
			'it' => 'valutare il rischio '
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Risiko vermindern',
			'fr' => 'Réduire les risques',
			'it' => 'ridurre il rischio '
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Risiko verneinen',
			'fr' => 'Nier les risques',
			'it' => 'negare il rischio '
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Das Solidaritätsprinzip im Versicherungswesen lautet, dass einer aus der Gemeinschaft für andere solidarisch haftet. Diese Aussage ist',
	'fr' => 'Le principe de solidarité en matière d’assurances signifie qu’un membre de la communauté répond solidairement pour les autres. Cette affirmation est ',
	'it' => 'Il principio della solidarietà, nelle assicurazioni, significa che un membro della comunità risponde solidalmente per tutti. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Das Solidaritätsprinzip im Versicherungswesen lautet, dass Mitglieder einer Gemeinschaft Beiträge in eine gemeinsame von der Versicherungsgesellschaft verwaltete Kasse zahlen, damit daraus im individuellen Schadensfall Entschädigungen geleistet werden können. Diese Aussage ist',
	'fr' => 'Le principe de solidarité en matière d’assurances signifie que les membres d’une communauté paient des cotisations dans une caisse commune, cette dernière servant à  payer une indemnisation dans un cas de préjudice individuel. Cette affirmation est ',
	'it' => 'Il principio della solidarietà nel campo delle assicurazioni consiste nel fatto che i membri di una comunità pagano dei premi in una cassa comune e questa serve a coprire i sinistri di tutti gli assicurati. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Die Unfallversicherung gehört zu den',
	'fr' => 'L\’assurance accident fait partie des ',
	'it' => 'L\’assicurazione infortuni fa parte di'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Personenversicherungen',
			'fr' => 'assurances de personnes',
			'it' => 'assicurazione delle persone'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Sachversicherungen',
			'fr' => 'assurances de choses',
			'it' => 'assicurazione delle cose'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Vermögensversicherungen',
			'fr' => 'assurances de patrimoine',
			'it' => 'assicurazione del patrimonio'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Sozialversicherungen',
			'fr' => 'assurances sociales',
			'it' => 'assicurazioni sociali'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Die Privathaftpflichtversicherung zählt zu den',
	'fr' => 'L\’assurance privée de responsabilité civile fait partie des ',
	'it' => 'L\’assicurazione privata di responsabilità civile fa parte di:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Personenversicherungen',
			'fr' => 'assurances de personnes',
			'it' => 'assicurazione delle persone'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Sachversicherungen',
			'fr' => 'assurances de choses',
			'it' => 'assicurazione delle cose'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Vermögensversicherungen',
			'fr' => 'assurances de patrimoine',
			'it' => 'assicurazione del patrimonio'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Sozialversicherungen',
			'fr' => 'assurances sociales',
			'it' => 'assicurazioni sociali'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Die Kaskoversicherung gehört zu den',
	'fr' => 'L\’assurance casco fait partie des ',
	'it' => 'L\’assicurazione casco fa parte di'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Personenversicherungen',
			'fr' => 'assurances de personnes',
			'it' => 'assicurazione delle persone'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Sachversicherungen',
			'fr' => ' assurances de choses',
			'it' => 'assicurazione delle cose'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Vermögensversicherungen',
			'fr' => ' assurances de patrimoine',
			'it' => 'assicurazione del patrimonio'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Sozialversicherungen',
			'fr' => 'assurances sociales',
			'it' => 'assicurazioni sociali'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Die Arbeitslosenversicherung zählt zu den',
	'fr' => 'L\’assurance chômage fait partie des ',
	'it' => 'L\’assicurazione contro la disoccupazione fa parte di:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Personenversicherungen',
			'fr' => 'assurances de personnes',
			'it' => 'assicurazione delle persone'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Sachversicherungen',
			'fr' => 'assurances de choses',
			'it' => 'assicurazione delle cose'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Vermögensversicherungen',
			'fr' => 'assurances de patrimoine',
			'it' => 'assicurazione del patrimonio'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Sozialversicherungen',
			'fr' => 'assurances sociales',
			'it' => 'assicurazioni sociali'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Die Sachversicherung schützt vor den finanziellen Folgen bei Beschädigung oder Verlust von Hab und Gut. Diese Aussage ist',
	'fr' => 'L\'assurance de choses couvre des préjudices survenus suite à  un endommagement, une destruction ou soustraction de choses. Cette affirmation est',
	'it' => 'L\’assicurazione delle cose copre le perdite subite in seguito a danneggiamento, distruzione e sottrazione di cose. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Die Personenversicherungen umfassen die Kranken-, Unfall- und Lebensversicherungen. Diese Aussage ist',
	'fr' => 'L\'assurance de personnes couvre tous les types d\'assurances par lesquels des personnes sont assurées en matière de frais de traitement médical, de perte de gain, de décès ou de vieillesse. Cette affirmation est',
	'it' => 'L\’assicurazione delle persone comprende la malattia, gli infortuni e l\’assicurazione sulla vita. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Bei einer wöchentlichen Arbeitszeit von mindestens 8 Stunden sind mit dem UVG auch Unfälle in der Freizeit mitversichert. Diese Aussage ist',
	'fr' => 'A partir de 8 heures de travail hebdomadaire, les accidents non professionnels sont également assurés selon la LAA. Cette affirmation est',
	'it' => 'A partire da un\’occupazuione minima di 8 ore settimanali, gli infortuni professionali sono coperti dalla LAINF. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Kollektivversicherungen betreffen eine einzelne Person oder eine einzelne Sache. Diese Aussage ist',
	'fr' => 'Les assurances collectives concernent des individus ou une chose individuelle. Cette affirmation est ',
	'it' => 'Le assicurazioni collettive coprono singole persone o singole cose. Questa affermazione e:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Die SUVA ist ein Beispiel einer privatrechtlichen Versicherungsgesellschaft. Diese Aussage ist',
	'fr' => 'La SUVA est un exemple d’une société d’assurance de droit privé. Cette affirmation est ',
	'it' => 'La SUVA è l\’esempio di  una società d’assicurazione di diritto privato. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => '"Die Mobiliar" ist eine privatrechtliche Versicherungsgesellschaft. Diese Aussage ist',
	'fr' => '"La Mobilière" est une société d\’assurance de droit privé. Cette affirmation est ',
	'it' => 'La Mobiliare è una società d\’assicurazione di diritto privato. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Bei der Grundversicherung nach KVG können die Versicherer das Höchsteintrittsalter selber bestimmen. Diese Aussage ist',
	'fr' => 'Les assureurs peuvent fixer eux-mêmes l\'âge d\'entrée maximal concernant l\'assurance de base. Cette affirmation est ',
	'it' => 'L\’assicurazione di base può fissare liberamente l\’età massima per i nuovi assicurati. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Eine Krankheit ist jede Beeinträchtigung der körperlichen, geistigen oder psychischen Gesundheit, die nicht Folge eines Unfalls ist und die eine medizinische Untersuchung oder Behandlung erfordert oder eine Arbeitsunfähigkeit zur Folge hat.  Diese Aussage ist',
	'fr' => 'Est réputée maladie toute atteinte à  la santé physique, mentale ou psychique qui n’est pas due à  un accident et qui exige un examen ou un traitement médical ou provoque une incapacité de travail. Cette affirmation est',
	'it' => 'Si considera malattia ogni danno alla salute fisica, mentale o psichica ma che non sia stato provocato da infortunio e che esiga un esame o un trattamento medico oppure provochi incapacità lavorativa. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Krankenversicherungsgesellschaften bieten zur gesetzlichen Deckung nach KVG auch Zusatzversicherungen an. Bei diesen besteht kein Recht auf Annahme, d.h. die Versicherer können einen Antrag ablehnen. Diese ist Aussage ist',
	'fr' => 'L\'assurance complémentaire n\'étant pas obligatoire, l\'assureur est libre d\'accepter ou de rejeter une demande. Cette affirmation est',
	'it' => 'L\’assicurazione complementare, non essendo obbligatoria, permette all’assicuratore di accettare o meno nuovi assicurati. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Jede versicherungspflichtige Person muss in die Grundversicherung nach KVG aufgenommen werden. Es findet aber eine Prüfung des Gesundheitszustandes statt. Diese Aussage ist',
	'fr' => 'Chaque personne soumise à  l\’assurance obligatoire doit être acceptée dans l\’assurance de base. On procède cependant une vérification de l’état de santé. Cette affirmation est',
	'it' => 'Ogni individuo sottoposto all’assicurazione obbligatoria deve essere accettato nell’assicurazione di base. Si procede comunque a un esame della sua salute. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Ein Wechsel der Grundversicherung nach KVG ist jederzeit möglich. Diese Aussage ist',
	'fr' => 'On peut à tout moment résilier son contrat pour l\'assurance de base, et choisir une compagnie dont les primes sont moins élevées. Cette affirmation est',
	'it' => 'È possibile in ogni momento disdire un contratto di assicurazione di base e scegliere una compagnia i cui premi sono più favorevoli. Questa affermazione è: '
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Versicherte in bescheidenen wirtschaftlichen Verhältnissen haben Anspruch auf Prämienverbilligung, d.h. Subvention, die entweder an den Versicherten oder direkt an die Krankenkasse bezahlt wird. Diese Aussage ist',
	'fr' => 'Les assurés de condition économique modeste ont droit à  une réduction de leurs primes. Cela est fait sous forme de subventions qui sont soit payées à l\'assuré ou directement à la caisse maladie. Cette affirmation est ',
	'it' => 'Gli assicurati di modeste condizioni economiche hanno diritto a una riduzione dei premi. Questo viene realizzato sotto forma di sovvenzione versata all\’assicurato o direttamente alla cassa malati. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Wer von den folgenden Personengruppen ist in der Schweiz obligatorisch unfallversichert?',
	'fr' => 'En Suisse, lequel de ces groupes est obligatoirement assuré contre les accidents? ',
	'it' => 'In Svizzera, quale dei gruppi seguenti è assicurato obbligatoriamente contro gli infortuni?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Selbständigerwerbende',
			'fr' => 'les indépendants ',
			'it' => 'gli indipendenti'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Hausfrauen und -männer',
			'fr' => 'les personnes s\'occupant de tâches éducatives',
			'it' => 'le persone con compiti educativi'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Rentnerinnen und Rentner',
			'fr' => 'les retraité(e)s',
			'it' => 'i pensionati'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Arbeitnehmende',
			'fr' => 'les salarié(e)s',
			'it' => 'i salariati'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Welcher Vorsorgebereich der Schweiz ist freiwillig?',
	'fr' => 'En Suisse, quel secteur de prévoyance est facultatif?',
	'it' => 'In Svizzera, quale settore di previdenza è facoltativo?'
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
			'fr' => '2e pilier',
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
			'de' => '--',
			'fr' => '--',
			'it' => '--'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Die berufliche Vorsorge bildet die',
	'fr' => 'La prévoyance professionnelle appartient au',
	'it' => 'La previdenza professionale appartiene a:'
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
			'fr' => '2e pilier',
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
			'de' => '--',
			'fr' => '--',
			'it' => '--'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Die gebundene Vorsorge mittels Bank- oder Versicherungssparen gehört zur',
	'fr' => 'La prévoyance liée au moyen d\'une épargne bancaire ou d\'une épargne d\'assurance constitue le ',
	'it' => 'La previdenza fondata su un deposito bancario o un risparmio assicurativo costituisce il:'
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
			'fr' => '2e pilier',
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
			'de' => '--',
			'fr' => '--',
			'it' => '--'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Die Beiträge an die erste Säule unseres Vorsorgesystems werden je zur Hälfte vom Arbeitgeber und Arbeitnehmer getragen. Diese Aussage ist',
	'fr' => 'Les cotisations aux premier et deuxième pilier du système de prévoyance suisse sont réparties par moitié entre l\'employé et l\'employeur. Cette affirmation est',
	'it' => 'I premi del primo e secondo pilastro del sistema di previdenza svizzero sono suddivisi, metà ciascuno, tra dipendente e datore di lavoro. Questa affermazione é '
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Die Erwerbsersatzordnung EO ersetzt Personen, die Militärdienst oder Zivildienst absolvieren, einen Teil des Erwerbsausfalls. Diese Aussage ist',
	'fr' => 'Le régime des allocations pour perte de gain (APG) compense une partie de la perte de gain des personnes qui accomplissent un service militaire, civil ou de protection civile. Cette affirmation est ',
	'it' => 'L\’indennità perdita di guadagno (IPG) compensa in parte la perdita di guadagno delle persone che prestano servizio militare, civile o di protezione civile. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Die folgende Versicherung deckt einen Teil des Lohnausfalls bei Mutterschaft:',
	'fr' => 'Cette assurance couvre une partie de la perte de gain en cas de maternité: ',
	'it' => 'Quale assicurazione copre pure una parte della perdita di guadagno in caso di maternità'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'EO',
			'fr' => 'APG',
			'it' => 'IPG'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'AHV',
			'fr' => 'AVS',
			'it' => 'AVS'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'IV',
			'fr' => 'AI',
			'it' => 'AI'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'ALV',
			'fr' => 'AC',
			'it' => 'AD'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Welche der folgenden Versicherungen ist freiwillig?',
	'fr' => 'Laquelle de ces assurances est facultative?',
	'it' => 'Quale tra le seguenti assicurazioni è facoltativa?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Gebäudefeuerversicherung',
			'fr' => 'Assurance immobilière',
			'it' => 'Assicurazione immobili'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Haftpflichtversicherung für Motorfahrzeuge',
			'fr' => 'Assurance véhicule ',
			'it' => 'Assicurazione veicoli'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Hausratversicherung',
			'fr' => 'Assurance ménage',
			'it' => 'Assicurazione mobilio '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Arbeitslosenversicherung',
			'fr' => 'Assurance chômage',
			'it' => 'Assicurazione contro la disoccupazione'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Was ist KEIN Elementarschaden und wird deshalb von der Hausratversicherung nicht gedeckt?',
	'fr' => 'Qu\’est-ce qui n’est pas un dommage consécutif aux forces de la nature et n\’est par conséquent pas couvert par l\’assurance ménage?',
	'it' => 'Quale tra i seguenti non è un danno causato dalle forze della natura e quindi non è coperto dall\’assicurazione domestica:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Hagel',
			'fr' => 'Grêle',
			'it' => 'grandine'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Krieg',
			'fr' => 'Guerre',
			'it' => 'guerra'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Hochwasser',
			'fr' => 'Innondations',
			'it' => 'danni dell’acqua'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Steinschlag',
			'fr' => 'Dégàts consécutifs à  des éboulements de pierres',
			'it' => 'caduta di massi'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Ist die Versicherungssumme niedriger als der Ersatzwert der versicherten Sache, liegt eine Unterversicherung vor. Im Schadenfall zahlt die Versicherung nur die proportional gekürzte Entschädigung. Diese Aussage ist',
	'fr' => 'Si la valeur assurée est inférieure à  la valeur de remplacement de la chose assurée, on est en présence d\’une sous-assurance. En cas de sinistre, l\’assurance ne paie qu\’une indemnité réduite en proportion. Cette affirmation est ',
	'it' => 'Se il valore assicurato è inferiore al valore di sostituzione si è in presenza di sotto – assicurazione. In caso di sinistro la compagnia copre solo una parte del danno. Questa affermazione é'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'In der Schweiz gilt: Man wird nur bei Verschulden haftpflichtig. Diese Aussage ist',
	'fr' => 'En Suisse, on n\'a de responsabilité civile qu\'en cas de faute. Cette affirmation est',
	'it' => 'In Svizzera la responsabilità civile si applica solo in presenza di colpa. Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Bei jedem Schadenereignis, das der Motorfahrzeugversicherer  zu bezahlen hat, steigt die Prämie um einige Stufen. Man spricht dann von einem Bonus. Diese Aussage ist',
	'fr' => 'A chaque sinistre que l\’assureur de véhicules à  moteur doit payer, la prime monte de quelques paliers. Dans ce cas on parle de bonus. Cette déclaration est',
	'it' => 'A ogni sinistro per il quale l\’assicuratore del veicolo è chiamato a pagare, il premio sale di alcuni punti. In questo caso si parla di bonus. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Damit Hagel- oder Steinschlagsschäden beim eigenen Auto gedeckt sind, muss mindestens die folgende Versicherung abgeschlossen sein:',
	'fr' => 'Il faut conclure l\'assurance suivante afin d\'être protégé contre les dégâts consécutifs à la grêle et aux éboulements de pierres causés à un véhicule:',
	'it' => 'È opportuno assicurarsi per essere protetti contro i danni della grandine e della caduta di massi sul veicolo con:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Unfallversicherung',
			'fr' => 'Assurance accident ',
			'it' => 'assicurazione infortuni'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Haftpflichtversicherung',
			'fr' => 'Assurance responsabilité civile ',
			'it' => 'assicurazione responsabilità civile'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Teilkasko',
			'fr' => 'Casco partielle ',
			'it' => 'casco parziale'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Vollkasko',
			'fr' => 'Casco complète',
			'it' => 'casco totale'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Bei einem geleasten Fahrzeug wird vom Vertragspartner der Abschluss einer Vollkaskoversicherung verlangt. Diese Aussage ist',
	'fr' => 'Lors de la conclusion d\’un contrat de leasing, on exige de la partie au contrat une assurance casco complète. Cette affirmation est ',
	'it' => 'Alla conclusione di un contratto leasing, viene imposta una copertura casco totale sul veicolo. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Die Police ist der Versicherungsvertrag. Diese Aussage ist',
	'fr' => 'La police est le document qui atteste du contrat entre l\'assureur et l\'assuré. Cette affirmation est ',
	'it' => 'La polizza è il documento che attesta il contratto stipulato tra assicuratore e assicurato. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Beide Vertragspartner einer Versicherung haben das Recht, den Vertrag nach einem anerkannten Teilschaden vorzeitig zu kündigen. Diese Aussage ist',
	'fr' => 'Les deux parties à un contrat ont le droit de résilier le contrat après un sinistre partiel reconnu. Cette affirmation est',
	'it' => 'Entrambe le parti hanno la facoltà di rescindere dal contratto dopo ogni sinistro annunciato. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Eine der folgenden Aussagen zur Krankenpflegeversicherung nach KVG (Grundversicherung) ist falsch. Welche?',
	'fr' => 'Une des affirmations suivantes concernant l\'assurance maladie selon la LAMal (assurance de base) est fausse. Laquelle?',
	'it' => 'Una delle affermazioni che seguono e relativa all\’assicurazione malattia di base (LAMAL) non è corretta: quale?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Obligatorisch für alle Personen mit Wohnsitz in der Schweiz',
			'fr' => 'Elle obligatoire pour toute personne domiciliée en Suisse.',
			'it' => 'È obbligatoria per tutte le persone domiciliate in Svizzera'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Eintritt ist von einer Gesundheitsprüfung abhängig.',
			'fr' => 'Le montant de la prime dépend de l\'âge de l\'assuré.',
			'it' => 'L\’importo dei premi dipende dall\’età degli assicurati'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Einheitlicher Leistungsumfang bei allen Versicherern',
			'fr' => 'L\'étendue des prestations est la même pour tous les assurés.',
			'it' => 'L\’estensione delle prestazioni è uguale per tutti gli assicurati'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Deckt unter anderem die Kosten der ambulanten Behandlung',
			'fr' => 'Elle couvre, entre autres, les coûts du traitement ambulatoire.',
			'it' => 'Copre pure i costi dei trattamenti ambulatoriali'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Welche der folgenden Branchen ist gesetzlich der SUVA unterstellt?',
	'fr' => 'Lequel de ces secteurs est, de par la loi, soumis à  la SUVA?',
	'it' => 'Quale tra i settori seguenti è sottoposto alla SUVA?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Industrielle Betriebe',
			'fr' => 'Entreprises industrielles',
			'it' => 'Imprese industriali'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Gastgewerbliche Betriebe',
			'fr' => 'L’hôtellerie et la restauration',
			'it' => 'Alberghiero e ristorazione'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Landwirtschaftliche Betriebe',
			'fr' => 'Entreprises agricoles',
			'it' => 'Imprese agricole'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Banken und Versicherungen',
			'fr' => 'Banques et assurances',
			'it' => 'Banche e assicurazioni'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'K.S. hat seine Schulzeit beendet und beginnt im Frühjahr eine Lehre bei der X AG. Zuvor macht er noch zwei Monate ausgiebig Ferien. Zwei Tage vor Antritt der Lehre verunfallt er beim Snowboarden. Er glaubt, durch die Nichtbetriebsunfallversicherung seines zukünftigen Arbeitgebers gedeckt zu sein. Damit liegt er',
	'fr' => 'K.S. a terminé sa scolarité. Avant de commencer son apprentissage, il prend deux mois de vacances. Deux jours avant le début de l\'apprentissage, il a un accident de snowboard. Il croit être couvert par l\'assurance accidents non professionels de son futur employeur. Ceci est ',
	'it' => 'K. S. ha terminato le scuole obbligatorie. Prima di iniziare l\’apprendistato si concede due mesi di vacanza. Due giorni prima dell’inizio dell’apprendistato subisce un infortunio con lo snowboard. È convinto di essere coperto dall\’assicurazione infortuni non professionali del suo futuro datore di lavoro. Questo è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correct',
			'it' => 'giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Welche der folgenden Leistungen einer privaten Unfallversicherung kommt nicht dem Versicherten selbst zugute?',
	'fr' => 'Quelles prestations d’une assurance accident privée ne s’adressent pas à  l’assuré lui-même?',
	'it' => 'Quali prestazioni di un\’assicurazione infortuni privata non vengono trasmesse direttamente all\’assicurato?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Spitaltaggeld',
			'fr' => 'Indemnité d’hospitalisation',
			'it' => 'Indennità di ospedalizzazione'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Invalidenrente',
			'fr' => 'Rente invalidité',
			'it' => 'rendita di invalidità'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Invaliditätskapital',
			'fr' => 'Capital invalidité',
			'it' => 'capitale di invalidità'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Todesfallkapital',
			'fr' => 'Capital-décès',
			'it' => 'capitale di decesso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'AHV/IV sind staatlich und obligatorisch für alle natürlichen Personen, die in der Schweiz eine Erwerbstätigkeit ausüben oder hier als Nichterwerbstätige ihren Wohnsitz haben. Diese Aussage ist',
	'fr' => 'L\'AVS/AI/PC sont étatiques et obligatoires pour toute personne domiciliée et travaillant en Suisse ainsi que pour les Suisses vivant à l\'étranger. Cette affirmation est ',
	'it' => 'AVS, AI e IPG sono statali e obbligatorie per tutte le persone attive domiciliate in Svizzera così come per tutti gli svizzeri che vivono all\’estero. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Welche Aussage zur Alters- und Hinterlassenenversicherung (AHV) ist falsch?',
	'fr' => 'Quelle affirmation concernant l\'AVS est fausse? ',
	'it' => 'Quale affermazione relativa all\’AVS è sbagliata?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Männer erhalten die Altersrente nach vollendetem 65., Frauen nach dem 64. Altersjahr.',
			'fr' => 'Les hommes perçoivent leur rente de vieillesse à  partir de 65 ans révolus, les femmes à  partir de 64 ans révolus.',
			'it' => 'Gli uomini percepiscono la loro rendita di vecchiaia a partire dal compimento del 65° anno di età e le donne dal 64°'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Die Beitragspflicht beginnt für Erwerbstätige ab dem 1. Januar nach erfülltem 17. Altersjahr.',
			'fr' => 'L\'obligation de payer des cotisations commence dès le 1er janvier suivant l\'âge de 17 ans révolus pour des personnes exerçant une activité lucrative. ',
			'it' => 'L\’obbligo di contribuzione inizia a partire dal 1° gennaio dell\’anno in cui si compiono 18 anni per tutte le persone che esercitano un’attività lucrativa'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Beitragspflicht beginnt für Studierende ab dem 1. Januar nach erfülltem 20. Altersjahr.',
			'fr' => 'L\'obligation de payer des cotisations commence dès le 1er janvier suivant l\'âge de 20 ans révolus pour des étudiants. ',
			'it' => 'L\’obbligo di contribuzione comincia il 1° gennaio seguente a quello in cui lo studente ha compiuto i 20 anni.'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Die AHV sichert im Alter den Existenzbedarf; sie funktioniert nach dem Kapitaldeckungsverfahren.',
			'fr' => 'L\'AVS assure la couverture des besoins vitaux dans l\'âge. Elle fonctionne selon le système de la capitalisation.',
			'it' => 'L\’AVS assicura la copertura dei bisogni vitali nella vecchiaia; funziona secondo il principio della capitalizzazione.'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Welche Aussage zur Arbeitslosenversicherung (ALV) ist falsch?',
	'fr' => 'Quelle affirmation au sujet de l\'assurance chômage (AC) est fausse? ',
	'it' => 'Quale affermazione relativa all\’assicurazione contro la disoccupazione è falsa?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Die Arbeitslosenentschädigung beträgt 70 bis 80% des letzten Lohns, maximal 10\'500.-- Franken.',
			'fr' => 'Les étrangers travaillant en Suisse n\'ont pas droit aux prestations de l\'AC.',
			'it' => 'L\’indennità di disoccupazione è compresa tra il 70 e l’80 % dell’ultimo salario, ma al massimo di Fr 10\’500'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Antragsteller muss zwischen 12 und 24 Monaten ALV-Beiträge entrichtet haben.',
			'fr' => 'Pour avoir droit aux prestations de l\'AC, il faut avoir travaillé pendant 12 mois au moins durant les 2 années précédentes. ',
			'it' => 'Per avere diritto alle prestazioni della AD bisogna aver lavorato almeno 12 mesi negli ultimi 2 anni.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Arbeitslosenentschädigung gibt es für Personen, die in der Schweiz wohnen und angemeldet sind.',
			'fr' => 'A partir d\'un certain âge, l\'on touche davantage d\'indemnités journalières.',
			'it' => 'Le indennità di disoccupazione sono destinate a  chi vive in Svizzera ed è iscritto a una cassa.'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Die Bezugsdauer beträgt bei unter 55-jährigen  400 Taggelder, bei älteren und IV-Bezügern 520.',
			'fr' => 'L\'indemnité de chômage est plafonnée.',
			'it' => 'Fino a 55 anni si beneficia dell\’AD per 400 giorni; oltre questa età la si percepisce fino a 520 giorni.'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Nachfolgend einige Vorteile von Lebensversicherungen. Ein Punkt gehört aber nicht dazu. Welcher?',
	'fr' => 'Lequel des éléments suivants de l\'assurance vie est faux? ',
	'it' => 'Quale tra i seguenti enunciati relativi all\’assicurazione sulla vita non è corretto?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Sie sichert die Existenz der Hinterbliebenen.',
			'fr' => 'Elle assure l\'existence des survivants.',
			'it' => 'Garantisce la sopravvivenza dei superstiti'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Sie kann als Kreditinstrument dienen.',
			'fr' => 'Elle peut servir d\'instrument de crédit.',
			'it' => 'Può essere utilizzata come garanzia per un credito'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Sie kann jederzeit kostengünstig aufgelöst werden.',
			'fr' => 'Elle peut être résiliée à  tout moment sans frais.',
			'it' => 'Può essere disdetta in ogni momento a costo zero'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Sie hat, je nach Ausgestaltung, steuerliche Vorteile.',
			'fr' => 'Elle offre, selon les paramètres choisis, des avantages fiscaux. ',
			'it' => 'Offre, a seconda dei parametri scelti, dei vantaggi fiscali.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'R.H. möchte seine Familie finanziell absichern, sollte er frühzeitig  sterben. Darüber hinaus wünscht er aber auch eine gewisse Absicherung im Alter. Darum wählt er das folgende Produkt:',
	'fr' => 'R.H. aimerait assurer sa famille pour le cas où il décéderait avant l\'âge de la retraite. Par ailleurs, il désire une certaine prévoyance pour l\'âge de la retraite. Pour cette raison, il choisit le produit suivant:',
	'it' => 'R. H. vorrebbe assicurare ai suoi eredi una vita dignitosa nel caso dovesse morire prima dell\’età del pensionamento. Inoltre gradirebbe, in caso di sopravvivenza, disporre di maggiori risorse in pensione. A questo proposito sceglie il seguente prodotto:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Die Risiko-Todesfallversicherung',
			'fr' => 'assurance risque décès',
			'it' => 'un\’assicurazione rischio puro in caso di decesso,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Die gemischte Lebensversicherung',
			'fr' => 'assurance vie mixte ',
			'it' => 'un\’assicurazione mista sulla vita,'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Leibrentenversicherung',
			'fr' => 'assurance de rentes viagères',
			'it' => 'un\’assicurazione per una rendita vitalizia,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Die Erwerbsausfallversicherung',
			'fr' => 'assurance en cas d\'incapacité de gain',
			'it' => 'un\’assicurazione in caso di incapacità di guadagno'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Ein Ingenieur schliesst, um im Haftungsfall im Rahmen seiner Tätigkeit finanziell abgesichert zu sein, am besten die folgende Versicherung ab:',
	'fr' => 'Quelle assurance devrait conclure un ingénieur afin d’être protégé de manière idéale dans l’exercice de sa profession?',
	'it' => 'Quale assicurazione dovrebbe concludere un ingegnere per essere protetto in modo ideale nell\’esercizio della sua profesione?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Privathaftpflichtversicherung',
			'fr' => 'Assurance responsabilité civile privée',
			'it' => 'assicurazione responsabilità civile privata,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Berufshaftpflichtversicherung',
			'fr' => 'Assurance responsabilité professionnelle',
			'it' => 'assicurazione responsabilità professionale,'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Betriebshaftpflichtversicherung',
			'fr' => 'Assurance responsabilité civile d’entreprise',
			'it' => 'assicurazione responsabilità civile di impresa,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Motorhaftpflichtversicherung',
			'fr' => 'Assurance responsabilité civile des véhicules à  moteur',
			'it' => 'assicurazione responsabilità civile per veicoli,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Eine der folgenden Aussagen über Rückversicherungen ist unzutreffend. Welche?',
	'fr' => 'Une des affirmations suivantes concernant les réassurances est fausse. Laquelle?',
	'it' => 'Una delle affermazioni che seguono e relative alle riassicurazioni è sbagliata. Quale?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Rückversicherungen sind spezielle Sachversicherungen, die von Versicherungsgesellschaften selbst abgeschlossen werden.',
			'fr' => 'Les réassurances sont des assurances de chose spéciales conclues par les sociétés d\'assurance elles-mêmes.',
			'it' => 'Le riassicurazioni sono assicurazioni di cose speciali concluse dalle stesse compagnie di assicurazione'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Die Schweiz ist Standort einer der grössten Rückversicherer der Welt: Swiss Re.',
			'fr' => 'La Suisse est le siège d\'une des plus grandes sociétés de réassurance au monde: la Swiss Re.',
			'it' => 'Una delle più grandi società di riassicurazioni, la Swiss Re ha sede in Svizzera'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Durch Rückversicherungen werden die Entschädigungen auch bei grossflächigen Katastrophen ermöglicht.',
			'fr' => 'Grâce aux réassurances, même en cas de catastrophes majeures, des indemnisations sont possibles.',
			'it' => 'Grazie alle riassicurazioni è possibile, anche in caso di grandi catastrofi, fornire delle indennità,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Rückversicherer schützen so die einzelnen Versicherungsgesellschaften vor grossen finanziellen Rückschlägen.',
			'fr' => 'Les réassurances protègent les sociétés d\'assurances de revers financiers majeurs.',
			'it' => 'Le riassicurazioni proteggono le società di assicurazione contro rischi finanziari enormi,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);

$question = array(
	'de' => 'Welches Schadenereignis deckt eine Reiseversicherung in der Regel nicht ab?',
	'fr' => 'Quel sinistre n’est généralement pas couvert par une assurance voyages?',
	'it' => 'Quale rischio non è copertoda un\’assicurazione viaggi?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'U.Z. wird in den Ferien krank und muss notfallmässig in die Schweiz zurücktransportiert werden.',
			'fr' => 'U.Z. tombe malade pendant les vacances et doit, d’urgence, être rapatrié en Suisse.',
			'it' => 'U. Z. si ammala durante una vacanza all\’estero e deve essere rimpatriato d\’urgenza'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'F.J. kann eine gebuchte Reise nicht antreten, weil ihr Kind unmittelbar vor Reisantritt krank wird.',
			'fr' => 'F.J. ne peut pas entreprendre un voyage réservé car son enfant tombe malade juste avant le départ.',
			'it' => 'F. J. Non può intraprendere un viaggio già prenotato in quanto suo figlio si ammala giusto prima della partenza.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'A.W. annulliert kurzfristig eine gebuchte Reise aus Angst vor Terroranschlägen während des Flugs.',
			'fr' => 'A.W. annule peu avant le départ un voyage par peur d’une attaque terroriste pendant le vol.',
			'it' => 'A. W. Annulla un viaggio, poco prima della partenza, per paura di un attacco terroristico durante il volo.'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Das Gepäck geht auf der Flugreise verloren. B.C. muss sich im Ferienort mit dem Nötigsten eindecken.',
			'fr' => 'Les bagages sont perdus pendant le voyage. B.C. doit acheter les affaires nécessaires dans le lieu de vacances.',
			'it' => 'I bagagli di B. C. vengo persi durante un viaggio e diventa necessario l\’acquisto di nuovi indumenti nella zona di vacanza'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][2]);
