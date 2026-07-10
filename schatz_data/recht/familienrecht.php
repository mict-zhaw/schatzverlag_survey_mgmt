<?php
$question = array(
	'de' => 'Um die Familienwohnung zu kündigen, braucht es die Unterschrift beider Ehegatten.',
	'fr' => 'Il faut la signature des deux époux pour résilier l\'appartement familial.',
	'it' => 'Ci vuole la firma di entrambi i coniugi per disdire l\'abitazione coniugale:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'giusto,'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'sbagliato,'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Die Ehegatten haben eine gegenseitige Auskunftspflicht über Schulden, Einkommen und Vermögen. ',
	'fr' => 'Les époux ont un devoir mutuel d\'information sur leurs dettes, revenus et fortunes. ',
	'it' => 'I coniugi hanno il dovere di informare il partner sui loro debiti, sostanza e reddito:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Das Verlöbnis ist ein privates Versprechen zweier Menschen, in der Zukunft die Ehe einzugehen.',
	'fr' => 'Les fiançailles sont la promesse privée de deux personnes de se marier dans l\'avenir. ',
	'it' => 'Il fidanzamento è una promessa privata tra due persone in vista di un futuro matrimonio:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Zum Heiraten braucht es nach Gesetz eine kirchliche Trauung. ',
	'fr' => 'Il faut se marier à l\'église pour être marié légalement.',
	'it' => 'Affinché il matrimonio sia valido legalmente, bisogna sposarsi in chiesa:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Eine Eheschliessung verlangt eine zivile Trauung mit zwei Zeugen auf dem Zivilstandesamt. ',
	'fr' => 'Un mariage requiert une célébration civile avec deux témoins devant l\'office de l\'état civil',
	'it' => 'Il matrimonio richiede una cerimonia civile con due testimoni e l\'ufficiale di stato civile:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Jeder Ehegatte kann die eheliche Gemeinschaft für die laufenden Bedürfnisse der Familie vertreten; es haftet jedoch immer nur derjenige Ehegatte, der in dem Sinn ein Rechtsgeschäft unterschrieben hat.',
	'fr' => 'Chaque époux peut représenter le couple pour les besoins courants de la famille; toutefois, c\'est celui qui a signé un acte qui en répond.',
	'it' => 'Ognuno dei coniugi può rappresentare l\'unione coniugale per i bisogni correnti; tuttavia solo quello che ha firmato un impegno ne deve rispondere:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Was heisst "Rechtsfähigkeit"?',
	'fr' => 'Que signifie jouissance des droits civils?',
	'it' => 'Cosa significa "godere dei diritti civili"'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Die Möglichkeit, nach rechts abzubiegen.',
			'fr' => 'la possibilité de biffurquer à droite',
			'it' => 'avere la possibilità di svoltare a destra'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Rechtsfähigkeit heisst Pflichten erfüllen.',
			'fr' => 'remplir ses devoirs',
			'it' => 'adempiere i propri doveri'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Mit der Mündigkeit wird man rechtsfähig.',
			'fr' => 'on jouit des droits civils dès la majorité',
			'it' => 'si gode dei diritti civili dalla maggior età'
		),
	),
	3 =>array(
		'answer' =>array(
			'de' => 'Die Fähigkeit, Träger von Rechten zu sein.',
			'fr' => 'chacun jouit des droits civils',
			'it' => 'ognuno gode dei diritti civili'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Was heisst "ordentlicher Güterstand" bei einer Eheschliessung?',
	'fr' => 'Comment s\'appelle le régime matrimonial ordinaire?',
	'it' => 'Come si chiama il regime dei beni ordinario:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Gütertrennung',
			'fr' => 'séparation des biens',
			'it' => 'separazione dei beni'
		),
	),
	1 =>array(
		'answer' =>array(
			'de' => 'Errungenschaftsbeteiligung',
			'fr' => 'participation aux acquêts',
			'it' => 'partecipazione agli acquisti'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' => 'Eheversprechen',
			'fr' => 'promesse de mariage',
			'it' => 'promessa nuziale'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Gütergemeinschaft',
			'fr' => 'communauté de biens',
			'it' => 'comunione dei beni'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Ist ein noch nicht geborenes Kind erbfähig?',
	'fr' => 'Un enfant pas encore né peut-il hériter?',
	'it' => 'un bimbo non ancora nato può ereditare:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Ja, unter der Voraussetzung, dass es eine Stunde am Leben bleibt.',
			'fr' => 'à condition qu\'il reste en vie une heure au moins',
			'it' => 'a condizione che viva almeno un\'ora'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Erst nach einem Lebensjahr.',
			'fr' => 'après une année de vie',
			'it' => 'dopo un anno di vita'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Ja, unter der Voraussetzung, dass es lebendig geboren wird.',
			'fr' => 'à condition de naître vivant',
			'it' => 'a condizione che nasca vivo'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Nein, erst das geborene Kind ist erbfähig.',
			'fr' => 'non, seul un enfant né peut hériter',
			'it' => 'no, solo un bambino vivo può ereditare'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Wie kann die Wirtin Klara erkennen, dass Olaf wegen seiner Spielsucht unter Vormundschaft steht?',
			'Klara erkennen, dass Olaf wegen seiner Spielsucht unter Vormundschaft steht?',
	'fr' => ' Comment la restauratrice Clara peut savoir qu\'Olaf est sous tutelle en raison de sa dépendance aux jeux ?',
	'it' => 'Come può sapere la gerente Clara se Olaf, dipendente dal gioco, sia sotto tutela:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Im Amtsblatt die Veröffentlichungen der Vormundschaft lesen',
			'fr' => 'Lire la feuille des avisofficiels',
			'it' => 'leggere il foglio ufficiale'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Auf das Grundbuchamt gehen',
			'fr' => 'Aller demander à l\'office du registre foncier ',
			'it' => 'chiedere al registro fondiario'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Das Handelsregister konsultieren',
			'fr' => 'Consulter le registre du commerce',
			'it' => 'consultare il registro di commercio'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Die Tageszeitung lesen',
			'fr' => 'Lire les journaux quotidiens',
			'it' => 'leggere i quotidiani'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Was bedeutet ein Leben im Konkubinat?',
	'fr' => 'Que signifie vivre en concubinage?',
	'it' => 'Cosa significa "concubinato":'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Gütergemeinschaft',
			'fr' => 'Communauté de biens',
			'it' => 'comunione dei beni'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Ehevertrag',
			'fr' => 'Contrat de mariage',
			'it' => 'contratto matrimoniale'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Eheversprechen',
			'fr' => 'Promesse de mariage',
			'it' => 'promessa nuziale'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Zusammenleben ohne Trauschein',
			'fr' => 'Vie commune sans mariage',
			'it' => 'vita in comune senza matrimonio'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Unter welchem Güterstand leben die meisten Ehegatten?',
	'fr' => 'À quel régime matrimonial sont soumis la plupart des couples mariés? ',
	'it' => 'Sotto quale regime dei beni vive la maggioranza dei coniugi in Svizzera?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Errungenschaftsbeteiligung',
			'fr' => 'Participation aux acquêts',
			'it' => 'partecipazione agli acquisti'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' =>array(
			'de' => 'Gütertrennung',
			'fr' => 'Séparation des biens',
			'it' => 'separazione dei beni'
		),
	),
	2 =>array(
		'answer' =>array(
			'de' => 'Gütergemeinschaft',
			'fr' => 'Communauté de biens',
			'it' => 'comunione dei beni'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Unter keinem Güterrecht',
			'fr' => 'A aucun régime matrimonial',
			'it' => ' alcun regime dei beni'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Welche Konsequenz ist nach ZGB bei Trunksucht möglich?',
	'fr' => 'Quelles sont les conséquences que prévoit le Code civil en cas d\'ivresse?',
	'it' => 'Quali sono le conseguenze previste dal Codice civile in caso di alcolemia:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Man wird aus der Krankenkasse ausgeschlossen.',
			'fr' => 'On est exclu de l\'assurance.',
			'it' => 'si è esclusi dalla copertura assicurativa'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Man wird unter Vormundschaft gestellt.',
			'fr' => 'On est placé sous tutelle.',
			'it' => 'si è messi sotto tutela'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' => 'Der Pass wirdbeschlagnahmt.',
			'fr' => 'Le passeport sera confisqué.',
			'it' => 'si procede al ritiro del passaporto'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Die Franchise bei der Krankenkasse wird erhöht.',
			'fr' => 'La franchise de l\'assurance maladie sera augmentée.',
			'it' => 'la franchigia della cassa malati aumenta'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Marc hat eine aussereheliche Tochter. Ist er mit dieser verwandt?',
	'fr' => 'Marc a une fille née hors mariage. Est-ce que les deux ont un lien de parenté? ',
	'it' => 'Marco ha una figlia naturale. Si trova in uno stato di parentela con questa figlia:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Nein, da die Verwandtschaft zum Kind nur durch Heirat entstehen kann.',
			'fr' => 'Non, car un lien de parenté avec un enfant ne peut se créer que par un mariage. ',
			'it' => 'no, siccome la paternità verso la figlia avviene solamente per matrimonio'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ja, aber das Kindsverhältnis zum Vater entsteht erst durch Anerkennung oder Vaterschaftsurteil.',
			'fr' => 'Oui, mais le lien parenté n\'existe que par reconnaissance de la fille par le père ou par jugement. ',
			'it' => 'sì, se la figlia viene riconosciuta da Marco o dal tribunale'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Ja, das Kindsverhältnis entsteht mit der Geburt.',
			'fr' => 'Oui, le lien de parenté existe dès la naissance. ',
			'it' => 'sì, la paternità della figlia avviene automaticamente con la nascita di quest\'ultima'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Nein, das Kindsverhältnis entsteht erst mit der Mündigkeit des Kindes.',
			'fr' => 'Non, le lien de parenté naît avec la majorité de l\'enfant. ',
			'it' => 'no, la paternità nasce solo con il compimento del 18° anno'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Ein Lehrling möchte vier Monate nach Vertragsabschluss (Lehrvertrag) aus dem Vertrag aussteigen und beruft sich auf seine Unmündigkeit.',
	'fr' => 'Un apprenti aimerait se départir de son contrat d\'apprentissage après quatre mois. Il invoque le fait qu\'il est encore mineur.',
	'it' => 'Un apprendista vorrebbe sciogliere il contratto di tirocinio dopo 4 mesi, invocando la minor età:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Der Lehrling handelt rechtsmissbräuchlich, was vom Gesetz nicht geschützt wird.',
			'fr' => 'L\'apprenti commet un abus de droit, ce qui n\'est pas protégé par la loi',
			'it' => 'l\'apprendista commette un abuso del diritto, non è protetto dalla legge'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Lehrling handelt nicht vertragsbrüchig.',
			'fr' => 'l\'apprenti ne viole pas le contrat',
			'it' => 'l\'apprendista non viola il contratto'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Der Lehrling bzw. sein Vormund hätte den Vertrag nie unterschreiben dürfen.',
			'fr' => 'l\'apprenti, resp. son représentant légal, n\'auraient jamais dû signer le contrat',
			'it' => 'l\'apprendista e il suo rappresentante legale non avrebbero mai dovuto firmare il contratto'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Ein Lehrvertrag ist grundsätzlich missbräuchlich.',
			'fr' => 'un contrat d\'apprentissage est par définition abusif',
			'it' => 'un contratto di tirocinio è abusivo per definizione'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Was umfasst unter anderem die Errungenschaft des Ehegatten?',
	'fr' => 'Que sont les acquêts?',
	'it' => 'Cosa sono gli acquisti:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Sachen zum persönlichen Gebrauch',
			'fr' => 'objets à usage personnel',
			'it' => 'oggetti di uso personale'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Erträge aus dem Eigengut',
			'fr' => 'ensemble des biens acquis par les époux pendant le mariage',
			'it' => 'insieme di beni acquisiti dagli sposi durante il matrimonio'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Ersatzanschaffung aus dem Eigengut',
			'fr' => 'biens acquis en remploi des biens propres',
			'it' => 'beni acquistati in sostituzione di beni propri'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Eingebrachte Vermögenswerte',
			'fr' => 'actifs apportés lors du mariage',
			'it' => 'attività conseguite fuori dal matrimonio'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Welche Heirat ist zulässig?',
	'fr' => 'Quel mariage est licite?',
	'it' => 'Quale dei seguenti matrimoni è permesso:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Cousin Karl heiratet Cousine Rahel.',
			'fr' => 'Le cousin Charles épouse sa cousine Rahel',
			'it' => 'il cugino Carlo sposa la cugina Rachele'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'Stiefmutter Sophia heiratet Stiefsohn Julius.',
			'fr' => 'La belle-mère (nouvelle mère) Sophia épouse son beau-fils Julius',
			'it' => 'la suocera Sofia sposa il genero Giulio'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Vater Josef heiratet Adoptivtochter Anna.',
			'fr' => 'Le père Joseph épouse sa fille adoptive Anna',
			'it' => 'il padre Giuseppe sposa la figlia adottiva Anna'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Hans möchte sich von Rita scheiden lassen. Er packt also seine sieben Sachen und nimmt sich ein Hotelzimmer. Am Tag darauf reicht er seine Scheidungsklage beim Gericht ein. Rita möchte noch eine Bedenkzeit haben. Kann Hans sofort die Scheidung verlangen?',
	'fr' => 'Jean aimerait divorcer de Rita. Il plie bagage et va à l\'hôtel. Le jour suivant, il dépose sa demande de divorce au tribunal. Rita aimerait un temps de réflexion. Jean peut-il demander le divorce immédiatement?',
	'it' => 'Gianni vorrebbe divorziare da Rita. Fa i bagagli e si sposta in un albergo. Il giorno seguente deposita la domanda di divorzio al tribunale. Rita vorrebbe avere un periodo di riflessione. È possibile chiedere un divorzio immediato:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Ja',
			'fr' => 'oui',
			'it' => 'si'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Nein, die Ehegatten müssen mindestens zwei Jahre getrennt gelebt haben.',
			'fr' => 'Non, les époux doivent vivre séparés pendant au moins 2 ans',
			'it' => 'no, gli sposi devono vivere separati per almeno due anni'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Nein, die Ehegatten müssen ein Jahr getrennt gelebt haben.',
			'fr' => 'Non, les époux doivent avoir vécu séparément pendant 1 an',
			'it' => 'no, gli sposi devono essere stati separati per almeno 1 anno'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Ja, wenn er Rita eine hohe Abgeltungssumme zahlt.',
			'fr' => 'Oui, si Rita paie une indemnisation',
			'it' => 'si, se Rita paga un\'indennità'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Mike und Susan sind mitten im Scheidungsverfahren, sie haben ein gemeinsames Begehren um Scheidung eingereicht und hatten bereits vor dem Gericht gesprochen. Nun verunfallt Mike tödlich. Kann die Ehe als geschieden angeschaut werden?',
	'fr' => 'Mike et Susan sont en instance de divorce. Ils ont déposé une requête commune et ont déjà été entendus par le tribunal. Mike meurt dans un accident. Le mariage est-il (théoriquement) considéré comme dissout par divorce?',
	'it' => 'Mike e Susanna stanno divorziando; hanno presentato istanza comune di divorzio e sono già stati sentiti dal giudice. Mike muore in un incidente automobilistico. Il matrimonio può essere considerato dissolto per divorzio:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Ja',
			'fr' => 'Oui',
			'it' => 'si'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Nein',
			'fr' =>'Non ',
			'it' => 'no'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Sandra (Hausfrau) und Mirko (Banker) haben vor der Ehe die Gütertrennung vereinbart. Sandra erwartet nun ein Kind und wird so schnell nicht mehr in die Berufswelt einsteigen. Ein Freund erklärt, die Gütertrennung sei, falls Mirko sich scheiden lassen will, nicht vorteilhaft. Richtig oder falsch? ',
	'fr' => 'Sandra (femme au foyer) et Mirko (banquier) se sont mariés sous le régime de la séparation de biens. Sandra est enceinte et ne reprendra pas de travail prochainement. Un ami lui explique que, si Mirko veut divorcer, la séparation de biens n\'est pas à son avantage. Vrai ou faux? ',
	'it' => 'Sandra (casalinga) e Mirko (banchiere) hanno scelto, prima del matrimonio, la separazione dei beni. Sandra ora aspetta un bambino e non rientrerà così presto nel mondo del lavoro. Un amico le spiega, che la separazione dei beni non è vantaggiosa per lei nel caso in cui Mirko chiedesse il divorzio:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Esther und Hugo sind verheiratet und unterstehen dem ordentlichen Güterstand der Errungenschaftsbeteiligung. Wie ist die Verwaltung und Nutzung des Vermögens in der Ehe gesetzlich geregelt?',
	'fr' => 'Esther et Hugo sont mariés et sont soumis au régime ordinaire de la participation aux acquêts. Comment sont réglées la gestion et la jouissance de la fortune dans la loi? ',
	'it' => 'Paolo e Francesca sono sposati e vivono con il regime della partecipazione agli acquisti. Come sono regolati la custodia e l\'usufrutto della sostanza coniugale:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Jeder verwaltet sein Vermögen alleine.',
			'fr' => 'Les époux gèrent la fortune ensemble.',
			'it' => 'i coniugi amministrano la sostanza coniugale insieme'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Die Ehegatten verwalten das Vermögen gemeinsam.',
			'fr' => 'Chacun gère sa propre fortune.',
			'it' => 'ognuno amministra la propria sostanza da solo'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Hugo verwaltet als Mann und Haupt der Familie das ganze Vermögen.',
			'fr' => 'Hugo, chef de famille, gère toute la fortune.',
			'it' => 'Paolo, come uomo, si occupa della sostanza coniugale'
		),
	),
	3 =>array(
		'answer' =>array(
			'de' => 'Esther ist emanzipiert und verwaltet das eheliche Vermögen.',
			'fr' => 'Esther, émancipée, gère la fortune du couple.',
			'it' => 'Francesca è emancipata e così amministra lei la sostanza coniugale.  '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Unter "Vorschlag" ist das während der Ehe gemeinsam Ersparte zu verstehen.',
	'fr' => 'Par "bénéfice", on entend les économies communes faites pendant le mariage. ',
	'it' => 'Per "acquisti" si intendono i risparmi accumulati durante il matrimonio:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Ein aussereheliches Kind erhält sofort nach der Geburt einen Beistand, der die Rechte des Kindes (z.B. Kindsverhältnis zum Vater) wahrnimmt.',
	'fr' => 'Immédiatement après la naissance d\'un enfant né hors mariage, on lui nomme un curateur qui défend ses droits (p.ex. le lien de filiation avec le père).',
	'it' => 'Un figlio naturale riceve immediatamente dopo la nascita un curatore che  veglia sui diritti del neonato (p. es. contatti col padre): '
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Erfüllt ein Ehegatte seine Unterhaltspflicht gegenüber der Familie nicht, so kann das Gericht dessen Arbeitgeber anweisen, den Lohn teilweise an den anderen Ehegatten zu leisten.',
	'fr' => 'Si un époux viole son obligation d\'entretien envers la famille, un tribunal peut ordonner à son employeur de verser une partie du salaire directement à l\'autre conjoint. ',
	'it' => 'Se un coniuge non adempie i suoi obblighi alimentari verso la famiglia il tribunale può obbligare il rispettivo datore di lavoro a versare parte del salario direttamente all\'altro coniuge: '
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);

$question = array(
	'de' => 'Leo und Tina befinden sich im Scheidungsverfahren. Tina erklärt Leo, dass sie den gemeinsamen Haushalt zumindest für die Dauer des Verfahrens aufheben möchte und ausziehen will. Leo erwidert, dass das ungesetzlich sei, da sie ja noch verheiratet seien. Richtig oder falsch?',
	'fr' => 'Olivier et Tina sont en instance de divorce. Tina explique à Leo qu\'elle désire dissoudre le ménage commun et lui communique son intention de déménager. Leo répond que c\'est contraire à la loi, car ils sont encore mariés. Vrai ou faux? ',
	'it' => 'Leo e Tina stanno divorziando. Tina spiega a Leo che vorrebbe lasciare l\'alloggio comune, per lo meno durante la durata del divorzio e alloggiare presso un\'amica. Leo replica che questo è contro la legge in quanto sono ancora sposati: '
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);



$question = array(
	'de' => 'Die 17-jährige Silvia ist schwanger und möchte unbedingt noch vor der Geburt ihres Kindes ihren 20-jährigen Freund heiraten. Was raten Sie ihr?',
	'fr' => 'Sylvie, 17 ans, est enceinte et aimerait absolument épouser son ami de 20 ans avant la naissance de l\'enfant. Que lui conseillez-vous?',
	'it' => 'La diciassettenne Silvia vorrebbe sposare, prima della nascita del loro bambino, il suo amico ventenne. Cosa le si può consigliare:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Eine Heirat ist nur möglich, wenn ihre Eltern zustimmen.',
			'fr' => 'Un mariage n\'est possible que si ses parents sont d\'accord.',
			'it' => 'Il matrimonio può essere celebrato solo se i genitori vi acconsentono.'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Eine Heirat ist möglich, wenn sie den Vater ihres ungeborenen Kindes heiratet.',
			'fr' => 'Un mariage est possible si elle épouse le père de son enfant avant sa naissance.',
			'it' => 'Il matrimonio è possibile solo se si sposa il padre del bambino.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Eine Heirat in der Schweiz ist nicht möglich, bevor sie das 18. Altersjahr zurück gelegt hat.',
			'fr' => 'En suisse, le mariage n\'est pas possible avant 18 ans accomplis.',
			'it' => 'Un matrimonio in Svizzera non può essere celebrato prima del compimento del 18° anno.'
		),
		'correct' => 'on'
	),
	3 =>array(
		'answer' =>array(
			'de' => 'Eine Heirat ist möglich, wenn sie von der Vormundschaftsbehörde eine Bewilligung erhält.',
			'fr' => 'Le mariage est possible si Sylvie obtient une autorisation de l\'autorité de tutelle.',
			'it' => 'Il matrimonio è possibile solo con l\'autorizzazione dell\'autorità tutoria.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);



$question = array(
	'de' => 'Nach welcher Zeit des Getrenntlebens kann ein Ehegatte die Scheidung auf jeden Fall verlangen?',
	'fr' => 'Après quel laps de temps de séparation un conjoint peut-il demander le divorce dans tous les cas?',
	'it' => 'Dopo quanto tempo una persona separata può chiedere il divorzio?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'immer sofort',
			'fr' => 'toujours  tout de suite',
			'it' => 'sempre subito'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => '1 Jahr',
			'fr' => '1 année',
			'it' => '1 anno'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '2 Jahre',
			'fr' => '2 ans',
			'it' => '2 anni'
		),
		'correct' => 'on'
	),
	3 =>array(
		'answer' =>array(
			'de' => '3 Jahre',
			'fr' => '3 ans',
			'it' => '3 anni'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);


$question = array(
	'de' => 'Welche Bedenkzeit muss das Gericht den Ehegatten bei einer Scheidung auf gemeinsames Begehren einräumen, bevor es die Scheidung ausspricht',
	'fr' => 'Combien de temps de réflexion le tribunal doit-il accorder aux conjoints en cas de divorce en consentement mutuel avant de prononcer le divorce?',
	'it' => 'Quanto tempo di riflessione concede il giudice ai coniugi che hanno presentato una richiesta comune di divorzio prima di pronunciarlo?'

);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Das liegt im Ermessen des Gerichts.',
			'fr' => 'Cela est laissé à l\'appréciation du tribunal.',
			'it' => 'a discrezione del giudice.'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => '½ Jahr',
			'fr' => '6 mois',
			'it' => '½ anno'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '9 Monate',
			'fr' => '9 mois',
			'it' => '9 mesi'
		),
		'correct' => 'on'
	),
	3 =>array(
		'answer' =>array(
			'de' => 'Keine',
			'fr' => 'aucun de temps de réflexion',
			'it' => 'alcuno'
		),
		'correct' => 'on'
	),
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);



