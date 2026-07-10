<?php

// topic-id: $topic_ids[1]
// subtopic-id: $topic_ids[1]['subs'][0]

$question = array(
	'de' => 'Der Staat finanziert unter anderem unsere Landesverteidigung. Die notwendigen Gelder dazu erhebt er mittels',
	'fr' => 'L\'Etat finance entre autres la défense de notre pays. Il récolte l\'argent nécessaire grâce à  ',
	'it' => 'Lo Stato finanzia, tra l\'altro, la difesa del nostro paese. Si procura il denaro grazie:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Zöllen',
			'fr' => 'des droits de douane',
			'it' => 'ai diritti delle dogane,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Steuern',
			'fr' => 'des impôts',
			'it' => 'alle imposte,'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Gebühren',
			'fr' => 'des émoluments',
			'it' => 'agli emolumenti,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Kausalabgaben',
			'fr' => 'des taxes causales',
			'it' => 'a tasse occasionali.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Unter "Steuerhoheit" versteht man das Recht, Steuern zu erheben. Diese Aussage ist',
	'fr' => 'Par "Souveraineté fiscale" on entend le droit de prélever des impôts. Cette affirmation est',
	'it' => 'Per sovranità fiscale si intende il diritto di prelevare imposte. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Die folgende Steuer wird auf Bundesebene erhoben:',
	'fr' => 'Cet impôt est prélevé au niveau fédéral:',
	'it' => 'Questa imposta è prelevata a livello federale:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Mehrwertsteuer',
			'fr' => 'Taxe sur la valeur ajoutée',
			'it' => 'Imposta sul valore aggiunto,'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Erbschaftssteuer',
			'fr' => 'Impôt sur les successions ',
			'it' => 'Imposta sulle successioni,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Motorfahrzeugsteuer',
			'fr' => 'Impôt sur les véhicules à  moteur',
			'it' => 'Imposta sui veicoli a motore'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Grundstücksgewinnsteuer',
			'fr' => 'Impôt sur les gains immobiliers',
			'it' => 'Imposta sui guadagni immobiliari,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Die folgende Steuer wird auf Kantons- bzw. Gemeindeebene erhoben:',
	'fr' => 'Cet impôt est prélevé au niveau cantonal resp. communal:',
	'it' => 'Questa imposta è prelevata a livello cantonale, risp. comunale:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Alkoholsteuer',
			'fr' => 'Impôt sur l’alcool',
			'it' => 'Imposta sulle bevande alcoliche,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Mineralölsteuer',
			'fr' => 'Impôt sur les huiles minérales',
			'it' => 'Imposta sugli oli minerali,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Mehrwertsteuer',
			'fr' => 'Taxe sur la valeur ajoutée',
			'it' => 'Imposta sul valore aggiunto,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Motorfahrzeugsteuer',
			'fr' => 'Impôt sur les véhicules à  moteur',
			'it' => 'Imposta sui veicoli a motore,'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Bei der direkten Steuer bezahlt eine Person (Steuerschuldner) und eine andere liefert ab (Steuerträger). Diese Aussage ist',
	'fr' => 'Pour un impôt direct, il y a une personne qui paie (le débiteur de l’impôt) et c’est une autre personne qui le livre (le porteur d’impôt). Cette affirmation est',
	'it' => 'Per imposta diretta si intende che c\’è una persona che paga (debitore) e un\’altra che la consegna. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Die Verrechnungssteuer ist eine Quellensteuer. Diese Aussage ist',
	'fr' => 'L\'impôt anticipé est un impôt à la source. Cette affirmation est',
	'it' => 'L\’imposta preventiva è un\’imposta alla fonte. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Bei der folgenden Steuer steht der Lenkungszweck im Vordergrund:',
	'fr' => 'Pour cet impôt, l\'objectif primaire est incitatif:',
	'it' => 'L\’obiettivo primario di questa imposta è incentivante:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Tabaksteuer',
			'fr' => 'l\'impôt sur le tabac',
			'it' => 'imposta sul tabacco,'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Mehrwertsteuer',
			'fr' => 'la TVA',
			'it' => 'IVA,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Erbschaftssteuer',
			'fr' => 'l\'impôt sur les successions',
			'it' => 'imposta sulle successioni,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Einkommenssteuer',
			'fr' => 'l\'impôt sur le revenu',
			'it' => 'imposta sul reddito,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Von welchem Faktor hängt die Höhe der Einkommenssteuer NICHT ab?',
	'fr' => 'De quel facteur le montant de l\'impôt sur le revenu ne dépend-il PAS?',
	'it' => 'Di quale fattore non dipende l’ammontare dell\’imposta sul reddito:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Wohnort',
			'fr' => 'du lieu de domicile',
			'it' => 'dal luogo di domicilio,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Zivilstand',
			'fr' => 'de l\'état civil',
			'it' => 'dallo stato civile,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Geschlecht',
			'fr' => 'du sexe',
			'it' => 'dal sesso,'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Einkommenshöhe',
			'fr' => 'du revenu',
			'it' => 'dal reddito,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Je mehr das Einkommen ansteigt, desto höher wird der Steuersatz. Dies nennt man',
	'fr' => 'Plus le revenu est élevé, plus le taux d’imposition est important. On appelle cela',
	'it' => 'Più il reddito è alto e più il tasso percentuale di imposta è importante. Questo sistema è detto:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Steuerimpression',
			'fr' => 'impression fiscale',
			'it' => 'impressione fiscale,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Steuerprogression',
			'fr' => 'progression fiscale',
			'it' => 'progressione fiscale,'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Steuerdegression',
			'fr' => 'dégression fiscale',
			'it' => 'degressione fiscale,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Steuerzession',
			'fr' => 'cession fiscale',
			'it' => 'cessione fiscale,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => '"Kalte Progression" ist eine proportionale Steuer, die im Winter erhoben wird. Diese Aussage ist',
	'fr' => 'On appelle "progression à  froid" une taxe proportionnelle perçue en hiver. Cette affirmation est',
	'it' => 'È chiamata "progressione a freddo" una tassa proporzionale prelevata in inverno. Questa affermazione è'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
			'it' => 'giusta,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'sbagliata,'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Die Mehrwertsteuer ist ein Beispiel einer indirekten Steuer. Diese Aussage ist',
	'fr' => 'La taxe sur la valeur ajoutée est un exemple pour impôt indirect. Cette affirmation est',
	'it' => 'L\’imposta sul valore aggiunto è il classico esempio di imposta indiretta. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Welche der folgenden Steuern ist die wichtigste Einkommensquelle des Bundes?',
	'fr' => 'Laquelle de ces taxes est la recette la plus importante de la Confédération?',
	'it' => 'Quale tra le seguenti imposte rappresenta la maggior fonte di entrate della Confederazione:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Zollgebühren',
			'fr' => 'Les droits de douane ',
			'it' => 'diritti delle dogane,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Stempelabgabe',
			'fr' => 'Les droits de timbre ',
			'it' => 'diritti di bollo,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Mehrwertsteuer',
			'fr' => 'la TVA ',
			'it' => 'IVA,'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Alkoholsteuer',
			'fr' => 'L\'impôt sur l\'alcool ',
			'it' => 'imposta sull\’alcol'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Die Zollverwaltung ist Teil des folgenden Departements:',
	'fr' => 'L\'administration des douanes fait partie du département suivant:',
	'it' => 'L\’amministrazione delle dogane fa parte del seguente Dipartimento:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'EDI, Eidgenössische Departement des Innern',
			'fr' => 'DFI, Département fédéral de l\'intérieur',
			'it' => 'DFI, Dipartimento federale dell\’interno,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'EFD, Eidgenössische Finanzdepartement',
			'fr' => 'DFF, Département fédéral des finances',
			'it' => 'DFF, Dipartimento federale delle finanze,'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'EVD, Eidgenössische Volkswirtschaftsdepartement',
			'fr' => 'DFE, Département fédéral de l\'économie',
			'it' => 'DFE, Dipartimento federale dell\’economia,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'EDA, Eidgenössische Departement für auswertige Angelegenheiten',
			'fr' => 'DFAE, Département fédéral des affaires étrangères',
			'it' => 'DFAE, Dipartimento federale degli affari esteri,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Wie hoch ist der Normalsatz der Schweizer Mehrwertsteuer?',
	'fr' => 'Quel est le taux normal de la TVA?',
	'it' => 'Qual è il tasso normale dell\’IVA?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '19 %',
			'fr' => '19 %',
			'it' => '19 %,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '8 %',
			'fr' => '8 %',
			'it' => '8 %,'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => '6,5 %',
			'fr' => '6,5 %',
			'it' => '6,5 %,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '3 %',
			'fr' => '3 %',
			'it' => '3 %,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Die Schweizer Hotellerie profitiert bei der Mehrwertsteuer von einem reduzierten Satz. Dieser beträgt:',
	'fr' => 'L’hôtellerie suisse profite d’un taux réduit pour la taxe sur la valeur ajoutée. Ce taux est de:',
	'it' => 'L\’industria alberghiera svizzera gode di un tasso ridotto dell\’IVA. Questo ammonta a:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => '8 %',
			'fr' => '8 %',
			'it' => '8 %,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => '6,5 %',
			'fr' => '6,5 %',
			'it' => '6,5 %,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '3,8 %',
			'fr' => '3,8 %',
			'it' => '3,8 %,'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '2,0 %',
			'fr' => '2,0 %',
			'it' => '2 %,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Die Staatsquote wird meistens definiert als das Verhältnis der Summe der Haushaltsausgaben der öffentlichen Hand (Bund, Kantone und Gemeinden) sowie der gesetzlichen Sozialsysteme (AHV, IV, EO) zum Bruttoinlandsprodukt (BIP). Diese Aussage ist
',
	'fr' => 'On appelle "quote-part de l\'État" le rapport entre la somme des dépenses étatiques (Confédération, cantons et communes) ainsi que des dépenses des assurances sociales (AVS, AI, APG) et le produit intérieur brut (PIB). Cette affirmation est',
	'it' => 'Viene detta "spesa pubblica dello Stato" il rapporto tra la somma delle spese statiche (Confederazione, Cantoni e Comuni e le spese delle assicurazioni sociali AVI, AI; IPG)e il prodotto interno lordo (PIL). Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => '"Flat Tax" heisst, dass alle Einkommen mit dem gleichen Steuersatz belastet werden. Diese Aussage ist',
	'fr' => '"Flat Tax" signifie que tous les revenus sont soumis au même taux d’imposition. Cette affirmation est',
	'it' => '"Flat Tax" significa che tutti i redditi sono sottoposti al medesimo tasso di imposizione. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Zweck der Verrechnungssteuer ist es, Steuerhinterziehung zu bekämpfen. Diese Aussage ist',
	'fr' => 'L’impôt anticipé vise à  combattre la fraude fiscale. Cette affirmation est',
	'it' => 'L\’imposta preventiva mira a combattere la frode fiscale. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Die Bekanntgabe der Behörde über die Einkommens- und Vermögenseinschätzung heisst Steuerveranlagung. Sie  basiert in Regel auf der Steuererklärung und kann angefochten werden. Diese Aussage ist',
	'fr' => 'La communication de l\'autorité de son estimation sur le revenu et sur la fortune s\'appelle avis de taxation fiscale. Elle est généralement basée sur la déclaration fiscale et on peut s\'y opposer. Cette affirmation est',
	'it' => 'La comunicazione con la quale l’autorità trasmette i risultati dell’esame di reddito e sostanza si chiama "decisione di tassazione". Essa fa riferimento alla dichiarazione presentata e contro la stessa si può ricorrere. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Ein fehlbarer Steuerpflichtiger muss nur bei Streuerbetrug eine Busse bezahlen, nicht jedoch bei Steuerhinterziehung. Diese Aussage ist',
	'fr' => 'En cas d\'infraction fiscale, on paie une amende pour fraude fiscale, mais non en cas d\'évasion fiscale. Cette affirmation est ',
	'it' => 'In caso di infrazione fiscale viene inflitta una multa per frode, ma non in caso di evasione fiscale. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
			'it' => 'giusta,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'sbagliata,'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Sind die Einkommensangaben in einer Steuererklärung unvollständig, liegt eine Steuerhinterziehung vor; sind die Angaben willentlich verfälscht (z.B. Fälschung eines Lohnausweises), ein Steuerbetrug. Diese Aussage ist',
	'fr' => 'Si les indications sur les revenus sont incomplètes dans la déclaration fiscale, il y a évasion fiscale. Si les indications sont faussées intentionnellement, il y a fraude fiscale (p.ex. fausser un certificat de salaire). Cette affirmation est',
	'it' => 'Se le informazioni fornite sul reddito sono incomplete nella dichiarazione fiscali, si commette evasione fiscale. Se le indicazioni sono modificate intenzionalmente, si commette frode fiscale (p.e. falsificare un certificato di salario. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'C. Meier ist zur Zeit nicht in der Lage, seine Steuern zu bezahlen. In diesem Fall verfasst er zuhanden der Behörde',
	'fr' => 'C. Meier n’est actuellement pas en mesure de payer ses impôts. Dans ce cas, il adresse à  l’autorité fiscale',
	'it' => 'C. Maier attualmente non è in grado di pagare le tasse. In questo caso indirizza all\’autorità fiscale:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'ein Gesuch um Fristerstreckung.',
			'fr' => 'une demande de prorogation d’échéance',
			'it' => 'una domanda di proroga di pagamento,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'ein Gesuch um Zwischenveranlagung.',
			'fr' => 'une demande de taxation intermédiaire',
			'it' => 'una domanda di tassazione intermedia,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'ein Gesuch um Steuererlass.',
			'fr' => 'une demande de remise d’impôt',
			'it' => 'una domanda di condono,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'ein Stundungsgesuch.',
			'fr' => 'une demande de sursis',
			'it' => 'una domanda di dilazione,'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Die Alleinerziehende F. Schmid kündigt ihre gutbezahlte Stelle, um sich um ihr krankes Kind zu kümmern. In diesem Fall verfasst Sie zuhanden der Steuerbehörde',
	'fr' => 'Madame F., qui élève son enfant seule, démissionne d\'un travail bien rémunéré afin de s\'occuper de son enfant malade. À cette fin, elle adresse à l\'autorité fiscale ',
	'it' => 'La Signora F, che si occupa da sola del figlio, dimissiona da un impiego ben remunerato per occuparsi del figlio ammalato. Si rivolge quindi  all\’autorità fiscale con:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'ein Gesuch um Fristerstreckung.',
			'fr' => 'une demande de prorogation d\'échéance',
			'it' => 'una domanda di proroga,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'ein Gesuch um Zwischenveranlagung.',
			'fr' => 'une demande de taxation intermédiaire',
			'it' => 'una domanda di tassazione intermedia,'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'ein Gesuch um Steuererlass.',
			'fr' => 'une demande de remise d\'impôt',
			'it' => 'una domanda di rimborso di imposta,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'ein Stundungsgesuch.',
			'fr' => 'une demande de sursis',
			'it' => 'una domanda di dilazione,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Die Verrechnungssteuer ist eine Veranlagungssteuer. Diese Aussage ist',
	'fr' => 'L’impôt anticipé est un impôt dit "d’autotaxation". Cette affirmation est',
	'it' => 'L\’imposta preventiva è un\’imposta di "autotassazione". Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
			'it' => 'giusta,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'sbagliata,'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Welches ist die Hauptabsicht einer Erbschafts- und Schenkungssteuer?',
	'fr' => 'Quel est le but principal des impôts sur les successions et les donations? ',
	'it' => 'Lo scopo principale delle imposte di donazione e successione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Fiskalzweck',
			'fr' => 'un but fiscal ',
			'it' => 'uno scopo fiscale'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Steuerzweck',
			'fr' => 'une fin en soi',
			'it' => 'un fine a se stesso'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Lenkungszweck',
			'fr' => 'un effet indicatif',
			'it' => 'un effetto indicativo'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Umverteilungszweck',
			'fr' => 'un objectif de redistribution',
			'it' => 'un obiettivo di ridistribuzione'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Eine zu hohe Steuerprogression gefährdet ',
	'fr' => 'Une progression fiscale trop importante met en péril',
	'it' => 'Una progressione fiscale troppo sostenuta mette in pericolo:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'die soziale Gleichheit.',
			'fr' => 'l’égalité sociale',
			'it' => 'l\’uguaglianza sociale'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'die Steuerehrlichkeit.',
			'fr' => 'l’honnêteté fiscale',
			'it' => 'l\’onestà fiscale'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'die Leistungsfähigkeit.',
			'fr' => 'la capacité à  contribuer',
			'it' => 'la capacità contributiva'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'die Vergleichbarkeit.',
			'fr' => 'la comparabilité',
			'it' => 'il confronto'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Welches ist der grösste Ausgabenposten des Bundes?',
	'fr' => 'Quel domaine est responsable de la plus grande dépense de la Confédération?',
	'it' => 'Qual è il settore che impiega maggiori risorse nella Confederazione:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Landwirtschaft',
			'fr' => 'Agriculuture',
			'it' => 'agricoltura,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Soziale Wohlfahrt',
			'fr' => 'Prévoyance sociale',
			'it' => 'previdenza sociale,'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Landesverteidigung',
			'fr' => 'Défense nationale',
			'it' => 'difesa nazionale,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Bildung und Forschung',
			'fr' => 'Formation et recherche',
			'it' => 'formazione e ricerca,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Der grösste Teil der Einkommenssteuer fliesst via Bund, Kantone und Gemeinden in',
	'fr' => 'La majeure partie de l’impôt sur le revenu est utilisé, par l’intermédiaire de la Confédération, des cantons et des communes, pour',
	'it' => 'La maggior parte dell’imposta su reddito e sostanza è impiegata da Confederazione, Cantoni e Comuni per:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Bildung und Forschung.',
			'fr' => 'la formation et la recherche',
			'it' => 'la formazione e ricerca,'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'die soziale Wohlfahrt.',
			'fr' => 'la prévoyance sociale',
			'it' => 'la previdenza sociale,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Verkehr und Sicherheit.',
			'fr' => 'la circulation et la sécurité',
			'it' => 'traffico e sicurezza,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'das Gesundheitswesen.',
			'fr' => 'le financement de la santé',
			'it' => 'finanziamento della salute,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Der Steuerwettbewerb sorgt tendenziell für tiefere Steuern. Diese Aussage ist',
	'fr' => 'La concurrence fiscale amène, en principe, des impôts plus bas. Cette affirmation est ',
	'it' => 'La concorrenza fiscale si realizza, in principio, con una diminuzione delle imposte. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Eines der folgenden Argumente ist KEIN Grund für den Finanzausgleich. Welches?',
	'fr' => 'Un de ces arguments n’est PAS une cause de la péréquation financière. Lequel?',
	'it' => 'Uno degli argomenti che seguono è estraneo alla perequazione fiscale:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Die Rahmenbedingungen (z.B. geografische Lage, Wirtschaftsstruktur) sind von Kanton zu Kanton und von Gemeinde zu Gemeinde unterschiedlich.',
			'fr' => 'Les conditions cadre (p.ex. emplacement géographique, structure économique) sont différentes d’un canton à  un autre et d’une commune à  une autre.',
			'it' => 'Le condizioni quadro (p.e. posizione geografica o strutture economiche) sono diverse da un Cantone all\’altro, da un Comune all\’altro,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Die Mobilität der Pendler sorgt dafür, dass viele Leute in steuergünstigen Gebieten wohnen, aber die Infrastruktur zentraler Gebiete nutzen.',
			'fr' => 'La mobilité des pendulaires fait que beaucoup de personnes résident dans des régions fiscalement avantageuses tout en profitant de l’infrasctructure des grands centres.',
			'it' => 'La mobilità dei pendolari fa sì che molti lavoratori residenti in regioni fiscalmente vantaggiose approfittano delle infrastrutture dei grandi centri,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Durch den Zuzug von wohlhabenden Steuerzahlern sinkt die Steuerbelastung pro Kopf, was noch mehr Reiche anzieht; es findet ein sich selbst verstärkender Prozess statt.',
			'fr' => 'Par l’arrivée de contribuables fortunés, la contribution par habitant baisse. Cela attire encore plus de personnes fortunées et ce processus s’auto ampliphie.',
			'it' => 'Con l’arrivo di contribuenti facoltosi il fabbisogno fiscale diminuisce. Questo attira altre persone facoltose e così il processo si amplia,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Stellen die Bürger bescheidene Ansprüche an die Leistungen der öffentlichen Hand, werden sie mit einer geringeren Steuerbelastung belohnt.',
			'fr' => 'Si les citoyens sont moins exigeants quant aux prestations de l’État, ils sont récompensés par une contribution fiscale moins importante de leur part.',
			'it' => 'Se i cittadini chiedono meno servizi allo Stato vengono ricompensati con una diminuzione fiscale,'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Welches der folgenden Länder hat die höchste Staatsquote?',
	'fr' => 'Lequel de ces pays a la plus grande quote-part de l’État? ',
	'it' => 'Quale, tra i paesi seguenti,ha la maggior  spesa pubblica dello Stato:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Frankreich',
			'fr' => 'La France',
			'it' => 'la Francia,'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Deutschland',
			'fr' => 'L’Allemagne',
			'it' => 'la Germania,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Österreich',
			'fr' => 'L’Autriche',
			'it' => 'l\’Austria'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Italien',
			'fr' => 'L’Italie',
			'it' => 'l\’Italia,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Die Staatsquote der Schweiz beträgt rund ein Drittel des BIP, Tendenz gleich bleibend. Diese Aussage ist',
	'fr' => 'La quote-part de l\'État en Suisse est d\'environ un tiers du PIB. Cette valeur est à tendance stable. Cette affirmation est',
	'it' => 'La spesa pubblica dello Stato, in Svizzera, è di circa un terzo del PIL. Questo valore è stabile. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);

$question = array(
	'de' => 'Eine der folgenden Grössen kann in Schweizer Steuererklärungen nicht vom Erwerbseinkommen abgezogen werden. Welche?',
	'fr' => 'Laquelle de ces dépenses ou pertes ne peut être déduite du revenu brut du travail dans une déclaration fiscale suisse?',
	'it' => 'Quale, tra le seguenti spese o perdite, non può essere dedotta dal reddito lordo nella dichiarazione  fiscale:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Berufsauslagen',
			'fr' => 'Dépenses professionnelles ',
			'it' => 'spese professionali,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Börsenverluste',
			'fr' => 'Pertes en bourse ',
			'it' => 'perdite in borsa,'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Schuldenzinsen',
			'fr' => 'Intérêts de la dette',
			'it' => 'interessi sui debiti,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ausbildungskosten',
			'fr' => 'Frais de formation ',
			'it' => 'spese di formazione,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][0]);
