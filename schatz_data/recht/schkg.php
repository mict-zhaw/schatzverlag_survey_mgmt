<?php
$question = array(
	'de' => 'Es gibt drei Arten von Betreibung:',
	'fr' => 'Il existe trois types de poursuites :',
	'it' => 'Esistono tre tipi di esecuzione:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Betreibung auf Pfändung, Pfandverwertung und Kollokation',
			'fr' => 'La poursuite par voie de saisie, la poursuite en réalisation du gage, collocation',
			'it' => 'l\'esecuzione in via di pignoramento, in via di realizzazione del pegno e collocazione'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Betreibung auf Pfändung, Pfandverwertung und Konkurs',
			'fr' => 'La poursuite par voie de saisie, la poursuite en réalisation du gage, faillite',
			'it' => 'l\'esecuzione in via di pignoramento, la realizzazione del pegno e il fallimento'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Betreibung auf Anschlusspfändung, Pfandverwertung und Konkurs',
			'fr' =>'La poursuite en réalisation du gage, faillite, participation à la saisie',
			'it' => 'la procedura di realizzazione del pegno, il fallimento e la partecipazione al pignoramento,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Betreibung auf Pfändung, Pfandausfall und Konkurs',
			'fr' => 'La poursuite par voie de saisie, insuffisance de gage, faillite',
			'it' => 'l\'esecuzione in via di pignoramento, l\'insufficienza del pegno e il fallimento'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Welches ist wohl die sicherste Betreibung für den Gläubiger?',
	'fr' => 'Quelle est probablement la poursuite la plus sûre pour les créanciers?',
	'it' => 'Qual\' è la procedura più sicura per i creditori:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Die Pfandverwertung',
			'fr' => 'La poursuite en réalisation du gage',
			'it' => 'l\'esecuzione per la realizzazione del pegno'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'Der Konkurs',
			'fr' => 'La faillite',
			'it' => 'il fallimento'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Nachlassstundung',
			'fr' => 'Le sursis concordataire',
			'it' => 'il concordato'
		),
	),
	3 =>array(
		'answer' =>array(
			'de' => 'Die Pfändung',
			'fr' => 'La voie de saisie',
			'it' => 'l\'esecuzione in via di pignoramento'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Wo müssen Sie die Betreibung einer Aktiengesellschaft einleiten?',
	'fr' => 'Où doit-on lancer une poursuite d\' une société anonyme ?',
	'it' => 'Dove viene intimato il precetto esecutivo a una società anonima:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Am Wohnsitz des Geschäftsführers',
			'fr' => 'Au domicile du directeur',
			'it' => 'al domicilio del direttore'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Am Wohnsitz des Verwaltungsratspräsidenten',
			'fr' => 'Au domicile du président du conseil d\'entreprise',
			'it' => 'al domicilio del presidente del consiglio d\'amministrazione'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Am Gesellschaftssitz der Aktiengesellschaft',
			'fr' => 'Au domicile de la société anonyme',
			'it' => 'alla sede della società anonima'
		),
		'correct' => 'on'
	),
	3 =>array(
		'answer' =>array(
			'de' => 'Am Wohnsitz des Gläubigers',
			'fr' => 'Au domicile du créancier',
			'it' => 'al domicilio del creditore'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Pietro besitzt als Faustpfand eine Ming-Vase des Schuldners Marcello. Dieser hat ein Einzelunternehmen und kann seine Rechnungen nicht mehr begleichen. Welche Art von Betreibung muss Pietro einleiten und vor allem, wo muss Pietro diese einleiten?',
	'fr' => 'Pietro possède un vase Ming comme nantissement de son débiteur Marcello. Ce dernier a une entreprise individuelle et n\'arrive plus à payer ses dettes. Quelle type de poursuite doit lancer Pietro et où doit-il la déposer ?',
	'it' => 'Piero trattiene un vaso Ming quale garanzia del suo debitore Marcello. Questi è titolare di una ditta individuale e non riesce più a pagare i propri debiti. Quale tipo di esecuzione deve seguire Piero e dove la deve presentare:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Betreibung auf Konkurs und am Wohnsitz von Pietro',
			'fr' => 'Poursuite par voie de faillite au domicile de Pietro',
			'it' => 'Esecuzione in via di fallimento al domicilio di Piero'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Betreibung auf Pfändung und am Gesellschaftssitz der Einzelunternehmung',
			'fr' =>'Pousuite par voie de saisie au domicile de l\'entrprise individuelle',
			'it' => 'Esecuzione in via di pignoramento al domicilio della ditta individuale'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Betreibung auf Pfandverwertung und am Wohnsitz von Marcello',
			'fr' => 'Poursuite en réalisation du gage et au domicile de Marcello',
			'it' => 'esecuzione per la realizzazione del pegno al domicilio di Marcello'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Betreibung auf Konkurs und am Ort des gelegenen Faustpfandes',
			'fr' => 'Poursuite par voie de faillite',
			'it' => 'esecuzione in via di fallimento'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Wozu dienen die Anfechtungsklagen?',
	'fr' => 'A quoi sert une action révocatoire ?',
	'it' => 'A cosa serve un\'azione revocatoria:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Um Rechtsgeschäfte des Schuldners anzufechten, die vorgenommen wurden, um sich oder Dritte zu begünstigen und die Gläubiger zu schädigen',
			'fr' => 'A contesterles actes juridiques du débiteur qui a obtenu un privilège ou en a fait bénéficerdes tiers avec la conséquence de porter atteinte aux créanciers.',
			'it' => 'a contestare atti giuridici del debitore che ha ottenuto un privilegio o ne ha fatti ottenere a terzi portando pregiudizio ai creditori'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Um Rechtsgeschäfte des Gläubigers anzufechten, die vorgenommen wurden, um sich oder Dritte zu begünstigen und die Schuldner zu schädigen',
			'fr' => 'A contester les actes juridiques du créancier qui a obtenu un privilège ou en a fait bénéficier des tiers avec la conséquence de porter atteinte aux débiteurs',
			'it' => 'a contestare atti giuridici del debitore che ha ottenuto un privilegio o ne ha fatti ottenere a terzi portando pregiudizio ai debitori'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Um Rechtsgeschäfte des Schuldners anzufechten, die vorgenommen wurden, um sich, Dritte oder die Gläubiger zu schädigen',
			'fr' => 'A contester les actes juridiques du débiteur afin de lui porter atteinte ainsi que de porter atteinte à des tiers et des créanciers.',
			'it' => 'a contestare atti giuridici del debitore con lo scopo di danneggiare lui, terzi e creditori'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Um Rechtsgeschäfte des Schuldners anzufechten, die nur vorgenommen wurden, um die Gläubiger zu schädigen',
			'fr' => 'A contester les actes juridiques du débiteur afin de porter atteinte uniquement aux créanciers',
			'it' => 'a contestare gli atti giuridici del debitore per danneggiare unicamente i creditori'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Auf dem Weg der Zwangsvollstreckung können nur Geldforderungen geltend gemacht werden.',
	'fr' => 'Sur la voie d\'une exécution forcée il n\'y que des créances pécuniairequi peuvent être invoquées. Vrai ou faux ?',
	'it' => 'Nel corso di un\'esecuzione forzata esistono solo creditori pecuniari che possono fare rivendicazioni, giusto o sbagliato:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Unter "Arrest" ist die private Beschlagnahmung von Vermögensstücken des Schuldners in einem beschleunigten Verfahren zu verstehen.',
	'fr' => 'Le terme «retenue»signifie la saisie de la propriété privée d\'un débiteur par une procédure judiciaire accélérée.',
	'it' => 'Il termine "sequestro" indica l\'esproprio della proprietà privata di un debitore con una procedura legale accelerata'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Im Nachlassverfahren werden drei Arten von Nachlassverträgen unterschieden: der private Nachlassvertrag, der ordentliche Nachlassvertrag und der Nachlassvertag mit Vermögensabtretung.',
	'fr' => 'Dans la procédure concordataire on distingue trois types decontrats :concordat privé, concordat ordinaire, concordat par abandon d\'actif. ',
	'it' => 'Nella procedura concordataria si distinguono tre tipi di contratti: il concordato privato,il concordato ordinario e il concordato con abbandono dell\'attivo:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => '"Nachlass" bedeutet Zahlungsaufschub für den Schuldner.',
	'fr' =>'Le terme «sursis concordataire» signifie un sursis au paiement.',
	'it' => 'Il termine "moratoria concordataria" significa una moratoria ai pagamenti'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' =>array(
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Lea ist 17 Jahre alt und wird wegen einer unbezahlten Schuld von Theo betrieben. Lea macht geltend, dass sie noch nicht mündig und deshalb nicht betreibungsfähig sei.',
	'fr' => 'A 17 ans, Léa a des dettes et est mise en poursuite par Théo. Elle fait valoir qu\'elle n\'est pas encore majeure et ne peut donc pas être poursuivie.',
	'it' => 'A 17 Lea ha dei debiti con Teo che le fa intimare un precetto esecutivo. Lea adduce di non essere maggiorenne e quindi non può essere perseguita: '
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Was verstehen Sie unter dem "Kollokationsplan"?',
	'fr' => 'Que signifie le terme «plan de collocation» ?',
	'it' => 'Cosa si intende per graduatoria:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Ein Plan, der die Rangordnung der angemeldeten Forderungen der Gläubiger aufzeigt',
			'fr' => 'Un plan qui hiérarchise les créances que les créanciers ont annoncées.',
			'it' => 'un piano gerarchico in cui vengono indicati i creditori'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Ein Plan, der die noch offenen Forderungen der Gläubiger aufzeigt',
			'fr' => 'Un plan qui montre les créances non-payées.',
			'it' => 'un piano che indica i crediti da onorare'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Reihenfolge der Schuldner, in welcher sie ihre Anforderungen anmelden müssen',
			'fr' => 'Un ordre dans lequel les créanciers doivent annoncer leurs créances.',
			'it' => 'un ordine nel quale i creditori devono indicare i loro crediti'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Eine Kategorisierung der Gläubiger im Konkurs',
			'fr' => 'Une classification des créanciers en faillite.',
			'it' => 'l\'indicazione dei creditori nel fallimento'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Remo ist hoffnungslos verschuldet und möchte sich sanieren. Welche Vorgehensweise ist wohl am sinnvollsten?',
	'fr' => 'Remo est criblé de dettes et veut les assainir. Quelle est la démarche la plus judicieuse à suivre ?',
	'it' => 'Remo è assillato dai debiti e vorrebbe rimediarvi; quale è la strada idonea da seguire:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Beim Konkursrichter eine einvernehmliche private Schuldenbereinigung anfragen',
			'fr' => 'Demander au juge de faillite un arrangement à l\'amiable afin de régler ses dettes',
			'it' => 'chiedere al giudice di pronunciare il suo fallimento privato'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Insolvenzerklären',
			'fr' => 'Déclarer l\'insolvabilité',
			'it' => 'dichiarare l\'insolvenza'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' => 'Das Land verlassen',
			'fr' => 'Quitter le pays',
			'it' => 'lasciare il paese'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Gar nichts unternehmen und weiter Schulden machen',
			'fr' => 'Ne rien faire et continuer de s\'endetter',
			'it' => 'non fare nulla e continuare a indebitarsi'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Wann gelten die Betreibungsferien?',
	'fr' => 'A quel moment ont lieu : les temps prohibés, fériés ainsi que les suspensions ?',
	'it' => 'quando sopravvengono i periodo preclusi, le ferie e le sospensioni:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => '7 Tage vor und nach Ostern und Weihnachten, sowie vom 15. bis 31. Juli',
			'fr' => '7 jours avant et après Pâques et Noëlainsi que du 15au 31 juillet',
			'it' => '7 giorni prima e dopo Natale e Pasqua e dal 15 al 31 luglio'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '7 Tage vor und nach Pfingsten und Weihnachten, sowie vom 15. bis 31. Juli',
			'fr' => '7 jours avant et après Pentecôte et Noël ainsi que du 15au 31 juillet',
			'it' => '7 giorni prima e dopo la Pentecoste e Natale e dal 15 al 31 luglio'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '7 Tage vor und nach Pfingsten und an staatlichen Feiertagen, sowie vom 15. bis 31. Juli',
			'fr' => '7 jours avant et après Pentecôte et jours fériés nationauxainsi que du 15au 31 juillet',
			'it' => '7 giorni prima della Pentecoste, nei giorni festivi nazionali e dal 15 al 31 luglio'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '7 Tage vor und nach Ostern und an Weihnachten, sowie vom 15. bis 30. Juli',
			'fr' => '7 jours avant et après Pâques et Noël ainsi quedu 15 au30 juillet',
			'it' => '7 giorni prima e dopo Pasqua e Natale così come dal 15 al 30 luglio'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Die Wechselbetreibung ist die Folge der Wechselstrenge und zeichnet sich vor allem durch kürzere Fristen und ein strengeres Verfahren aus.',
	'fr' => 'La poursuite pour effets de change se caractérise par des délais plus courts et une procédure plus stricte.',
	'it' => 'L\'esecuzione cambiaria si distingue per una procedura con termini più corti delle altre:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Lorette erhält unverhofft einen Zahlungsbefehl über Fr. 10\'000.-. Sie ist der Meinung, dass sie entweder innert 10 Tagen die Schuld begleichen muss oder aber innert 20 Tagen Rechtsvorschlag erheben sollte. Ist ihre Annahme richtig oder falsch? ',
	'fr' => 'Lorette reçoit un ordre de paiement de CHF 10\'000. Elle croit qu\'elle doit payer ses dettes dans les 10 jours ou faire opposition dans les 20 jours. Est-ce vrai ou faux ?',
	'it' => 'Lorena riceve un precetto esecutivo di CHF 10\'000.-; pensa di dover pagare entro 10 giorni o fare opposizione entro 20:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Natalie rät Klara die provisorische Rechtsöffnung beim Richter zu beantragen, wenn sie eine schriftliche Schuldanerkennung oder einen Verlustschein aus einer früheren Pfändung vorweisen kann.',
	'fr' => 'Natalie conseille à Clara de demander au juge une mainlevée provisoire, dans la mesure où elle peut montrer une reconnaissance de dettes ou un acte de défaut de biens d\'une saisie précédente.',
	'it' => 'Natalia consiglia a Clara di chiedere al giudice una sospensione provvisoria nella misura in cui può esibire un riconoscimento di debito o un atto di carenza di beni di un pignoramento precedente:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Ralf behauptet, dass er gegen eine Person, die ihm nichts schuldet, ja die er gar nicht kennt, die Betreibung einleiten kann.',
	'fr' => 'Selon Ralf, toute personne peut lancer une poursuite contre un individu même s\'il ne le connaît pas et qu\'il ne lui doit rien.',
	'it' => 'Secondo Renato ognuno può far spiccare un precetto esecutivo contro una persona, anche se non la conosce e non gli deve niente:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Was erhält der Gläubiger, wenn er aus der Pfändung nicht voll gedeckt wurde? Marlene meint, einen Verlustschein, der nach 20 Jahren verjährt und unverzinslich ist. Richtig oder falsch? ',
	'fr' => 'Que reçoit un créancier lorsqu\'une saisie n\'a pas pu être couverte? Marlène pense qu\'il doit recevoir un acte de défaut de biens qui n\'exige pas d\'intérêt et qui est prescrit après 20 ans. Vrai ou faux ?',
	'it' => 'Cosa si consegna a un creditore quando i beni pignorati non bastano a coprire il debito? Marilena pensa a un attestato di carenza di beni, che non chiama interessi e si prescrive in 20 anni:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Welche drei Arten der Anfechtungsklagen gibt es?',
	'fr' => 'Quels sont les trois types d\'actions révocatoires ?',
	'it' => 'Quali sono i tre tipi di azione revocatoria:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Schenkungsanfechtung, Absichtsanfechtung, Übervorteilungsanfechtung',
			'fr' => 'suite à des donations, suite à un dol, suite à des lésions',
			'it' => 'in seguito a: donazioni, dolo o lesioni'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Absichtsanfechtung, Überschuldungsanfechtung, Schenkungsanfechtung',
			'fr' => 'suite à un dol, suite à un surendettement, suite à des donations',
			'it' => 'in seguito a: dolo, indebitamento eccessivo o donazioni'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Überschuldungsanfechtung, Geschenksanfechtung, Absichtsanfechtung',
			'fr' => 'suite à un surendettement,suite à un cadeau, suite à un dol',
			'it' => 'in seguito a: indebitamento eccessivo, regali o dolo'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Geschenksanfechtung, Willensanfechtung, Übervorteilungsanfechtung',
			'fr' => 'suite à un cadeau, suite à une volonté, suite à des lésions',
			'it' => 'in seguito a: regalo, volontà o lesioni'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);

$question = array(
	'de' => 'Was ist der Sinn eines "Nachlassverfahrens"?',
	'fr' => 'A quoi sert une «procédure concordataire» ?',
	'it' => 'A cosa serve una procedura concordataria:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Ein wichtiges Instrument der Sanierung von juristischen Personen, welches an die Stelle der Zwangsvollstreckung tritt und den Konkurs und damit den teilweisen Ruin verhindern will.',
			'fr' => ' Elle est un instrument important pour l\'assainissement des personnes morales, lequel prend place au lieu de l\'exécution forcée afin d\'éviter la faillite.',
			'it' => 'si tratta di uno strumento importante tendente al risanamento finanziario di una persona giuridica con lo scopo di evitare il fallimento'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ein wichtiges Instrument der Sanierung von natürlichen Personen, welches an die Stelle der Zwangsvollstreckung tritt und die Pfändung und damit den vollkommenen Ruin verhindern will.',
			'fr' => 'Elle est un instrument important dans l\'assainissement des personnes physiques, lequel prend place au lieu de l\'exécution forcée afind\'éviter la saisie.',
			'it' => ' si tratta di uno strumento importante tendente al risanamento finanziario di una persona fisica, viene applicato al posto ell\'esecuzione forzata per evitare il pignoramento'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ein wichtiges Instrument des Konkurses von natürlichen und juristischen Personen, welches an die Stelle der Zwangsvollstreckung tritt und damit den vollkommenen Ruin verhindern will.',
			'fr' => 'Elle est un instrument important des personnes physiques et morales qui sont en faillite, lequel prend place au lieu de l\'exécution forcée afind\'éviter la ruine complète.',
			'it' => ' si tratta di uno strumento importante tendente al risanamento finanziario di una persona fisica o giuridica che sono in fallimento, prende il posto dell\'esecuzione per evitare la rovina completa,'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ein wichtiges Instrument der Sanierung von natürlichen und juristischen Personen, welches an die Stelle der Zwangsvollstreckung tritt und den Konkurs und damit den vollkommenen Ruin verhindern will',
			'fr' => 'Elle est un instrument important dans l\'assainissement des personnes physiques et morales, lequel prend place au lieu de l\'exécution forcée a find\'éviter la faillite.',
			'it' => ' si tratta di uno strumento importante tendente al risanamento finanziario di una persona fisica o giuridica, si applica al posto dell\'esecuzione forzata per evitare il fallimento.'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][13]);
?>