$question = array(
	'de' => 'Bringt die verheiratete Mutter ein Kind zur Welt, ist nach dem Gesetz der Ehemann der Vater, auch wenn die Mutter mit einem anderen Mann ein sexuelles Verhältnis hatte. Richtig oder falsch?',
	'fr' => 'Lorsqu\'une femme mariée donne naissance à un enfant, son conjoint en est légalement le père, même si la mère a eu des relations sexuelles avec un autre homme. Juste ou faux? ',
	'it' => 'Una signora sposata mette al mondo un bambino. Secondo la legge il   marito è il padre del bambino anche se la donna l\'ha concepito con un   altro uomo. Giusto o sbagliato? '
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Richtig, die Vaterschaft kann aber vor Gericht angefochten werden.',
			'fr' => 'Juste, mais le père peut engager une action en paternité.',
			'it' => 'giusto, ma della paternità può essere chiesto il disconoscimento al giudice,'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'Falsch, die Mutter ist verpflichtet, den richtigen Vater zu melden.',
			'fr' => 'Faux, la mère est obligée de déclarer le vrai père.',
			'it' => 'sbagliato, la mamma ha il dovere di annunciare il vero padre.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);


$question = array(
	'de' => 'Wie lange dauert die Unterhaltspflicht der Eltern?',
	'fr' => 'Combien de temps dure l\'obligation d\'entretien des parents?',
	'it' => 'Quanto dura  l\'obbligo di mantenimento da parte dei genitori?'

);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Bis zur Mündigkeit des Kindes und wenn es dann noch keine angemessene Ausbildung hat, bis es eine entsprechende Ausbildung abgeschlossen hat, soweit dies den Eltern zugemutet werden kann.',
			'fr' => 'Jusqu\'à la majorité de l\'enfant et, s\'il n\'a pas encore de formation adéquate à ce moment-là, jusqu\'à ce qu\'il en ait terminée une, pour autant que les parents disposent des moyens nécessaires.',
			'it' => 'Fino alla maggior età del figlio ma se non ha ancora terminato la sua formazione, fino alla fine della formazione per quanto si possa ragionevolmente pretendere.'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'Nur bis zur Mündigkeit des Kindes.',
			'fr' => 'Jusqu\'à la majorité de l\'enfant seulement.',
			'it' => 'Solo fino al raggiungimento della maggior età'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Solange das Kind noch in der Ausbildung ist.',
			'fr' => 'Aussi longtemps que l\'enfant est en formation.',
			'it' => 'Finché il figlio è ancora in formazione'
		),
	),
	3 =>array(
		'answer' =>array(
			'de' => 'Höchstens bis das Kind 25-jährig ist.',
			'fr' => 'Au maximum jusqu\'à ce que l\'enfant ait 25 ans.',
			'it' => 'Al massimo fino al raggiungimento dei 25 anni.'
		),
	),
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);


