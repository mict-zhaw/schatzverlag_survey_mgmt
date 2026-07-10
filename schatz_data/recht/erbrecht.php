<?php
$question = array(
	'de' => 'Welches sind die nächsten Erben eines Erblassers?',
	'fr' => 'Quels sont les héritiers d\'un défunt ?',
	'it' => 'Quali sono i prossimi eredi di un defunto:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Seine Nachkommen',
			'fr' => 'Ses descendants',
			'it' => 'i suoi discendenti.'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'Seine Geschwister und Eltern.',
			'fr' => 'Ses frères et sœurs et ses parents',
			'it' => 'fratelli, sorelle, come anche i genitori.'
		),
	),
	2 =>array(
		'answer' =>array(
			'de' => 'Sein überlebender Ehegatte',
			'fr' => 'Son conjoint',
			'it' => 'il coniuge superstite.'
		),
	),
	3 =>array(
		'answer' =>array(
			'de' => 'Diejenigen, welche er durch ein Testament einsetzt',
			'fr' => 'Les personnes qui figurent dans son testament',
			'it' => 'coloro che sono citati nel testamento.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Was verstehen Sie unter "enterben"?',
	'fr' => 'Qu\'est-ce que veux dire « déshériter » ?',
	'it' => 'Cosa si intende con  "diseredare":'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Ein Testament schreiben.',
			'fr' => 'Ecrire un testament.',
			'it' => 'escludere un erede dall\'eredità'
		),
	),
	1 =>array(
		'answer' =>array(
			'de' => 'Einem Erben den Pflichtteil entziehen.',
			'fr' => 'Exclure un héritier de sa succession.',
			'it' => 'sottrarre ad un erede la porzione legittima'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' =>array(
			'de' => 'Einem Erben den Pflichtteil zusprechen',
			'fr' => 'Octroyer une part de la succession légale à un héritier.',
			'it' => 'destinare una parte della successione a un erede'
		),
	),
	3 =>array(
		'answer' =>array(
			'de' => 'Ein Testament rückgängig machen',
			'fr' => 'Annuler un testament.',
			'it' => 'annullare un testamento'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Zu welchem Zeitpunkt erwerben die Erben die Erbschaft?',
	'fr' => 'A quel moment les héritiers obtiennent-ils le droit de succession ?',
	'it' => 'In quale momento gli eredi hanno diritto all\'eredità:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => '1 Monat nach Ableben des Erblassers',
			'fr' => '1 mois après la mort du défunt',
			'it' => '1 mese dopo che il pretore ha emesso il certificato ereditario'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'erst nach der Trauerfeier',
			'fr' => 'Après les funérailles',
			'it' => 'dopo che è stato steso l\'inventario successorio'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'mit dem Tod des Erblassers',
			'fr' => 'A la mort du testateur',
			'it' => 'con la morte del testatore'
		),
		'correct' => 'on'
	),
	3 =>array(
		'answer' => array(
			'de' => 'wenn der Notar das Erbschaftsinventar aufgenommen hat',
			'fr' => 'Une fois que le notaire a fait l\'inventaire de l\'héritage',
			'it' => 'con la firma del contratto ereditario'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Innert welcher Frist kann ein Erbe die Erbschaft ausschlagen?',
	'fr' => 'Dans quel délai un héritier peutrenoncer à la succession ?',
	'it' => 'Entro quale termine un erede può rinunciare all\'eredità:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'innert 3 Monaten',
			'fr' => 'Pendant trois mois',
			'it' => 'l\'erede deve rinunciare entro 180 giorni dopo aver preso conoscenza dell\'eredità'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'sofort',
			'fr' => 'Immédiatement',
			'it' => 'immediatamente dopo averne preso conoscenza, presso la pretura'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'innert 400 Tagen',
			'fr' => 'Pendant 400 jours',
			'it' => 'secondo la legge svizzera si può rinunciare solo se l\'eredità è deficitaria'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'niemals',
			'fr' => 'Jamais',
			'it' => 'lL\'erede può rinunciare fino a quando la successione non è stata suddivisa tra gli eredi'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Die Erbfolge (d.h. die Übernahme von Vermögen und Schulden) wird durch das Gesetz oder durch den Willen des Erblassers (Testament / Erbvertrag) geregelt. ',
	'fr' => 'La succession (c\'est-à-dire l\'acquisition des actifs et passifs) est réglementée par la loi ou par lavolonté du défunt. ',
	'it' => 'La successione (attivi e passivi) viene regolata dalla legge o secondo la volontà del defunto'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Hat der Erblasser keine Erben, so fällt die Erbschaft an den Staat. ',
	'fr' => 'Si le défunt n\'a pas d\'héritier, l\'héritage passe à l\'Etat. ',
	'it' => 'Se il defunto non lascia eredi l\'eredità passa allo Stato'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Die Erbfolge wird durch das ZGB geregelt.',
	'fr' => 'La dévolution est réglée dans le CC.',
	'it' => 'La successione è regolata dal CCS:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Paula ist der Meinung, dass sie ihren frisch geschiedenen Ehemann beerben kann; schliesslich waren sie 35 Jahre lang verheiratet. Richtig oder falsch? ',
	'fr' => 'Danielle est d\'avis qu\'elle peut hériter de son mari dont elle est récemment divorcée ; après tout, ils ont été mariés pendent 35 ans. Vrai ou faux ?',
	'it' => 'Daniela è dell\'opinione che può ereditare dal marito dal quale si è divorziata da poco; in fin dei conti sono stati sposati per ben 35 anni'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Jedermann, der urteilsfähig ist und das 18. Altersjahr zurückgelegt hat, kann seinen letzten Willen in einem Testament festhalten. ',
	'fr' => 'Toute personne qui a plus de 18 ans et quiest capable de discernement peut rédiger son testament.',
	'it' => 'Ogni persona che ha compiuto i 18 anni ed è capace di discernimento può redigere il proprio testamento.'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Der 17-jährige Tom ist schwer krank. Er möchte gerne, dass nach seinem Ableben sein bester Freund Tim sein Moped bekommt und schreibt ein entsprechendes Testament. Freundin Helen sagt ihm, dass er nach Gesetz noch zu jung sei, ein gültiges Testament zu schreiben.',
	'fr' => 'Thomas âgé de 17 ans est très malade. Il aimerait qu\'après sa mort, son meilleur ami Tim obtienne son vélomoteur. Ilrédige un testament. Son amie Simone lui dit qu\'il est légalement trop jeune pour que son testament soit valide. ',
	'it' => 'Tommaso ha 17 anni ed è gravemente ammalato. Vorrebbe che dopo la sua morte il suo migliore amico Valentino ricevesse il suo motorino. La sua volontà viene scritta in un testamento. La sua amica Simona gli dice però che data la sua età, per legge, non è possibile fare un testamento:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Edith hat soeben ihren Ehemann verloren. Aus dessen erster Ehe sind zwei Kinder vorhanden. Wie hoch ist der gesetzliche Erbanspruch von Edith?',
	'fr' => 'Marie a récemment perdu son mari qui était également le père de ses deux enfants. Quelle est la part d\'héritage qui lui revient?',
	'it' => 'Maria ha appena perso il marito. Dal matrimonio sono nati due figli. A quanto ammonta la parte di Maria:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => '1/3',
			'fr' => '1/3',
			'it' => '1/3'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => '1/2',
			'fr' => '1/2',
			'it' => '1/2'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' => '3/4',
			'fr' => '3/4',
			'it' => '3/4'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'alles',
			'fr' => 'tout',
			'it' => 'tutto'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Timo ist am Ende seines erfüllten Single-Lebens angekommen. Er ist der Meinung, dass er  seinen treuen Hund Lollypop als Erben einsetzen kann. Richtig oder falsch? ',
	'fr' => 'Thierry, célibataire, est en fin de vie et il est convaincu qu\'il peut donner son héritage à son chien fidèle Lollypop. Vrai ou faux ?',
	'it' => 'Giorgio, un  single, è alla fine della sua vita. È dell\'opinione che possa destinare l\'eredità al suo fedele cane Fuffi:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Wer sind die Erben des ersten Stammes?',
	'fr' => 'Qui sont les héritiers du premier degré?',
	'it' => 'Quali sono gli eredi di primo grado?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Kinder',
			'fr' => 'Enfants',
			'it' => 'i figli'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'Ehegatte',
			'fr' => 'Epoux',
			'it' => 'il coniuge'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Eltern',
			'fr' => 'Parents',
			'it' => 'i genitori'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Cousine, Cousin',
			'fr' => 'Cousin, cousine',
			'it' => 'cugini, cugine'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Der Erblasser hinterlässt seinen Ehegatten und drei Kinder. Die Erbmasse beträgt nach der güterrechlichen Teilung CHF 90\'000.-. Wie viel erhält jedes Kind? ',
	'fr' => 'Le défunt avait une épouse et trois enfants. Après la liquidation du régime matrimonial, la masse héréditaire s\'élève à CHF 90\'000.-. Combien reçoit chaque enfant?',
	'it' => 'Il defunto aveva moglie e tre figli; dopo la liquidazione del regime matrimoniale, la massa ereditaria ammonta a 90\'000.- Fr. Quanto riceve ogni figlio? '
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'CHF   5\'000,.',
			'fr' => 'CHF 5\'000.-',
			'it' => 'CHFR 5\'000.-'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'CHF 15\'000,-',
			'fr' => 'CHF 15\'000.-',
			'it' => 'CHFR 15\'000.-'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' => 'CHF 20\'000,-',
			'fr' => 'CHF 20\'000.-',
			'it' => 'CHFR 20\'000.-'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'CHF 25\'000,-',
			'fr' => 'CHF 25\'000.-',
			'it' => 'CHFR 25\'000.-'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Was ist mit "Willensvollstrecker" gemeint?',
	'fr' => 'Qu\'est-ce qu\'un exécuteur testamentaire ?',
	'it' => 'Cosa s\'intende con esecutore testamentario:?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Eine Vertrauensperson, die mit der Durchführung der Erbteilung beauftragt ist.',
			'fr' => 'Une personne de confiance qui est responsable de l\'exécution et de la répartition de l\'héritage.',
			'it' => 'Una persona di fiducia con l\'incarico di eseguire la divisione dell\'eredità.'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'Ein Notar, der das Testament vor den Erben verliest.',
			'fr' => 'Un notaire qui lit le testament devant les héritiers.',
			'it' => 'Un notaio che legge il testamento di fronte agli eredi.'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Ein Mediator, der zwischen den streitenden Erben schlichtet.',
			'fr' => 'Un médiateur qui apaise les querelles entre les héritiers.',
			'it' => 'Un mediatore che placa le liti tra gli eredi.'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Ein Beamter, der die überschuldete Erbschaft liquidiert.',
			'fr' => 'Un fonctionnaire qui liquide les dettes de l\'héritage.',
			'it' => 'Un impiegato del comune che liquida l\'eredità indebitata.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Berta möchte ihren Ehemann gegenüber den beiden Söhnen erbrechtlich bevorteilen. Was muss sie dazu vorkehren?',
	'fr' => 'Que doit faire Françoise si elle souhaite avantager son mari au détriment des ses enfants lors de sa succession ?',
	'it' => 'Francesca vuole privilegiare il marito nei confronti dei figli. Cosa deve fare?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Sie muss ihre Söhne zu einem Erbverzicht überreden.',
			'fr' => 'Elle doit convaincre ses enfants d\'abandonner l\'héritage.',
			'it' => 'Deve convincere i figli a rinunciare all\'eredità.'
		),
	),
	1 =>array(
		'answer' =>array(
			'de' => 'Sie muss ihre Söhne auf den Pflichtteil setzen.',
			'fr' => 'Elle doit mettre ses enfants sur la réserve successorale.',
			'it' => 'Deve lasciare ai figli la porzione legittima.'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' => 'Sie kann ihre Söhne enterben.',
			'fr' => 'Elle peut déshériter ses enfants.',
			'it' => 'Può diseredare i figli.'
		),
	),
	3 =>array(
		'answer' =>array(
			'de' => 'Sie kann ihren Ehemann gar nicht erbrechtlich bevorteilen.',
			'fr' => 'Elle ne peut pas avantager son mari.',
			'it' => 'Non è possibile avvantaggiare il marito.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Wie muss ein Testament verfasst werden, damit es einer allfälligen Anfechtung stand hält?',
	'fr' => 'De quelle manière un testament doit-il être rédigé pour éviter tout contestation judiciaire ?',
	'it' => ' Quali caratteristiche deve soddisfare un testamento per essere valido:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'handschriftlich, datiert und auf privatem Briefpapier',
			'fr' => 'Daté et rédigé à la main sur un papier format A4.',
			'it' => 'Redatto a mano su carta formato A4 e provvisto di data'
		),
	),
	1 =>array(
		'answer' =>array(
			'de' => 'mit der Schreibmaschine geschrieben und persönlich unterschrieben',
			'fr' => 'Ecrità la machine à écrire et signé personnellement.',
			'it' => 'Scritto con la macchina da scrivere e firmato personalmente'
		),
	),
	2 =>array(
		'answer' =>array(
			'de' => 'vom Notar verfasst, persönlich unterschrieben und datiert',
			'fr' => 'Préparé par le notaire, daté et signé personnellement.',
			'it' => 'Redatto dal notaio, firmato e datato personalmente'
		),
	),
	3 =>array(
		'answer' =>array(
			'de' => 'handschriftlich, persönlich datiert und unterschrieben',
			'fr' => 'Ecrit à la main, signé et daté personnellement.',
			'it' => 'Redatto personalmente e per intero a mano, firmato e datato personalmente'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Paul ist gestorben und hinterlässt seiner Ehefrau Klara und seinem Sohn Xaver nur Schulden. Wie sollten die Erben vorgehen?',
	'fr' => 'A la mort de Paul sa femme et son fils Mario n\'hérite que de dettes. Que doivent faireles héritierscette situation ?',
	'it' => 'Paolo è deceduto e lascia alla moglie Clara ed al figlio Matteo solo un\'eredità irrisoria. 
Quali sono le possibilità per acquisire l\'intero patrimonio successorio:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Sie sollten die Erbschaft ausschlagen.',
			'fr' => 'Ils doivent répudier l\'héritage.',
			'it' => 'ogni erede può chiedere il beneficio d\'inventario'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' =>array(
			'de' => 'Sie sollten nur mit Hilfe eines Notars die Erbschaft annehmen.',
			'fr' =>'Ils doivent accepter l\'héritage par un notaire.',
			'it' => 'ogni erede può chiedere la liquidazione dell\'eredità'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Sie sollten die Erbschaft verprassen.',
			'fr' => 'Ils doivent dilapider l\'héritage.',
			'it' => 'tutti e due possono contestare di essere eredi'
		),
	),
	3 =>array(
		'answer' =>array(
			'de' => 'Sie können gar nichts machen.',
			'fr' => 'Ils ne peuvent rien faire.',
			'it' => 'ognuno dei due può rinunciare all\'eredità.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Was verstehen Sie unter "Pflichtteil"?',
	'fr' => 'Qu\'est-ce que la « réserve successorale » ?',
	'it' => 'Cosa si intende per porzione legittima?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Der Teil der Erbschaft, den der Erblasser als Erbschaftssteuern zahlen muss.',
			'fr' => 'C\'est la partie de l\'héritage que le testateur doit payer comme impôts sur les successions.',
			'it' => 'quella parte dell\'eredità che il defunto deve pagare come tassa di successione'
		),
	),
	1 =>array(
		'answer' =>array(
			'de' => 'Mindestanteil bzw. Quote der Erbschaft, welcher den pflichtteilsberechtigten Erben zusteht und über die der Erblasser nicht frei verfügen kann.',
			'fr' => 'C\'est le pourcentage ou le ratio minimum de l\'héritage destiné aux héritiers légaux et pour lequel le testateur ne peut disposer librement.',
			'it' => 'parte o quota minima dell\'eredità che è dovuta agli eredi per legge e sulla quale il defunto non può disporre liberamente'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' => 'Quote der Erbschaft, über welche der Erblasser frei verfügen kann.',
			'fr' => 'Part de l\'héritage sur laquelle le testateur peut disposer librement.',
			'it' => 'parte dell\'eredità sulla quale il defunto può disporre liberamente'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Mindestanteil der Erbschaft, welcher der Erbe seinen Enkeln zukommen lassen muss.',
			'fr' => 'Part minimale sur laquelle le testateur peut disposer librement.',
			'it' => 'parte minima dell\'eredità che il defunto deve lasciare ai suoi nipoti.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Das Testament ist ein einseitiges Rechtsgeschäft und kann jederzeit vom Erblasser widerrufen, abgeändert oder vernichtet werden.',
	'fr' => 'Un testament est un acte unilatéral et peut toujours être corrigé ourévoqué en tout temps par le testateur. ',
	'it' => 'Il testamento è un negozio unilaterale per causa di morte e può essere corretto, revocato o distrutto in ogni momento dal testatore (colui che redige il testamento):'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Beim Erbvertrag schliessen die Erben des Erblassers einen Vertrag über die Erbschaft und vereinbaren, wer welchen Vermögensbestandteil bekommt.',
	'fr' => 'En cas d\'accord de succession  les héritiers concluent un contrat avec répartition de la succession. ',
	'it' => 'Con il contratto successorio gli eredi del testatore stabiliscono quale parte dell\'eredità spetta loro:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'vrai',
			'it' => 'sbagliato'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'faux',
			'it' => 'giusto'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Notar Paul erklärt Martha, dass sie zwischen einem öffentlichen und einem eigenhändigen Testament wählen kann. Ein mündliches Testament hingegen könne sie nur in Notfällen machen. Richtig oder falsch?',
	'fr' => 'Le notaire explique à Michelle qu\'elle peut choisir entre un testament public ou un testament rédigé à la main. Cependant, un testament oral peut juste être fait en cas d\'urgence. Vrai ou faux ?',
	'it' => 'Il notaio Paolo spiega a Michela che può scegliere tra un testamento pubblico o uno redatto a mano. Un testamento orale è possibile solo in casi d\'emergenza.'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);

$question = array(
	'de' => 'Pflichtteilsberechtigte Erben sind die Nachkommen, die Eltern und der Ehegatte bzw. der eingetragene Partner. ',
	'fr' => 'Les héritiers légitimes qui ont le droit à la réserve successorale sont les descendants, les parents, le partenaire ou conjoint enregistrés officiellement. ',
	'it' => 'Gli eredi con diritto alla porzione legittima sono i figli, i genitori e il coniuge superstite, rispettivamente il partner registrato.'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);


$question = array(
	'de' => 'Oliver lebte mit dem Verstorbenen in einer eingetragenen Partnerschaft. Nachkommen gibt es keine. Die Eltern des Verstorbenen leben noch. Welches ist Olivers gesetzlicher Erbanteil?',
	'fr' => 'Olivier vivait en partenariat enregistré avec le défunt. Il n\'y pas de descendants. Les parents du défunt vivent encore. Quelle est la part de la succession légale d\'Olivier?',
	'it' => 'Oliver viveva con il suo partner registrato che ora è morto. Non ci sono discendenti. I genitori del defunto sono ancora in vita.. A quanto ammonta la quota ereditaria di Oliver ?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'alles',
			'fr' => 'tout l\'héritage',
			'it' => 'tutto.'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => '¾',
			'fr' => '¾',
			'it' => '¾'
			
			),
			'correct' => 'on'
		),
	
	2 =>array(
		'answer' =>array(
			'de' => '½',
			'fr' => '½',
			'it' => '½'
		),
	),
	3 =>array(
		'answer' =>array(
			'de' => 'nichts',
			'fr' => 'rien',
			'it' => 'niente'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);


$question = array(
	'de' => 'Daniel ist schwer krank und liegt im Sterben. Da er keinen besonders engen Kontakt zu seinen Kindern hatte, möchte er nicht, dass sie von seiner Erbschaft etwas erhalten. Er verschenkt sein ganzes Vermögen der 		             Krankenschwester, die ihn so liebevoll pflegt. Können seine Kinder etwas tun?',
	'fr' => 'Daniel est gravement malade et va bientôt mourir. Comme il n\'avait pas de contact particulièrement étroit avec ses enfants, il n\'aimerait pas qu\'ils touchent l\'argent de son héritage. Il lègue toute sa fortune             à l\'infirmière qui l\'a soigné avec dévouement. Ses enfants peuvent-ils faire quelque chose? ',
	'it' => 'Daniel è molto ammalato e in punto di morte. Non avendo più alcun contatto con i suoi figli, desidera che essi non ricevano nulla della sua eredità. Attribuisce l\'intero suo patrimonio all\'infermiera che l\'ha             curato amorevolmente. Possono fare qualcosa i suoi figli?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Nein, denn Erben sind sie erst nach dem Tod ihres Vaters und zu diesem  Zeitpunkt hatte dieser bereits kein Vermögen mehr.',
			'fr' => 'Non, car ils ne deviendront héritiers qu\'après la mort de leur père, et à ce moment-là, celui-ci n\'avait déjà plus de fortune.',
			'it' => 'no, gli eredi sono stati designati solo dopo il decesso del padre ma a questo punto non esisteva già più alcuna eredità.'
		),

	),
	1 =>array(
		'answer' => array(
			'de' => ' Ja, da ihr Vater die Schenkung offensichtlich zur Umgehung der Verfügungsbeschränkung vorgenommen hatte, können sie eine Herabsetzungsklage anstrengen.',
			'fr' => 'Oui. Puisque le père a apparemment procédé à cette donation pour contourner la limitation de disposition, ils peuvent déposer plainte pour faire valoir leurs droits.',
			'it' => 'si, dato che il padre ha devoluto anche la parte che supera la quota liberamente disponibile, possono avviare un\'azione di riduzione.'
		),
		'correct' => 'on'
	),
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);


