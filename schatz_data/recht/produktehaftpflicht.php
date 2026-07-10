<?php
$question = array(
	'de' => 'Bei welchem dieser Beispiele handelt es sich nicht um ein Produkt im Sinne des Produktehaftpflichtgesetzes (PrHg Art.3)?',
	'fr' => 'Qu\'est-ce qui n\'est pas un produit au sens de la loi sur la responsabilité du fait des produits (LRFP)?',
	'it' => 'In quale di questi esempi non si tratta di un prodotto nel senso della legge sulla responsabilità da prodotto (art. 3):'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Strom, der vom Elektrizitätswerk geliefert wird',
			'fr' => 'l\'électricité fournie par la centrale électrique',
			'it' => 'elettricità, erogata dalla centrale elettrica'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ein Handy, das beim Fachhändler gekauft wurde',
			'fr' => 'un téléphone portable acheté dans un magasin spécialisé',
			'it' => ' telefonino comprato in un negozio specializzato'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ein Wohnhaus',
			'fr' => 'une maison d\'habitation',
			'it' => 'casa d\'abitazione'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Ein Computerprogramm',
			'fr' => 'une programme d\'ordinateur',
			'it' => 'software per computer '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);

$question = array(
	'de' => 'Bei wem handelt es sich nicht um einen Hersteller im Sinne des Produktehaftpflichtgesetzes (vgl. PrHG Art. 2)?',
	'fr' => 'Qui est un producteur au sens la loi sur la responsabilité du fait des produits (LRFP)?',
	'it' => 'In quali di questi esempi non si tratta di un produttore nel senso della legge sulla responsabilità da prodotto (confronta art. 2):'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Bei der Unternehmung, welche die Autoreifen für ein Auto liefert',
			'fr' => 'l\'entreprise qui fournit des pneus pour une voiture',
			'it' => ' ditta che fornisce pneumatici per auto'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Bei der Unternehmung "HotPen", die Kugelschreiber in China kauft und mit Ihrer Marke "HotPen" versieht',
			'fr' => 'l\'entreprise "HotPen" qui achète des stylos en Chine et écrit "HotPen" dessus',
			'it' => 'la ditta \'HotPen\', che compra penne in Cina e le etichetta con la scritta "HotPen"'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Bei der Importeurin, welche Spielzeuge aus China eingeführt hat, aber nicht mehr weiss, von welcher Firma sie diese gekauft hat',
			'fr' => 'l\'entreprise qui importe des jouets de Chine qui ne sait plus chez qui elle les a acheté',
			'it' => 'ditta che ha importato giocattoli dalla Cina ma non sa più da quale ditta'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Bei dem Unternehmen, welches eine grosse Anzahl Skis wegen Fehlerhaftigkeit vernichten wollte und dem die Skis vom Firmengelände gestohlen wurden, bevor es dies tun konnte',
			'fr' => 'l\'entreprise qui voulait détruire un grand nombres de skis défectueux mais dont les skis ont été volé dans l\'enceinte de l\'entreprise',
			'it' => ' ditta che voleva distruggere una partita di sci per difetti di produzione, sci che però sono stati rubati prima di averlo potuto fare'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);

