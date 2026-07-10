<?php
$question = array(
	'de' => 'Welches sind die Vertragsparteien im Werkvertrag?',
	'fr' => 'Quelles sont les parties dans un contrat d\'entreprise?',
	'it' => 'Quali sono le parti in un contratto d\'appalto:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Käufer und Verkäufer eines Hauses',
			'fr' => 'acheteur et vendeur d\'une maison',
			'it' => 'acquirente e venditore di una casa'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Besteller und Unternehmer',
			'fr' => 'le maître et l\'entrepreneur',
			'it' => 'cliente e imprenditore'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Händler und Kaufhaus',
			'fr' => 'marchant et distributeur',
			'it' => 'commerciante e distributore'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Gesuchssteller und Amtsbüro',
			'fr' => 'requérant et office',
			'it' => 'richiedente di lavoro e ufficio cantonale'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Im Werkvertrag gelten Garantieverpflichtungen auf geleistete Arbeit und auf das verwendete Material.',
	'fr' => 'Dans le contrat d\'entreprise, il y a une garantie pour le travail fourni et pour le matériel utilisé.',
	'it' => 'Nel contratto d\'appalto esiste garanzia per il lavoro prestato e il materiale utilizzato'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Bei welchem Beispiel sprechen wir von einem Werkvertrag?',
	'fr' => 'Dans quel exemple parle-t-on d\'un contrat d\'entreprise?',
	'it' => 'In quale, tra i seguenti esempi, si parla di contratto d\'appalto:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Max erwirbt einen Klavierflügel.',
			'fr' => 'Max achète un piano à queue',
			'it' => 'Max acquista un piano a coda'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Max bewirbt sich um eine Stelle in einer Klavierfabrik.',
			'fr' => 'Max postule pour un travail dans une production de pianos',
			'it' => 'Max postula un posto di lavoro in una fabbrica di pianoforti'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Max nimmt Musikstunden.',
			'fr' => 'Max prend des lessons de musique',
			'it' => 'Max prende lezioni di musica'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ein Klavierflügel wird repariert.',
			'fr' => 'On répare un piano à queue',
			'it' => 'si ripara un piano a coda'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Ihre PC-Anlage mit diversen Zusatzgeräten läuft nicht mehr. Sie bringen diese zur Reparatur ins Fachgeschäft. Der PC-Händler schickt Ihnen per eingeschriebener Post einen Kostenvoranschlag von "ca. Fr. 1200.-", dem Sie zustimmen. Beim Abholen der Anlage präsentiert der Händler Ihnen jedoch eine Rechnung von Fr. 1300.-. Müssen Sie diesen Aufpreis bezahlen?',
	'fr' => 'Votre ordinateur est en panne. Vous l\'amenez chez un spécialiste. Il vous envoie un devis de CHF 1\'200.- par courrier recommandé. En allant chercher votre appareil, on vous présente une facture de CHF 1\'300.-. Devez-vous payer ce nouveau montant?',
	'it' => 'Il vostro PC è in panne. Lo portate da uno specialista che vi trasmette un preventivo di CHF 1\'200.- per posta raccomandata. Al ritiro dell\'apparecchio vi si presenta una nota di CHF 1\'300.- . Siete obbligati a pagare questo importo:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Das würde zu einem rechtlichen Chaos führen. Ich muss nur Fr. 1\'200.- bezahlen.',
			'fr' => 'Non, le spécialiste ne peut que réclamer le prix convenu de CHF 1\'200.-.',
			'it' => 'no, lo specialista può esigere al massimo CHF 1\'200.-'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Es liegt eine vertragliche Abmachung vor. Ich zahle als Kunde nur Fr. 1\'200.-.',
			'fr' => 'Il y a une convention. En tant que client je ne paie que CHF 1\'200.-.',
			'it' => 'esiste una convenzione. Quale cliente non pago altro che i CHF 1\'200.-'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ja, falls eine Begründung des PC-Händlers vorliegt. Ein "ca" (d.h. circa) Kostenvoranschlag darf mit Begründung bis etwas 10% überschritten werden.',
			'fr' => 'Selon le Tribunal fédéral, dans des situations justifiées, un devis peut être dépassé de 10%. Le nouveau montant doit donc être payé.',
			'it' => 'secondo il Tribunale federale un preventivo può essere superato del 10%. Il nuovo importo deve quindi essere pagato'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => '.Nein, er kann nur einen Betrag von Fr. 1250.- einfordern.',
			'fr' => 'Cela amènerait un désordre juridique. Je ne paie que CHF 1\'200.-.',
			'it' => 'tutto questo porta a un disordine giuridico; non pago che 1\'200 CHF'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'In welchem Fall geht es um einen Werkvertrag?',
	'fr' => 'De quoi s\'agit-il dans un contrat d\'entreprise?',
	'it' => 'In quale caso si parla di contratto d\'appalto:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Bezahlung von vorgefertigten Zementplatten vom Grosshändler',
			'fr' => 'du paiement de dalles en beton achetées chez un grossiste',
			'it' => 'pagamento di mattonelle in cemento dal rivenditore'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Waren im Regal eines Detailhandelsgeschäfts',
			'fr' => 'de marchandises dans un magasin au détail',
			'it' => 'merci in un negozio al dettaglio'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Zuschnitt einer Serie von 100 Fichtenholzbrettern',
			'fr' => 'de la coupe de 100 planches de bois de sapin',
			'it' => 'taglio di 100 tavole pino'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Schmieden eines eisernen Gartentors durch einen Kunstschmied',
			'fr' => 'Forger d\'une porte de jardin en fer par un forgeron',
			'it' => 'costruire una porta in ferro da parte di un fabbro'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Der Besteller soll nach Übergabe das Werk unverzüglich auf allfällige Mängel prüfen und diese sofort dem Unternehmer mit eingeschriebenen Brief (Mängelrüge) bekannt geben.',
	'fr' => 'Après la livraison de l\'ouvrage, le maître doit immédiatement en vérifier l\'état et en signaler les défaut à l\'entrepreneur par courrier recommandé.',
	'it' => 'Dopo la fornitura dell\'opera, il cliente deve immediatamente verificarne lo stato e segnalarne i difetti all\'artigiano per lettera raccomandata:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Welche dieser Leistungen kann nicht Gegenstand eines Werkvertages sein?',
	'fr' => 'Laquelle de ces prestations ne peut pas faire l\'objet d\'un contrat d\'entreprise?',
	'it' => 'Quali delle seguenti prestazioni non può essere soggetto di un contratto d\'appalto:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Reparatur eines Fernsehgerätes',
			'fr' => 'réparation d\'un téléviseur',
			'it' => 'riparazione di un televisore'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Bau einer Eisenbahnbrücke',
			'fr' => 'construction d\'un pont ferroviaire',
			'it' => 'costruzione di un ponte ferroviario'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Backen eines Brotes',
			'fr' => 'cuire un pain',
			'it' => 'produzione di un pane'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Finanzielle Beratung eines Bankkunden',
			'fr' => 'conseil financier à un client bancaire',
			'it' => 'consulenza finanziaria a un cliente bancario'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Welche der folgenden Aussagen zum Werkvertrag trifft zu?',
	'fr' => 'Quelle affirmation concernant le contrat d\'entreprise est correcte?',
	'it' => 'Quale delle seguenti frasi riguardanti il contratto d\'appalto è esatta?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Durch den Werkvertrag verpflichtet sich der Unternehmer zur Herstellung eines Werkes und der Besteller zur Leistung einer Vergütung.',
			'fr' => 'Dans le contrat d\'entreprise, l\'entrepeneur s\'oblige à exécuter un ouvrage et le maître s\'engage à lui payer un prix.',
			'it' => 'Tramite il contratto d\'appalto l\'imprenditore si impegna ad eseguire una certa opera ed il cliente al pagamento di quest\'ultima'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Beim Werkvertrag ist der Unternehmer dem Besteller untergeordnet.',
			'fr' => 'Dans le contrat d\'entreprise, seule l\'activité de l\'entrepreneur est importante, un résultat n\'est pas dû.',
			'it' => 'nel contratto d\'appalto l\'imprenditore è condizionato dal cliente.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Beim Werkvertrag hat der Unternehmer Anspruch auf einen Arbeitsvertrag.',
			'fr' => 'Dans le contrat d\'entreprise, l\'entrepreneur a droit à un contrat de travail.',
			'it' => 'nel contratto d\'appalto l\'impresario ha diritto ad un contratto di lavoro.'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Beim Werkvertrag reicht ein Tätigwerden des Unternehmers aus; ein Erfolg ist nicht geschuldet.',
			'fr' => 'Dans le contrat d\'entreprise, l\'entrepeneur est soumis au maître d\'ouvrage.',
			'it' => 'nel contratto d\'appalto basta la messa in opera dell\'imprenditore, il risultato del lavoro non è rilevante'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Welche dieser Aussagen zur persönlichen Erfüllungspflicht trifft nicht zu (siehe auch OR Art. 364 Abs. 2)?',
	'fr' => 'Laquelle de ces affirmation ne s\'applique pas à l\'exécution personnelle de l\'ouvrage (lire à cet effet l\'art. 364 al.2 CO)?',
	'it' => 'Quale dei seguenti casi riguardanti l\'adempimento personale non è corretto (consulti art. 364 cpv.2 CO):'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Bildhauer muss seine Werksaufträge immer persönlich ausführen, weil es dabei auf seine besonderen Fähigkeiten ankommt.',
			'fr' => 'Le sculpteur doit effectuer tous ces ouvrages personnellement, car ses aptitudess sont requises.',
			'it' => 'uno scultore deve eseguire la sua opera sempre personalmente giacché sono necessarie le sue qualità personali'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Maurer darf einen Werksauftrag durch einen Lehrling ausführen lassen, wenn er diesen persönlich beaufsichtigt und leitet.',
			'fr' => 'Le maçon peut laisser son apprenti effectuer un ouvrage, pour autant qu\'il en surveille l\'exécution.',
			'it' => 'un muratore può far svolgere un lavoro dal suo apprendista se lo supervisiona e controlla personalmente'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Chefmechaniker darf den Service an einem Auto zusammen mit seinem angestellten Automechaniker vornehmen.',
			'fr' => 'Le mécanicien en chef peut effectuer le service sur une voiture en collaboration avec son employé.',
			'it' => 'un meccanico può eseguire il servizio all\'auto insieme al suo apprendista'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Die auf besonders aufwendige Ballkleider spezialisierte Schneiderin darf das Nähen eines bestellten Ballkleides ihrer auf Massanzüge spezialisierten Arbeitskollegin überlassen.',
			'fr' => 'La spécialiste de robes de bal peut déléguer la création et la finition d\'une robe de bal à sa collègue, spécialiste en complets sur mesure.',
			'it' => 'una sarta specializzata nella produzione di sofisticati abiti da ballo può fare eseguire questo lavoro da una sua collega che è specializzata nel cucire abiti su misura'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Für den Besteller ist es besonders wichtig, das Werk sofort nach seiner Ablieferung zu überprüfen und dem Unternehmer allfällige Mängel mitzuteilen, weil der Unternehmer sonst nicht für die Mängel haftet.',
	'fr' => 'Le maître d\'ouvrage doit absolument vérifier l\'ouvrage au moment de la livraison afin de signaler d\'éventuels défauts. S\'il ne le fait pas, l\'entrepreneur ne répond pas de ces défauts.',
	'it' => 'Per colui che ordina un\'opera è particolarmente importante di controllare quest\'ultima subito dopo la consegna e verificarne danni o difetti. L\'impresario non è tenuto a nessun risarcimento in caso contrario.'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Welche der folgenden Möglichkeiten stehen dem Besteller nicht zu, wenn das Werk an kleineren oder grösseren Mängeln leidet?',
	'fr' => 'Laquelle de ces possibilités n\'est pas ouverte au maître si l\'ouvrage présente des défauts plus ou moins grands?',
	'it' => 'Quale delle seguenti possibilità non è a disposizione del cliente se l\'opera è difettosa?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Er kann die Annahme verweigern und Schadenersatz fordern.',
			'fr' => 'Il peut refuser d\'accepter l\'ouvrage et demander des dommages-intérêts.',
			'it' => 'può rifiutare il lavoro e chiedere un risarcimento'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Er kann das Werk entgegennehmen und dem Unternehmer gar keinen Lohn zahlen.',
			'fr' => 'Il peut accepter l\'ouvrage sans payer de prix.',
			'it' => 'può prendere in consegna l\'opera e rifiutarne qualsiasi pagamento'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Er kann den Werklohn kürzen und Schadenersatz geltend machen.',
			'fr' => 'Il peut réduire le prix de l\'ouvrage et demander des dommages-intérêts.',
			'it' => 'può diminuire la somma dovuta e chiedere un risarcimento'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Er kann die unentgeltliche Nachbesserung forden.',
			'fr' => 'Il peut demander la réparation gratuite de l\'ouvrage.',
			'it' => 'Può chiedere una riparazione del danno gratuitamente'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Was kann der Besteller tun, der beim Konditor eine Torte für seinen Geburtstag bestellt hat und merkt, dass der Konditor zu spät angefangen hat und unmöglich bis zum vereinbarten Liefertermin fertig wird?',
	'fr' => 'Que peut faire le maître qui a commandé un gâteau d\'anniversaire et qui remarque que le pâtissier a commencé trop tard et ne finira pas dans les temps?',
	'it' => 'Cosa può fare chi ha ordinato una torta per il proprio compleanno quando si accorge che il pasticcere ha iniziato troppo tardi e la torta non sarà mai pronta in tempo per la data prestabilita:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Wenn die Torte tatsächlich zu spät kommt, muss er sie nicht bezahlen.',
			'fr' => 'Il ne peut rien faire, le contrat est valable.',
			'it' => 'se la torta arriva effettivamente in ritardo non deve pagarla'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Er kann vom Vertrag zurücktreten, ohne den Liefertermin abzuwarten und die Torte bei einem anderen Konditor bestellen.',
			'fr' => 'Il peut se départir du contrat sans attendre le délai de livraison. Il peut commander son gâteau chez un autre pâtissier.',
			'it' => 'può rescindere il contratto senza aspettare la data prestabilita e ordinare una torta a un altro pasticcere'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Er kann nichts machen, der Vertrag gilt.',
			'fr' => 'Si le gâteau arrive réellement en retard, il ne doit pas le payer.',
			'it' => 'non può fare nulla, il contratto è valido'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Er kann nichts machen, weil er dem Konditor schon früher hätte sagen müssen, dass er endlich mit der Torte anfangen soll.',
			'fr' => 'Il ne peut rien faire, car il aurait dû dire au pâtissier de commencer avant.',
			'it' => 'non può fare nulla,avrebbe dovuto richiamare per tempo il pasticcere affinché finisse per tempo la torta'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);

