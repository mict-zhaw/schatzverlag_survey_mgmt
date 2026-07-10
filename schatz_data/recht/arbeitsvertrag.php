<?php


$question = array(
	'de' => 'Welche Art von Vertrag liegt vor, wenn Studentin Paula zwei Nachmittage pro Woche in einem Büro arbeitet?',
	'fr' => 'Si l\'étudiante Pauline travaille deux après-midis par semaine dans un bureau quelsera son type de contrat?',
	'it' => 'Di quale contratto si tratta se la studentessa Paola lavora 2 pomeriggi la settimana in un ufficio:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Gesamtarbeitsvertrag',
			'fr' => 'Convention collective de travail',
			'it' => 'contratto di lavoro collettivo'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Auftrag',
			'fr' => 'Mandat',
			'it' => 'mandato'
		),
	),
	2 =>array(
		'answer' =>array(
			'de' => 'Normalarbeitsvertrag',
			'fr' => 'Contrat-type de travail',
			'it' => 'contratto normale di lavoro'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Einzelarbeitsvertrag',
			'fr' => 'Contrat de travail individuel',
			'it' => 'contratto individuale di lavoro.'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Muss ein Arbeitnehmer Überstunden leisten?',
	'fr' => 'Est-ce qu un employé est tenu de faire des heures supplémentaires ?',
	'it' => 'Il lavoratore è tenuto a prestare ore straordinarie?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Nein, Überstunden sind nie zu leisten.',
			'fr' => 'Non, c est interdit de faire des heures supplémentaires.',
			'it' => 'no, è proibito fare ore straordinarie'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ja, er muss auf Weisung des Arbeitgebers Überstunden leisten.',
			'fr' => 'Oui, il doit faire des heures supplémentaires sur instruction de son employeur.',
			'it' => 'sì, su richiesta del datore di lavoro ore straordinarie devono essere prestate.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ja, aber nur, wenn er sie zu leisten vermag und sie ihm zugemutet werden können.',
			'fr' => 'Oui, s il a la possibilité de les effectuer.',
			'it' => 'sì, ma solo se il lavoratore è in grado di prestarle e gli vengono retribuite.'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Ja, aber nur, wenn er zwingend einen Lohnzuschlag von 25 % erhält.',
			'fr' => 'Oui, mais seulement s\'il reçoit un augmentation de salaire de 25 %.',
			'it' => 'sì, ma solo se gli vengono retribuite con un supplemento del 25 %.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Lilo ist mit ihrem Job seit Jahren unzufrieden. Wann kann sie kündigen?',
	'fr' => 'Lilo est insatisfait de son travail depuis des années. Quand peut-elle résilier son contrat ?',
	'it' => 'Aldo da anni non è contento del suo lavoro; quando può disdire il contratto? '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Grundsätzlich jederzeit auf Ende eines Monats unter Einhaltung der vereinbarten bzw. gesetzlichen Kündigungsfrist',
			'fr' => 'A tout moment, pour la fin de chaque mois, tout en respectant le préavis prévu par le contrat ou la loi.',
			'it' => 'in ogni momento a fine mese, rispettando il termine di disdetta previsto dal contratto o dalla legge.'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Nur Ende Monat unter Einhaltung der gesetzlichen Kündigungsfristen',
			'fr' => 'Seulement à la fin du mois, tout respectant le préavis prévu par le contrat ou la loi.',
			'it' => 'solo a fine mese e tenendo conto dei termini di disdetta stabiliti dalla legge.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Jederzeit auf Ende Monat unter Einhaltung der vertraglichen Kündigungsfrist von 1 Monat',
			'fr' => 'A tout moment, pour la fin de chaque mois, tout en respectant le préavis de 1 mois.',
			'it' => 'in ogni momento a fine mese tenendo conto del termine di disdetta di un mese,.'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Lilo kann nur kündigen, wenn es ihr der Arbeitgeber sowie der Arbeitsanfall erlaubt.',
			'fr' => 'Lilo peut résilier le contrat, uniquement si son employeur et sa charge de travail le permettent.',
			'it' => 'Aldo può disdire il contratto solo se il datore di lavoro lo permette.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Wer kann die Allgemeinverbindlichkeit von Gesamtarbeitsverträgen für die ganze Schweiz erlassen?',
	'fr' => 'Qui peut édicter la validité générale d\'une convention collective de travail pour l\'ensemblede la Suisse?',
	'it' => 'Chi può conferire validità generale ai contratti collettivi di lavoro per tutta la Svizzera?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Bundesrat',
			'fr' => 'Conseil fédéral',
			'it' => 'Consiglio federale,'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'Parlament',
			'fr' => 'Parlement',
			'it' => 'parlamento,'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Arbeitgeber',
			'fr' => 'Employeur',
			'it' => 'datore di lavoro,'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Arbeitnehmer',
			'fr' => 'Employé',
			'it' => 'lavoratore'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Sarah zieht mit ihrer Lebenspartnerin Doris zusammen. Nachdem ihr Arbeitgeber davon erfährt, kündigt er ihr fristgerecht mit der Begründung, dass er Frauenbeziehungen nicht akzeptiere. Wie beurteilen Sie die Kündigung?',
	'fr' => 'Sarah s\'installe avec sa partenaire Laura. Lorsque son patron apprend cette relation homosexuelle, il résilie son contrat dans le délai fixé pour motif que les relations entre femmes ne sont pas acceptables. Comment jugez-vous la résiliation ?',
	'it' => 'Sara và a vivere con la sua partner Laura. Come il suo datore di lavoro lo viene a sapere, la licenziata con la motivazione che relazioni tra donne non sono accettabili per lui.  Come giudica la disdetta? '
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Die Kündigung ist in Ordnung, da der Arbeitgeber ehrlich war.',
			'fr' => 'La résiliation est correctecar l\'employeur était honnête.',
			'it' => 'la disdetta è in ordine poiché il datore di lavoro è stato sincero,  '
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Die Kündigung ist missbräuchlich. Sarah kann eine Entschädigung fordern.',
			'fr' => 'La résiliation est abusive, Sarah peut réclamer une indemnisation.',
			'it' => 'la disdetta è abusiva. Sara può richiedere un risarcimento,  '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Kündigung ist nichtig. Sarah kann eine Entschädigung fordern.',
			'fr' => 'La résiliation est nulle, Sarah peut réclamer une indemnisation.',
			'it' => 'la disdetta è nulla. Sara può richiedere un risarcimento,  '
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Die Kündigung ist in Ordnung, da sie fristgerecht erfolgt.',
			'fr' => 'La résiliation est en ordre car elle se déroule dans le délai fixé.',
			'it' => 'la disdetta è in ordine in quanto tempestiva,  '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Georg ist gelernter Schweisser und findet, sein Berufsstand hätte schon lange eine Lohnerhöhung verdient. Er will nun zum Streik aufrufen. Kollege Bruno bemerkt, dass sie sich durch den Gesamtarbeitsvertrag zum Arbeitsfrieden verpflichtet haben und nicht streiken dürfen. Richtig oder falsch?',
	'fr' => 'Georgestrouve que la profession de soudeur qualifié mériterait une augmentation de salaire. Pour cette raison, il fait un appel à la grève. Son collègue Bruno lui fait remarquer que la grève est interdite car ils sont engagés au travers d\'une convention collective de travail qui interdit cet acte. Vrai ou faux ?',
	'it' => 'Giorgio è un saldatore specializzato ed è dell\'avviso che il suo gruppo di lavoro merita un aumento di paga. Vuole organizzare uno sciopero. Il suo amico Bruno gli fa presente che si sono impegnati per contratto collettivo a non scioperare e di conseguenza non possono farlo: '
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Tim erleidet plötzlich eine schwere Lungenerkrankung und ist seit zwei Wochen nicht mehr arbeitsfähig. Sein Arbeitgeber stellt eine neue Arbeitskraft an und kündigt Tim mit dem Hinweis, dass er als Arbeitgeber unter solchen Umständen zur Kündigung berechtigt sei. Richtig oder falsch? ',
	'fr' => 'Tim a souffert d\'une maladie pulmonaire sévère et n\'est plus capable de travailler pendant deux semaines. Entre temps, son employeur engage un nouvel employé et annonce à Tim la résiliation de son contrat. Son employeur est-il en droit de résilier le contrat ? Vrai ou faux ? ',
	'it' => 'Sergio si ammala improvvisamente di una grave polmonite e non può lavorare da due settimane. Il suo datore di lavoro assume un nuovo impiegato e gli manda la disdetta con l\'avviso che, date queste circostanze, la disdetta è pertinente. '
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Mirte prahlt mit ihrem Wissen. Sie erzählt, dass ein Gesamtarbeitsvertrag auch Tarifvertrag genannt wird und ein schriftlicher Rahmenvertrag zwischen Arbeitgeberverbänden und einzelnen Arbeitnehmern sei.',
	'fr' => 'Michelle vante ses savoirs. Elle raconte qu\'une convention collective de travail est un accord écrit entre des associations d\'employeurs et des employés. Vrai ou faux ?',
	'it' => 'Michela va dicendo che un contratto di lavoro collettivo viene chiamato anche contratto tariffario ed è un contratto valido collettivamente tra i sindacati dei datori di lavoro e singoli impiegati.'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Student Xaver hilft während der Semesterferien seinem Onkel auf dem Campingplatz aus. Zu Semesterbeginn fragt Xaver um eine Entschädigung an, welche ihm der Onkel mit der Aussage verweigert: "Wir hatten ja keine schriftliche Abmachung, somit muss ich dir nichts bezahlen. Nett, dass Du freiwillig gearbeitet hast." Ist diese Aussage des Onkels richtig oder falsch?',
	'fr' => 'Entre les semestres l\'étudiant Xavier aide à son oncle au camping. A la fin de ses vacances Xavier lui demande une rémunération. Son oncle la lui refuse en disant : « nous n\'avions aucun accord écrit donc je ne dois pas te payer. C\'est gentil d\'avoir travaillé bénévolement. » Est-ce que cette déclaration est vraie ou fausse ?',
	'it' => 'Fabrizio, durante le vacanze universitarie, aiuta suo zio a gestire un campeggio. Alla fine del primo mese chiede una paga che lo zio gli nega in quanto non è stato fatto nessun contratto per iscritto e quindi non deve pagare nulla ma lo zio lo ringrazia per essere venuto ad aiutarlo di sua spontanea volontà. Giusto o sbagliato quello che dice lo zio?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vraie',
			'it' => 'giusto'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Maler Karl plaudert am Stammtisch aus Versehen über die  Zusammensetzung eines erfolgreichen Farbgemisches seines Arbeitgebers. Karin macht ihn diskret auf seine Treuepflicht aufmerksam. Richtig oder falsch?',
	'fr' => 'Au cours d\'une conversation dans un bar, le peintre Charles dévoile par erreur la célèbre recette d\'un mélange de peinture créé par son employeur. Karinelui fait remarquer qu\'il est tenu au secret professionnel. Vrai ou faux ?',
	'it' => 'L\'imbianchino Tommaso racconta al bar della composizione segreta di una formula di colore del suo datore di lavoro che ha molto successo. Karin gli fa notare discretamente che è tenuto a tenere segrete queste informazioni del suo datore di lavoro.'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Worin besteht der Zweck eines Lehrvertrages?',
	'fr' => 'Quel est le but d\'un contrat d\'apprentissage ?',
	'it' => 'Qual\'è lo scopo di un contratto di tirocinio? '
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Den Lehrling in Hinblick auf eine Stelle im Unternehmen fachlich zu schulen',
			'fr' => 'De former les apprentis pour un poste spécifique dans l\'entreprise.',
			'it' => ' formare l\'apprendista per il prossimo posto di lavoro'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Es ist kein spezieller Zweck vorgesehen. Der Lehrvertrag ist einfach ein Arbeitsvertrag für Lehrlinge, welche noch nicht mündig sind.',
			'fr' => 'Il n\'y a pas de but spécial. Le contrat d\'apprentissage est tout simplement un contrat de travail pour les apprentis qui ne sont pas encore majeurs.',
			'it' => 'non c\'è alcun scopo specifico. Il contratto di tirocinio è un semplice contratto di lavoro per persone che non sono maggiorenni'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Den Lehrling fachlich korrekt und nach dem Ausbildungsreglement auszubilden',
			'fr' => 'De former les apprentis en conformité selon le règlement d\'apprentissage.',
			'it' => ' formare l\'apprendista in modo da essere pronto per il mondo lavorativo che lo aspetta'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Den Lehrling so auszubilden, dass er die Lehrabschlussprüfung besteht',
			'fr' => 'De former les apprentis dans l\'objectif qu\'ilsréussissent les examens finaux.',
			'it' => 'formare l\'apprendista affinché passi gli esami finali.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Wie lange dauert die Probezeit beim Lehrvertrag?',
	'fr' => 'Quelle est la durée de la période d\'essai dans un contrat d\'apprentissage?',
	'it' => 'Qual è la durata del periodo di prova in un contratto di tirocinio:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => '2 Monate',
			'fr' => '2 mois',
			'it' => '2 mesi,'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => '1 bis 3 Monate',
			'fr' => '1-3 mois',
			'it' => 'da uno a tre mesi,'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' => '1 Monat',
			'fr' => '1 mois',
			'it' => '1 mese'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => '4 Monate',
			'fr' => '4 mois',
			'it' => '4 mesi'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Wann ist der Arbeitnehmer haftbar für die von ihm verursachten Schäden im Betrieb?',
	'fr' => 'Quand l\'employé répond-il des dommages qu\'il a causés dans l\'entreprise?',
	'it' => 'Quando deve rispondere il dipendente per danni causati all\'impresa:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Wenn er fahrlässig mit der Maschine umgeht.',
			'fr' => 'Quand il a correctement utilisé la machine',
			'it' => 'quando ha usato correttamente un macchinario'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Wenn er korrekt die Maschine in Betrieb nimmt, diese nach der Revision aber nicht funktioniert.',
			'fr' => 'Quand la machine ne fonctionne plus après la révision',
			'it' => 'quando il macchinario non funziona più dopo una revisione'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Er ist immer haftbar.',
			'fr' => 'En cas de négligence de la part de l\'employé',
			'it' => 'in caso di negligenza'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Er ist nie haftbar.',
			'fr' => 'Quand le fournisseur de la machine instruit l\'employée de manière insuffisante',
			'it' => 'quando il fornitore del macchinario non ha istruito a sufficienza il dipendente'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Wann kommt der Gesamtarbeitsvertrag zur Anwendung?',
	'fr' => 'Quand applique-t-on la convention collective de travail?',
	'it' => 'Quando si applica un contratto collettivo di lavoro:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'bei Verhandlungen zwischen Arbeitgebern und Arbeitnehmern',
			'fr' => 'Lors de changements dans le CO',
			'it' => 'quando ci sono cambiamenti nel CO'
		),
		
	),
	1 => array(
		'answer' => array(
			'de' => 'bei Änderungen im OR',
			'fr' => 'Lors de négociations entre employeurs et employés',
			'it' => 'in seguito a negoziati tra datori di lavoro e dipendenti,'
		),
 'correct' => 'on'
	),
	2 =>array(
		'answer' =>array(
			'de' => 'bei Ferienzulagen',
			'fr' => 'Lors de suppléments pour vacances',
			'it' => 'quando si versano indennità per vacanze'
		),
	),
	3 =>array(
		'answer' =>array(
			'de' => 'bei Gratifikationen',
			'fr' => 'Lors de gratifications',
			'it' => 'quando si pagano gratifiche'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Wie lange darf die Höchstarbeitszeit pro Tag für Jugendliche (d.h. bis zum 20. Altersjahr) dauern?',
	'fr' => 'Combien d\'heures de travail au maximum, un adolescent peut-il effectuer par jour ?',
	'it' => 'Quante ore al giorno può lavorare un adolescente al massimo:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => '9 Stunden pro Tag (reine Arbeitszeit) ',
			'fr' => '9 heures de travail par jour',
			'it' => '9 ore al giorno'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '8 Stunden pro Tag (reine Arbeitszeit)',
			'fr' =>'8 heures de travail par jour',
			'it' => '8 ore al giorno'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '10 bis 12 Stunden pro Tag (reine Arbeitszeit)',
			'fr' =>'10 à 12 heures de travail par jour',
			'it' => 'da 10 a 12 ore al giorno'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'je nach Kanton verschieden, ca. 9 Stunden',
			'fr' => 'Cela varies selon les cantons, environ 9 heures',
			'it' => 'dipende dal Cantone, circa 9 ore al giorno'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Darf der Arbeitgeber im Arbeitsvertag unterschiedlich lange Kündigungsfristen festsetzen?',
	'fr' => 'Est-ce qu\'un employeur peut imposer un délai de préavis différent de celui inscritdans la loi ?',
	'it' => 'Può un datore di lavoro imporre un termine diverso da quello previsto dalla legge:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Ja, solange der Arbeitnehmer eine längere Kündigungsfrist erhält.',
			'fr' => 'Oui, dans la mesure où l\'employé reçoit un préavis plus long.',
			'it' => 'si, nella misura in cui il dipendente goda di un termine più lungo'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Ja',
			'fr' => 'Oui',
			'it' => 'si'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Nein. Falls er es doch tut, gilt für beide Parteien die längere Kündigungsfrist.',
			'fr' => 'Non.s\'il le fait quand-même,la période depréavis plus longs\'applique aux deux parties.',
			'it' => 'no, l\'aumento del periodo di preavviso deve valere per entrambe le parti,'
		),
		'correct' => 'on'
	),
	3 =>array(
		'answer' => array(
			'de' => 'Manchmal',
			'fr' => 'Parfois',
			'it' => 'a volte'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Esther hat sich bei einem grossen Unternehmen beworben. Die Stelle wurde jedoch anderwärtig besetzt. Esther bittet nun um die Rückgabe ihrer Bewerbungsunterlagen. Muss das Unternehmen ihr diese herausgeben?',
	'fr' => 'Esther a postulé pour un emploi dans une grande entreprise. Le poste a été donné à quelqu\'un d\'autre. Esther demande la restitution de ses documents. Est-ce que l\'entreprise est obligée de les retourner ?',
	'it' => 'Erica ha fatto un concorso presso una grande impresa. Il posto è stato però assegnato ad altra persona. Erica chiede la restituzione dei documenti inviati. L\'impresa deve restituirle i documenti:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Ja, ausser dem Bewerbungsschreiben selbst.',
			'fr' => 'Oui, à l\'exception de salettre decandidature',
			'it' => 'sì, tranne la domanda d\'impiego'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Ja, auch graphologische Gutachten oder Personalfragebogen.',
			'fr' => 'Oui, aussi sonexpertisegraphologique, ou son questionnairepersonnel',
			'it' => 'sì, anche l\'esperienza grafologica e il questionario personale'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Manchmal',
			'fr' => 'Parfois',
			'it' => 'a volte'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Nein',
			'fr' => 'Non',
			'it' => 'no'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Rosa arbeitet als Journalistin für ein Modemagazin. Nebenher schreibt sie freischaffend in der NZZ am Sonntag. Ist ihr dieser Nebenerwerb erlaubt?',
	'fr' => 'Rose est journaliste pour un magazine de mode. Parallèlement, elle travail à temps partiel pour le journalLE TEMPS. Est-ce qu\'elle a le droit de gagner un revenu supplémentaire ?',
	'it' => 'Rosa è giornalista per un negozio di moda. Contemporaneamente lavora a tempo parziale per un quotidiano. Ha diritto a un compenso supplementare:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Nur im Umfang von 10 %.',
			'fr' => 'Seulement 10% de son salaire normal.',
			'it' => 'solo il 10 % del suo salario normale'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ja, sofern Rosa ihren Arbeitgeber nicht konkurrenziert, keine Treuepflichten verletzt und ihre Leistung am Arbeitsplatz nicht darunter leidet. ',
			'fr' => 'Oui, si Rose ne concurrence pas son employeur et si elle ne viole aucune obligation de fidélité et oui, si sa performance n\'en souffre pas.',
			'it' => 'si, se i due lavori non sono in concorrenza, se non viola alcun obbligo di fedeltà e se la sua salute non ne risente,'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Nur mit Zustimmung des Hauptarbeitgebers',
			'fr' => 'Seulement avec l\'accord de son employeur principal.',
			'it' => 'solo con l\'accordo del datore di lavoro principale'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Nein.',
			'fr' => 'Non',
			'it' => 'no'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Wann ist eine fristlose Kündigung gerechtfertigt?',
	'fr' => 'Quand est ce qu\'un licenciement sans délai est justifié ?',
	'it' => 'Quando è giustificato un licenziamento con effetto immediato (licenziamento in tronco):'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Wenn der Arbeitnehmer zu spät zur Arbeit kommt.',
			'fr' => 'Si l\'employé vient au travail en retard.',
			'it' => 'quando l\'impiegato si presenta in ritardo al lavoro'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Wenn der Arbeitnehmer manchmal über die strenge Arbeit reklamiert.',
			'fr' => 'Si l\'employé se plaint de la dureté de son travail.',
			'it' => 'quando l\'impiegato si lamenta per il lavoro pesante'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Wenn der Arbeitnehmer beim Diebstahl von Werkzeugen erwischt wird. ',
			'fr' => 'Si l\'employé a été pris en flagrant délit de vol des outils.',
			'it' => 'quando l\'impiegato viene colto in flagrante a rubare degli utensili di lavoro'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Wenn der Arbeitnehmer sich auf eine andere Arbeitsstelle beworben hat.',
			'fr' => 'Si l\'employé a postulé pour un travail dans une autre entreprise.',
			'it' => 'quando l\'impiegato concorre per un\'altro posto di lavoro. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Andi hat per 1. Juli eine neue Arbeitsstelle. Weil er durch Temporärarbeit jedoch mehr verdienen kann, tritt er diese nicht wie vereinbart an. Der geprellte Arbeitgeber macht Schadenersatz in der Höhe von 1/4 des vereinbarten Monatslohnes plus Ersatz des weiteren Schadens geltend. Richtig oder falsch?',
	'fr' => 'Andrea a un nouveau travail pour le 1er juillet. Parce qu\'il peut gagner plus d\'argent en travaillant de manière temporaire, il ne se présent pas à son nouveau poste. l\'employeur en colèreréclame une compensation financière s\'élevant à 1/4 du salaire mensuel convenu ainsi qu\'une compensation pour divers dommages. Vrai ou faux ?',
	'it' => 'Andrea avrebbe, per il 1° luglio, un nuovo posto di lavoro. Siccome però con lavori temporanei riesce a guadagnare di più, non si presenta al suo nuovo posto come previsto. Il datore di lavoro arrabbiatissimo chiede un risarcimento dei danni di ¼ dello stipendio mensile previsto, più altri risarcimenti per danni vari.'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Wann kann der Arbeitgeber einer Schwangeren frühestens kündigen?',
	'fr' => 'Quand est-ce qu\'un employeur peux résilier le contrat de travail d\'une femme enceinte ?',
	'it' => 'Quando un datore di lavoro può dare la disdetta a una donna incinta:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => '16 Wochen nach der Niederkunft',
			'fr' => '16 semaines après l\'accouchement',
			'it' => '16 settimane dopo il parto '
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Zu keiner Zeit',
			'fr' => 'A aucun moment',
			'it' => 'mai durante la gravidanza'
		),
		),
	
	2 => array(
		'answer' => array(
			'de' => 'Jederzeit während der Schwangerschaft',
			'fr' => 'A tout moment pendant la grosses',
			'it' => 'In ogni momento durante la gravidanza '
		),
	),
	3 =>array(
		'answer' => array(
			'de' => '10 Wochen vor der Geburt des Kindes',
			'fr' => '10 semaines avant l\'accouchement',
			'it' => '10 settimane prima del parto'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Ein Lehrvertrag bedarf der Genehmigung durch das Kantonale Amt für Berufsbildung, welches die Funktion einer Aufsichts- und Beratungsstelle einnimmt.',
	'fr' => 'Un contrat d\'apprentissage doit être approuvé par le service de la formation professionnelle du canton. Ce service tient le rôle d\'organe de supervision et de conseil.',
	'it' => 'Un contratto di tirocinio necessita del consenso dell\'ufficio cantonale di lavoro che veste il ruolo di istanza di supervisione, di controllo e di consulenza: '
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Tina erklärt Reto, dass die gesetzliche Probezeit von 3 Monaten gilt, wenn sein Arbeitsvertrag keine Probezeit vorsieht.',
	'fr' => 'Tina explique à René que sans clause spécifique dans son contrat de travail, la période d\'essai légale est de 3 mois.',
	'it' => 'Tina spiega a Luca che il periodo di prova previsto dalla legge, di 3 mesi, è valido solo se il suo contratto di lavoro non prevede alcun periodo di prova: '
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Der Gesamtarbeitsvertrag regelt folgendes:',
	'fr' => 'La convention collective de travail traite notamment: ',
	'it' => 'Il contratto collettivo di lavoro si occupa di:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Lehrlingsprobleme',
			'fr' => 'des problèmes avec les apprentis',
			'it' => 'problemi con apprendisti,'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Minimallöhne für Arbeitnehmer',
			'fr' => 'de salaires minimaux pour les travailleurs',
			'it' => 'salari minimi ai dipendenti'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Geschäftsabschluss',
			'fr' => 'de conclusions d\'affaires',
			'it' => 'conclusione di affari'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Neueinstellung eines Arbeitnehmers',
			'fr' => 'de l\'engagement de nouveaux travailleurs',
			'it' => 'assunzione di nuovi collaboratori'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Welche Kündigungsfristen gelten bei einem Arbeitsverhältnis über 1 Jahr?',
	'fr' => 'Quels délais de congés s\'appliquent à des rapports de travail de plus d\'une année?',
	'it' => 'A quanto ammonta il periodo di disdetta per un lavoro durato oltre un anno:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => '3 Monate',
			'fr' => '3 mois',
			'it' => '3 mesi'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => '1 Monat',
			'fr' => '1 mois',
			'it' => '1 mese'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => '2 Monate',
			'fr' => '2 mois',
			'it' => '2 mesi'
		),
		'correct' => 'on'
	),
	3 =>array(
		'answer' => array(
			'de' => '2 Wochen',
			'fr' => '2 semaines',
			'it' => '2 settimane'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);

$question = array(
	'de' => 'Welche gesetzlichen Formvorschriften gelten beim Abschluss eines Einzelarbeitsvertrags?',
	'fr' => 'Quelles sont les formalités légales qui sont appliquées pour un contrat individuel de travail ?',
	'it' => 'Quali sono le norme legali che si applicano a un contratto individuale di lavoro:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Öffentliche Beurkundung',
			'fr' => 'Acte authentique',
			'it' => 'atto autentico'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'qualifizierte Schriftlichkeit',
			'fr' => 'Forme écrite qualifiée',
			'it' => 'forma scritta qualificata'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Formfreiheit, d.h. auch ein mündlicher Vertrag',
			'fr' => 'Forme libre (aussi un contrat oral)',
			'it' => 'forma libera (anche verbale)'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'einfache Schriftlichkeit',
			'fr' => 'Forme écrite simple',
			'it' => 'forma scritta semplice'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);



$question = array(
	'de' => 'Wichtiges Abgrenzungskriterium vom Auftrag zum Arbeitsvertrag ist das Subordinationsverhältnis. Was versteht man darunter?',
	'fr' => 'La relation de subordination est un critère de différence important entre le contrat et le contrat de travail. Quelle est la définition de la relation de subordination? ',
	'it' => 'Un elemento importante del contratto di lavoro è la subordinazione. Cosa significa?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Ein Arbeitsvertrag muss zwingend entgeltlich sein.',
			'fr' => 'Un contrat de travail porte impérativement sur une activité rémunérée.',
			'it' => 'Un contratto di lavoro deve essere obbligatoriamente remunerato.'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Der Arbeitnehmer arbeitet in fremdem Namen und auf fremde Rechnung.',
			'fr' => 'Le salarié ne travaille pas en son nom et pour son propre compte.',
			'it' => 'Il lavoratore lavora in nero .'
		),
	),
	2 =>array(
		'answer' =>array(
			'de' => 'Der Arbeitsvertrag ist ein Dauerschuldverhältnis.',
			'fr' => 'Le contrat de travail est un rapport d\'obligation durable.',
			'it' => 'Il contratto di lavoro rappresenta un rapporto di debito duraturo.'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Der Arbeitgeber hat gegenüber dem Arbeitnehmer ein umfassendes Weisungsrecht, da er über Art, Umfang und Organisation der zu leistenden Arbeit Weisungen erteilen kann.',
			'fr' => 'Face à l\'employé, l\'employeur a un droit de donner des instructions étendu, puisqu\'il peut donner des instructions sur l\'espèce de travail à effectuer, son étendue et son organisation.',
			'it' => 'Il datore di lavoro ha un diritto globale di istruzione verso il lavoratore e può impartire istruzioni sulla natura del lavoro, la portata e la sua organizzazione.'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);


$question = array(
	'de' => 'Silvan genehmigt sich ein Stück Kuchen in einem Cafe. Als gelernter Kellner merkt er sofort, dass die Serviertochter – aufgrund von Personalmangel – völlig überfordert ist. Da er gerade Zeit hat, bietet er seine              Hilfe an, womit die Chefin einverstanden ist. Täglich hilft er fortan zu den Spitzenzeiten einige Stunden aus. Am Ende des Monats verlangt er Lohn. Die Chefin behauptet, er habe keinen Anspruch darauf, da sie              keinen Vertrag geschlossen hätten. Wer hat recht? (vgl. Art. 320 Abs. 2 OR)',
	'fr' => 'Sylvain déguste une pâtisserie dans un café. Il est serveur de métier, et remarque immédiatement que la serveuse est complètement dépassée à cause du manque de personnel. Comme il a le temps, il propose son aide,              que la cheffe accepte. Tous les jours, Sylvain travaille donc pendant quelques heures aux heures de pointe. A la fin du mois, il réclame un salaire.  La cheffe prétend qu\'il n\'y a pas droit, puisqu\'aucun             contrat n\'a été conclu. Qui a raison? (Voir art. 320 al. 2 CO)',
	'it' => 'Tina spiega a Luca che il periodo di prova previsto dalla legge, di 3 mesi, è valido solo se il suo contratto di lavoro non prevede alcun periodo di prova: '
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Die Chefin',
			'fr' => 'la cheffe',
			'it' => 'La direzione è nel diritto.'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Silvan',
			'fr' => 'Sylvain',
			'it' => 'La direzione ha torto.'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][7]);



?>