$question = array(
	'de' => 'Herr Huber ist ein passionierter Bastler und stellt vor seiner Garage eine Seifenkiste her. Als Huber abwesend ist, sieht sein Nachbar Mettler das Gefährt und will es ausprobieren. Weil auf der Fahrt die Achse bricht, stürzt Mettler in einen Graben und bricht sich das Bein. Muss Huber nun dem Mettler die Arztkosten erstatten (PrHG Art. 5)?',
	'fr' => 'M. Huber est bricoleur. Devant son garage, il a entreposé un véhicule de sa fabrication. En son absence, son voisin Clerc voit l\'engin et veut l\'essayer. Un axe se rompt pendant la course et Clerc se casse une jambe en finissant dans un fossé. Huber doit-il les frais médicaux à Clerc (art. 5 LRFP)?',
	'it' => 'Il signor Bianchi è un accanito appassionato di fai da te e costruisce un\'automobile in legno a quattro ruote senza motore. In un momento di assenza del signor Bianchi il suo vicino vede la macchina e vuole provarla. Durante la corsa si svita un asse ed il vicino si rompe una gamba cadendo. Il signor Bianchi è tenuto ora a risarcire i costi medici del suo vicino per l\'accaduto (art. 5):'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ja, weil er das Produkt selber hergestellt hat.',
			'fr' => 'oui, car il a produit l\'appareil',
			'it' => 'sì, perché ha costruito da se la macchina con le proprie mani. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Nein,weil er das Produkt nicht in den Verkehr gebracht hat. Er wollte die Seifenkiste nur für sich alleine gebrauchen und hat Mettler diese nicht verkauft.',
			'fr' => 'non, car il n\'a pas distribué l\'engin. Il voulait lui-même utiliser l\'engin et ne l\'avait pas vendue à Clerc',
			'it' => 'no, perché non ha messo in circolazione il prodotto (la macchina). Bianchi voleva usare la macchina solo per se stesso e non l\'ha venduta al vicino. '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Ja. weil er die Seifenkiste hätte verstecken müssen, damit Mettler sie nicht einfach wegnehmen kann.',
			'fr' => 'oui, car il aurait dû cacher l\'engin, afin que Clerc ne puisse le trouver',
			'it' => 'sì, perché avrebbe dovuto nascondere la macchina alla vista di estranei '
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Nein, weil er nicht wusste, dass die Seifenkiste einen Fehler hat.',
			'fr' => 'non, car il ne savait pas que l\'axe était défectueux',
			'it' => 'no, perché non sapeva che la macchina fosse difettosa '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);

$question = array(
	'de' => 'Herr Meier hat 2010 einen Skiunfall (Beinbruch) erlitten, der auf eine fehlerhafte Bindung des ihm bekannten Herstellers zurückzuführen ist. Wann verjähren seine Ansprüche gegenüber dem Hersteller (PrHG Art. 9)?',
	'fr' => 'En 2010, M. Müller a eu un accident de ski causé par une fixation défectueuse. Quand ses prétentions contre le fabricant se prescrivent-elles?',
	'it' => 'Il signor Rossi ha avuto un incidente di sci nel 2010 (frattura di una gamba) conseguenza di un attacco difettoso di un conosciuto produttore. Quando decadono (o vanno in prescrizione) le sue pretese verso il produttore (art. 9):'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Nach 1 Monat',
			'fr' => 'après 1 mois',
			'it' => 'Dopo 1 mese'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Nach 3 Jahren',
			'fr' => 'après 3 ans',
			'it' => 'dopo 3 anni'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Nach 15 Jahren',
			'fr' => 'après 15 ans',
			'it' => 'dopo 15 anni'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Nach 10 Jahren',
			'fr' => 'après 10 ans',
			'it' => 'dopo 10 anni'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);