$question = array(
	'de' => 'Welche dieser Aussagen zur Höhe des geschuldeten Werklohnes trifft nicht zu?',
	'fr' => 'Quelle affirmation concernant le prix de l\'ouvrage est erronnée?',
	'it' => 'Quale affermazione riguardante la somma dovuta in un contratto d\'appalto non è esatta?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ist nichts über den Werklohn abgemacht worden, so wird er entsprechend dem Aufwand des Unternehmers berechnet.',
			'fr' => 'Si le prix n\'a pas été fixé à l\'avance, il est déterminé selon les dépenses et la valeur du travail.',
			'it' => 'se è stata pattuita una somma l\'impresario non può chiedere di più dopo aver finito l\'opera'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Ist nichts über den Werklohn abgemacht worden, muss der Besteller auch nichts bezahlen.',
			'fr' => 'Si le prix n\'a pas été fixé d\'avance, le maître d\'ouvrage ne doit rien payer.',
			'it' => 'se non è stata pattuita una somma precisa il cliente non deve pagare nulla'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Wenn eine Offerte mit einem festen Preis besteht, ist der in ihr aufgeführte Lohn geschuldet.',
			'fr' => 'Si une offre est dépassée de manière excessive (de plus de 10%), le maître peut se départir du contrat.',
			'it' => 'se un\' offerta fatta viene superata in maniera sproporzionata (più del 10%) il cliente può recedere dal contratto'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Wenn eine bestimmte Summe verabredet worden ist, darf der Unternehmer nach Erstellung des Werkes keine Erhöhung fordern',
			'fr' => 'Si une somme a été fixée, l\'entrepreneur ne peut réclamer un supplément après la fin du travail.',
			'it' => 'se non è stato prestabilito niente sulla somma dovuta viene calcolata secondo le spese sostenute dall\'imprenditore '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);


