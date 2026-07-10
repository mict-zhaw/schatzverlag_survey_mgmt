<?php
$question = array(
	'de' => 'Juristische Personen sind fiktive, von der Rechtsordnung künstlich geschaffene Rechtsgebilde.',
	'fr' => 'Les personnes morales sont des entités juridiques fictives crées par l\'ordre juridique (donc par la doctrine). ',
	'it' => 'Persone giuridiche sono persone fittizie, create cioè artificialmente dall\'ordinamento giuridico:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Eine Stiftung ist ein Vermögen, das für einen bestimmten Zweck gegeben, d.h. gewidmet, wird.',
	'fr' => 'Une fondation est un patrimoine affecté/consacré à un but précis.',
	'it' => 'Una fondazione è un capitale che viene messo a disposizione per un determinato scopo:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Die Persönlichkeit eines Menschen beginnt mit der Geburt und endet mit dem Tode.',
	'fr' => 'La personnalité d\'un être humain commence à la naissance et se termine avec la mort',
	'it' => 'La personalità di un individuo inizia con la nascita e termina con la morte: '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Grundsätzlich kann jedermann tun und lassen was er will. Man kann sich jedoch nicht in einem das Recht oder die Sittlichkeit verletzenden Grade beschränken (z.B. für immer auf sein Stimmrecht verzichten).',
	'fr' => 'Chacun peut faire ce qu\'il veut; toutefois, on ne peut le faire d\'une manière contraire aux lois ou aux moeurs. ',
	'it' => 'Ognuno è libero di fare ciò che vuole; tuttavia non bisogna agire in modo contrario alle leggi o al buon costume:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Der Zweck eines Vereins sollte grundsätzlich ein nichtwirtschaftliches Ziel verfolgen. ',
	'fr' => 'Le but d\'une association devrait être non commercial',
	'it' => 'Lo scopo di un\'associazione non dovrebbe essere economico:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Was verstehen Sie unter dem Begriff "Rechtssubjekt"?',
	'fr' => 'Qu\'entendez-vous par sujet de droit?',
	'it' => 'Cosa si intende per "soggetto del diritto": '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Eine natürliche oder juristische Person, d.h. Träger von Rechten und Pflichten',
			'fr' => 'personne morale ou physique, donc un titulaire de droits et de devoirs',
			'it' => 'persona fisica o giuridica, cioè titolare di diritti e di doveri'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Gar keine Person',
			'fr' => 'aucune personne',
			'it' => 'nessun tipo di persona'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ein Objekt',
			'fr' => 'un objet',
			'it' => 'un oggetto'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Eine Rechtstheorie',
			'fr' => 'une théorie juridique',
			'it' => 'una teoria giuridica'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Was passiert (wahrscheinlich), wenn die 25-jährige Klara für immer die Urteilsfähigkeit verliert?',
	'fr' => 'Que se passera-t-il (probablement) si Claire, âgée de 25 ans, perd la capacité de discernement pour toujours ?',
	'it' => 'Cosa succede (probabilmente) se la 25enne Clara perdesse in modo definitivo la capacità di discernimento:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Sie ist nicht mehr mündig.',
			'fr' => 'elle ne sera plus majeure',
			'it' => 'non è più maggiorenne'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Sie kann weiterhin Verträge über Büromaterial unterschreiben.',
			'fr' => 'elle pourra toujours signer des contrats pour du matériel de bureau',
			'it' => 'potrà continuare a firmare contratti per materiale d\'ufficio'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Sie ist handlungsunfähig und braucht einen Vormund.',
			'fr' => 'elle n\'aura plus l\'exercice des droits civils et aura besoin d\'un tuteur',
			'it' => 'non è capace di discernimento e necessita di un tutore'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Sie ist geistesschwach.',
			'fr' => 'elle sera faible d\'esprit',
			'it' => 'è svogliata'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Wie ist der Begriff "Wohnsitz" juristisch zu verstehen?',
	'fr' => 'Comment doit-on comprendre le mot domicile?',
	'it' => 'Giuridicamente cosa si intende con "domicilio": '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Als Ort  (Sitz), wo man täglich arbeitet.',
			'fr' => 'le lieu où l\'on travaille tous les jours',
			'it' => 'luogo dove si lavora giornalmente'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Als Ort, wo man schläft.',
			'fr' => 'le lieu où l\'on dort',
			'it' => 'luogo dove si dorme '
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Bürgerort.',
			'fr' => 'le lieu d\'origine',
			'it' => 'luogo d\'origine '
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Als Ort, wo man sich mit der Absicht dauernden Verbleibens aufhält.',
			'fr' => 'le lieu où l\'on réside avec l\'intention de s\'y établir',
			'it' => 'luogo dove una persona si stabilisce con l\'intenzione di rimanerci'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Wer deliktsfähig im Sinne des Zivilrechtes ist, ist nicht auch automatisch deliktsfähig im Sinne des Strafrechtes.',
	'fr' => 'Celui qui est capable de commettre un acte illicite au sens du droit civil, est aussi capable de commettre un délit au sens du droit pénal',
	'it' => 'Chi è in grado di commettere un atto illecito nel senso del diritto civile è capace di commettere un reato ai sensi del codice penale:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Die siebzehnjährige Tina ist reich und hat sich ein Rennpferd gekauft. Was sagen Sie dazu?',
	'fr' => 'Tina, une fille de 17 ans très riche, s\'est acheté un cheval de course. Qu\'en dites-vous ?',
	'it' => 'Tina, una ricca ragazza di 17 anni si è comprata un cavallo da corsa; cosa ne dite:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Da Tina reich ist, kann sie sich das Pferd leisten, der Kauf geht in Ordnung.',
			'fr' => 'Puisque Tina est riche, elle a les moyens de s\'acheter un cheval. L\'achat est correct.',
			'it' => 'Essendo ricca ha pure i mezzi per comprarsi il cavallo'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Tina ist noch nicht mündig und kann daher keinen Kaufvertrag unterschreiben.',
			'fr' => 'Tina est mineure et, de ce fait, elle ne peut signer un contrat de vente.',
			'it' => 'essendo minorenne non può firmare una contratto per il cavallo'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Tina ist noch nicht mündig, aber urteilsfähig; da sie sich das Pferd leisten kann, ist der Kauf gültig, solange die Eltern nicht intervenieren.',
			'fr' => 'Tina est encore mineure, mais capable de discernement ; puisqu\'elle a les moyens de s\'acheter le cheval, l\'achat est possible avec le consentement de ses parents.',
			'it' => 'anche se minorenne ma capace di discernimento, avendo i mezzi può comprare il cavallo col consenso dei genitori'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Der Verkäufer hätte die Identitätskarte von Tina verlangen sollen.',
			'fr' => 'Le vendeur aurait dû demander une pièce d\'identité à Tina',
			'it' => 'il venditore avrebbe dovuto esigere un documento da Tina'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Für die verursachten Schulden haftet die minderjährige Christina persönlich mit ihrem Einkommen und mit ihrem Vermögen.',
	'fr' => 'Christina, mineure, répond avec sa fortune et ses revenus des engagements et dettes qu\'elle a contractés.',
	'it' => 'Cristina, minorenne, risponde col suo reddito e la sua sostanza per gli impegni presi e i debiti accumulati:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Handlungsunfähige Personen sind nicht urteilsfähig, so z.B. Geisteskranke, Geistesschwache oder Kinder. Sie können durch ihre Handlungen überhaupt keine Rechte und Pflichten begründen und brauchen einen Vormund.',
	'fr' => 'Les personnes incapables d\'exercer les droits civils sont incapables de discernement. C\'est le cas, par exemple, des malades mentaux, des faibles d\'esprit ou des enfants. Ils ne peuvent donner à leurs actions un effet juridique et ont besoin d\'un tuteur.',
	'it' => 'Le persone incapaci di esercitare i diritti civili  sono pure incapaci di discernimento; è il caso, per esempio, degli ammalati mentali, dei ritardati mentali e dei fanciulli. Essi non possono avere un effetto giuridico con le loro azioni per cui necessitano di un tutore: '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Sonja und Marcel lassen sich scheiden; bleibt Marcels Bruder Leo weiterhin Sonjas Schwager?',
	'fr' => 'Sonja et Marcel divorcent ; est-ce que le frère de Marcel, Leo, reste le beau-frère de Sonja ?',
	'it' => 'Sonia e Marcello divorziano. Il fratello di Marcello resta anche dopo  cognato di Sonia:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Nein',
			'fr' => 'non',
			'it' => 'no'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ja',
			'fr' => 'oui',
			'it' => 'si'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);