$question = array(
	'de' => 'Frau Müller hat 2004 einen Skiunfall, indem sie mit einer anderen Skifahrerin zusammenstösst. Sie gibt sich selber die Schuld am Unfall, weil sie vermutet, zu schnell unterwegs gewesen zu sein. Erst nach acht Jahren, also 2012, erfährt sie, dass der Bindungshersteller in diesem Jahr viele fehlerhafte Bindungen in Verkehr gebracht hat und ihr Unfall vermutlich auf die fehlerhafte Bindung zurückzuführen ist. Sind ihre Ansprüche gegenüber dem Hersteller verjährt?',
	'fr' => 'En 2004, Mme Müller a un accident de ski et a percuté une autre skieuse. Elle se donne elle-même la faute, car elle estime avoir été trop rapide. Huit ans après, donc en 2012, elle apprend qu\'un fabricant de fixation a mis en circulation des fixations défectueuses et que l\'accident était probablement dû à ce défaut. Ses prétentions vis-à-vis du producteur sont-elles prescrites?',
	'it' => 'Il signor Tomba  ha causato un incidente di sci nel 2004 sbattendo contro un altro sciatore. Si assume la colpa perché convinto di essere andato troppo veloce. Solo dopo otto anni, cioè nel 2012, viene a sapere che il produttore degli attacchi, proprio in quell\'anno ha prodotto molti attacchi difettosi e che il suo incidente probabilmente è stato causato proprio da uno di questi attacchi difettosi. Le pretese del signor Tomba verso il produttore sono decadute (prescritte):'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ja, weil PrHG Art. 9 eine Verjährungsfrist von 3 Jahren vorsieht.',
			'fr' => 'Oui, parce que l\'art. 9 LRFP prévoit un délai de prescription de 3 ans',
			'it' => 'sì, perché l\'art. 9 della legge sulla responsabilità da prodotto prevede la prescrizione dopo tre anni'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Nein, weil Frau Müller erst jetzt Kenntnis vom Fehler der Herstellers bekommen hat, sind ihre Ansprüche noch nicht verjährt, sondern erst 2015 (PrGH Art. 9).',
			'fr' => 'Non. Puisque Mme Müller vient seulement de prendre connaissance du défaut, ses prétentions ne se prescrivent pas en 2012 mais en 2015 (art. 9 LRFP)',
			'it' => 'no, perché il signor Tomba, venendo solamente ora a conoscenza del difetto del produttore, le sue pretese non sono ancora andate in prescrizione. Lo saranno solamente nel 2015 (art. 9 )'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Frau Müller kann keine Ansprüche mehr geltend machen. Sie hätte früher reagieren müssen.',
			'fr' => 'Mme Mèller ne peut plus faire valoir de prétentions, elle aurait dû agir plus vite.',
			'it' => 'il signor Tomba non può più rivendicare alcuna pretesa, avrebbe dovuto reagire prima'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Warum soll sie Ansprüche geltend machen? Sie hat vor dem Gericht keine Chance auf Ansprüche.',
			'fr' => 'Pourquoi ferait-elle valoir des prétentions? Devant un tribunal est serait sans la moindre chance',
			'it' => 'perché dovrebbe far valere delle pretese quando, davanti a un tribunale, non avrebbe possibilità di vincere.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);



$question = array(
	'de' => 'Die Haftung nach dem Produktehaftpflichtgesetz kann durch Vereinbarung beschränkt werden. Richtig oder falsch?',
	'fr' => 'Selon la Loi sur la responsabilité du fait des produits, la responsabilité peut être limitée par convention. Juste ou faux ?',
	'it' => 'La legge sulla responsabilità per danni da prodotto può essere limitata con un accordo.  Giusto o sbagliato?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'Juste',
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);


$question = array(
	'de' => 'Welche Aussage zur Produktehaftung ist falsch?',
	'fr' => 'Laquelle des affirmations concernant la responsabilité du fait des produits est-elle fausse?',
	'it' => 'Quale asserzione sulla responsabilità per danni da prodotto è sbagliata?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Als Produktehaftung bezeichnet man das Einstehenmüssen des Herstellers für Schäden, die aus dem Gebrauch eines in Verkehr gebrachten fehlerhaften Produktes entstehen.',
			'fr' => 'La responsabilité du fait des produits se définit par le fait que le producteur doit répondre des dommages résultant d\'un produit défectueux mis en circulation.',
			'it' => 'La legge prevede che il produttore deve rispondere per danni subiti dal prodotto messo in circolazione.'
		),
	    ),
	1 => array(
		'answer' => array(
			'de' => 'Der Hersteller haftet nicht für den Schaden am fehlerhaften Produkt.',
			'fr' => 'Le producteur ne répond pas du dommage causé au produit défectueux.',
			'it' => 'Il produttore non risponde per danni di un prodotto difettoso.'
		),
		),
	2 => array(
		'answer' => array(
			'de' => 'Das Wesen der Produktehaftung besteht in einer verschuldensunabhängigen Kausalhaftung.',
			'fr' => 'La responsabilité du fait des produits dérive d\'une responsabilité causale indépendante de la faute.',
			'it' => 'Il carattere di una responsabilità da prodotto consiste in una rigorosa responsabilità oggettiva.'
		),
	    ),
	3 => array(
		'answer' => array(
			'de' => 'Das Produktehaftpflichtgesetz kennt keinen Selbstbehalt.',
			'fr' => 'La Loi sur la responsabilité du fait des produits ne connaît pas de franchise.',
			'it' => 'La legge sulla responsabilità per danni da prodotto non prevede eccezioni.'
		),
		'correct' => 'on'
	    )
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][14]);




?>