$question = array(
	'de' => 'Stirbt der Maler, bevor er das bestellte Bild mit dem Säntis fertig malen konnte, müssen seine Erben dafür sorgen, dass sie einen Maler finden, der das Bild zu Ende malt, oder die Erben müssen es selber zu Ende malen.',
	'fr' => 'Si un peintre meurt avant d\'avoir pu terminer son tableau du Mont Säntis, ses héritiers doivent trouver un peintre qui termine le tableau ou alors le terminer eux-mêmes.',
	'it' => 'Se il pittore, al quale è stato commissionato un quadro che raffigura il Lago di Lugano muore prima di averlo terminato, gli eredi devono incaricare un altro pittore che lo finisca o finirlo loro stessi: '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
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
	'de' => 'Welche Aussage zum Werkvertrag ist richtig?',
	'fr' => 'Laquelle des affirmations ci-dessous concernant  le mandat est-elle correcte?',
	'it' => 'Quale affermazione sul contratto di appalto è giusta?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ein sorgfältiges Tätigwerden des Unternehmers reicht aus.',
			'fr' => 'Un travail soigneux de l\'entrepreneur suffit.',
			'it' => 'Un impegno scrupoloso dell\'appaltatore è sufficiente.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ein Werk ist immer ein körperlicher Gegenstand.',
			'fr' => 'Un travail est toujours un objet physique.',
			'it' => 'Un appalto è pur sempre un\'attività manuale.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Unternehmer schuldet einen Erfolg.',
			'fr' => 'L\'entrepreneur est responsable envers le mandant de la bonne exécution du contrat.',
			'it' => 'L\'appaltatore deve terminare il lavoro con successo.'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Der Werkvertrag ist ein Innominatvertrag.',
			'fr' => 'Le mandat est un contrat innommé.',
			'it' => 'L\'appalto è un contrato non nominato.'
		),
		
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][8]);





$question = array(
	'de' => 'Ist das abgelieferte Werk mangelhaft, kann der Besteller ohne weiteres Wandelung, Minderung oder Nachbesserung verlangen. Richtig oder falsch?',
	'fr' => 'Si la prestation / le travail est défectueux, le mandant peut sans autre demander la résiliation du contrat, une diminution de prix ou une élimination des défauts',
	'it' => 'Se il risultato dell\'appalto non è conforme, il committente ha in diritto di recedere, chiedere una riduzione o pretendere di ritoccare il lavoro. Giusto o sbagliato?'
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





?>