$question = array(
	'de' => 'Die juristische Person erlangt das Recht der Persönlichkeit mit dem Eintrag ins Handelsregister.',
	'fr' => 'Une personne morale acquiert la personnalité par l\'inscription au registre du commerce',
	'it' => 'Una persona giuridica acquista la personalità con l\'iscrizione a Registro di commercio:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Was verstehen Sie unter einem "Organ" einer juristischen Person?',
	'fr' => 'Qu\'est-ce qui fait partie des organes d\'une société:',
	'it' => 'Chi fa parte degli organi di una società:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Die einzelnen Abteilungen innerhalb der Gesellschaft.',
			'fr' => 'le département marketing',
			'it' => 'il dipartimento marketing'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Natürliche Personen, welche die juristische Person in ihren Handlungen vertreten.',
			'fr' => 'l\'assemblée générale',
			'it' => 'l\'assemblea generale'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Struktur eines Konzernes.',
			'fr' => 'le management',
			'it' => 'il management'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Die Rechtsabteilung einer Gesellschaft.',
			'fr' => 'le service juridique',
			'it' => 'il servizio giuridico'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Durch Beschluss der Vereinsversammlung kann der Verein jederzeit aufgelöst werden.',
	'fr' => 'Par décision de l\'assemblée générale, une association peut être dissoute à tout moment.',
	'it' => 'Per volontà dell\'assemblea generale un\'associazione può essere dissolta in ogni momento: '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Ein ungeborenes Kind ist auch erbberechtigt, wenn der Vater vor der Geburt des Kindes stirbt.',
	'fr' => 'L\'enfant conçu a droit à l\'héritage si le père meurt avant la naissance.',
	'it' => 'Un bimbo concepito ha diritto all\'eredità se suo padre muore prima della nascita:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Journalist Jonas verfasst einen scharfen Artikel über Manager Marcel. Dieser fühlt sich dadurch unmittelbar in seiner Persönlichkeit betroffen. Was kann Marcel tun?',
	'fr' => 'Le journaliste Jonas rédige un article très critique au sujet du CEO X. Ce dernier se sent touché dans sa personnalité. Que faut-il lui conseiller?',
	'it' => 'Il giornalista Paolo scrive un articolo molto critico contro il ceo X. Quest\'ultimo si sente molto leso nella sua personalità. Cosa gli si può consigliare:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Das Gericht anrufen und es bitten, die Persönlichkeitsverletzung zu beseitigen (ZGB Art. 28a Abs. 1 Ziff. 2)',
			'fr' => 'requérir le juge et demander de faire cesser l\'atteinte illicite à la personnalité (art. 28a al 1 ch. 2 CC)',
			'it' => 'adire il giudice civile chiedendogli di far cessare la lesione attuale (art 28° cpv 2 CCS)'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Den Journalisten persönlich bitten, den Artikel zurückzunehmen',
			'fr' => 'prier personnellement le journaliste de retirer l\'article',
			'it' => 'invitare personalmente  il giornalista a ritirare l\'\'articolo'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Eine Gegendarstellung beim Herausgeber der Wochenzeitung fordern (ZGB Art. 28g)',
			'fr' => 'exiger un droit de réponse auprès de la maison d\'édition qui a publié l\'article (art. 28g CC)',
			'it' => 'esigere il diritto di risposta presso l\'editore che ha pubblicato l\'articolo'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Schadenersatz wegen seelischer Verletzung fordern',
			'fr' => 'demander des dommages-intérêts pour tort moral',
			'it' => 'chiedere danni e interessi per il torto morale subito'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);

