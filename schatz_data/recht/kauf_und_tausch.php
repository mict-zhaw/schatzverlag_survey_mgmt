<?php
$question = array(
	'de' => 'Geldschulden sind "Bringschulden" ',
	'fr' => 'Une dette pécuniaire est-elle payable au domicile du créancier.',
	'it' => 'un debito monetario è pagabile al domicilio del creditore:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Was versteht man unter einem "Gattungskauf"?',
	'fr' => 'Qu\'entend-on par vente d\'une chose de genre?',
	'it' => 'Cosa si intende per vendita di cose mobili:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' =>array(
			'de' => 'Einen Ehevertrag',
			'fr' => 'un contrat de mariage',
			'it' => 'contratto matrimoniale'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Kauf von Kleidern ab Lager',
			'fr' => 'l\'achat d\'habit dans un stock',
			'it' => 'acquisto di vestiti in un deposito'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Kauf eines einmaligen Rennpferdes',
			'fr' => 'l\'achat d\'un cheval de course unique',
			'it' => 'acquisto di un cavallo da corsa unico'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Einen Arbeitsvertrag',
			'fr' => 'un contrat de travail',
			'it' => 'contratto di lavoro'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Wie lange hat der Verkäufer die Gewährleistung gemäss OR Art. 219 Abs. 3 für Mängel am Gebäude zu übernehmen?',
	'fr' => 'Pendant combien de temps un vendeur est tenu, conformément à la garantie de l\'article 219, 3 du Code civil de prendre en charge les défauts de construction ?',
	'it' => 'Per quanto tempo un venditore di un immobile è tenuto a risarcire l\'acquirente per danni scoperti secondo l\'Art. 219, cpv. 3 del CO: '
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => '1 Jahr',
			'fr' => '1 an',
			'it' => '1 anno'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => '5 Jahre',
			'fr' => '5 ans',
			'it' => '5 anni'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' => '20 Jahre',
			'fr' => '20 ans',
			'it' => '20 anni'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => '12 Jahre',
			'fr' => '12 ans',
			'it' => '12 anni'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Was verstehen Sie unter "Eigentumsvorbehalt"?',
	'fr' => 'Qu\'entendez-vous par "réserve de propriété"?',
	'it' => 'Cosa si intende per "riserva di proprietà": '
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Bei Anzahlung der Kaufsache gehört die Ware dem Käufer.',
			'fr' => 'un contrat d\'achat moderne',
			'it' => ' la cosa comprata diventa di proprietà dell\'acquirente'
		),
	),
	1 =>array(
		'answer' =>array(
			'de' => 'Die Ware kann nach dem Kauf nicht mehr zurückgegeben werden.',
			'fr' => 'que l\'acheteur peux emporter la chose immédiatement à la maison',
			'it' => 'la cosa non può essere restituita dopo l\'acquisto '
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Ware gehört erst dann dem Käufer, wenn dieser den ganzen Kaufpreis bezahlt hat.',
			'fr' => 'que le vendeur reste propriétaire de la chose jusqu\'à ce que l\'acheteur ait payé l\'entier du prix',
			'it' => 'la cosa è del compratore solamente al termine del pagamento complessivo '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Die Ware gehört bis zur vollständigen Bezahlung beiden.',
			'fr' => 'une condition spéciale pour le paiement entre acheteur et vendeur',
			'it' => 'la cosa appartiene sia al compratore che al venditore fino a completo pagamento '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Beate möchte sich ihre Traumreise erfüllen und nimmt hierzu einen Kredit bei der Bank X auf. Innerhalb welcher Zeit sollte sie fähig sein, den Kredit nach Konsumkreditgesetz (KKG) zurückzuzahlen?',
	'fr' => 'Beate veut réaliser le voyage de ses rêves. Elle faitun crédit auprès de la banque X. Dans quel délai, conformément à la loi doit-elle rembourser son crédit ?',
	'it' => 'Maria vuole partire per i Caraibi per esaudire un suo sogno; così apre un debito presso la banca X. Entro quale lasso di tempo dovrebbe restituire il credito secondo la legge:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'nach 30 Monaten',
			'fr' => 'après 30 mois',
			'it' => 'dopo 30 mesi '
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'nach6 Monaten',
			'fr' => 'après 6 mois',
			'it' => 'dopo 6 mesi '
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'nach36 Monaten',
			'fr' => 'après 36 mois',
			'it' => 'dopo 36 mesi'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'nach 28 Monaten',
			'fr' => 'après 28 mois',
			'it' => 'dopo 28 mesi'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Sabine hält das gutmütige Reitpferd Sunshine in Pflege und bekommt nun von der Eigentümerin ein Kaufangebot offeriert. Um welche Art von Kauf handelt es sich?',
	'fr' => 'Sabine garde et soigne un cheval de course Sunshine. Elle reçoit du propriétaire une proposition de vente. De quel type de vente s\'agit-il ?',
	'it' => 'Sabina tiene in custodia il cavallo Sunshine. La proprietarie le fa una proposta di vendita. Di che tipo di vendita si tratterebbe:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Spezieskauf',
			'fr' => 'achat d\'une chose spécifique',
			'it' => 'Vendita di cosa specifica '
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'Einzelkauf',
			'fr' => 'vente unique',
			'it' => 'vendita singola'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Gattungskauf',
			'fr' => 'vente d\'un bien fongible',
			'it' => 'vendita di cosa generica'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Tierkauf',
			'fr' => 'vente de l\'animal',
			'it' => 'vendita di animali'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Was verstehen Sie grundsätzlich unter "Warenschulden sind Holschulden"?',
	'fr' => 'Qu\'entendez-vous par «les dettes de marchandises sont des dettes portables»',
	'it' => 'Cosa si intende con "Spese per merci sono crediti esigibili: '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Transportkosten gehen zu Lasten des Verkäufers.',
			'fr' => 'Les coûts du transport sont pris en charge par le vendeur.',
			'it' => 'eventuali costi di trasporto vanno a carico del venditore '
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Transportkosten gehen zu Lasten des Käufers.',
			'fr' => 'Les coûts du transport sont pris en charge par l\'acheteur.',

			'it' => 'eventuali costi di trasporto vanno a carico del compratore'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Transportkosten gehen zu Lasten des Käufers oder des Verkäufers.',
			'fr' => 'Les coûts du transport sont pris en charge par l\'acheteur ou le vendeur.',
			'it' => 'eventuali costi di trasporto vanno a carico del compratore o del venditore'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Transportkosten sind auf die Parteien aufzuteilen.',
			'fr' => 'Les coûts du transport sont répartis entre les parties.',
			'it' => 'eventuali costi di trasporto sono da dividere in parti uguali'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Gabi kauft sich ein gebrauchtes Fahrrad. Hierüber besteht ein mündlicher Kaufvertrag. Nadine meint, dass dieser gesetzlich nicht genügt. Richtig oder falsch? ',
	'fr' => 'Gabi s\'achète une bicyclette d\'occasion. Elle fait un contrat de vente oral. Son amie Nadine pense que cela est légalement insuffisant. Vrai ou faux ?',
	'it' => 'Karin compra una bici usata facendo un contratto senza forma specifica. La sua amica le dice che legalmente questo non basta.'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Welche Möglichkeit bei Mängel einer Sache trifft nach Gesetz nicht zu?',
	'fr' => 'De quel moyen ne dispose-t-on pas lors de la réclamation d\'un défaut?',
	'it' => 'Di quale possibilità non si gode in caso di difetti della cosa:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Reparatur',
			'fr' => 'Réparation',
			'it' => 'riparazione'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'Ersatzlieferung',
			'fr' => 'renvoyer à l\'expéditeur',
			'it' => 'rinvio al mittente'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Preisminderung',
			'fr' => 'réduction du prix',
			'it' => 'riduzione di prezzo'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Wandelung',
			'fr' => 'remplacement',
			'it' => 'sostituzione'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Welche moderne Vertragsart ist im Konsumkreditgesetz (KKG) erwähnt?',
	'fr' => 'Quel type de contrat moderne est traité dans la loi sur le crédit à la consommation (LCC)?',
	'it' => 'Quale tipo di contratto moderno è trattato nella legge sul credito al consumo:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Leihe',
			'fr' => 'le prêt',
			'it' => 'il prestito'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Pachtvertrag',
			'fr' => 'le bail à ferme',
			'it' => 'il contratto di locazione'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Kaufvertrag',
			'fr' => 'le contrat d\'achat',
			'it' => 'il contratto di vendita'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Leasingvertrag',
			'fr' => 'le contrat de leasing',
			'it' => 'il contratto leasing'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Paula hat immer pünktlich ihre Raten des Konsumkredites bezahlt. Zufällig gewinnt sie im Lotto und möchte nun all ihre Schulden begleichen. Sie geht davon aus, dass sie bei einer vorzeitigen Rückzahlung der Restschuld ein Erlass (z.B. der Zinsen und eine angemessene Ermässigung der Kosten) herausholen kann. Richtig oder falsch?',
	'fr' => 'Paula a toujours ponctuellement payé ses taux de crédit à la consommation. Par coïncidence, elle a gagné à la loterie et veut maintenant régler toutes ses dettes. Elle suppose qu\'elle peut anticiper le remboursement de ses dettes et en retirer un avantage (par exemple les taux d\'intérêt et une réduction équitable des coûts). Vrai ou faux ?',
	'it' => 'Paola ha sempre pagato puntualmente le rate del suo credito. Casualmente vince al lotto e vuole pagare subito tutti i suoi debiti. Pensa che il pagamento di tutte le rate in una volta sia più vantaggioso: '
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Carlos hat seiner Frau einen neuen Dampfkochtopf gekauft. Nach drei Monaten ist bereits das Ventil defekt. Frau Emma meint, dass Carlos Anrecht auf Garantie hat, dabei spiele es keine Rolle, dass er keinen Garantieschein sondern nur die Originalquittung vorweisen könne. Richtig oder falsch?',
	'fr' => 'Carlos a acheté une nouvelle cocotte-minute à son épouse. Après trois mois, la valve de pression est défectueuse. Emma pense que Carlos a le droit à la garantie, bien qu\'il ne la possède pas mais qu\'il ait seulement la facture originale. Vrai ou faux ?',
	'it' => 'Carlo ha comprato a sua moglie una pentola a pressione nuova. Dopo tre mesi la valvola di pressione è già difettosa. La moglie è dell\'opinione che Carlo abbia il diritto di garanzia indipendentemente dal fatto che non abbia più la dichiarazione di garanzia ma solamente la ricevuta originale:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Was versteht man unter einem "Leasingvertrag"?',
	'fr' => 'Qu\'entend-on par un «contrat de leasing» ?',
	'it' => 'Cosa si intende con  "contratto leasing": '
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'ein Gebrauchsüberlassungsvertrag eigener Art',
			'fr' => 'le paiement de la dette en plusieurs versements',
			'it' => 'il pagamento di un debito in parecchie rate'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'ein Barkreditvertrag',
			'fr' => 'un crédit au comptant',
			'it' => 'un contratto di credito '
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'ein Darlehensschuldvertrag',
			'fr' => 'le paiement de la dette par versement',
			'it' => 'un pagamento del debito a rate '
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'ein günstiger Geldverleih',
			'fr' => 'un prêt d\'argent avantageux',
			'it' => 'un prestito di soldi economico '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Beim Konsumkreditvertrag KKG liegt der Höchstzinsatz bei:',
	'fr' => 'Dans le contrat de crédit à la consommation, le taux d\'intérêt maximal est de:',
	'it' => 'In un contratto di credito al consumo il tasso di interesse massimo ammonta a:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => ' 8 %',
			'fr' => '8%',
			'it' => '8%'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => '12 %',
			'fr' =>'12%',
			'it' => '12%'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => '15 %',
			'fr' => '15%',
			'it' => '15%'
		),
		'correct' => 'on'
	),
	3 =>array(
		'answer' => array(
			'de' => '20 %',
			'fr' => '20%',
			'it' => '20%'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Wann ist eine Offerte verbindlich?',
	'fr' => 'Quand est-on lié par une offre?',
	'it' => 'Quando si è vincolati a un\'offerta:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'informelle Anfragen am Telefon ',
			'fr' => 'des enquêtes informelles au téléphone',
			'it' => 'dopo un colloquio telefonico'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Preisänderungen vorbehalten',
			'fr' => 'sous réserve de modification de prix',
			'it' => 'sotto riserva di modifica di prezzo'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Schriftlich abgefasste, unterzeichnete mit Ort u. Datum versehene Offerte.',
			'fr' => 'offre écrite et signée avec indication du lieu et de la date',
			'it' => 'offerta scritta e firmata con indicazione di luogo e data'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Abmachungen, bei denen Preise und Lieferfristen noch nicht definitiv fest stehen',
			'fr' => 'conventions dans lesquelles le prix et les délais de livraison ne sont pas encore fixés',
			'it' => 'convenzione nella quale prezzo e scadenza non sono ancora definiti'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Tom kauft sich in einem Fabrikgelände eine Loft, welche kurz zuvor wohntauglich gemacht wurde. Nach vier Jahren muss Tom diverse Wasserdurchlässigkeiten in den Wänden und an der Decke feststellen. Er sucht Rat bei Jurastudentin Theres, welche ihm sagt, dass er den Eigentümer früher zur Verantwortung hätte ziehen müssen, jetzt sei die Sache gemäss Gesetz verjährt. Richtig oder falsch? ',
	'fr' => 'Tom achète un loft dans une ancienne zone industrielle qui vient d\'être rénovée et rendue habitable. Après quatre ans, il constate des infiltrationsd\'eau dans les murs et les plafonds. Il demande conseil à un étudiant qui fait sa thèse en droit. Selon ce dernier, Tom aurait dû annoncer les dégâts plus tôt au propriétaire de manière à ce que ce dernier les prennent en charge. Or,à présent il est trop tard car les faits sont prescrits. Vrai ou faux ?',
	'it' => 'Nicola compra una soffitta, che è appena stata ristrutturata e resa abitabile, in una vecchia zona industriale. Dopo quattro anni si accorge che ci sono infiltrazioni d\'acqua dai muri e dalla volta. Chiede un parere a Sandra, la sua ragazza, studentessa di diritto, che gli dice che avrebbe dovuto responsabilizzare il proprietario prima e che oramai la cosa è caduta in prescrizione.'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Andreas glaubt, dass der Übergang von Nutzen und Gefahr beim Grundstückkaufvertrag bei Abschluss des Vertrages (d.h. bei der öffentlichen Beurkundung) übergeht und nicht mit Schlüsselübergabe. Richtig oder falsch? ',
	'fr' => 'Andréa, pense que le transfert des avantages et des risques dans un contrat de vente d\'une propriété se fait lors de la signature du contrat et pas seulement au moment de la remise des clés. Vrai ou faux ? ',
	'it' => 'Andrea crede che il passaggio di utili e rischi in un contratto di vendita di un immobile avviene già con la firma del contratto (atto notarile pubblico) e non solo al momento del ritiro delle chiavi: '
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Welche Formvorschriften müssen erfüllt werden, damit ein Grundstückkauf rechtsgültig zustande kommt?',
	'fr' => 'Quelles formalités doivent être remplies afin que l\'achat d\'un terrain soit juridiquement valide?',
	'it' => 'Quale forma ufficiale deve  rispettare un atto di vendita di un immobile affinché sia giuridicamente valido:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Öffentliche Beurkundung des Grundstückkaufs und Eintragung ins Grundbuch',
			'fr' => 'une authentification de l\'achat de la propriété et l\'inscription dans le registre foncier',
			'it' => 'atto notarile pubblico (rogito) e iscrizione nel registro fondiario'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'Öffentliche Beurkundung des Kaufvertrages und Eintragung ins Handelsregister',
			'fr' => 'une authentification du contrat de vente et l\'inscription au registre du commerce',
			'it' => 'atto notarile pubblico (rogito) e iscrizione nel registro di commercio'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Öffentliche Beglaubigung des Kaufvertrages und Eintragung ins Grundbuch',
			'fr' => 'une certification du contrat de vente et l\'inscriptiondans le registre foncier',
			'it' => 'autenticazione ufficiale del contratto di vendita e iscrizione nel registro fondiario'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Qualifizierte Schriftlichkeit und Eintragung ins Grundbuch',
			'fr' => 'forme écrite qualifiée et l\'inscription dans le registre foncier',
			'it' => 'forma scritta qualificata e iscrizione nel registro fondiario '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);
	
$question = array(
	'de' => 'Quentin kauft sich eine Harley Davidson. Nach sechs Monaten bemerkt er motorbedingte Probleme. Wie sollte er nun vorgehen?',
	'fr' => 'Quentin achète une Harley Davidson. Après six mois, il remarque un problème de moteur. Que doit-il faire?',
	'it' => 'Giovanni si compra una Harley Davidson. Dopo sei mesi si accorge di problemi al motore. Cosa deve fare:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Den Mangel sofort rügen und eine Minderung des Kaufpreises verlangen',
			'fr' => 'Annoncer le défaut et demander une réduction du prix',
			'it' => 'annunciare il difetto e chiedere una riduzione del prezzo, (azione estimatoria CO 205)'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Den Mangel rügen und eine Wandelung verlangen',
			'fr' => 'Annoncer le défaut et faire une demande de rédhibition de la vente',	
		'it' => 'annunciare il difetto e chiedere la risoluzione della vendita, (azione redibitoria CO 205)'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' => 'Vom Vertrag zurücktreten',
			'fr' => 'Se retirer du contrat',
			'it' => 'ritirarsi dal contratto'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Den Mangel sofort rügen einen neuen Motor (Nachbesserung) verlangen',
			'fr' => 'Annoncer de suite le défaut et recevoir un nouveau moteur',
			'it' => 'annunciare il difetto e chiedere un nuovo motore'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Kann von einem gültig geschlossenen Kaufvertrag nachträglich zurückgetreten werden?',
	'fr' => 'Peut-on se retirer après la conclusion d\'un contratvalide ?',
	'it' => 'Ci si può ritirare da un contratto di vendita stipulato correttamente? '
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Ja, jederzeit. Dies ist in der Vertragsfreiheit begründet.',
			'fr' => 'Oui, à tout moment, en vertu de la liberté contractuelle.',
			'it' => 'sì, sempre e in ogni momento'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Nein, korrekt geschlossene Verträge sind immer zu halten.',
			'fr' => 'Non, les contrats valides doivent toujours être maintenus.',
			'it' => 'no, contratti stipulati correttamente sono sempre validi e vanno rispettati'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Grundsätzlich nein, korrekt geschlossene Verträge sind zu halten, wobei das Gesetz auch Ausnahmen vorsieht.',
			'fr' => 'En principe non, les contrats valides doivent être maintenus mais la loi prévoit aussi des exceptions.',
			'it' => 'in linea generale no, contratti stipulati correttamente sono validi e bisogna attenersi, ma la legge prevede anche delle eccezioni  '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Ja, der Vertrag muss aufgekündigt werden.',
			'fr' => 'Oui, le contrat doit être résilié.',
			'it' => 'sì, basta disdire il contratto'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Welcher Form bedarf der Vorvertrag über einen Grundstückkauf?',
	'fr' => 'Quelle forme nécessite un contrat préliminaire pour un achat de terrain ?',
	'it' => 'Quale forma necessita una promessa di contratto sulla vendita di un immobile:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'der öffentlichen Beurkundung',
			'fr' => 'une authentificiation',
			'it' => 'atto notarile pubblico '
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'der öffentlichen Beglaubigung',
			'fr' => 'une certification',
			'it' => 'autenticazione ufficiale'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'der einfachen Schriftlichkeit',
			'fr' => 'une forme écrite simple',
			'it' => 'forma scritta semplice'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'der qualifiziertenSchriftlichkeit',
			'fr' => 'une forme écrite qualifiée',
			'it' => 'forma scritta qualificata '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Mathilde kauft ihr Nachbargrundstück, welches vor kurzem von der Grünzone in die Landwirtschaftszone umgezont wurde. Zwei Jahre später möchte sie es mit Gewinn an Theo verkaufen, der jedoch rechtliche Bedenken äussert. Richtig oder falsch? ',
	'fr' => 'Mathilde achète la terre de ses voisins qui estpassée d\'une zone verte à une zone agricole. Deux ans plus tard, elle veut vendre à profit la même terre à Joseph. Mais ce dernier exprime des doutes sur la légalité de la vente.  Vrai ou faux ?',
	'it' => 'Matilde compra il terreno dei vicini che poco tempo fa\' è stato trasformato da zona verde a zona agricola. Due anni dopo vuole venderlo, ricavandone un guadagno a Giuseppe, che però ha delle perplessità giuridiche sulla vendita. '
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Das Konsumkreditgesetz umfasst auch Konsumkredite, welche an natürliche Personen ausbezahlt werden, die den Kredit für einen beruflichen oder gewerblichen Zweck benutzen.',
	'fr' => 'La loi fédérale sur le crédit à la consommation inclut également les crédits qui sont versés à des personnes physiques qui les utilisent à des fins industrielles ou professionnelles.',

	'it' => 'La legge sul credito al consumo comprende anche crediti che vengono versati a persone fisiche per scopi professionali o industriali. '
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Beim Konsumkreditvertrag besteht die Möglichkeit, den offenen Saldo in Raten zu begleichen. ',
	'fr' => 'Dans le contrat de crédit à la consommation, il est possible de régler le solde impayé en plusieurs versements. ',
	'it' => 'Quale credito al consumo viene contemplata anche una carta di credito o una carta clienti con l\'opzione di credito, cioè con la possibilità di pagare il saldo a rate:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Der Kaufvertrag ist ein mehrseitiges Rechtsgeschäft.',
	'fr' => 'Le contrat de vente estun acte juridique de plusieurs partie.',
	'it' => 'Il contratto di vendita è un negozio che coinvolge sempre molte parti:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Sandro ist der Meinung, dass der Konsumkreditvertrag eine Art des Kaufvertrages ist und dementsprechend auch mündlich abgeschlossen werden kann. ',
	'fr' => 'Sandro est d\'avis que le contrat de crédit à la consommation est un type de contrat qui peut être conclu oralement. ',
	'it' => 'Sandro è dell\'opinione che un contratto di credito al consumo sia una specie di contratto di vendita e che di conseguenza può essere fatto anche oralmente: '
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);

$question = array(
	'de' => 'Der Kreditnehmer eines Konsumkredites hat bei stillschweigend akzeptierter Kontoüberziehung kein Widerrufsrecht innert 7 Tagen. ',
	'fr' => 'Celui qui bénéficie d\'un crédit à la consommation et dépasse sa limite de crédit renonce tacitement à la possibilité de résilier le contrat dans les 7 jours. ',
	'it' => 'Colui che sottoscrive un credito al consumo e oltrepassa il suo limite di credito rinuncia tacitamente alla possibilità di potersi ritirare dal contratto entro 7 giorni: '
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);




$question = array(
	'de' => 'Was versteht man unter einem Vorvertrag?',
	'fr' => 'Qu\'est-ce qu\'un contrat de préemption?',
	'it' => 'Cosa si intende per pre - contratto?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' =>array(
			'de' => 'Vertrag, welcher die Verpflichtung zum Abschluss eines künftigen Vertrages begründet.',
			'fr' => 'contrat qui engage des personnes à conclure un futur contrat',
			'it' => 'Contratto, che stabilisce l\'obbligo di concludere un contratto in futuro.'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'Die begünstigte Person hat das Recht, eine Sache zu einem bestimmten Zeitpunkt oder bei Eintritt einer bestimmten Bedingung zu erwerben.',
			'fr' => 'contrat qui donne au promettant-acheteur le droit d\'acquérir une chose à un moment donné ou lors de la survenance d\'une condition donnée',
			'it' => 'Il beneficiario ha diritto a una cosa per un certo tempo o al verificarsi di una particolare condizione per l\'acquisto.'
		),
		
	),
	2 => array(
		'answer' => array(
			'de' => 'Die begünstigte Person hat das Recht, eine Sache zu einem bestimmten Preis zu erwerben.',
			'fr' => 'contrat qui donne au promettant-acheteur le droit d\'acquérir une chose à un certain prix',
			'it' => 'Il beneficiario ha il diritto all\'acquisto di una cosa a un determinato prezzo.'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Die begünstigte Person hat das Recht, eine Sache zu einem bestimmten Preis zurück zu kaufen.',
			'fr' => 'contrat qui donne au promettant-vendeur le droit de racheter une chose à un certain prix',
			'it' => 'Il beneficiario del contratto ha diritto al riacquisto di una cosa a un determinato prezzo.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);



$question = array(
	'de' => 'Was versteht man unter einem Rechtsmangel?',
	'fr' => 'Qu\'est-ce qu\'un défaut juridique?',
	'it' => 'Cosa si intende per vizio giuridico?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' =>array(
			'de' => 'Der Kaufvertrag leidet an einem Formmangel',
			'fr' => 'Le contrat de vente contient un vice de forme.',
			'it' => 'Il contratto di acquisto presenta una lacuna formale.'
		),
		
	),
	1 =>array(
		'answer' => array(
			'de' => 'Der Käufer muss die Sache einem Dritten aufgrund dessen besseren Berechtigung herausgeben.',
			'fr' => 'L\'acheteur doit se dessaisir de la chose au profit d\'un tiers en raison d\'un droit qui appartenait déjà à celui-ci lors de la conclusion du contrat.',
			'it' => 'L\'acquirente deve restituire la cosa ad un terzo se questa gli appartiene.'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Dem Kaufgegenstand fehlt es an einer zugesicherten Eigenschaft, obwohl er objektiv nicht mangelhaft ist.',
			'fr' => 'La chose vendue ne possède pas une qualité promise bien qu\'elle ne soit pas objectivement défectueuse.',
			'it' => 'L\'articolo in vendita manca di qualità promesse anche se oggettivamente non può essere considerato carente.'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Der Käufer war nicht zum Abschluss eines Vertrages berechtigt.',
			'fr' => 'L\'acheteur n\'avait pas le droit de conclure un contrat.',
			'it' => 'Il compratore non era abilitato a sottoscrivere un contratto.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);



$question = array(
	'de' => 'Wie wird Grundeigentum erworben?',
	'fr' => 'De quelle manière la propriété foncière s\'acquiert-elle?',
	'it' => 'Come si entra in possesso di un immobile?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' =>array(
			'de' => 'Durch die Anmeldung des Verkäufers beim Grundbuchamt',
			'fr' => 'par l\'annonce du vendeur auprès de l\'office du registre foncier',
			'it' => 'Con l\'annuncio del venditore al catasto.'
		),		
	    ),
	1 =>array(
		'answer' => array(
			'de' => 'Durch den Kaufvertrag',
			'fr' => 'par le contrat de vente',
			'it' => 'Con il contratto di compravendita.'
		),	
	    ),
	2 => array(
		'answer' => array(
			'de' => 'Durch die Schlüsselübergabe',
			'fr' => 'par la remise des clés',
			'it' => 'Con la consegna delle chiavi.'
		),
	    ),
	3 =>array(
		'answer' => array(
			'de' => 'Durch den Eintrag ins Grundbuch',
			'fr' => 'par l\'inscription au registre foncier',
			'it' => 'Con l\'iscrizione nel Registro Fondiario.'
		),
		'correct' => 'on'
		)
);

populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);



$question = array(
	'de' => 'Was versteht man unter kaufmännischem Verkehr gemäss Art. 190f. OR?',
	'fr' => 'Qu\'entend-on par commerce au sens de l\'art. 190 s. CO?',
	'it' => 'Cosa si intende per vendita commerciale secondo l\'art 190.2 CO?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' =>array(
			'de' => 'Kaufmännischer Verkehr liegt vor, wenn ein professioneller Händler etwas verkauft.',
			'fr' => 'Il y a commerce lorsqu\'un commerçant professionnel vend quelque chose.',
			'it' => 'Vendita commerciale è quando un mercante professionista vende qualcosa.'
		),		
	    ),
	1 =>array(
		'answer' => array(
			'de' => 'Kaufmännischer Verkehr liegt vor, wenn ein gewerbsmässiger Käufer einen Kauf zum Zweck des Weiterverkaufs tätigt.',
			'fr' => 'Il y a commerce lorsqu\'un acheteur exerçant une activité de commerçantacquiert une chose dans le but de la revendre.',
			'it' => 'Si parla di vendita commerciale quando l\'acquirente acquista con lo scopo di rivendere la cosa.'
		),	
		'correct' => 'on'
	    ),
	2 => array(
		'answer' => array(
			'de' => 'Kaufmännischer Verkehr liegt vor, wenn ein Unternehmen etwas einkauft zum eigenen Gebrauch.',
			'fr' => 'Il y a commerce lorsqu\'une entreprise acquiert une chose pour son propre usage.',
			'it' => 'Si parla di vendita commerciale quando un\'impresa acquista qualcosa per uso proprio.'
		),
	    ),
	3 =>array(
		'answer' => array(
			'de' => 'Kaufmännischer Verkehr liegt vor, wenn es sich um Massenware handelt.',
			'fr' => 'Il y a commerce lorsqu\'il s\'agit d\'articles de masse.',
			'it' => 'Si parla di vendita commerciale quando si tratta di beni di largo consumo.'
		),		
		)
);

populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][5]);



?>