$question = array(
	'de' => 'Was versteht man unter Konkubinat?',
	'fr' => 'Qu\'est-ce que le concubinage?',
	'it' => 'Cosa si intende per concubinato?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'verlobtes Paar',
			'fr' => 'couple de fiancés',
			'it' => 'Fidanzati'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'eheähnliche Lebensgemeinschaft',
			'fr' => 'partenariat pouvant être assimilé à une union matrimoniale',
			'it' => 'Relazione di fatto.'
		),
		
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'eingetragene Partnerschaft gleichgeschlechtlicher Paare',
			'fr' => 'partenariat enregistré de personnes du même sexe',
			'it' => 'Unione domestica registrata di persone dello stesso sesso.'
		),
	),
	3 =>array(
		'answer' =>array(
			'de' => 'geschiedenes Paar',
			'fr' => 'couple divorcé',
			'it' => 'Coppia divorziata'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);





$question = array(
	'de' => 'Wo ergibt sich KEIN  Ehehindernis?',
	'fr' => 'Dans quel cas n\'y a-t-il PAS d\'obstacle au mariage?',
	'it' => 'In quale caso non esiste impedimento al matrimonio?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'frühere (noch bestehende) Ehe',
			'fr' => 'mariage antérieur (encore existant)',
			'it' => 'Tra persone precedentemente sposate tra di loro.'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'gleichgeschlechtliches Paar',
			'fr' => 'couple de personnes du même sexe',
			'it' => 'Tra persone dello stesso sesso.'
		),
		
		
	),
	2 => array(
		'answer' => array(
			'de' => 'Ehe zwischen Cousin und Cousine',
			'fr' => 'mariage entre cousin et cousine',
			'it' => 'Tra cugini'
		),
		
		'correct' => 'on'
	),
	3 =>array(
		'answer' =>array(
			'de' => 'Ehe zwischen Halbgeschwister',
			'fr' => 'mariage entre demi-frère et demi-sœur',
			'it' => 'Tra fratellastri'
		),	
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);


