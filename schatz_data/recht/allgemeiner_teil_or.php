<?php


$question = array(
	'de' => 'Was kann Tom mit Ware machen, die er gar nicht bestellt hat?',
	'fr' => 'Que peut faire Tom d\'une marchandise qu\'il n\'a pas commandée?',
	'it' => 'Cosa può fare Aldo di una merce ricevuta ma assolutamente mai ordinata:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Er muss den Absender informieren und sie zurückschicken.',
			'fr' => 'Il doit informer l\'expéditeur et la renvoyer',
			'it' => 'deve informare il mittente e rispedirla'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Er muss sie behalten und bezahlen.',
			'fr' => 'Il doit la garder et la payer',
			'it' => 'la deve trattenere e pagare'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Er kann sie behalten.',
			'fr' => 'Il peut la garder',
			'it' => 'la può tenere'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Er muss sie sofort zurückschicken.',
			'fr' => 'Il doit immédiatement la renvoyer',
			'it' => 'deve immediatamente restituirla'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Lea hat einen Vertrag abgeschlossen. Einen Monat später ändert sie ihre Meinung und möchte diesen annullieren lassen. Geht das?',
	'fr' => 'Léa a conclu un contrat. Un mois plus tard elle change d\'avis et veut l\'annuler. Est-cepossible ?',
	'it' => 'Lea sottoscrive un contratto. Un mese dopo cambia idea e decide di farlo annullare; è possibile:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Nein, grundsätzlich nicht. Verträge sind zu halten (Ausnahmen vorbehalten).',
			'fr' => 'Non, en principe les contrats sont à  respecter (sous réserve d\'exceptions)',
			'it' => 'No, di principio i contratti devono essere rispettati (salvo eccezioni)'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Ja, auch ohne Einverständnis der Gegenpartei.',
			'fr' => 'Oui, même sans l\'accord de l\'autre partie',
			'it' => 'si, anche senza l\'accordo dell\'altra parte'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Nur mit öffentlicher Beurkundung des Auflösungsvertrages.',
			'fr' => 'Seulement si le contrat de dissolution est passé en la forme authentique',
			'it' => 'solo se il contratto è stato steso in forma autentica'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Nein, Verträge können ohne Einwilligung der Gegenpartei nie aufgelöst werden.',
			'fr' => 'Non, un contrat ne peut jamais être dissout sans l\'accord de l\'autre partie',
			'it' => 'no, un contratto non può mai essere annullato senza l\'accordo dell\'altra parte'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Ab wann ist eine juristische Person handlungsfähig?',
	'fr' => 'Quand commence l\'exercice des droits civils pour une personne morale?',
	'it' => 'Quando inizia l\'esercizio dei diritti civili per una persona giuridica:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Sobald sie sich ins Handelsregister eingetragen hat.',
			'fr' => 'Dès le moment où elle est inscrite au registre du commerce',
			'it' => 'con l\'iscrizione a registro di commercio'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Sobald sie die nach Gesetz und Statuten erforderlichen Organe bestellt hat.',
			'fr' => 'Dès qu\'elle a nommé les organes nécessaires selon la loi et ses statuts',
			'it' => 'non appena sono stati nominati gli organi necessari previsti dalla legge e dallo statuto'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Mit der Idee eine juristische Person (z.B. einen Verein) zu gründen.',
			'fr' => 'Avec l\'idée de fonder une personne morale (p.ex association)',
			'it' => 'al momento in cui nasce l\'idea di fondare una persona giuridica (p.e.un\'associazione)'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Sie ist nie handlungsfähig.',
			'fr' => 'Elle n\'a jamais l\'exercice des droits civils',
			'it' => 'non gode mai dei diritti civili.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Was verstehen Sie unter dem Ausdruck: "Die Forderung ist verjährt"?',
	'fr' => 'Que signifie l\'expression suivante : «La créance est prescrite» ?',
	'it' => 'Cosa significa:"il credito è prescritto":'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Die Forderung ist nicht mehr gültig, d.h. sie ist nichtig.',
			'fr' => 'La créance n\'est plus valide, c\'est-à-dire, elle est nulle.',
			'it' => 'il credito non è più valido, è nullo'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Die Forderung ist fällig.',
			'fr' => 'La créance est arrivée à échéance.',
			'it' => 'il credito ha raggiunto la scadenza'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Forderung besteht immer noch, kann aber nicht mehr eingeklagt und zwangsweise durchgesetzt werden.',
			'fr' => 'La créance existe toujours, mais elle ne peut plus être poursuivie et appliquée légalement.',
			'it' => 'il credito esiste sempre ma non può più essere perseguito legalmente'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Die Forderung ist innerhalb eines Jahres zu begleichen.',
			'fr' => 'La créance doit être réglée d\'ici un an.',
			'it' => 'il credito deve essere regolato entro un anno'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Tom hat Mirko als Lehrling angestellt, hat aber die gesetzlichen Formvorschriften (qualifizierte Schriftlichkeit) nicht eingehalten. Wie steht es um den Vertrag?',
	'fr' => 'Tom a engagé Mirko comme apprenti, mais sans respecter les exigences légales de forme (forme écrite qualifiée). Qu\'en est-il de ce contrat ?',
	'it' => 'Aldo ha ingaggiato Gianni come apprendista, ma senza rispettare le norme sulle forme legali del contratto. Cosa succede a questo contratto:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Der Vertrag ist nichtig.',
			'fr' => 'Le contrat est nul',
			'it' => 'il contratto è nullo'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Vertrag ist anfechtbar.',
			'fr' => 'Le contrat est annulable',
			'it' => 'il contratto è annullabile'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Vertrag kann von dem Lehrling aufgehoben werden.',
			'fr' => 'Le contrat peut être annulé par l\'apprenti',
			'it' => 'il contratto può essere annullato dall\'apprendista'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Der Vertrag bleibt bestehen, wenn Tom die gesetzliche Formvorschrift nachholt.',
			'fr' => 'Le contrat est maintenu',
			'it' => 'il contratto è valido'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Max definiert die "Obligation" im rechtlichen Sinne folgendermassen: eine Verpflichtung oder ein Schuldverhältnis (d.h. ein Rechtsverhältnis zwischen zwei oder mehreren Personen), wonach die eine Partei zu einer Leistung verpflichtet (= Schuldner) und die andere darauf berechtigt ist (= Gläubiger). Richtig oder falsch? ',
	'fr' => 'Max définit «obligation» au sens juridique de la manière suivante : c\'est un engagement entre deux ou plusieurs parties selon lequel une partie est tenue d\'exécuter une prestation et l\'autre a droit à l\'exécution. Vrai ou faux?',
	'it' => ' Viene data la seguente definizione, in senso giuridico, della obbligazione: impegno tra due o più parti secondo il quale una parte è tenuta ed eseguire una prestazione e l\'altra ha diritto all\'esecuzione; giusto o sbagliato:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'giusto '
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'sbagliato
'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Ist es richtig, dass der Ausdruck "Verpflichtung oder Schuld" sich zwar auf irgendeine Leistung wie z.B. das Dulden eines Zustandes bezieht, nie aber auf eine Geldleistung? ',
	'fr' => 'Le terme "obligation ou dette" se rapporte à n\'importe quelle prestation excepté à une prestation en espèces.Vrai ou faux ?',
	'it' => 'Il termine "obbligazione" o "debito" si adatta a qualunque prestazione, salvo a quelle con compenso in natura. Giusto o sbagliato:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Wenn man einer Drittperson widerrechtlich (= unerlaubterweise) einen Schaden zufügt, wird man grundsätzlich aus OR Art. 41 schadenersatzpflichtig.',
	'fr' => 'Si l\'on cause un dommage à  un tiers de manière illicite (=non autorisée), on est automatiquement tenu de réparer le dommage selon l\'art. 41 CO. Vrai ou faux?',
	'it' => 'Se causo un danno a un terzo in modo illecito (non autorizzato), automaticamente divento responsabile del danno secondo art 41 CO; giusto o sbagliato:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Theres ist der Meinung, dass eine Verjährung durch eine vertragliche Vereinbarung ausgeschlossen werden kann. Richtig oder falsch? ',
	'fr' => 'Therèse est d\'avis que l\'on peut exclure la prescription par convention. Vrai ou faux ?',
	'it' => '@Teresa è dell\'avviso che la prescrizione possa essere prolungata per contratto. Giusto o sbagliato: '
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Renate ist bei dichtem Schneetreiben mit dem Auto unterwegs. Plötzlich gerät ihr Fahrzeug ins Rutschen und sie verliert die Kontrolle darüber. Sie gerät auf die Gegenfahrbahn und prallt frontal in einen Gartenzaun, der erheblich beschädigt wird. Eine adäquate (d.h. angemessene) Kausalität zwischen dem Sachverhalt und dem Schaden ist gegeben. Richtig oder falsch? ',
	'fr' => 'Claire se rend chez ses parents. Soudain, une tempête de neige éclate, son véhicule dérape et elle en perd le contrôle. Elle se retrouve sur la voie en sens inverse et heurte de plein fouet la barrière d\'un jardin qui est complètement détruite. Il y a une causalité adéquate entre l\'état de fait et le dommage. Vrai ou faux?',
	'it' => 'Clara sta tornando dai genitori. Improvvisamente una tempesta di neve la fa sbandare, perde il controllo del veicolo e si trova contromano addosso alla cinta di un giardino che ha completamente distrutto. C\'e causalità adeguata tra lo stato di fatto e il danno:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Tina meint, dass das teure Rennpferd "Sandor" und der schneidige Aston Martin "Turbo", beides Spezieswaren sind. Richtig oder falsch? ',
	'fr' => 'Tina pense que le cheval de course coûteux «Sandor» et la très rapide Aston Martin «Turbo» sont tous deux des choses déterminées. Vrai ou faux ?',
	'it' => 'Tina pensa che il velocissimo e costoso  cavallo "Sandor" e la scattante Aston Martin siano due cose determinate; giusto o sbagliato:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Vera hat ihre Wohnung neu renovieren lassen. Maler Georg bittet sie, das verdiente Geld auf sein Bankkonto bei der Bank X zu überweisen. Vera meint, er könne es sich auch bei ihr bar abholen. Richtig oder falsch? ',
	'fr' => 'Claudette a fait rénover son appartement. Le peintre Georges la prie de verser l\'argent qu\'elle doit sur son compte auprès de la banque X. Claudette estime qu\'il peut aussi venir chercher la somme chez elle en liquide. Vrai ou faux?',
	'it' => 'Claudia ha fatto rinnovare il proprio appartamento. Il pittore la invita a versare quanto dovuto sul suo conto presso una banca; Claudia pensa che lui possa venire a casa sua a prendere i soldi contanti. Giusto o sbagliato:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Im Reitstall Loser geht es drunter und drüber. Schulpferd Xantipe hat Lea in die Schulter gebissen. Freund Harry meint, dass dies gesetzlich unter "unerlaubte Handlung" fällt. Richtig oder falsch? ',
	'fr' => 'A l\'écurie Gerber, c\'est le chaos. Le cheval Xantipe a mordu Lea à l\'épaule. Son ami Harry estime que cela est qualifiable d\'acte illicite selon la loi. Vrai ou faux ?',
	'it' => 'Nella fattoria Gerber c\'è caos. Il cavallo Xantipe ha morso Lea  sulla spalla. Il suo amico Harry ritiene che sia qualificabile come atto illecito secondo la legge. Giusto o sbagliato:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Sobald man mündig ist, wird man auch automatisch urteilsfähig. Richtig oder falsch? ',
	'fr' => 'Dès que l\'on est majeur, on est automatiquement capable de discernement. Vrai ou faux ?',
	'it' => 'Col raggiungimento della maggior età, si è automaticamente capaci di discernimento; giusto o sbagliato:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Cyrill ist 20 Jahre alt und leidet seit einem Unfall an einer geistigen Behinderung. Kleinere alltägliche Geschäfte kann er jedoch selbst verrichten. Für andere Angelegenheiten hat er einen Vormund. Wie würden Sie Cyrill beschreiben?',
	'fr' => 'Depuis un accident, Cyrill, 20 ans, souffre d\'un handicap mental. Il est toutefois capable de remplir des tâches quotidiennes. Pour les autres affaires, il a un tuteur. Comment qualifieriez-vous Cyrill ?',
	'it' => 'In seguito a grave infortunio, Cirillo soffre di handicap mentale. Riesce comunque a svolgere le attività quotidiane, per i suoi affari ha un tutore. Come si può definire Cirillo:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'urteilsunfähig',
			'fr' => 'incapable de discernement',
			'it' => 'incapace di discernimento'
		),
	),
	1 =>array(
		'answer' =>array(
			'de' => 'vollhandlungsunfähig',
			'fr' => 'incapable d\'exercer les droits civils',
			'it' => 'incapace di esercitare i diritti civili,'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'unmündig',
			'fr' => 'mineur',
			'it' => 'minorenne'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'beschränkt handlungsunfähig',
			'fr' => 'partiellement incapable d\'exercer les droits civils',
			'it' => 'parzialmente incapace di esercitare i diritti civili'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Ist es richtig, dass das Gesetz nur zwei Entstehungsgründe für eine Obligation vorsieht, nämlich die Entstehung aus "unerlaubter Handlung" und die Entstehung aus "ungerechtfertigter Bereicherung"?',
	'fr' => 'Est-il vrai que la loi connait uniquement deux possibilités de former une obligation : formation d\'un acte illicite ou la formation de l\'enrichissement illégitime. Vrai ou faux ?',
	'it' => 'Corrisponde al vero che la legge riconosce solo due forme di obbligazione, una che nasce per atto illecito, l\'altra per indebito arricchimento:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Nina hat im Juni 2010 die Handwerksarbeiten im Hause Vontobel abgeschlossen. Da Nina ihre Zahlungen eher vernachlässigt, schickt sie die entsprechende Rechnung über Fr. 12\'250.-  erst im August 2016. Die Familie Vontobel ist der Meinung, die Forderung sei verjährt und sie müsste nichts mehr zahlen. Richtig oder falsch? ',
	'fr' => 'Nina a effectué et terminé des travaux manuels dans la maison Vontobel en juin 2010. Un peu négligente, elle n\'envoie sa facture d\'un total de CHF 12\'250.- qu\'en août 2015. La famille Vontobel estime que la créance est prescrite et qu\'elle ne doit plus payer. Vrai ou faux?',
	'it' => 'Nina ha effettuato dei lavori per la ditta Vontobel nel giugno 2010. Essendo parecchio distratta, invia la fattura solo nel mese di agosto del 2015. La ditta Vontobel ritiene che il credito sia prescritto e non deve più pagare niente. Giusto o sbagliato?'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Vervollständigen Sie die nachfolgende Aussage: Ein Rechtsgeschäft ist eine rechtswirksame Handlung einer Person...',
	'fr' => 'Complétez l\'affirmation suivante: un acte juridique est une démarche juridique entreprise par une personne…',
	'it' => 'Completate la frase seguente: un atto giuridico è un percorso giuridico avviato da una persona:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => '... in der Form einer Willensäusserung.',
			'fr' => '_ sous forme d\'une expression de la volonté.',
			'it' => 'quale espressione della sua volontà'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => '... deren Gültigkeit vom Konkurrenzverbot abhängt.',
			'fr' => '… dont la validité dépend d\'une clause de non concurrence.',
			'it' => 'la cui validità dipende da una clausola di non concorrenza'
		),
	),
	2 => array(
		'answer' => array(
			'de' => '... deren Bürgschaft aufgelöst werden soll.',
			'fr' =>'…dont le cautionnement doit être dissous.',
			'it' => 'la cui garanzia deve essere sciolta'
		),
	),
	3 => array(
		'answer' => array(
			'de' => '... die zu einem Vertragsabschluss führt.',
			'fr' => '… qui conduit à la conclusion d\'un contrat.',
			'it' => 'che porta alla conclusione di un contratto'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Welche der nachfolgenden Offerten sehen Sie als verbindlich an?',
	'fr' => 'Laquelle de ces offres oblige son auteur?',
	'it' => 'Quale delle seguenti offerte é vincolante?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Katalogofferte, Preisänderungen vorbehalten',
			'fr' => 'Offre catalogue',
			'it' => 'Offerta su catalogo '
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Internet-Angebot',
			'fr' => 'Offre internet',
			'it' => 'Offerta via internet'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Preisanschrift 2 kg Birnen zu Fr. 12.-/kg.',
			'fr' => '2kg de poires pour Fr. 12.-/kg',
			'it' => '2kg di pere a Fr. 12.--/kg.'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Ein briefliches Angebot mit dem Vermerk "solange Vorrat"',
			'fr' => 'Un offre par lettre avec la mention "dans la limite des stocks disponibles"',
			'it' => 'Un\'offerta per posta con la dicitura "valida fino a esaurimento dello stock"'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Herr Lauffix mietet sich in den Ferien einen Campingwagen. Wie lautet der Entstehungsgrund der Obligation?',
	'fr' => 'Monsieur Lauffix loue un camping-car pour les vacances. Quelle est l\'origine de l\'obligation?',
	'it' => 'Il signor Lurati noleggia per le sue vacanze un camper. Per quale motivo viene a crearsi un\'obbligazione?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'ausVertrag',
			'fr' => 'un contrat de bail',
			'it' => 'per contratto d\'affitto'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'aus Leasingvertrag',
			'fr' => 'un contrat de leasing',
			'it' => 'per contratto leasing'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'aus unerlaubter Handlung',
			'fr' => 'un acte illicite',
			'it' => 'per atto illecito'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'aus ungerechtfertigter Bereicherung',
			'fr' => 'un enrichissement illégitime',
			'it' => 'per indebito arricchimento'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Die Firma Teleexpress vermarktet ihr Produkt über das Telefon, worin sie sehr erfolgreich ist. Ist Olga bei einem Kauf während des Gesprächs an den Vertrag gebunden? Olga glaubt schon. Richtig oder falsch? ',
	'fr' => 'l\'entreprise Tele-express vend ses produits par téléphone avec grand succès. Olga est-elle liée par une vente à  laquelle elle s\'est engagée au téléphone ? Olga pense que oui. Vrai ou faux ?',
	'it' => 'La ditta Teleexpress vende i propri prodotti per telefono, con un certo successo. Una signora ha aderito telefonicamente al una proposta di vendita; si deve sentire impegnata?'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Eine Obligation kann durch eine ungerechtfertigte Bereicherung entstehen. ',
	'fr' => 'Une obligation peut résulter d\'un enrichissement illégitime. Vrai ou faux ?',
	'it' => 'Una obbligazione può essere il risultato di indebito arricchimento:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Hektor streichelt einen Hund im Park. Dieser greift Hektor wutentbrannt an. Der Besitzer vermag das Tier nicht zu bändigen. Aus Verzweiflung greift Hektor zu einem Ast und wehrt den Hund ab. Dieser erleidet einen Rippenbruch und fällt jaulend zu Boden. Der Besitzer macht Hektor für den Schaden (Tierarztkosten) voll haftbar. Richtig oder falsch? ',
	'fr' => 'Hector caresse un chien dans un parc. Le chien l\'attaque. Le propriétaire ne parvient pas à maîtriser l\'animal. Hector saisit alors une branche et repousse le chien, qui subit une fracture d\'une côte et s\'écroule par terre en hurlant. Le propriétaire considère Hector comme responsable de l\'entier du dommage (frais de vétérinaire, etc.). Vrai ou faux? ',
	'it' => 'Ettore accarezza un cane in un parco. Il cane lo attacca. Il proprietario non riesce a controllare il cane. Ettore allora prende un ramo e scaccia il cane che crolla a terra con due costole rotte. Il proprietario del cane ritiene Ettore responsabile totale dei danni causati al cane (spese di veterinario, ..); giusto o sbagliato:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Tim, Tom und Tam wandern in den Alpen und treiben Unfug. Sie werfen von einem Felsvorsprung aus Steine auf den Wanderweg, ohne zu prüfen, ob Personen oder Tiere vorbeilaufen. Schliesslich trifft Tim einen Wanderer auf den Kopf, der schwere Verletzungen davon trägt. Die drei Lausbuben haften solidarisch. Richtig oder falsch?',
	'fr' => 'Tim, Tom et Tam sont en randonnée dans les Alpes et font des bêtises. Depuis un précipice, ils lancent des cailloux sans vérifier si des personnes ou des animaux passent. Finalement, Tim touche un randonneur qui est grièvement blessé à  la tête. Les trois garçons répondent solidairement du dommage. Vrai ou faux?',
	'it' => 'Tim, Tom e Tam passeggiano sulle Alpi e commettono fesserie. Da un precipizio lanciano dei massi senza preoccuparsi della presenza, in basso, di persone o animali. Improvvisamente Tim colpisce con un sasso un turista che presenta gravi lesioni al capo. I tre ragazzi rispondono solidalmente del danno; giusto o sbagliato:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Von "Übervorteilung" kann dann gesprochen werden, wenn zwischen der Leistung und der Gegenleistung ein offensichtliches Missverhältnis besteht, das aus einer Notlage oder aus Unerfahrenheit einer Vertragspartei entstanden ist. Richtig oder falsch? ',
	'fr' => 'On parle de lésion lorsqu\'il y a une disproportion évidente entre la prestation promise et la contre-prestation. Vrai ou faux ?',
	'it' => 'Si parla di "lesione" quando si verifica una sproporzione manifesta fra le prestazione e la controprestazione. Giusto o sbagliato?'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Ein wesentlicher Irrtum ist: Ein Irrtum, der so schwerwiegend ist, dass der Irrende den Vertrag nie abgeschlossen hätte, hätte er seinen Irrtum gekannt.',
	'fr' => 'Une erreur « essentielle » est une erreur tellement importante que, si la partie qui s\'en prévaut en avait eu connaissance, elle n\'aurait pas conclu le contrat. Vrai ou faux ?',
	'it' => 'Un errore essenziale è un errore così grave, che la parte in errore  non avrebbe mai fatto il contratto se avesse saputo dell\'errore. Giusto o sbagliato?'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => '"Nichtigkeit eines Vertrages" bedeutet, dass der Vertrag gar nicht zustande gekommen ist. Richtig oder falsch',
	'fr' => 'Un contrat est nul signifie que l\'on peut considérer qu\'il n\'a pas été conclu. Vrai ou faux ?',
	'it' => 'Nullità di un contratto significa che il contratto non è venuto in essere. Giusto o sbagliato? '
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Wenn die Parteien keinen Zeitpunkt für die Erfüllung des Vertrags vereinbaren, so kann jede Partei die Erfüllung nach 30 Tagen einfordern.',
	'fr' => 'Si les parties n\'ont rien convenu concernant l\'exécution du contrat, chaque partie peut exiger l\'exécution dans les 30 jours. Vrai ou faux ?',
	'it' => 'Se le parti non hanno stabilito niente sul momento dell\'adempimento del contratto e l\'adempimento non può avvenire immediatamente ogni parte può richiedere l\'adempimento entro 30 giorni. Giusto o sbagliato?'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);

$question = array(
	'de' => 'Für die Parteien gilt im OR die Vertragsfreiheit, welche besagt, dass die Parteien alle Fragen bezüglich der Erfüllung frei vereinbaren können.',
	'fr' => 'Dans le CO, on applique la liberté contracuelle. Cela signifie que les parties peuvent librement convenir de ce qu\'elles veulent pour toutes les questions relatives à l\'exécution.',
	'it' => 'Nel CO si applica la libertà contrattuale; ciò significa che le parti possono liberamente convenire quello che vogliono per tutte le questioni relative all\'esecuzione'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);



$question = array(
	'de' => 'Welche Aussage zum Obligationenrecht (OR) ist falsch?',
	'fr' => 'Laquelle des affirmations concernant le Code des obligations (CO) est-elle fausse?',
	'it' => 'Quale affermazione sul Codice delle obbligazioni è sbagliata?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Das schweizerische OR ist der fünfte Teil des ZGB.',
			'fr' => 'Le CO suisse est la cinquième partie du CC.',
			'it' => 'Il Codice delle obbligazioni è la quinta parte del Codice civile svizzero.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Das schweizerische OR umfasst sechs Abteilungen.',
			'fr' => 'Le CO suisse comprend six sections.',
			'it' => 'Il Codice delle obbligazioni  svizzero è diviso in sei sezioni.'
		),
		
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Obligation begründet zugunsten des Gläubigers ein Recht auf eine Leistung.',
			'fr' => 'L\'obligation est un lien de droit unissant deux ou plusieurs personnes par lequel l\'une s\'oblige envers le créancier à faire (ou à ne pas faire) ou à donner.',
			'it' => 'L\'obbligazione in favore di un creditore crea diritto a una prestazione.'
		),
		
	),
	3 => array(
		'answer' => array(
			'de' => 'Obligation ist ein von der Partei unabhängiger Begriff für Forderung oder Schuld.',
			'fr' => 'L\'obligation est une notion indépendante des parties qualifiant la prestation ou la dette.',
			'it' => 'Obbligazione è un termine che può essere usato indipendentemente per debito o credito.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);



$question = array(
	'de' => 'Wann müssen Verträge schriftlich abgeschlossen werden, damit sie gültig sind?',
	'fr' => 'Quand les contrats requièrent-ils la forme écrite?',
	'it' => 'Quando i contratti devono essere scritti affinché siano validi?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Immer',
			'fr' => 'toujours ',
			'it' => 'Sempre'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Nie',
			'fr' => 'jamais',
			'it' => 'Mai'
		),
		
		
	),
	2 => array(
		'answer' => array(
			'de' => 'Nur beim Immobilienkauf',
			'fr' => 'pour la vente immobilière seulement',
			'it' => 'Solo contratti immobiliari'
		),
		
	),
	3 => array(
		'answer' => array(
			'de' => 'Wenn gesetzlich vorgeschrieben',
			'fr' => 'lorsque la loi le prescrit',
			'it' => 'Quando il codice lo prescrive'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);



$question = array(
	'de' => 'Wann gilt ein Vertrag als genehmigt, der durch absichtlich Täuschung zustande gekommen ist, wenn der Getäuschte nichts unternimmt?',
	'fr' => 'Quand est-ce qu\'un contrat entachéde dol est réputé accepté?',
	'it' => 'Quando è valido contratto, estorto con l\'inganno, quando  l\'ingannato non intraprende nulla?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Sofort, sofern der erregte Irrtum kein wesentlicher war.',
			'fr' => 'Immédiatement, pour autant que l\'erreur ne soit pas essentielle.',
			'it' => 'Subito se la norma sbagliata non ha valore essenziale'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ein Jahr nach Vertragsabschluss.',
			'fr' => 'Une année après la conclusion du contrat.',
			'it' => 'Un anno dalla conclusione del contratto.'
		),
		
		
	),
	2 => array(
		'answer' => array(
			'de' => 'Ein Jahr nachdem der Getäuschte die Täuschung entdeckt hat.',
			'fr' => 'Une année après que le lésé a découvert le dol.',
			'it' => 'Un anno da quando l\'ingannato ha scoperto il dolo.'
		),
		'correct' => 'on'		
	),
	3 => array(
		'answer' => array(
			'de' => 'Ein solcher Vertrag ist ohnehin nichtig.',
			'fr' => 'Un tel contrat est de toute façon nul.',
			'it' => 'Un tale contratto è comunque nullo.'
		),
		
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][16]);





?>
