<?php

$question = array(
	'de' => 'Bruno besitzt "Evian"-Aktien im Wert von Fr. 250\'000.-. Diese verkauft er Eva. Worauf muss Eva achten, bevor sie den Kaufpreis Bruno überweist?',
	'fr' => 'Jean est en possession des actions de l\'entreprise « Evian » d\'une valeur de Fr. 250\'000.-. Il décide de toutes les vendre à Cindy. A quoi doit-elle faire attention avant de verser l\'argent à Jean ?',
	'it' => 'Gianni possiede azioni della "Evian" per un valore attorno ai 250\'000 CHF. Decide di venderle tutte a Cindy. Di cosa si deve accertare Cindy prima da pagargli le azioni:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' =>array(
			'de' => 'Dass Bruno ihr eine Bestätigung der Bank über den Aktienkauf vorlegt',
			'fr' => 'Que Jean lui montre une confirmation de la banque qui atteste qu\'il a vraiment acheté les actions',
			'it' => 'Che Gianni le mostri la conferma della banca dove si attesti che le azioni sono veramente sue '
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Dass Bruno ihr die Wertpapiere vorweist und aushändigt',
			'fr' => 'Que Jean lui montre et donne les papiers-valeurs',
			'it' => 'che Gianni le mostri e consegni le cartevalore'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' =>array(
			'de' => 'Dass Bruno ihr die Wertpapiere vorweist und dann an ihre Bank versendet',
			'fr' => 'Que Jean lui montre les papiers-valeurs et les envoie à sa banque',
			'it' => 'che Gianni le mostri i titoli e li invii alla banca'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Dass Bruno ihr den Kaufvertrag vorweist und aushändigt',
			'fr' => 'Que Jean lui montre le contrat de vente et le lui donne',
			'it' => 'che Gianni le mostri il contratto di vendita e glielo consegni'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Welche Arten von Wertpapieren unterscheidet das OR?',
	'fr' => 'Quels sont les types de papiers-valeurs que distingue le Code civil ?',
	'it' => 'Quali tipi di cartevalore esistono secondo il CO:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' =>array(
			'de' => 'Inhaberpapiere, Orderpapiere und Schuldscheine',
			'fr' => 'les titres au porteur, les titres à ordre et les reconnaissances de dettes',
			'it' => 'i titoli al portatore, i titoli all\'ordine e i titoli di riconoscimento di debito'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Inhaberpapiere und Namenpapiere',
			'fr' => 'les titres au porteur et les titres nominatifs',
			'it' => 'titoli al portatore e titoli nominativi'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Orderpapiere und Namenpapiere',
			'fr' => 'les titres à ordre et les titres nominatifs',
			'it' => 'titoli all\'ordine e titoli nominativi'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Inhaberpapiere, Orderpapiere und Namenpapiere',
			'fr' => 'les titres au porteur, les titres à ordre et les titres nominatifs',
			'it' => 'titoli al portatore, titoli all\'ordine e titoli nominativi'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Birte erzählt Martha von ihrem neu erworbenen Wertpapier. Welches der folgenden Wertpapiere meint sie wohl?',
	'fr' => 'Joëlle raconte à Cindy qu\'elle a nouvellement acquis des papiers-valeurs. A quels types de papiers-valeurs fait-elle référence ?',
	'it' => 'Giaele racconta a Cindy di aver acquistato nuove cartevalori; a quale cartevalori fa riferimento:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' =>array(
			'de' => 'Mahlzeitenbons der Universität Zürich',
			'fr' => 'des bons pour un repas à l\'Université de Lausanne',
			'it' => 'dei buoni pasto dell\'università di Losanna'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Kassenbeleg der Bücherei Rösslitor',
			'fr' => 'des quittances de la librairie Payot',
			'it' => 'delle ricevute della libreria Payot'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Eintrittsbillet des Springtuniers in Avanches',
			'fr' => 'des billets pour le concours de saut d\'obstacles à Avenches',
			'it' => 'dei biglietti del concorso ippico di Ascona'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Ein Lotterielos',
			'fr' => 'des billets de la loterie',
			'it' => 'dei biglietti della lotteria'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Milosh und Kathi gründen eine AG. Bei der Ausgabe der Aktien entscheiden sie, dass sie die jeweiligen Aktionäre und Aktionärinnen kennen wollen. Für welches Wertpapier sollten sie sich entscheiden?',
	'fr' => 'Jean-Marc et Marcia fondent une société anonyme. Avant d\'émettre des actions ils souhaitent connaître les actionnaires de leur entreprise. Quels types de titres doivent-ils choisir ?',
	'it' => 'Marco e Mara costituiscono una società anonima. Prima di emettere azioni desiderano conoscere gli azionisti della loro impresa. Quale tipo di titolo devono scegliere:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Namenaktien',
			'fr' => 'des titres nominatifs',
			'it' => 'titoli nominativi'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' =>array(
			'de' => 'Genossenschaftsanteile',
			'fr' => 'des parts sociales de coopératives',
			'it' => 'parti sociali di cooperativa'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Inhaberaktien',
			'fr' => 'des titres au porteur',
			'it' => 'titoli al portatore'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Stammanteile',
			'fr' => 'des parts sociales',
			'it' => 'parti sociali.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Ein "Indossament" ist ein Übertragungsvermerk auf einem Orderpapier. ',
	'fr' => ' «L\'endossement» est une mention de transfert au dos des titres à ordre. ',
	'it' => 'La girata è una dichiarazione di trasferimento del titolo'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Li hat noch irgendwo zwei verstaubte UBS-Aktien, die sie unbedingt los werden will. Sie kann die Aktien jedoch nicht mehr finden. Li ist der Meinung, dass sie die Aktien für den Verkauf nicht vorweisen muss, da diese ja im Aktienbuch eingetragen sind. Ist ihre Annahme richtig oder falsch? ',
	'fr' => 'Sophie possède des actions de l\'UBS qu\'elle aimerait bien vendre mais malheureusement, elle ne les retrouve plus. Elle pense qu\'elle n\'a pas besoin de les présenter pour les vendre car, elles sont inscrites dans le registre des actions. Vrai ou faux ?',
	'it' => 'Sofia possiede azioni UBS che vorrebbe vendere ma purtroppo non le trova più. Pensa che in fondo non sia necessario presentarle per venderle in quanto sono iscritte nel registro delle azioni, giusto o sbagliato:  '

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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Wenn Carl seine Inhaber-Wertpapiere auf seiner Weltreise verlieren sollte, hat er diese verbrieften Rechte endgültig verloren.',
	'fr' => 'Si Carl venait à perdre ses titres au porteur lors d\'un voyage autour du monde, il perdrait également les droits représentés par ces titres.',
	'it' => 'Se Carlo perdesse i propri titoli al portatore nel corso di un giro attorno al mondo, perderebbe pure i diritti rappresentati da questi titolo:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Bei Inhaberaktien ist der Aktionär grundsätzlich nicht bekannt und somit kennt die AG auch nicht ihre Eigentümer. ',
	'fr' => 'L\'identité d\'un propriétaire d\'une action au porteur n\'est pas connue par l\'entreprise. ',
	'it' => 'L\'identità del proprietario di un\'azione al portatore non è conosciuta dall\'impresa:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Was für eine Art von Wertpapier ist die Namenaktie und wie wird sie übertragen?',
	'fr' => 'Quel type de papier-valeur est une action nominative et comment peut-elle être transmise ?',
	'it' => 'Quale tipo di carta valore e un\'azione nominativa e come può essere trasferita:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' =>array(
			'de' => 'Ein Namenpapier, übertragen durch Übergabe des Wertpapiers',
			'fr' => 'un titre nominatif, transmis par la livraison du papier-valeur',
			'it' => 'titolo nominativo trasferito con fornitura di cartavalore'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Ein Orderpapier, übertragen durch Übergabe des Wertpapiers',
			'fr' => 'un titre à ordre, transmis par la livraison du papier-valeur',
			'it' => 'un titolo all\'ordine, trasferito con la fornitura della cartavalore'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Ein Namenpapier, übertragen durch Indossament und Übergabe des Wertpapiers',
			'fr' => 'un titre nominatif, transmis par l\'endossement et la livraison du papier-valeur',
			'it' => 'un titolo nominativo, trasferito per girata e consegna di cartavalore'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Ein Orderpapier, übertragen durch Indossament und Übergabe des Wertpapiers',
			'fr' => 'un titre à ordre, transmis par l\'endossement et la livraison du papier-valeur',
			'it' => 'un titolo all\'ordine trasmesso per girata e consegna della cartavalore'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Was kann man unternehmen, wenn man ein Wertpapier vermisst?',
	'fr' => 'Que peut-on faire si on ne retrouve pas un titre-valeur ?',
	'it' => 'Cosa si può fare se non si trova più una cartavalore:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' =>array(
			'de' => 'Es für kraftlos erklären lassen und anschliessend Ersatz verlangen',
			'fr' => 'Prononcer l\'annulation du titre-valeur et puis demander un nouveau titre',
			'it' => 'far annullare la cartavalore e chiederne la sostituzione'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' =>array(
			'de' => 'Es spielt keine Rolle, da man immer im Aktienbuch eingetragen ist.',
			'fr' => 'Ne rien faire, car on est toujours inscrit dans le registre des actions.',
			'it' => 'non fare nulla in quanto è iscritta nel registro delle azioni'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Einen Ersatz beim Herausgeber (z.B. AG) beantragen',
			'fr' => 'Demander un nouveau titre-valeur à l\'entreprise (p.e. SA)',
			'it' => 'chiedere un nuovo titolo all\'impresa'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Selbst ein Neues drucken',
			'fr' => 'Imprimer soi-même un nouveau titre-valeur',
			'it' => 'stampare da soli un nuovo titolo'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Bei welcher Art von Aktien, die eine Gesellschaft ausgegeben hat, besteht das Risiko einer "unfreundlichen Übernahme" der Gesellschaft durch einen Dritten?',
	'fr' => 'Avec quels types d\'actions une société prend le risque qu\'un tiers fasse une offre publique d\'achat hostile ?',
	'it' => 'Con quale tipo di azione una società si assume il rischio che un terzo faccia un\'offerta pubblica ostile di acquisto:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' =>array(
			'de' => 'Bei den Namenpapieren',
			'fr' => 'avec des titres-nominatifs',
			'it' => 'con dei titoli nominativi'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Bei den Orderpapieren',
			'fr' => 'avec des titres à ordre',
			'it' => 'con dei titoli all\'ordine'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Bei den Inhaberpapieren',
			'fr' => 'avec des titres au porteur',
			'it' => 'con dei titoli al portatore'
		),
		'correct' => 'on'
	),
	3 =>array(
		'answer' =>array(
			'de' => 'Es gibt keine unfreundlichen Übernahmen.',
			'fr' => 'Il n\'existe pas d\'offre publique d\'achat hostile',
			'it' => 'non esiste offerta ostile di acquisto'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Maria möchte sicher gehen, dass ihre Kassenobligationen nicht verloren gehen bzw. gestohlen werden. Welche Aufbewahrungsform würden Sie vorschlagen?',
	'fr' => 'Marie veut être certaine de ne pas perdre, ou de ne pas se faire voler ses obligations de caisse. Que lui conseillez-vous ? ',
	'it' => 'Maria vuol essere sicura di non perdere o di non farsi rubare le proprie obbligazioni di cassa. Cosa le consigli:'
);

$answertype = 2;		
$answers = array(
	0 =>array(
		'answer' =>array(
			'de' => 'Aufbewahren bei den Bankdokumenten zu Hause',
			'fr' => 'de les conserver à la maison avec les autres documents bancaires',
			'it' => 'di conservarle in casa con gli altri documenti'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Bankschliessfach',
			'fr' => 'de les placer dans une consigne à la banque',
			'it' => 'di depositarle in una cassetta di sicurezza in banca'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' =>array(
			'de' => 'Unter der Matratze',
			'fr' => 'de les mettre sous son matelas',
			'it' => 'di metterle sotto il materasso'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Im SBB Schliessfach',
			'fr' => 'de les déposer dans un casier aux CFF',
			'it' => 'di depositarle in un armadietto in stazione'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Ein Wertpapier ist ein "verbrieftes Recht", d.h. eine Urkunde mit der ein Recht so verknüpft ist, dass es ohne die Urkunde weder geltend gemacht, noch auf einen Dritten übertragen werden kann.',
	'fr' => 'Un papier-valeur est un droit représenté par des titres. C\'est-à-dire, un certificat qui peut être transmis à un tiers. ',
	'it' => 'Una cartavalore è un diritto rappresentato da un titolo. Si tratta di un certificato che può essere trasmesso a terzi:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);


$question = array(
	'de' => 'Mario behauptet, dass seine Moped-Quittung ein Wertpapier ist.',
	'fr' => 'Mario pense que la quittance pour sa moto est un papier-valeur. ',
	'it' => 'Mario pensa che la ricevuta per la sua motocicletta sia una cartavalore:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);

$question = array(
	'de' => 'Nina ist der Meinung, dass ihre Fussballbillette für die UEFA-Weltmeisterschaft ein Wertpapier ist.',
	'fr' => 'Nina pense que son billet pour le match de football du championnat d\'Europe est un papier-valeur. ',
	'it' => 'Nina pensa che il suo biglietto d\'ingresso per la partita di calcio del campionato d\'Europa sia una cartavalore:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' =>array(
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][12]);
;
?>