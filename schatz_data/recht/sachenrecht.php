<?php
$question = array(
	'de' => 'Bei welcher Sache geht es um Grundeigentum (ZGB Art. 655)? ',
	'fr' => 'Quel terme désigne une propriété foncière (art. 655 CC)?',
	'it' => 'quale termine indica una proprietà fondiaria(art 655 CCS):'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Wohnwagen',
			'fr' => 'caravane',
			'it' => 'monovolume'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Rasenmäher',
			'fr' => 'tondeuse',
			'it' => 'tagliaerba'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Eigentumswohnung',
			'fr' => 'appartement en propriété',
			'it' => 'appartamento in proprietà'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Waschmaschine',
			'fr' => 'machine à laver',
			'it' => 'lavatrice'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Was heisst "ich bin Besitzer einer Sache"? Wer die tatsächliche Gewalt über einer Sache hat, der ist Besitzer einer Sache (ZGB Art. 919). Miete ich für den Umzug einen Lieferwagen, bin ich Besitzer des Wagens. Auch wenn ich eine Ferienwohnung miete, bin ich deren Besitzer. In beiden Fällen steht mir ein Gebrauch der Sache zu.',
	'fr' => '"Celui qui a la maîtrise effective de la chose en a la possession" (art. 919, al. 1 CC). Exemple: Je suis le possesseur de l\'appartement que je loue, je suis le possesseur de la voiture de location. Dans les deux cas, j\'ai le droit d\'utiliser la chose.',
	'it' => 'È possessore di una cosa colui che la tiene effettivamente in suo potere (CCS, 919 cpv. 1). Es.: Sono possessore dell\'appartamento preso in affitto così come sono possessore di un veicolo preso a nolo. Nei due casi ho il diritto di usare la cosa:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Was heisst Eigentum?
Nach ZGB Art. 641 das volle Recht an einer Sache, z.B. das Recht, eine Sache zu verschenken oder gar zu zerstören.',
	'fr' => 'Avoir le droit de propriété, c\'est le droit de disposer librement d\'une chose, dans les limites de la loi (art. 641 CC)
Exemple: vendre ou offrir une chose',
	'it' => 'il proprietario di una cosa ne può disporre liberamente entro i limiti dell\'ordine giuridico (CCS 641). Esempio: regalare la cosa o distruggerla:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'In welchem Beispiel spricht man von Eigentum?',
	'fr' => 'Dans quel exemple parle-t-on de propriété?',
	'it' => 'In quale esempio seguente si parla di proprietà:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Yvonne füttert und pflegt während den Ferien den Hund Bello vom Nachbarn bei sich zu Hause.',
			'fr' => 'Pendant les vacances, Yvonne s\'occupe de Bello, le chien du voisin, et nourrit ce dernier chez elle.',
			'it' => 'Durante le vacanze Yvonne si occupa del cane dei vicini e lo prende a casa sua'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Peter fährt mit seinem neu erworbenen Roller für ein paar Tage ins Tessin. ',
			'fr' => 'Peter roule avec sa nouvelle voiture',
			'it' => 'Piero viaggia con una nuova automobile'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Etienne will das Auto von Caroline ausleihen.',
			'fr' => 'Etienne veut emprunter la voiture de Caroline.',
			'it' => 'Stefano prende in prestito la vettura di Carolina'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Manuel passt in Rom auf den Koffer von Jane auf.',
			'fr' => 'Jimmy surveille la valise de Jane à Rome',
			'it' => 'Jimmy sorveglia i bagagli di Gianna a Roma'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Was ist nötig für den Kauf von Stockwerkeigentum?',
	'fr' => 'Ce qui est nécessaire pour l\'achat d\'une copropriété?',
	'it' => 'Cosa occorre per acquistare un\'abitazione in comproprietà:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Vertrag mit dem Architekt genügt',
			'fr' => 'un contrat avec l\'architecte suffit',
			'it' => 'basta un contratto con l\'architetto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Öffentlich beurkundeter Kaufvertrag und Grundbucheintrag',
			'fr' => 'inscription au registre foncier et acte authentique',
			'it' => 'iscrizione a registro fondiario e atto autentico'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Notar bestätigt per E-Mail den Besitz.',
			'fr' => 'le notaire confirme la possession par email',
			'it' => 'il notaio conferma il possesso via e mail'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Es ist ein gewöhnlicher Fahrniskauf, der durch Übergabe der Schlüssel erledigt wird.',
			'fr' => 'c\'est une acquisition de chose mobilière, je n\'ai donc plus aucun devoir',
			'it' => 'trattandosi di acquisto di bene mobile non devo rispettare alcuna formalità'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'In welchem Fall spricht man vom Besitz einer Sache?',
	'fr' => 'Quand parle-t-on de la possession d\'une chose?',
	'it' => 'In quale caso si parla di possesso di una cosa:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ich sende eine Preisanfrage an den Motorradhändler.',
			'fr' => 'J\'envoie une demande de prix à un vendeur de motos.',
			'it' => 'chiedo un\'offerta a un rivenditore di moto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ich leihe von Jacqueline den Opel Tigra aus.',
			'fr' => 'J\'emprunte l\'Opel Tigra de Jaqueline.',
			'it' => 'prendo in prestito la Opel di Jacqueline'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Im Grundbuchamt ist mein Name auf das Waldgrundstück Nr. 3811 eingetragen.',
			'fr' => 'Mon nom est inscrit au registre foncier pour la parcelle forestière no 3811.',
			'it' => 'il mio nome è iscritto a registro fondiario per il particellare 3811'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ich spreche am Telefon mit dem Reisebüro über die Flug - und Unterkunftskosten.',
			'fr' => 'Je parle au téléphone de prix de vol et de logement avec une agence de voyages.',
			'it' => 'parlo con un\'agenzia di viaggio del costo del volo e pernottamenti vari'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Welche Aussage trifft nicht auf das "Miteigentum" zu (ZGB Art. 646)?',
	'fr' => 'Quelle affirmation ne correspond pas à la copropriété?',
	'it' => 'Quale tra le seguenti affermazioni non ha nulla a che fare con la proprietà:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Miteigentum besteht, wenn mehrere Personen eine Sache besitzen.',
			'fr' => 'Il y a copropriété quand plusieurs personnes possèdent une chose.',
			'it' => 'c\'è comproprietà quando più persone possiedono la cosa'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Stockwerkeigentum (Eigentumswohnung) ist eine Form von Miteigentum.',
			'fr' => 'La propriété par étages est une forme de copropriété',
			'it' => 'la proprietà per piani è una specie di comproprietà'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Miteigentümer können mit einem Reglement bestimmen, wie die Sachen, welche im Miteigentum stehen, genutzt werden sollen.',
			'fr' => 'Les copropriétaires peuvent décider de l\'usage de la chose en copropriété',
			'it' => 'i comproprietari possono decidere l\'uso della cosa in comproprietà'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Jeder Miteigentümer kann die ganze Sache verkaufen, ohne dass die anderen etwas dazu zu sagen haben. Sie kriegen als Ersatz dann einfach das Geld heraus.',
			'fr' => 'Chaque copropriétaire peut vendre la chose sans consulter les autres. ',
			'it' => 'ogni comproprietario può vendere la cosa senza consultare gli altri'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Beim Gesamteigentum (ZGB Art. 652) handelt es sich um mehrere Personen, welche durch Gesetzesvorschrift oder Vertrag zu einer Gemeinschaft verbunden sind und aufgrund dieser Gemeinschaft eine Sache zum Eigentum haben. Ein Beispiel sind drei Kinder eines verstorbenen Vaters, welche als Erbengemeinschaft vom Vater eine Liegenschaft vererbt bekommen haben.',
	'fr' => 'Dans la propriété commune, plusieurs personnes formant une communauté de par la loi ou par contrat sont ensemble propriétaires d\'une chose (art. 652 CC). Par exemple: trois enfants d\'un père décédé qui ont hérité d\'un bien-fonds en tant que communauté héréditaire.',
	'it' => 'Nella proprietà comune, più persone formanti una comunità, per legge o per contratto, sono proprietari assieme di una cosa (CCS 652). Per esempio: tre figli di un padre deceduto che hanno ereditato un fondo formano una comunione ereditaria:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Bei welcher Sache handelt es sich um Zugehör (ZGB Art. 644 Abs. 2) und nicht um einen Bestandteil (ZGB Art. 642) eines Hauses?',
	'fr' => 'Qu\'est-ce qui est accessoire (art. 644 al. 2 CC) et non pas partie intégrante d\'une maison?',
	'it' => 'Cosa si intende per accessorio e non parte integrante della casa:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ziegel auf dem Dach',
			'fr' => 'les tuiles sur le toit',
			'it' => 'le tegole sul tetto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Fensterläden',
			'fr' => 'les volets',
			'it' => 'le tende alle finestre'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Waschmaschine im Keller',
			'fr' => 'la machine à laver dans la cave',
			'it' => 'la lavatrice in cantina'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Holzfeuerung',
			'fr' => 'le chauffage au bois',
			'it' => 'il riscaldamento a legna'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Was ist nicht "Grundeigentum" im Sinne des ZGB Art. 655?',
	'fr' => 'Qu\'est-ce qui n\'est pas un immeuble au sens de l\'art. 655 CC?',
	'it' => 'Cosa non è un immobile ai sensi dell\'art 655 CCS:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Gartenwerkzeuge',
			'fr' => 'Outils de jardin',
			'it' => 'utensili da giardino'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Liegenschaften',
			'fr' => 'appartement en propriété',
			'it' => 'appartamento in proprietà'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'selbstständige und dauernde Rechte (z.B. ein Baurecht)',
			'fr' => 'les droits distincts et permantents (p. ex. droit de construire)',
			'it' => 'diritti distinti e permanenti (p.e. diritto di costruire)'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Miteigentumsanteile an Grundstücken (z.B. eine Eigentumswohnung)',
			'fr' => 'les parts de copropriété (p. ex. copropriété par étages)',
			'it' => 'le parti in comproprietà (p.e. proprietà per piani)'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Beat kauft sich eine Eigentumswohnung, sogenanntes Stockwerkeigentum (ZGB Art.712a ff., dabei handelt es sich um Miteigentum). An der ersten Versammlung der Stockwerkeigentümer wird ihm mitgeteilt, dass der jährliche Beitrag für die Verwaltung Fr. 1`000.- betrage. Beat will das nicht zahlen. Was sagen Sie ihm?',
	'fr' => 'Claude s\'achète un appartement en copropriété par étage (art. 712a ss. CC). Lors de la première assemblée des copropriétaires, on l\'informe que sa contribution annuelle pour l\'administration s\'élève à 1\'000.-. Claude refuse de payer. Que lui dites-vous?',
	'it' => 'Claudio acquista un appartamento in una proprietà per piani (art 712 a e seg. CCS). In occasione della prima assemblea dei condomini, viene informato che la sua quota di spese condominiali ammonta a  CHF 1\'000.- Claudio si rifiuta di pagare. Cosa gli si può dire:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Wenn Beat nachweisen kann, dass er seine Wohnung selber verwaltet und für den Unterhalt seines Treppenhausabschnitts selber sorgt, muss er nicht bezahlen.',
			'fr' => 'Si Claude peut démontrer qu\'il gère lui-même son appartement et qu\'il se charge du nettoyage de la cage d\'escalier devant son appartement, il ne doit pas payer.',
			'it' => 'se lui può dimostrare di amministrare da solo il suo appartamento e si impegna a pulire scale e pianerottolo davanti alla sua porta non deve pagare'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Jeder Stockwerkeigentümer hat einen bestimmten Betrag an die gemeinschaftliche Verwaltung und den laufenden Unterhalt zu leisten. Beat muss das bezahlen (ZGB Art. 712h).',
			'fr' => 'Chaque copropriétaire doit verser un certain montant pour l\'administration commune et aux charges communes. Claude doit payer cela (art. 712h CC)',
			'it' => 'ogni comproprietario deve pagare un certo importo per l\'amministrazione comune e le spese comuni. Deve pagare (CCS 712 h)'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Beat muss nicht bezahlen, denn er verwaltet ja seine Wohnung selber.',
			'fr' => 'Claude ne doit pas payer car il administre son appartement lui-même.',
			'it' => 'Claudio non deve pagare perché amministra da solo la sua parte'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Beat muss nicht bezahlen, weil die Abgeltung für die Verwaltung immer im Kaufpreis enthalten ist.',
			'fr' => 'Claude ne doit pas payer car l\'indemnisation pour l\'administration est toujours comprise dans le prix d\'achat.',
			'it' => 'Claudio non deve pagare perché la quota per l\'amministrazione è compresa nel prezzo di acquisto'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Fritz wird das Fahrrad gestohlen. Emma kauft das Fahrrad einen Monat später von ihrem Bekannten Paul. Sie weiss nicht, dass es gestohlen ist. Fritz, der Emma kennt, will sein Fahrrad wieder haben. Was kann Fritz tun? (Schauen Sie ZGB Art. 934 an).',
	'fr' => 'Fritz se fait voler son vélo. Emma achète ce même vélo de son ami Paul. Elle ignore que le vélo a été volé. Fritz, qui connaît Emma, veut récupérer son vélo. Que peut-il faire? (consultez l\'art. 934 CC)',
	'it' => 'Hanno rubato la bicicletta a Federico. La stessa bicicletta viene acquistata a Paolo da Emma. Federico, che conosce Emma, vuole riavere la sua bicicletta. Cosa può fare (CCS 934):'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Er kann die Sache innerhalb von 5 Jahren jedem Empfänger abfordern (ZGB Art. 934 Abs. 1).',
			'fr' => 'il peut réclamer la chose à quiconque pendant 5 ans (art. 934 al. 1 CC)',
			'it' => 'Può rivendicare la cosa a chiunque la detenga entro 5 anni (CCS 934 cpv. 1)'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Er kann das Fahrrad nicht heraus verlangen, weil Emma nicht gewusst hat, dass das Fahrrad gestohlen ist.',
			'fr' => 'il ne peut réclamer le vélo, car Emma ne savait pas que le vélo était volé ',
			'it' => 'non può rivendicare la bicicletta in quanto Emma non sapeva che fosse rubata'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Er kann das Fahrrad heraus verlangen, aber nur, wenn er Paul dazu bewegen kann, Emma den Kaufpreis zurück zu erstatten.',
			'fr' => 'il peut réclamer le vélo à condition de persuader Paul de rembourser le prix d\'achat à Emma',
			'it' => 'può rivendicare la bicicletta a condizione di convincere Paolo a rimborsare a Emma il prezzo di acquisto'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Er kann das Fahrrad nicht heraus verlangen, da Emma schon lange Eigentümerin des Fahrrades ist.',
			'fr' => 'il ne peur récupérer le vélo car Emma est depuis longtemps propriétaire du vélo',
			'it' => 'non può recuperare la bicicletta in quanto Emma ne è proprietaria da troppo tempo'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Der Finder einer Sache ist verpflichtet, den Eigentümer zu benachrichtigen, sofern er ihn kennt, und, wenn das nicht der Fall ist, bei der Polizei Anzeige zu erstatten. Anzeige ist immer dann zu erstatten, wenn die gefundene Sache den Wert von Fr. 10.- übersteigt. (ZGB Art. 720). Diese Aussage ist',
	'fr' => 'Celui qui trouve une chose perdue est tenu d\'en informer le propriétaire et, s\'il ne le connaît pas, d\'aviser la police. Il est tenu d\'aviser la police lorsque la valeur de la chose est manifestement supérieure à 10 francs (art. 720 CC)',
	'it' => 'Chi trova una cosa smarrita è tenuto a darne avviso al proprietario e, non conoscendolo, a darne avviso alla polizia. L\'avviso alla polizia è obbligatorio se il valore della cosa è manifestamente superiore ai 10 CHF  (CCS 720):'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);

$question = array(
	'de' => 'Welche Aussage zu "Besitz" und "Eigentum" stimmt nicht?',
	'fr' => 'Quelle affirmation concernant la possession et la propriété est fausse?',
	'it' => 'Quale affermazione riguardante il possesso e la proprietà è sbagliata:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Erna wohnt in der Wohnung von Jolanda, der sie die monatliche Miete bezahlt. Erna ist damit Mieterin, Jolanda Eigentümerin der Wohnung.',
			'fr' => 'Erna habite dans l\'appartement de Jolanda et lui verse un loyer mensuel. Erna est donc locataire et Jolanda propriétaire de l\'appartement',
			'it' => 'Erna abita in un appartamento di Jolanda e le paga la pigione. Erna è quindi la conduttrice e Jolanda la proprietaria dell\'appartamento:'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Wenn Hans das Fahrrad von Franz ausleiht, wird er Eigentümer des Fahrrads. Franz bleibt Besitzer.',
			'fr' => 'Si Jean emprunte le vélo de François, il en devient le propriétaire. François reste possesseur.',
			'it' => 'Gianni si fa prestare la bicicletta da Francesco. Gianni diventa quindi comproprietario mentre il possesso resta a Francesco'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Hans leiht von Franz das Fahrrad aus. Franz ist Eigentümer.',
			'fr' => 'Jean emprunte le vélo de Claude. Claude est propriétaire.',
			'it' => 'Gianni prende in prestito la bicicletta di Francesco; questi ne resta proprietario'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ich verleihe Silvia einen Krimi. Ich bleibe dessen Eigentümer.',
			'fr' => 'Je prête un roman policier à Josiane. J\'en reste propriétaire',
			'it' => 'presto un romanzo poliziesco a Josiane; ne resto proprietario,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);



$question = array(
	'de' => 'Sarah, Kevin und Corinne kaufen zusammen ein Auto für CHF 30\'000.00. Sarah zahlt 20\'000.00, Kevin und Corinne je 5\'000.00. Somit gehört Sarah 2/3 des Autos.',
	'fr' => 'Sarah, Kevin et Corinne achètent ensemble une voiture pour CHF 30\'000.00. Sarah paie 20\'000.00, Kevin et Corinne chacun 5\'000.00.Les deux tiers de la voiture appartiennent ainsi à Sarah.',
	'it' => 'Sarah, Kevin e Corinne acquistano assieme una vettura per Fr 30\'000.- Sarah paga Fr 20\'000.- e gli altri 2 Fr 5\'000.- ciascuno. Così Sarah è proprietaria dei 2/3 della vettura:
'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'just',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);



$question = array(
	'de' => 'Welche Aussage zum Gesamteigentum stimmt nicht?',
	'fr' => 'La quelle de ces affirmation concernant la propriété commune est-elle fausse?',
	'it' => 'Quale asserzione relativa alla proprietà collettiva è sbagliata?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Gesamteigentum setzt voraus, dass mehrere Personen zu einer Gemeinschaft verbunden sind und die Sache kraft dieser Gemeinschaft zu Eigentum haben.',
			'fr' => 'La propriété commune présuppose que plusieurs personnes («les communistes») forment une communauté et que grâce à cette communauté la chose leur appartient',
			'it' => 'La proprietà comune presuppone che più persone si uniscano in una società che garantisca la proprietà in comune della cosa. Una comunità ereditaria è il classico esempio di proprietà collettiva.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Die Erbengemeinschaft ist ein wichtiger Anwendungsfall des Gesamteigentums.',
			'fr' => 'La communauté héréditaire est un cas d\'application important de la propriété commune.',
			'it' => 'Una comunità ereditaria è il classico esempio di proprietà collettiva.'
		),
		
	),
	2 => array(
		'answer' => array(
			'de' => 'Zum Verkauf einer Sache die im Gesamteigentum steht, wird die Zustimmung der Mehrheit der Gesamteigentümer verlangt.',
			'fr' => 'L\'approbation de la majorité des communistes est requise en cas de vente d\'une chose qui fait partie de la propriété commune.',
			'it' => 'Per l\'acquisto di una cosa in proprietà collettiva ci vuole l\'approvazione della maggioranza dei comproprietari.'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Es gibt kein Recht des Gesamteigentümers auf Teilung oder Verfügung über einen Bruchteil der Sache.',
			'fr' => 'Le partage ou le droit de disposer d\'une quote-part sont exclus aussi longtemps que dure la communauté.',
			'it' => 'Non esiste alcun diritto sulle proprietà collettive relativo alla ripartizione o disponibilità di una parte della cosa.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);



$question = array(
	'de' => 'Was versteht man unter "negativen Immissionen"?',
	'fr' => 'Qu\'entend-on par «immissions négatives»?',
	'it' => 'Cosa si intende per "emissioni negative"?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Staub und Rauch',
			'fr' => 'poussière et fumée',
			'it' => 'Immissione di polvere e fumo.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Lärm und Gestank',
			'fr' => 'Bruit et mauvaises odeurs',
			'it' => 'Rumori e cattivi odori.'
		),
		
	),
	2 => array(
		'answer' => array(
			'de' => 'Entzug von Sonne, Licht oder Aussicht',
			'fr' => 'manque d\'ensoleillement, de lumière ou de vue',
			'it' => 'Privazione di insolazione e di luce diurna.'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Schaden, welcher durch einen Nachbarn verursacht wurde.',
			'fr' => 'dommage causé par un voisin',
			'it' => 'Danneggiamenti provocati da un vicino.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][4]);




?>