$question = array(
	'de' => 'Welche Aussage zum ehelichen Güterrecht ist falsch?',
	'fr' => 'Laquelle des affirmations suivantes concernant le régime matrimonial est-elle fausse?',
	'it' => 'Quale affermazione sui beni coniugali è sbagliata?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Ein einmal gewählter Güterstand kann nicht mehr geändert werden.',
			'fr' => 'Une fois choisi, le régime matrimonial ne peut plus être changé.',
			'it' => 'Una volta scelto un regime matrimoniale, non può più essere modificato.'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'Das eheliche Güterrecht umschreibt die Wirkung der Ehe auf das Vermögen der Ehegatten.',
			'fr' => 'Le régime matrimonial définit l\'effet du mariage sur la fortune des conjoints.',
			'it' => 'Il regime dei beni matrimoniali stabilisce la proprietà dei beni dei coniugi. '
		),
		
		
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Ehegatten können zwischen den folgenden drei Güterständen wählen: Gütertrennung, Gütergemeinschaft, Errungenschaftsbeteiligung.',
			'fr' => 'Les conjoints peuvent choisi entre: la séparation des biens, la communauté de biens, la participation aux acquêts.',
			'it' => 'I coniugi posso scegliere tra la separazione dei beni: la comunione dei beni o la partecipazione agli acquisti.'
		),
		
		
	),
	3 =>array(
		'answer' =>array(
			'de' => 'Treffen die Ehegatten keine Wahl bezüglich des Güterstandes, unterstehen die Ehegatten den Vorschriften der Errungenschaftsbeteiligung',
			'fr' => 'Si les conjoints ne décident rien, ils sont soumis au régime de la participation aux acquêts.',
			'it' => 'Qualora i coniugi non trovano un accordo sul regime dei beni o non si esprimono, viene loro assegnato il regime ordinario, cioè la partecipazione agli acquisti.'
		),	
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][1]);


?>