$question = array(
	'de' => 'Das Ehepaar Müller freut sich auf die bald bevorstehende Geburt ihres Kindes. Leider verstirbt Herr Müller vorher. Neben seiner schwangeren Ehefrau hinterlässt er keine weiteren Familienmitglieder. Ist seine Frau              somit Alleinerbin?',
	'fr' => 'M. et Mme Müller vont bientôt avoir un enfant. Malheureusement, M. Müller meurt avant la naissance du bébé. Il n\'a pas d\'autre famille à part sa femme enceinte. Sa femme est-elle l\'unique héritière? ',
	'it' => 'I coniugi Müller si rallegrano dell\'imminenza della nascita  del loro figlio. Purtroppo il Signor Müller muore prima dell\'evento. Oltre alla moglie incinta non lascia altro erede alcuno. La moglie resta l\'erede            universale?'

);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Ja, sie ist Alleinerbin.',
			'fr' => 'Oui, elle est l\'unique héritière.',
			'it' => 'si, la moglie è erede universale.'
		),

	),
	1 =>array(
		'answer' => array(
			'de' => ' Nein, wenn das Kind lebend geboren wird, ist es ebenfalls erbberechtigt.',
			'fr' => 'Non: si l\'enfant naît vivant, il devient également héritier.',
			'it' => 'no, se il figlio nasce vivo, anche lui diventa erede.'
		),
		'correct' => 'on'
	),
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);


