<?php
$question = array(
	'de' => 'Ab wann ist eine Aktiengesellschaft handlungsfähig?',
	'fr' => 'A partir de quand une société anonyme a l\'exercice des droits civils ?',
	'it' => 'A partire da quando una società ha l\'esercizio dei diritti civili:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'wenn die notwendigen Organe gewählt sind.',
			'fr' => 'Dès que les organes nécessaires sont élus.',
			'it' => 'dopo la nomina degli organi necessari'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Wenn das Kapital von Fr. 100\'000.- einbezahlt worden ist.',
			'fr' =>'Lorsque le capital de CHF 100\'000 est versé.',
			'it' => 'dopo aver versato il capitale di CHF 100\'000.-'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Wenn die Statuten der Aktiengesellschaft geschrieben sind.',
			'fr' =>'Lorsque les statuts de la société anonyme sont rédigés.',
			'it' => 'dopo la redazione dello statuto'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Wenn der Verwaltungsratspräsident gewählt wurde.',
			'fr' => 'Lorsque le président est élu.',
			'it' => 'dopo l\'elezione del presidente'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Wie hoch muss der jährliche Umsatz eines kaufmännisch geführten Einzelunternehmens sein, damit ins Handelsregister eingetragen werden muss?',
	'fr' => 'A quel niveau le chiffre d\'affaire d\'une entrepriseindividuelle doit se monter pour qu\'elle puisse être inscrite dans le registre du commerce ?',
	'it' => 'Quale somma deve raggiungere il giro d\'affari di una ditta individuale perché abbia l\'obbligo di iscrizione nel registro di commercio:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Fr. 50\'000.-',
			'fr' => 'CHF 50\'000.-',
			'it' => 'CHF 50\'000.-'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Fr. 100\'000.-',
			'fr' => 'CHF 100\'000.-',
			'it' => 'CHF 100\'000.-'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' => 'Fr. 20\'000.-',
			'fr' => ' CHF 20\'000.-',
			'it' => 'CHF 20\'000.-'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Fr. 150\'000.-',
			'fr' => 'CHF 150\'000',
			'it' => 'CHF 150\'000.-'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Welches Medium müssten die Unternehmen täglich lesen, damit sie über die rechtlichen Veränderungen in der Unternehmenswelt orientiert sind?',
	'fr' => 'Que devraient lire les entreprieses pour se tenir au courant de l\'évolution du monde des affairesqui les entoure ?',
	'it' => 'Quale giornale devono leggere regolarmente le imprese per rimanere informate sui cambiamenti nel mondo commerciale che li circonda?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'das Amtsblatt',
			'fr' => 'les feuilles officielles',
			'it' => 'il gazzettino ufficiale'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'den kantonalenSchuldenregisterauszug',
			'fr' => 'l\'extrait du registre des dettes cantonales',
			'it' => 'il registro cantonale delle esecuzioni'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'die schweizerische Wirtschaftszeitung',
			'fr' => 'le journal économique suisse',
			'it' => 'il giornale commerciale svizzero'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'das schweizerische Handelsamtsblatt',
			'fr' => 'la feuille officielle suisse du commerce',
			'it' => ' il foglio ufficiale svizzero di commercio '
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Wer haftet bei der Aktiengesellschaft für die Gesellschaftsschulden?',
	'fr' => 'Qui est responsable dans une société anonyme des dettes de la société ?',
	'it' => 'Chi risponde in una società anonima per i debiti della società:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'die Aktionäre',
			'fr' => 'les actionnaires',
			'it' => 'gli azionisti'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'das Gesellschaftsvermögen',
			'fr' => 'les actifs de la société',
			'it' => 'solo il patrimonio sociale'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' => 'der Verwaltungsrat',
			'fr' => 'les membres du conseil d\'administration',
			'it' => 'il consiglio di amministrazione'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'die Revisionsstelle',
			'fr' => 'l\'organe de révision',
			'it' => 'l\'ufficio di revisione'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Für Gesellschaftsschulden der Genossenschaft haftet nur das Genossenschaftsvermögen.',
	'fr' => 'Seul le capital de la société répond aux dettes de la société coopérative.',
	'it' => 'Per i debiti della società cooperativa risponde solamente il capitale della società:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' =>'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' =>'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Livia ist der Meinung, dass die Anzahl Personen in einer Genossenschaft begrenzt ist. Richtig oder falsch?',
	'fr' => 'Livia est d\'avis que le nombre de coopérateurs d\'une société est limité. Vrai ou faux ?',
	'it' => 'Livia è dell\'opinione che il numero dei soci di una cooperativa sia limitato:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' =>'vrai',
			'it' => 'giusto'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' =>'faux',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Denise will sich selbständig machen und gründet eine AG. Dorothea ist der Meinung, es brauche mindestens 2 Personen dazu und sie würde sich als weitere Aktionärin zur Verfügung stellen. Richtig oder falsch?',
	'fr' => 'Karine veut s\'installer à son compte et fonde une société anonyme. Nicole est d\'avis qu\'elle a besoin d\'au moins deux personnes pour le faire. Vrai ou faux ?',
	'it' => 'Karin vuole mettersi in proprio e fonda una società anonima. Nicola è dell\'opinione che ci vogliono almeno due persone per farlo:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' =>'faux',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' =>'vrai',
			'it' => 'giusto'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Genossenschafter, die zusammen mindestens 10 % des Anteilscheinkapitals vertreten, können eine ordentliche Revision der Jahresrechnung durch eine Revisionsstelle verlangen.',
	'fr' => 'Les coopérateurs qui détiennent ensemble au moins 10% de la coopérative peuvent exiger une révision des comptes annuels par l\'organe de révision.',
	'it' => 'Soci di una cooperativa che insieme possiedono almeno il 10% del capitale cooperativo possono richiedere una revisione ordinaria dei conti annuali tramite un ufficio di revisione:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' =>'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' =>'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Nur diejenigen Gesellschafter der GmbH, welche mehr als 30 % des Stammkapitals halten, können die Geschäftsführung ausüben.',
	'fr' => 'Seuls les coopérateurs d\'une société à responsabilité limitée (Sàrl) qui détiennent au moins 30% du capital initial peuvent gérer la société.',
	'it' => 'Solamente i soci che possiedono più del 30% del capitale di una società a garanzia limitata possono dirigere la società:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' =>'vrai',
			'it' => 'giusto'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' =>'faux',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Jeder Gesellschafter der GmbH muss mindestens mit einem Stammanteil an der Gesellschaft beteiligt sein, sonst kann er kein Gesellschafter sein.',
	'fr' =>'Afin d\'être coopérateur d\'une Sàrl, il est nécessaire de posséder au moins une action.',
	'it' => 'Ogni socio di una società a garanzia limitata deve partecipare con almeno una quota sociale, altrimenti non può essere socio:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' =>'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' =>'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Was haben AG und Genossenschaft gemeinsam?',
	'fr' => 'Qu\'est-ce qu\'ont en commun une société anonyme et une sociétécoopérative ?',
	'it' => 'Cosa hanno in comune una società cooperativa e una società anonima:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Zur Gründung braucht es ein Mindestkapital.',
			'fr' => 'Pour la fondation il faut un capital minimum.',
			'it' => 'per la costituzione ci vuole un capitale minimo'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Beide erlangen das Recht der Persönlichkeit erst mit dem Eintrag in das Handelsregister.',
			'fr' => 'Les deux obtiennent leur personnalité juridique par leur inscription au registre du commerce.',
			'it' => 'ambedue costituiscono la loro personalità con l\'iscrizione nel registro di commercio'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' =>'Beide können als Einpersonen-Gesellschaft gegründet werden.',
			'fr' => 'Les deux peuvent être mis en placeen tant que société par une seule personne',
			'it' => 'entrambe possono essere costituite da una sola persona'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Beide geben Aktien aus.',
			'fr' => 'Les deux émettent des actions.',
			'it' => 'entrambe rilasciano azioni'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Wie entsteht die Kollektivgesellschaft?',
	'fr' => 'Comment se crée une société collective ?',
	'it' => 'Come si forma una società in nome collettivo:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Durch Abschluss eines Gesellschaftsvertrages',
			'fr' => 'Par un contrat de société',
			'it' => 'per mezzo di un contratto di società'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Durch Eintragung in das Handelsregister',
			'fr' => 'Par l\'inscription au registre du commerce',
			'it' => 'con l\'iscrizione a registro di commercio'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Durch Eintragung ins Schweizerische Handelsamtsblatt',
			'fr' => 'Par l\'inscription dans le bulletin officiel de la Chambre de Commerce suisse',
			'it' => 'con la pubblicazione nella Gazzetta della Camera di Commercio svizzera'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Es braucht keine besondere Form für die Entstehung.',
			'fr' => 'La création d\'une société ne nécessite pas une forme particulière.',
			'it' => 'non è necessaria alcuna forma particolare'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Wer kann Kollektivgesellschafter werden?',
	'fr' => 'Qui peux devenir membre d\'une société collective ?',
	'it' => 'chi può diventare socio di una società in nome collettivo :'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'juristische Personen',
			'fr' => 'une personne physique',
			'it' => 'una persona fisica'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'mündigePersonen',
			'fr' => 'une personne majeure',
			'it' => 'solo persone maggiorenni'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'natürliche Personen',
			'fr' => 'une personne physique ou morale',
			'it' => 'solo persone fisiche con l\'esercizio dei diritti civili'
		),
		'correct' => 'on'
	),
	3 =>array(
		'answer' => array(
			'de' => 'juristische und natürliche Personen',
			'fr' => 'une personne physique ou morale',
			'it' => 'persone giuridiche o fisiche con l\'esercizio dei diritti civili'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Welches sind die Organe einer Aktiengesellschaft?',
	'fr' => 'Quels sont les organes d\'une société ?',
	'it' => 'Quali sono gli organi di una società anonima?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' =>array(
			'de' => 'Kommission, Revisionstelle und Kader',
			'fr' => 'La commission, l\'organe de révision et les cadres',
			'it' => 'la commissione, i quadri, l\'ufficio di revisione'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Revisionsstelle, Verwaltungsrat und Generalversammlung',
			'fr' => 'L\'organe de révision, le conseil d\'entreprise et l\'assemblée des actionnaires',
			'it' => 'L\'ufficio di revisione, il consiglio d\'amministrazione e l\'assemblea generale'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' => 'Revisionsstelle, CEO und Kader',
			'fr' => 'L\'organe de révision, le directeur et les cadres',
			'it' => 'l\'organo di revisione, la direzione e i quadri'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Generalversammlung und CEO',
			'fr' => 'L\'assemblée des actionnaires et le directeur',
			'it' => 'l\'assemblea generale e il direttore'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Wie viel Prozent des Jahresgewinnes muss die Aktiengesellschaft so lange der allgemeinen Reserve zuweisen, bis diese 20 % des einbezahlten Aktienkapitals erreicht?',
	'fr' => 'Combien de pour cent du revenu annuel doit être remis dans les réserves générales de la société pour qu\'elle atteigne 20% du capital-actions ?',
	'it' => 'Quale percentuale dell\'utile annuo deve essere destinato alle riserve generali di una società anonima fino al raggiungimento del 20% del capitale azionario immesso:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => '10%',
			'fr' => '10%',
			'it' => '10%'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => '2%',
			'fr' => '2%',
			'it' => '2%'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => '15%',
			'fr' => '15%',
			'it' => '15%'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => '5%',
			'fr' => '5%',
			'it' => '5%'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Worin besteht die Pflicht des Aktionärs?',
	'fr' => 'Quelles sont les obligations d\'un actionaire ?',
	'it' => ' Quali sono i doveri di un azionista:?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'im Liberieren (= Einzahlen) des Aktienkapitals',
			'fr' => 'Dans la libération (=versement) du capital-actions',
			'it' => ' liberare (= versare) il capitale azionario'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'in der Treuepflicht gegenüber der AG',
			'fr' => 'Dans la fidélité pour la société',
			'it' => ' fedeltà verso la società'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'in der Sorgfaltspflicht an der GV',
			'fr' =>'Dans le devoir de diligence envers l\'assemblée des actionnaires',
			'it' => 'controllare che gli affari della società siano legali'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Er hat keine Pflicht.',
			'fr' => 'Il n\'y a pas d\'obligation envers la société',
			'it' => 'non ha nessun dovere verso la società'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Der Eintrag ins Handelsregister hat u.a. folgende Rechtswirkungen: Firmenschutz, Betreibung auf Konkurs, Buchführungspflicht.',
	'fr' => 'L\'inscription au registre du commerce à les conséquences juridiques suivantes : protection du commerce, poursuite par voie de faillite, obligation de tenir des registres.',
	'it' => 'L\'iscrizione nel registro di commercio ha le seguenti conseguenze legali: protezione dell\'impresa, perseguibilità in caso di fallimento, obbligo di tenere una  contabilità e di conservare i documenti, pubblicità all\'impresa, imponibilità fiscale dell\'impresa'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' =>'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' =>'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Die einfache Gesellschaft ist die vertragsmässige Verbindung von zwei oder mehreren Personen zur Erreichung eines gemeinsamen Zweckes mit gemeinsamen Kräften oder Mitteln.',
	'fr' => 'La société simple est un contrat par lequel deux ou plusieurs personnes unissent leurs efforts ou leurs ressources en vue d \'atteindre un but commun.',
	'it' => 'La società semplice è un contratto col quale due o più persone si uniscono per conseguire, con forze e mezzi, uno scopo comune:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' =>'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' =>'faux',
			'it' => 'sbagliato,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Peter meint, dass Stiftungen immer im Handelsregister eingetragen sind. Richtig oder falsch?',
	'fr' => 'Pierre est d\'avis que les fondations doivent s\'inscrireau registre du commerce. Vrai ou faux ?',
	'it' => 'Pietro è dell\'opinione che anche una fondazione deve iscriversi nel registro di commercio:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' =>'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' =>'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Die Führungskompetenz einer Aktiengesellschaft besitzt der Verwaltungsrat.',
	'fr' => 'Le conseil d\'administration possède la compétence managériale.',
	'it' => 'La competenza della guida di una società è del consiglio di amministrazione:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' =>'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' =>'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Die Inhaberaktien lauten immer auf den Namen des Aktionärs.',
	'fr' => 'Les actions au porteur ont toujours le nom de l\'actionnaire.',
	'it' => 'Le azioni al portatore portano sempre il nome dell\'azionista:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' =>'vrai',
			'it' => 'giusto'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' =>'faux',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Malermeister Ueli betreibt ein Einzelunternehmen. Er schuldet Alex aus einer privaten Verpflichtung noch Fr. 10\'000.-. Ueli kann diesen Betrag jedoch nicht aufbringen. Alex meint, Ueli müsse wahrscheinlich sein Geschäft verkaufen, um die Privatschulden zu tilgen. Richtig oder falsch ?',
	'fr' => 'Le peintre Jules gère une société individuelle. Suite à un engagement personnel, il doit Fr. 10\'000.- à Alex. Malheureusement, il n\'arrive pas à payer ses dettes. Alex pense que Julesdoit probablement vendre son entreprise pour pouvoir lui rembourser ses dettes. Vrai ou faux ?',
	'it' => 'L\'imbianchino Rossi ha un\'impresa individuale. Deve ancora ad Alex per una scommessa CHF 10\'000.- .  Alex è dell\'avviso che Rossi risponde anche col suo capitale privato per i debiti:'
);
$answertype = 2;
$answers = array(
	0 =>array(	
		'answer' => array(
			'de' => 'richtig',
			'fr' =>'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' =>'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);

$question = array(
	'de' => 'Wie viele Personen braucht es für die Gründung einer GmbH?',
	'fr' => 'Combien de personnes faut-il pour fonder une Sàrl ?',
	'it' => 'Quante persone occorrono per fondare una società a garanzia limitata:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'mindestens 5 Personen',
			'fr' => 'au moins 5 personnes',
			'it' => 'almeno 5 persone'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'mindestens 1 natürliche oder juristische Person',
			'fr' => 'au moins 1 personne physique ou morale',
			'it' => 'almeno una persona fisica o una persona giuridica'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' => '5 Personen',
			'fr' => '5 personnes',
			'it' => '5 persone'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => '2 Personen und 1 Notar',
			'fr' => '2 personnes et 1 notaire',
			'it' => '2 persone e un notaio'
		),
	)
);


$question = array(
	'de' => 'Welche Aussage ist falsch?',
	'fr' => 'Laquelle de ces affirmations est-elle fausse?',
	'it' => 'Quale affermazione è sbagliata?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Das Merkmal sowohl natürlicher als auch juristischer Personen ist ihre Rechtsfähigkeit, d.h. sie sind selbst Träger von Rechten und Pflichten.',
			'fr' => 'La caractéristique des personnes physiques et des personnes morales est la jouissance de leurs droits civils, c\'est-à-dire qu\'elles ont-elles-mêmes des droits et des obligations.',
			'it' => 'La caratteristica di una persona giuridica è la capacità di essere responsabile di assumere diritti e doveri.'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Juristische Personen können selbst vor Gericht klagen (und verklagt werden).',
			'fr' => 'Les personnes morales peuvent elles-mêmes agir en justice (et être attaquées en justice).',
			'it' => 'Le persone giuridiche possono rivolgersi a un giudice e anche essere denunciate.'
		),
		
	),
	2 =>array(
		'answer' => array(
			'de' => 'Personengesellschaften (einfache Gesellschaften, Kommandit- und Kollektivgesellschaften) sind juristische Personen.',
			'fr' => 'Les sociétés de personnes (sociétés simples, sociétés en commandite et en nom collectif) sont des personnes morales.',
			'it' => 'Società di persone (Società semplice, società in accomandita e società in nome collettivo) sono persone giuridiche.'
		),
				'correct' => 'on'
	),
	3 =>array(
		'answer' => array(
			'de' => 'Kapitalgesellschaften sind juristische Personen.',
			'fr' => 'Les sociétés de capital sont des personnes morales.',
			'it' => 'Società di capitali sono persone giuridiche.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);


$question = array(
	'de' => 'Eine Eintragung ins Handelsregister kann entweder bloss deklaratorische (=beurkundende) oder konstitutive (=rechtserzeugende) Wirkung haben. Richtig oder falsch?',
	'fr' => 'LUne inscription au registre du commerce peut avoir un effet simplement déclaratif (constatant ou officialisant un état de fait ou de droit) ou constitutif (conférant des droits nouveaux).',
	'it' => 'Una iscrizione nel registro di commercio può essere puramente formale (= certificabile) oppure costitutiva (= che produce diritto) con effetto giuridico. Giusto o sbagliato?'
);
$answertype = 2;
$answers = array(
	0 =>array(	
		'answer' => array(
			'de' => 'richtig',
			'fr' =>'juste',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' =>'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);


$question = array(
	'de' => 'Wie erlangt eine Aktiengesellschaft ihre Rechtspersönlichkeit und damit ihre Existenz?',
	'fr' => 'Quand une société anonyme acquiert-elle sa personnalité juridique, et donc son existence?',
	'it' => 'Come conseguono la personalità giuridica e quindi la loro esistenza le
società anonime?
'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Durch das Einzahlen des Aktienkapitals',
			'fr' => 'par versement du capital social',
			'it' => 'Con il versamento del capitale sociale'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Durch den Gründungsvertrag',
			'fr' => 'par acte de fondation',
			'it' => 'Con la stesura dello Statuto'
		),
		
	),
	2 =>array(
		'answer' => array(
			'de' => 'Durch die Genehmigung der Statuten an der Generalsversammlung',
			'fr' => 'par approbation des statuts à l\'assemblée générale',
			'it' => 'Con l\'approvazione dello Statuto da parte dell\'assemblea generale'
		),
				
	),
	3 =>array(
		'answer' => array(
			'de' => 'Durch die Eintragung im Handelsregister',
			'fr' => 'parinscription au registre du commerce',
			'it' => 'Con l\'iscrizione a registro di commercio.'
		),
	'correct' => 'on'
	),
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][11]);



?>