$question = array(
	'de' => 'Was müssen Sie rechtlich tun, um einen Sportverein zu gründen?',
	'fr' => 'Quelles précautions, juridiques notamment, devez-vous prendre si vous voulez fonder un club de sport ?',
	'it' => 'Quali precauzioni legali dovete rispettare per fondare un\'associazione sportiva:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Es braucht mindestens drei Personen',
			'fr' => 'il faut au moins être trois personnes',
			'it' => 'bisogna essere almeno tre persone'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Statuten durch Gründerversammlung genehmigen und unterschreiben',
			'fr' => 'rédaction, homologation et signature de statuts ',
			'it' => 'allestimento, approvazione e firma degli statuti'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Es muss ein Vereinslokal bestehen',
			'fr' => 'acquisition d\'un local adéquat ',
			'it' => 'procurarsi un locale adeguato'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Es müssen Veranstaltungen durchgeführt sein',
			'fr' => 'organisation de manifestations',
			'it' => 'organizzare manifestazioni'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);



$question = array(
	'de' => 'Was trifft auf die durchschnittlich intelligente 15-jährige Sandra zu?',
	'fr' => 'Quelle est l\'affirmation correcte concernant Sandra, 15 ans, intelligence moyenne?',
	'it' => 'A cosa corrisponde il detto: "l\'intelligente quindicenne Sandra"? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Sie ist entmündigt.',
			'fr' => 'Elle est interdite.',
			'it' => 'è minorenne.'
		),
		
	),
	1 => array(
		'answer' => array(
			'de' => 'Sie ist mündig.',
			'fr' => 'Elle est majeure.',
			'it' => 'è maggiorenne.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Sie ist handlungsfähig',
			'fr' => 'Elle est capable.',
			'it' => 'è capace di discernimento.'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Sie ist urteilsfähig',
			'fr' => 'Elle est capable de discernement.',
			'it' => 'è in grado di giudicare'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);


$question = array(
	'de' => 'Niemand kann mehrere Wohnsitze haben.',
	'fr' => 'Nul ne peut avoir plusieurs domiciles légaux.',
	'it' => 'Nessuno può avere più di un domicilio.'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'Juste',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);


$question = array(
	'de' => 'Der Sitz einer juristischen Person befindet sich, wenn ihre Statuten es nicht anders bestimmen, am Orte ihrer Verwaltung.',
	'fr' => 'Si les statuts n\'en disposent pas autrement, le siège d\'une personne morale se trouve au lieu de son administration effective.',
	'it' => 'La sede di una persona giuridica, se gli statuti non la precisano, ha luogo presso il domicilio del suo amministratore.'

);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'Juste',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][2]);





?>