$question = array(
	'de' => 'Sarahs Sohn Tobias kam vor einigen Jahren bei einem Autounfall ums Leben. Zu Tobias Tochter hat Sarah keinen Kontakt. Ansonsten hat Sarah nur noch ihre Eltern, die – so ist Sarah überzeugt – somit ihre Erben sind.             Hat Sarah recht??',
	'fr' => 'Tobias, le fils de Sarah, est mort dans un accident de voiture il y a quelques années. Sarah n\'a pas de contact avec la fille de Tobias. A part cela, Sarah n\'a plus que ses parents qui – du moins en est-elle              persuadée – sont ainsi ses héritiers. A-t-elle raison? ',
	'it' => 'Il figlio di Sarah, Tobias, è deceduto alcuni anni fa in un incidente stradale. Con la figlia di Tobias, Sarah, non ha alcun contatto. Così Sarah ha solo i genitori che – lei è convinta – sono i suoi unici              legittimi eredi. Ha ragione Sarah?'

);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Ja',
			'fr' => 'Oui',
			'it' => 'Si'
		),

	),
	1 =>array(
		'answer' => array(
			'de' => 'Nein',
			'fr' => 'Non',
			'it' => 'No'
		),
		'correct' => 'on'
	),
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);


$question = array(
	'de' => 'Bettina hinterlässt bei ihrem Tod ihre Mutter und einen Onkel väterlicherseits. Wieviel erbt jeder?',
	'fr' => 'A sa mort, Bettina a encore sa mère et un oncle du côté paternel. Qui hérite de quelle part?',
	'it' => 'Bettina lascia, alla sua morte, la madre e uno zio paterno. Quanto  riceve ciascuno?'

);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Die Mutter erbt alles.',
			'fr' => 'La mère hérite de tout.',
			'it' => 'Alla madre spetta l\'intera eredità..'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'Jeder die Hälfte.',
			'fr' => 'Chacun la moitié.',
			'it' => 'Ognuno riceve la metà.'
			
			),
			
		),
	
	2 =>array(
		'answer' =>array(
			'de' => 'Das Erbe geht an den Staat.',
			'fr' => 'L\'héritage va à l\'Etat.',
			'it' => 'L\'eredità va allo Stato.'
		),
	),
	3 =>array(
		'answer' =>array(
			'de' => 'Der Onkel erbt ein Drittel und die Mutter zwei Drittel.',
			'fr' => 'L\'oncle hérite d\'un tiers et la mère des deux tiers.',
			'it' => 'Lo zio riceve un terzo e la madre due terzi'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);



$question = array(
	'de' => 'Welche der folgenden Personen gehört nicht zur zweiten Parentel?',
	'fr' => 'Laquelle de ces personnes ne fait pas partie de la deuxième parentèle?',
	'it' => 'Quale, tra le seguenti persone, non appartiene alla seconda stirpe?'

);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Vater',
			'fr' => 'le père',
			'it' => 'padre'
		),
		
	),
	1 =>array(
		'answer' => array(
			'de' => 'Halbbruder',
			'fr' => 'le demi-frère',
			'it' => 'fratellastro'
			
			),
			
		),
	
	2 =>array(
		'answer' =>array(
			'de' => 'Nichte',
			'fr' => 'la nièce',
			'it' => 'nipote'
		),
	),
	3 =>array(
		'answer' =>array(
			'de' => 'Cousine',
			'fr' => 'la cousine',
			'it' => 'cugina'
		),
	'correct' => 'on'
	),
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);


$question = array(
	'de' => 'Dürfen die Eltern die Erträge des Kindesvermögens für den Unterhalt des Kindes verwenden?',
	'fr' => 'Les parents peuvent-ils utiliser lesrevenus de la fortune d\'un enfant pour assurer son entretien?',
	'it' => 'Possono i genitori utilizzare il reddito del figlio per il suo mantenimento?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Ja',
			'fr' => 'Oui',
			'it' => 'Si'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'Nei',
			'fr' => 'Non',
			'it' => 'No'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][0]);




?>