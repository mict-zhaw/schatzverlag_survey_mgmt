<?php

// topic-id: $topic_ids[2]
// subtopic-id: $topic_ids[2]['subs'][12]

$question = array(
	'de' => 'Wertschriften sind Urkunden, welche finanzielle Rechte und Pflichten verbriefen. Diese Aussage ist',
	'fr' => 'Les papiers-valeur sont des documents qui incorporent des droits et des obligations. Cette affirmation est',
	'it' => 'Le cartevalori sono documenti  nei quali sono incorporati diritti e doveri. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Welche der folgenden Aussagen ist unzutreffend?',
	'fr' => 'Laquelle de ces affirmations est fausse?',
	'it' => 'Quale tra le seguenti affermazioni è sbagliata?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Aktien sind Beteiligungspapiere.',
			'fr' => 'Les actions sont des titres de participation.',
			'it' => 'Le azioni sono titoli di partecipazione'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Aktionäre sind Miteigentümer des Unternehmens.',
			'fr' => 'Les actionnaires sont copropriétaires de l’entreprise.',
			'it' => 'Gli azionisti sono comproprietari dell’impresa'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Aktien haben keine Laufzeit.',
			'fr' => 'Les actions n’ont pas d’échéance.',
			'it' => 'Le azioni non hanno scadenza'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Aktionäre erhalten eine Gewinnbeteiligung (Zins).',
			'fr' => 'Les actionnaires participent au bénéfice (intérêt).',
			'it' => 'Gli azionisti partecipano all\’utile (interesse)'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Welche der Aussagen ist unzutreffend?',
	'fr' => 'Laquelle de ces affirmations est fausse?',
	'it' => 'Quale tra le seguenti affermazioni è sbagliata?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Obligationen sind Forderungspapiere.',
			'fr' => 'Les obligations sont des titres de créance',
			'it' => 'Le obbligazioni sono carte di credito'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Obligationäre sind demnach Schuldner der Anleihensnehmer.',
			'fr' => 'Les porteurs d’obligataires sont donc les débiteurs de la société émettrice',
			'it' => 'Le obbligazioni sono quindi debiti del prenditore di credito'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Sie haben Anrecht auf einen Zins und fristgerechte Rückzahlung.',
			'fr' => 'Ils ont le droit à un intérêt et le remboursement dans le délai fixé',
			'it' => 'Danno diritto a un interesse alla scadenza'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Je länger die Laufzeit, desto höher der Zins.',
			'fr' => 'Plus la durée est longue, plus l’intérêt est élevé',
			'it' => 'Più lunga è la durata e maggiore è l’interesse'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Der Zins einer Anleihensobligation ist abhängig von der Marktsituation und der Bonität des Schuldners. Es gilt: je besser der Schuldner, desto höher der Zins. Diese Aussage ist',
	'fr' => 'L\'intérêt d\'un emprunt obligataire dépend de la situation du marché et de la solvabilité du débiteur. On dit: plus le débiteur est bon, plus l\'intérêt est élevé. Cette affirmation est',
	'it' => 'L\’interesse di un debito obbligazionario dipende dalla situazione del mercato e dalla solvibilità del debitore. Si dice: più il debitore è sicuro, maggiore è l\’interesse. Questa affermazione è:’'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Die Gewinnausschüttung eines Unternehmens an seine Aktionäre nennt man:',
	'fr' => 'Quand les affaires marchent bien, une entreprise peut faire participer ses actionnaires à son bénéfice en leur versant ...',
	'it' => 'Quando gli affari vanno bene un\’impresa può far partecipare agli utili gli azionisti versando loro:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Zins',
			'fr' => 'des intérêts',
			'it' => 'degli interessi'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Prämie',
			'fr' => 'des primes',
			'it' => 'dei premi'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Dividende',
			'fr' => 'des dividendes',
			'it' => 'dei dividendi'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Tantieme',
			'fr' => 'des tantièmes',
			'it' => 'una percentuale'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Geld sollte, um die Risiken zu streuen, in möglichst viele verschiedene Anlagearten investiert werden. Diesen Grundsatz nennt man:',
	'fr' => 'Afin de minimiser le risque, l\'argent devrait être investi en un maximum de placements différents. On appelle ce principe:',
	'it' => 'Allo scopo di minimizzare i rischi, il denaro dovrebbe essere investito nel maggior numero di  investimenti possibili. Questo viene chiamato:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Differenzierung',
			'fr' => 'Différenciation',
			'it' => 'Differenziazione'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Diversifikation',
			'fr' => 'Diversification',
			'it' => ' Diversificazione '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Spreading',
			'fr' => 'Spreading',
			'it' => 'Speading'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Opting',
			'fr' => 'Opting',
			'it' => 'Opting'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Arbeitnehmer können zur Zeit (2012) den folgenden Betrag pro Jahr in die dritte Säule einzahlen und damit von steuerbaren Einkommen abziehen:',
	'fr' => 'Les salariés peuvent verser la somme suivante comme contribution à leur troisième pilier et le déduire de leur revenu imposable (chiffre 2012)',
	'it' => 'I dipendenti possono versare la somma seguente sul terzo pilastro per ridurre il proprio reddito imponibile (valore 2012)'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Fr. 5173.--',
			'fr' => 'CHF 5173.-',
			'it' => 'CHFR 5173.-'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Fr. 6252.--',
			'fr' => 'CHF 6252.-',
			'it' => 'CHFR 6252.-'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Fr. 6682.--',
			'fr' => 'CHF 6682.-',
			'it' => 'CHFR 6682.-'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Fr. 7415.--',
			'fr' => 'CHF 7415.-',
			'it' => 'CHFR 7415.-'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Bei einer Deflation beobachtet man oft eine "Flucht in die Sachwerte" (d.h. vermehrtes Investieren in Edelmetalle, Schmuck, Grundstücke und Gebäude). Diese Aussage ist',
	'fr' => 'Lors d’une déflation, on observe souvent une "fuite vers les valeurs réelles" (investissement dans les métaux précieux, bijoux, immeubles) Cette affirmation est',
	'it' => 'Durante le deflazioni, si osserva una fuga verso beni rifugio (metalli preziosi, gioielli, immobili). Questa affermazione è'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Bei einer Finanzierung mittels Darlehen und Krediten ist der Geldgeber Gläubiger und der Kredit- oder Darlehensnehmer Schuldner. Diese Aussage ist',
	'fr' => 'Lors du financement au moyen d\'un prêt ou d\'un crédit, le prêteur est créancier et l\'emprunteur est débiteur. Cette affirmation est',
	'it' => 'Al momento della stipulazione di un prestito, chi presta è creditore, chi riceve è debitore. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Im Gegensatz zu Darlehen wird bei Krediten keine feste Summe ausgeliehen. Stattdessen kann der Kreditnehmer seinen Kredit bis zu einer vereinbarten Höhe (Kreditlimite) beanspruchen. Diese Aussage ist',
	'fr' => 'Contrairement au prêt, le montant du crédit n\'est pas fixe. L\'emprunteur peut utiliser son crédit jusqu\'à une certaine somme (la limite de crédit) Cette affirmation est',
	'it' => 'Contrariamente al prestito, l’importo di un credito non è fisso. Il debitore può utilizzare il credito fino a un certo importo (limite del credito). Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Hypothekarzinsen sind steuerlich abziehbar, weil der Staat das Immobilieneigentum fördern will. Diese Aussage ist',
	'fr' => 'Les intérêts hypothécaires sont déductibles des impôts, car l’État veut encourager la propriété foncière Cette affirmation est',
	'it' => 'Gli interessi ipotecari sono deducibili dalle imposte in quanto lo Stato vuole incoraggiare la proprietà fondiaria. Questa affermazione è: '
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Dient ein Kredit der Finanzierung eines Immobilienkaufs, greift man mit Vorteil zu einem',
	'fr' => 'Si un crédit sert à  l’acquisition d’un immeuble, on choisit de préférence:',
	'it' => 'Se un credito serve per l’acquisto di un immobile, si preferisce optare per:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Kontokorrentkredit.',
			'fr' => 'Un crédit en compte courant',
			'it' => 'un credito in conto corrente,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Konsumkredit.',
			'fr' => 'Un crédit à  la consommation',
			'it' => 'un credito al consumo,'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Hypothekarkredit.',
			'fr' => 'Un crédit hypothécaire',
			'it' => 'un credito ipotecario'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Geschäftskredit.',
			'fr' => 'Un crédit commercial',
			'it' => 'un credito commerciale'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Der Eigentumsübergang an einer Immobilie erfolgt mittels',
	'fr' => 'Le transfert de propriété d’un immeuble se fait par ',
	'it' => 'Il cambiamento di proprietà di un immobile si fa:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Übergabe.',
			'fr' => 'Remise de la chose',
			'it' => 'con la consegna della cosa '
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Handschlag.',
			'fr' => 'Une poignée de main',
			'it' => 'con una stretta di mano'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Besitznahme.',
			'fr' => 'Prise de possession',
			'it' => 'con l’immissione in possesso'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Grundbucheintrag.',
			'fr' => 'Inscription au registre foncier',
			'it' => 'con l’iscrizione a registro fondiario'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Die kontinuierliche Rückzahlung eines Hypothekarkredites nennt man',
	'fr' => 'Le remboursement continu d’un emprunt hypothécaire est appelé ',
	'it' => 'Il rimborso ricorrente di un prestito viene detto:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Abzahlung',
			'fr' => 'Paiement par mensualités',
			'it' => 'pagamento mensile'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Liquidation',
			'fr' => 'Liquidation',
			'it' => 'liquidazione'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Elimination',
			'fr' => 'Élimination',
			'it' => 'eliminazione'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Amortisation',
			'fr' => 'Amortissement',
			'it' => 'ammortamento'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Bei variablen Hypotheken verändert sich der Darlehensbetrag laufend, er ist "variabel". Diese Aussage ist',
	'fr' => 'Dans un prêt hypothécaire à  taux variable, le montant du prêt change sans cesse. Cette affirmation est ',
	'it' => 'In un prestito ipotecario a tasso variabile, l’importo del prestito cambia continuamente. Questa affermazione è: '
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Bei Festhypotheken bleibt der Zinssatz während einer vereinbarten Periode  fix. Diese Aussage ist',
	'fr' => 'Dans un prêt hypothécaire à  taux fixe, le taux d’intérêt ne change pas pendant une période convenue. Cette affirmation est ',
	'it' => 'In un prestito ipotecario a tasso fisso, il tasso non cambia durante un periodo convenuto. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Welcher der folgenden Ausgabeposten ist in einem durchschnittlichen Schweizer Haushalt der anteilsmässig grösste?',
	'fr' => 'Laquelle de ces dépenses est proportionnellement la plus importante dans un ménage suisse moyen? ',
	'it' => 'Quale, tra le seguenti spese è proporzionalmente la maggiore in un\’economia domestica?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ausgaben für Verkehr',
			'fr' => 'Les dépenses pour les transports',
			'it' => 'spesa per i trasporti'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Ausgaben für Unterhaltung',
			'fr' => 'Les dépenses pour les divertissements',
			'it' => 'spesa per divertimenti'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ausgaben für Lebensmittel',
			'fr' => 'Les dépenses pour les denrées alimentaires',
			'it' => 'spesa per generi alimentari'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ausgaben fürs Auswärts-Essen',
			'fr' => 'Les dépenses pour les repas hors du domicile',
			'it' => 'spesa per doppia economia domestica'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Eine Aktie ohne Stimmrecht nennt man:',
	'fr' => 'Les statuts d\'une entreprise peuvent prévoir un capital divisé en parts ne conférant pas le droit de vote. Quel est leur nom?',
	'it' => 'Lo statuto di una società può prevedere un capitale diviso in parti che non conferiscano diritto di voto. Qual è il loro nome?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Pfandbrief',
			'fr' => 'une lettre de gage',
			'it' => 'lettera di pegno'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Optionsanleihe',
			'fr' => 'un emprunt à  option',
			'it' => 'debito a opzione'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Wandelobligation',
			'fr' => 'une obligation convertible',
			'it' => 'obbligazione convertibile'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Partizipationsschein',
			'fr' => 'un bon de participation',
			'it' => 'buono di partecipazione'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Welches ist eine Obligation mit besonders hoher Sicherheit?',
	'fr' => 'Quelle obligation est particulièrement sûre?',
	'it' => 'Quale obbligazione è particolarmente garantita?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Pfandbrief',
			'fr' => 'Lettre de gage ',
			'it' => 'lettera di pegno'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Kassenobligation',
			'fr' => 'Obligation de caisse',
			'it' => 'obbligazione di cassa'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Wandelobligation',
			'fr' => 'Obligation convertible',
			'it' => 'obbligazione convertibile'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Optionsanleihe',
			'fr' => 'Emprunt à  option',
			'it' => 'debito a opzione'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Kapitalgewinne sind in der Schweiz als Einkommen zu versteuern. Diese Aussage ist',
	'fr' => 'En Suisse, les gains en capitaux sont à déclarer comme revenus. Cette affirmation est ',
	'it' => 'In Svizzera, i guadagni in denaro devono essere dichiarati come  reddito. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Mit Hilfe von Anlagefonds können auch Kleinanleger ihr Vermögen diversifizieren. Diese Aussage ist',
	'fr' => 'Grâce aux fonds de placement, les petits investisseurs peuvent diversifier l\'investissement de leur patrimoine. Cette affirmation est',
	'it' => 'Grazie ai fondi di investimento anche i piccoli investitori possono diversificare l\’investimento del loro patrimonio. Questa affermazione è:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Welcher der folgenden Fonds birgt die höchsten Risiken (aber auch das höchste Ertragspotential)?',
	'fr' => 'Lequel de ces fonds présente le plus de risques (mais aussi le plus grand rendement potentiel)?',
	'it' => 'Quale, tra i seguenti fondi di investimento, presenta maggiori rischi ma anche maggiori possibilità di guadagno?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Aktienfonds',
			'fr' => 'Fonds en actions',
			'it' => 'fondi azionari'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Geldmarktfonds',
			'fr' => 'Fonds des marchés monétaires',
			'it' => 'fondi dei mercati monetari'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Immobilienfonds',
			'fr' => 'Fonds immobiliers',
			'it' => 'fondi immobiliari'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Obligationenfonds',
			'fr' => 'Fonds en obligations',
			'it' => 'fondi in obbligazioni'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Eine der folgenden Grössen wird üblicherweise nicht an Börsen gehandelt. Welche?',
	'fr' => 'Une des valeurs suivantes n’est normalement pas négociée en bourse. Laquelle?',
	'it' => 'Uno dei valori seguenti non è trattato in borsa; quale?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Wertpapiere',
			'fr' => 'Papiers-valeurs',
			'it' => 'Cartevalori'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Kunstobjekte',
			'fr' => 'Oeuvres d’art',
			'it' => 'opere d’arte'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Währungen',
			'fr' => 'Devises',
			'it' => 'divise'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Gattungsgüter',
			'fr' => 'Biens fongibles',
			'it' => 'beni fungibili'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Welche der folgenden Aussagen über Konsumkredite ist unzutreffend?',
	'fr' => 'Quelle affirmation concernant les crédits à  la consommation est fausse?',
	'it' => 'Quale affermazione relativa ai crediti al consumo è sbagliata?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Diese Kredite werden "blanko" gewährt.',
			'fr' => 'Le montant du crédit n\'est pas fixe. ',
			'it' => 'L\’importo del credito non è fisso.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Zinsen auf solchen Krediten sind relativ hoch.',
			'fr' => 'Les intérêts sur ces crédits sont relativement élevés.',
			'it' => 'Gli interessi su questi crediti sono relativamente alti.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Konditionen sind mündlich oder schriftlich festzulegen.',
			'fr' => 'Un contrat oral suffit.',
			'it' => 'Basta un contratto verbale.'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Nach Vertragsabschluss besteht 7 Tage Widerrufsrecht.',
			'fr' => 'Il y a un droit de révocation de sept jours après la conclusion du contrat.',
			'it' => 'Esiste un diritto di revoca entro sette giorni dalla conclusione del contratto.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);

$question = array(
	'de' => 'Mit einer ersten Hypothek kann in der Regel die Finanzierung eines Immobilienkaufs bis zu welcher Grenze sichergestellt werden?',
	'fr' => 'Au moyen d\'une première hypothèque, on peut assurer le financement de l\'achat d\'un immeuble jusqu\'à un certain seuil. Quel est ce seuil?',
	'it' => 'Grazie a un’ipoteca di primo grado, si può finanziare l’acquisto di un immobile fino a un certa percentuale del suo valore. A quanto ammonta questa percentuale?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Mit bis zu 60 % des Immobilienwertes',
			'fr' => '60 % de la valeur de l\'immeuble',
			'it' => '60 % del valore dell’immobile'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Mit bis zu 70 % des Immobilienwertes',
			'fr' => '70 % de la valeur de l\'immeuble',
			'it' => '70 % del valore dell’immobile'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Mit bis zu 80 % des Immobilienwertes',
			'fr' => '80 % de la valeur de l\'immeuble',
			'it' => '80 % del valore dell’immobile'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Mit bis zu 90 % des Immobilienwertes',
			'fr' => '90 % de la valeur de l\'immeuble',
			'it' => '90 % del valore dell’immobile'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[2]['id'], $topic_ids[2]['subs'][12]);
