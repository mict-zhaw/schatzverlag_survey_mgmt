<?php

$question = array(
	'de' => 'Bruno bewohnt für ein Jahr ein Zimmer bei seinem Onkel. Was für ein Vertrag liegt vor, wenn Bruno für das Zimmer nichts bezahlen muss?',
	'fr' => 'Bruno habite chez son oncle pendant une année. Quel est le type de contrat passé si Bruno ne doit pas payer pour sa chambre?',
	'it' => 'Bruno vive gratuitamente da un anno presso suo zio; di quale contratto si tratta se non paga alcuna pigione?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' =>array(
			'de' => 'Darlehensvertrag',
			'fr' => 'Prêt de consommation',
			'it' => 'prestito al consumo'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Pachtvertrag',
			'fr' => 'Bail à ferme',
			'it' => 'contratto d\'affitto'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Gebrauchsleihevertrag',
			'fr' => 'Contrat de prêt',
			'it' => 'prestito'
		),
		'correct' => 'on'
	),
	3 =>array(
		'answer' => array(
			'de' => 'Mietvertrag',
			'fr' => 'Bail à loyer',
			'it' => 'contratto di locazione'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Peter kündigt dem Ehepaar Sahli die gemietete Wohnung, die dieses mit ihren zwei Kindern bewohnt, auf Ende September. Wie muss Peter vorgehen, damit die Kündigung rechtlich in Ordnung ist?',
	'fr' => 'Peter résilie le contrat de bail d\'un appartement du couple Sahli pour la fin du mois de septembre. Comment doit-il procéder pour que la résiliation soit juridiquement valide ?',
	'it' => 'Piero scioglie il contratto di locazione della famiglia Rossi per la fine del mese di settembre; affinché sia giuridicamente valida la disdetta, quali caratteristiche deve possedere: '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Er kündigt auf einem vom Kanton genehmigten Formular und schickt dies Herrn Sahli per Post.',
			'fr' => 'Il annonce la résiliation dans un formulaire approuvé par la canton qu\'il envoie à Monsieur Sahli.',
			'it' => 'redige la disdetta sul formulario cantonale e la invia al Signor Rossi'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Er kündigt auf einem vom Kanton genehmigten Formular und übergibt dieses Herrn und Frau Sahli je einzeln persönlich.',
			'fr' => 'Il annonce la résiliation dans un formulaire approuvé par le canton et le donne àchacun des épouxSahlipersonnelement.',			
'it' => 'redige la disdetta sul formulario cantonale e la invia separatamente a entrambi i coniugi Rossi'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Er kündigt auf einem vom Kanton genehmigten Formular und sendet dieses per Einschreibebrief an Herrn und Frau Sahli.',
			'fr' => 'Il annonce la résiliation dans un formulaire approuvé par le canton et l\'envoie en lettre recommandée à chacun des époux Sahli.',
			'it' => 'redige la disdetta sul formulario cantonale e la invia a entrambi i coniugi con lettera raccomandata' 
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Er schickt einen eingeschriebenen Brief an die Eheleute Sahli.',
			'fr' => 'Il envoie une lettre recommandée au couple Sahli',
			'it' => 'invia una raccomandata ai coniugi Rossi'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Wie lange beträgt die Kündigungsfrist für ein möbliertes Zimmer auf Ende eines Monats?',
	'fr' => 'Quel est le délai de préavis pour une chambre meublée, qui doit être rendue à la fin d\'un mois ?',
	'it' => 'Quale termine di disdetta è previsto per lasciare una camera ammobiliata entro fine mese:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => '1 Monat',
			'fr' => '1 mois',
			'it' => '1 mese'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => '2 Wochen',
			'fr' => '2 semaines',
			'it' => '2 settimane'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' => '3 Monate',
			'fr' => '3 mois',
			'it' => '3 mesi'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => '1 Woche',
			'fr' => '1 semaine',
			'it' => '1 settimana'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Wohin kann man sich bei Fragen und Unklarheiten von Mietzinsen wenden?',
	'fr' => 'Où peut-on poser des questions au sujet du loyer ?',
	'it' => 'Dove si possono fare domande e chiedere spiegazioni in materia di locazione:'
);
	
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'An den Wohnungseigentümer',
			'fr' => 'Auprès du propriétaire',
			'it' => 'al proprietario'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'An die Mieter- und Hauseigentümerverbände sowie an die Schlichtungsstelle',
			'fr' => 'Auprès des locataires et des associations de propriétaires fonciers',
			'it' => 'alle associazioni degli inquilini e dei proprietari immobiliari'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' =>array(
			'de' => 'An ein Immobilienbüro',
			'fr' => 'Auprès d\'une agence immobilière',
			'it' => 'a un\'agenzia immobiliare'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'An die Gemeinde. ',
			'fr' => 'Auprès de la commune',
			'it' => 'al Municipio'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Biancas Wohnung ist schon älter und die Dichtungen (ca. Fr. 145.-) an den Fenstern müssten ersetzt werden. Sie meldet sich beim Vermieter und bittet um Ersatz. Dieser erklärt ihr, dass sie sich selber darum kümmern muss. Richtig oder falsch? ',
	'fr' => 'L\'appartement de Bianca est vieux et les joints des fenêtres doivent être remplacés (environ Fr. 145.-). Elle en avise le propriétaire et le prie de bien vouloir les changer. Ce dernier lui annonce qu\'elle doit s\'en charger elle-même. Vrai ou faux ?',
	'it' => 'L\'appartamento di Bianca è vetusto e le guarnizioni delle finestre devono essere sostituite. Bianca si rivolge al proprietario pregandolo di intervenire. Questi la informa che sarà lei a doverne pagare le spese. Giusto o sbagliato:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Vera mietet eine 1-Zimmer-Wohnung im Hause ihrer Tante. Sie benützt die Wohnung nur während der Woche. Am Wochenende ist sie meistens unterwegs. Sie ist nun der Meinung, dass sie nur für 5 Tage Mietzins zahlen muss.',
	'fr' => 'Vera loue un appartement d\'une pièce dans la maison de sa tante. Elle utilise l\'appartement uniquement pendant la semaine. Le weekend elle est la plupart du temps en vadrouille. Elle pense qu\'elle doit payer le loyer que pour 5 jours.',
	'it' => 'Vera affitta un monolocale in una casa di sua zia ma lo utilizza solo durante la settimana in quanto sabato e domenica è sempre in viaggio. Pensa di dover pagare la pigione solo per 5 giorni la settimana:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Hanna liebt ihre Katze über alles. Ihr neuer Vermieter kann ihr jedoch das Halten von Kleintieren in der Wohnung verbieten.',
	'fr' => 'Hanna aime son chat plus que tout. Le nouveau propriétaire de l\'appartement peut décider d\'interdire les animaux de compagnie.',
	'it' => 'Anna ama il suo gatto più di ogni altra cosa. Il nuovo proprietario del suo appartamento può impedirle di tenere il gatto:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'giusto'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Ein befristetes Mietverhältnis liegt vor, wenn es ohne Kündigung mit Ablauf der vereinbarten Dauer endigen soll. Die übrigen Mietverhältnisse gelten als unbefristet. ',
	'fr' => 'On parle d\'une location temporaire lorsque un contrat arrive à son terme et qu\'il n\'y a pas besoin de le résilier après la période convenue.',
	'it' => 'Si parla di locazione a tempo determinato quando il contratto, giunto a termine,  si estingue senza disdetta:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Die paritätisch zusammengesetzte Schlichtungsbehörde ist nur Beratungsstelle in Mietfragen.',
	'fr' => 'La commission paritaire de l\'autorité de conciliation est seulement un poste de consultation pour les questions des locataires',
	'it' => 'L\'ufficio di conciliazione in materia di locazione è a disposizione dei soli inquilini per informazioni sulla locazione:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Was braucht es für eine Mietzinserhöhung?',
	'fr' => 'Que faut-il pour pouvoir augmenter un loyer?',
	'it' => 'Come bisogna procedere per poter aumentare la pigione:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'ein vom Kanton genehmigtes Formular',
			'fr' => 'une forme approuvéee par le canton',
			'it' => 'bisogna farlo su un formulario approvato dal Cantone'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'eine gute Erklärung',
			'fr' => 'une bonne explication',
			'it' => 'con una buona motivazione'
		),
	),
	2 =>array(
		'answer' =>array(
			'de' => 'einen eingeschriebenen Brief',
			'fr' => 'une lettre recommandée',
			'it' => 'con una lettera raccomandata'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'eine gute Wirtschaftslage',
			'fr' => 'une bonne situation économique',
			'it' => 'con una buona situazione economica'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Der Abschluss eines Mietvertrages bedarf keiner besonderen Form. Hingegen muss eine Kündigung sowohl vom Mieter als auch vom Vermieter schriftlich erfolgen.',
	'fr' => 'La conclusion d\'un contrat de bail ne nécessite aucune forme particulière. En revanche, la résiliation du contrat d\'un locataire ainsi que celle du propriétaire doit être faite par écrit.',
	'it' => 'Per concludere un contatto di locazione non serve alcuna forma speciale; al contrario, per scioglierlo, entrambe le parti lo devono comunicarlo con forma scritta:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Kann ein Mieter während der vertraglichen Kündigungsfrist vorzeitig ausziehen, ohne weiter den Mietzins zu zahlen?',
	'fr' => 'Est-ce qu\'un locataire peut déménager pendant la période de préavis sans payer son loyer?',
	'it' => 'È possibile che un inquilino traslochi durante il periodo di disdetta e non paghi più la pigione:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Nein, er darf nicht ausziehen.',
			'fr' => 'Non, il ne peut pas déménager.',
			'it' => 'no, non può traslocare'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Er darf nur ausziehen, wenn beide Parteien einverstanden sind.',
			'fr' => 'Il peut déménager uniquement si les deux parties sont d\'accord.',
			'it' => 'può traslocare solo se le due parti sono d\'accordo'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Ja, sofern er einen zahlungskräftigen Mieter stellen kann.',
			'fr' => 'Oui, s\'il peut présenter un locataire solvable.',
			'it' => 'può se presenta un subentrante solvibile'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Nein, er muss die Kündigungsfrist abwarten.',
			'fr' => 'Non, il doit attendre la période de préavis.',
			'it' => 'no, deve attendere il termine di disdetta'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Wie muss eine Mietzinserhöhung erfolgen?',
	'fr' => 'Comment doit s\'effectuer une augmentation de loyer?',
	'it' => 'Come si deve procedere per ottenere un aumento della pigione:' 
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Begründet, auf einem vom Kanton genehmigten Formular, mind. 10 Tage vor Beginn der Kündigungsfrist im Besitz des Mieters',
			'fr' => 'Par un formulaire approuvé par le canton. Le formulaire doit être en possession du locataire au moins 10 jours avant le début du délai de préavis.',
			'it' => 'per mezzo di un formulario approvato dal Cantone che deve essere in possesso del conduttore almeno 10 giorni prima dell\'inizio del periodo di disdetta'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Angemessen, rechtzeitig kommuniziert',
			'fr' => 'Raisonnable, communiqué en temps utile',
			'it' => 'aumento ragionevole, trasmesso in tempo utile'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Angemessen, auf einem vom Kanton genehmigten Formular, mind. 20 Tage vor Beginn der Kündigungsfrist im Besitz des Mieters',
			'fr' => 'Raisonnable, dans un formulaire approuvé par le canton. Le formulaire doit être en possession du locataire au moins 20 jours avant le début du délai de préavis.',
			'it' => 'aumento adeguato, comunicato col formulario del Cantone. Deve giungere al conduttore almeno 20 giorni prima dell\'inizio del periodo di disdetta'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Begründet, auf einem vom Kanton genehmigten Formular, rechtzeitig kommuniziert ',
			'fr' => 'Par un formulaire approuvé par le canton',
			'it' => ' trasmettere la richiesta per mezzo del formulario approvato dal Cantone'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Familie Huber will, wie vertraglich vereinbart, auf den 1. April die Wohnung beziehen. Wegen eines Wasserschadens ist der Einzug jedoch erst im Mai möglich. Was kann Familie Huber tun?',
	'fr' => 'La famille Huber veut (comme mentionnédans le contrat) s\'installer dans l\'appartement pour le 1er avril. Suite à un dégât des eaux, le déménagement n\'est possible qu\'à partir du 1er mai. Que peut faire la famille Huber?',
	'it' => 'La famiglia Monti intende prendere possesso dell\'appartamento, come da contratto, il 1° aprile. In seguito a un danno d\'acqua però il trasloco non è possibile e l\'entrata deve essere posticipata al 1° maggio; cosa può fare la famiglia Monti:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Vom Vertrag zurücktreten und Schadenersatz geltend machen',
			'fr' => 'Résilier le contrat et réclamer des indemnités',
			'it' => 'rinunciare al contratto ed esigere i danni'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Die Miete für den April nicht bezahlen',
			'fr' => 'Ne pas payer le loyer pour le mois d\'avril',
			'it' => 'non pagare la pigione per il mese di aprile'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Den Vermieter einklagen',
			'fr' => 'Faire valoir son droit auprès du propriétaire',
			'it' => 'far valere i propri diritti verso il locatore'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Nur vom Vertrag zurücktreten',
			'fr' => 'Résilier uniquement le contrat',
			'it' => 'sciogliere unicamente il contratto'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'In Marlies Mietwohnung gab es einen Rohrbruch. Sie muss nun für 21 Tage in ein Hotel umsiedeln. Was kann sie vom Vermieter verlangen?',
	'fr' => 'Dans l\'appartement loué de Maryline, il y a une rupture de canalisation. Cet incident la contraint à s\'installer dans un hôtel pendant 21 jours. Que peut-elle réclamer au propriétaire ?',
	'it' => 'Nell\'appartamento affittato da Marina c\'è stato una danno alle canalizzazioni; Marina deve spostarsi per 21 giorni in albergo; cosa può esigere dal proprietario:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Beseitigung des Mangels, angemessene Herabsetzung des Mietzinses, Schadenersatz (falls Vermieter Verschulden trifft). Auch kann sie androhen, bei Nichtbehebung des Mangels den Mietzins zu hinterlegen.',
			'fr' => 'Une réparation des dommages, une réduction adéquate du loyer, des indemnités (si le locataire est en faute). En cas de non-réparation, elle peut aussi menacer de déposer le loyer.',
			'it' => 'una riparazione del danno, una riduzione adeguata della pigione (se il locatore ha torto) . Nel caso in cui non avvenga alcuna riparazione può minacciare il deposito della pigione'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Sie kann androhen, bei Nichtbehebung des Mangels den Mietzins zu hinterlegen. Zudem kann sie Beseitigung des Mangels und angemessene Herabsetzung des Mietzinses verlangen.',
			'fr' =>'En cas de non-réparation, elle peux menacer de déposer le loyer. En outre, elle peut exiger la réparation des dommages et une réduction du loyer.',
			'it' => 'se il danno non viene riparato può minacciare di depositare la pigione, può reclamare la riparazione ed esigere una riduzione della pigione'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Schadenersatz, Beseitigung des Mangels, angemessene Herabsetzung des Mietzinses. Auch kann sie androhen, bei Nichtbehebung des Mangels den Mietzins zu hinterlegen.',
			'fr' => 'Des indemnités, une réparation des dommages, une réduction adéquate du loyer. En cas de non-réparation elle peut aussi menacer de déposer le loyer.',
			'it' => 'un\'indennità, la riparazione del danno e una riduzione adeguata della pigione'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Schadenersatz, Beseitigung des Mangels, fristlose Kündigung',
			'fr' => 'Des indemnités, une réparation des dommages, une résiliation du contrat.',
			'it' => 'delle indennità, la riparazione del danno e lo scioglimento del contratto'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Gegen eine Mietzinserhöhung kann sich der Mieter folgendermassen wehren:',
	'fr' => 'Contre une augmentation de loyer, le locataire peut se défendre comme suit : ',
	'it' => 'Contro un aumento della pigione il conduttore si può difendersi:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Binnen 20 Tagen bei der Schlichtungsbehörde Einsprache erheben und den Mietzins wegen Missbräuchlichkeit anfechten',
			'fr' => 'Dans les 20 jours faire un recours auprès de l\'autorité de conciliation et contester l\'augmentation du loyer comme étant un abus',
			'it' => 'rivolgendosi all\'ufficio di conciliazione entro 20 giorni contestando l\'aumento abusivo'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Den Mietzins wegen Missbräuchlichkeit bei der Schlichtungsstelle anfechten',
			'fr' => 'Contester l\'abus de l\'augmentation du loyer devant le bureau de conciliation',
			'it' => 'contestare l\'abuso dell\'aumento presso l\'ufficio di conciliazione'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Binnen 30 Tagen bei der Schlichtungsbehörde Einsprache erheben und den Mietzins wegen Missbräuchlichkeit anfechten',
			'fr' => 'Dans les 30 jours, faire une recours auprès de l\'autorité de conciliation et contester l\'augmentation du loyer comme étant un abus',
			'it' => 'entro 30 giorni deve ricorrere all\'ufficio di conciliazione contestando l\'aumento come abusivo'
		),
		'correct' => 'on'
	),
	3 =>array(
		'answer' => array(
			'de' => 'Binnen 20 Tagen bei der Schlichtungsbehörde Einsprache erheben und ein Schlichtungsgespräch fordern',
			'fr' => 'Dans les 20 jours faire un recours auprès de l\'autorité de conciliation et demander un entretien',
			'it' => 'ricorrere entro 20 giorni presso l\'ufficio di conciliazione chiedendo un incontro'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Wann kann der Vermieter eine Untermiete verbieten?',
	'fr' => 'Quand est-ce que le propriétaire peut interdire une sous-location ?',
	'it' => 'Quando un proprietario può impedire una sublocazione:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Gar nicht',
			'fr' => 'Jamais',
			'it' => 'mai,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Wenn dem Vermieter aufgrund der Untermiete wesentliche Nachteile entstehen.',
			'fr' => 'Lorsque le propriétaire constate des désavantages majeurs en raison de la sous-location.',
			'it' => 'quando il proprietario constata maggiori svantaggi derivanti dalla sublocazione'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Wenn der Vermieter aufgrund der Untermiete mit gewissen Nachteilen zu rechnen hat.',
			'fr' => 'Lorsque le propriétaire craint des désavantages en raison de la sous-location.',
			'it' => 'quando il proprietario teme degli svantaggi derivanti dalla sublocazione'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Wenn der Mieter dem Vermieter nicht vertrauenswürdig vorkommt.',
			'fr' => 'Lorsque le propriétaire ne fait pas confiance au locataire.',
			'it' => 'quando il proprietario non ha fiducia nel conduttore'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Wann muss die Kündigung bei einem unbefristeten Wohnungsmietverhältnis gemäss Gesetz beim Vermieter eintreffen?',
	'fr' =>'A quel moment la demande de résiliation du locataire doit parvenir au propriétaire ?',
	'it' => 'Quando deve giungere al proprietario una domanda di disdetta:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Am letzten Werktag des Monats vor Beginn der Kündigungsfrist.',
			'fr' => 'La résiliation doit parvenir au propriétaire le dernier jour ouvrable du mois avant la période de préavis.',
			'it' => 'la disdetta deve giungere al proprietario l\'ultimo giorno lavorativo del mese che precede il termine di disdetta'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Am letzten Tag des Monats, auf den gekündigt werden will.',
			'fr' => 'La résiliation doit parvenir au propriétaire le dernier jour du mois.',
			'it' => 'la disdetta deve giungere al proprietario l\'ultimo giorno del mese'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Marco ist Maler und kündigt ausserterminlich seine Geschäftsräume. Der Vermieter bemerkt säuerlich, dass er dennoch bis zum Ablauf der vertraglichen Kündigungsfrist für den Mietzins aufkommen muss.',
	'fr' => 'Marco est un peintre et annonce la résiliation de ses locaux en dehors des délais. Le locataire lui fait remarquer qu\'il doit encore payer le loyer jusqu\'au délai fixé. ',
	'it' => 'Marco, imbianchino, annuncia la disdetta dai locali al di fuori dei termini. Il locatore gli segnala che dovrà pagare la pigione fino alla fine del contratto: '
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Jim kündigt seine Wohnung fristgerecht auf Ende Mai, indem er ein E-Mail an den Vermieter schickt. Ist dieses Vorgehen richtig oder falsch? ',
	'fr' => 'Jim résilie le bail de son appartement pour la fin du mois de mai dans le délai prévu par le contrat. Pour en informer le propriétaire, il lui envoie un e-mail. Est-ce que la procédure est juste ou fausse ?',
	'it' => 'Giovanni chiede lo scioglimento del suo contratto alla scadenza regolare, rispettando i termini di disdetta. Lo fa inviando una e mail al proprietario. La procedura è giusta o sbagliata:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' =>'juste',
			'it' => 'giusta'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'sbagliata'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => '5 Studenten mieten zusammen ein geräumiges Haus. Im Winter fällt die Heizung für mehrere Wochen aus. Student Remo verlangt nun die Reduktion des Mietzinses bis zur Behebung des Mangels. Richtig oder falsch? ',
	'fr' => '5 étudiants louent une maison spacieuse. En hiver, le chauffage tombe en panne durant plusieurs semaines. Remo exige une réduction du loyer jusqu\'à ce que le chauffage soit réparé. Vrai ou faux?',
	'it' => '5 studenti affittano una casa spaziosa. Durante l\'inverno il riscaldamento non funziona per parecchio tempo. Remo esige una riduzione della pigione per il tempo in cui il riscaldamento era in panne:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);

$question = array(
	'de' => 'Ein Mietzins gilt grundsätzlich als "missbräuchlich", wenn der Vermieter damit einen übersetzten Ertrag erzielt, oder wenn er auf einem offensichtlich übersetzten Kaufpreis beruht. Auch ein "orts- oder quartierüblicher" Mietzins kann missbräuchlich sein. Richtig oder falsch?',
	'fr' => 'Un loyer est considéré comme «abusif» lorsque le propriétaire en retire un gain ou fixe un prix de vente inapproprié. Aussi un loyer usuel dans la localité ou le quartier peut être abusif. Vrai ou faux ?',
	'it' => 'Una pigione è considerata "abusiva" quando il proprietario ne ottiene un guadagno troppo alto o si basa su un valore d\'acquisto esagerato. Così come una pigione in uso nel quartiere può essere ritenuta abusiva. Giusto o sbagliato:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][6]);
?>