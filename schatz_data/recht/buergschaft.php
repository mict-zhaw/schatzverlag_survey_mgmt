<?php
$question = array(
	'de' =>'Wie heissen die Parteien bei einem Bürgschaftsvertrag?',
	'fr' => 'Comment s\'appellent les parties d\'un cautionnement?',
	'it' => 'Come si chiamano le due parti in una fideiussione'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Bürge und Hauptschuldner',
			'fr' => 'La caution et le débiteur principal',
			'it' => 'Fideiussore e debitore principale'
		),
	),
	1 =>array(
		'answer' =>array(
			'de' => 'Gläubiger und Staat',
			'fr' => 'Le débiteur principal et le créancier',
			'it' => 'debitore principale e creditore'
		),
	),
	2 =>array(
		'answer' =>array(
			'de' => 'Gläubiger und Dritter',
			'fr' => 'Le créancier et un tiers',
			'it' => 'creditore e un terzo'
		),
	),
	3 =>array(
		'answer' =>array(
			'de' => 'Bürge und Gläubiger',
			'fr' => 'La caution et le créancier',
			'it' => 'fideiussore e creditore'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Was verstehen Sie unter einfacher Bürgschaft?',
	'fr' => 'Qu\'est-ce que le cautionnement simple?',
	'it' => 'Cos\'è una fideiussione?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Einem Freund finanziell unter die Arme zu greifen',
			'fr' => 'Dépanner un ami financièrement',
			'it' => 'Una riunione di cittadini di un comune. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Für eine Freundin die Schulden begleichen und gegenüber dem Gläubiger die Administrativarbeit erledigen',
			'fr' => 'Eponger une dette pour une amie et régler le travail administrativ vis-à-vis du créancier',
			'it' => 'Saldare un debito a un\'amica e regolare la pratica amministrativa col creditore,'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Für den besten Freund gegenüber dem Gläubiger, im Falle der Zahlungsunfähigkeit des Freundes, für seine Schulden haften (Wobei der Gläubiger Sie erst zur Zahlung anhalten kann, wenn er Ihren Freund erfolglos betrieben hat.)',
			'fr' => 'épondre des dettes de quelqu\'un en cas d\'insolvabilité de ce dernier vis-à-vis d\'un créancier, celui-ci ne pouvant vous saisir qu\'une fois qu\'il aura en vain intenté des poursuites contre cette personne',
			'it' => 'rispondere dei debiti del miglior amico insolvente verso un creditore il quale non potrà  perseguirvi se non dopo averlo fatto inutilmente con il debitore.'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Für die Schuld eines Freundes persönlich haften und auf Begehren des Gläubigers die Bürgschaft auch zahlen.',
			'fr' => 'Répondre personnellement de la dette d\'un ami et aussi payer cette dernière sur requête du créancier',
			'it' => 'Rispondere personalmente dei debiti di un amico e pagare su richiesta del creditore'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Wann darf eine natürliche Person eine Bürgschaft eingehen?',
	'fr' => 'Quand une personne physique peut-elle conclure un cautionnement?',
	'it' => 'Quando una persona fisica può concludere una fideiussione:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Mit Erlaubnis der Eltern',
			'fr' => 'Si elle a l\'accord de ses parents',
			'it' => 'quando ha l\'accordo dei genitori'
		),
	),
	1 =>array(
		'answer' =>array(
			'de' => 'Wenn sie mündig ist',
			'fr' => 'Si elle est majeure',
			'it' => 'se è maggiorenne'
		),
	),
	2 =>array(
		'answer' =>array(
			'de' => 'Wenn sie urteilsfähig ist',
			'fr' => 'Si elle est capable de discernement',
			'it' => 'se è capace di discernimento'
		),
	),
	3 =>array(
		'answer' =>array(
			'de' => 'Wenn sie handlungsfähig ist',
			'fr' => 'Si elle a l\'exercice des droits civils',
			'it' => 'se ha l\'esercizio dei diritti civili'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Durch den Bürgschaftsvertrag verpflichtet sich der Bürge gegenüber dem Hauptschuldner, für die Erfüllung der Schuld einzustehen. ',
	'fr' => 'Le cautionnement est un contrat par lequel une personne s\'engage envers le créancier à garantir le paiement de la dette contractée par le débiteur.',
	'it' => 'La fideiussione è un contratto per il quale una persona si impegna verso il creditore a garantire il pagamento del debito contratto dal debitore:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Der unverheiratete Peter hat sich bereit erklärt, für die Rückzahlung des Kredites in der Höhe von Fr. 40\'000.-- gegenüber der Bank von Eva zu bürgen. Dieses Versprechen muss öffentlich beurkundet werden. ',
	'fr' => 'Pierre s\'est engagé à être caution pour le remboursement du crédit de Eva auprès d\'une banque. Cette promesse doit être authentifiée',
	'it' => 'Piero si è impegnato a essere garante per il rimborso del debito di Eva presso una banca. Questo impegno deve essere autenticato:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Petra und Sandro sind verheiratet. Petra möchte gerne ihrem Kollegen Uwe finanziell unter die Arme greifen und bürgt für ihn für einen Bankkredit. Sandro wehrt sich dagegen und sagt, dass es ohne seine Unterschrift nicht geht.',
	'fr' => 'Petra et Sandro sont mariés. Petra aimerait aider son ami Claude et se porte caution pour un crédit bancaire. Sandro s\'en défend et affirme que cela n\'est pas possible sans sa signature.',
	'it' => 'Petra e Sandro sono coniugi. Petra vorrebbe aiutare il suo amico Claudio fornendogli garanzia su un prestito bancario. Sandro non è d\'accordo e ritiene che senza la sua firma la garanzia non sia valida:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Die Solidarbürgschaft ist für den Gläubiger vorteilhafter als alle anderen Bürgschaften.',
	'fr' => 'Le cautionnement solidaire est plus avantageux pour le créancier que toutes les autres formes de cautionnement. ',
	'it' => 'La fideiussione solidale è la migliore garanzia per il creditore rispetto a tutte le altre forme di garanzia:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Trudi und Max sind verheiratet. Max hat mit schriftlicher Zustimmung seiner Ehefrau eine einfache Bürgschaft unterzeichnet. Trudi macht Max klar, dass er zwar ihre Zustimmung hat, er jedoch alleine haftet. Richtig oder falsch?',
	'fr' => 'Magali et Max sont mariés. Max a signé un acte de cautionnement simple avec le consentement de son épouse. Magali explique à Max qu\'il a bien son consentement, mais qu\'il répond seul. Vrai ou faux? ',
	'it' => 'Maria e Max sono coniugi. Max ha firmato una fideiussione semplice con il consenso della moglie ma questa gli ricorda che deve rispondere da solo. Giusto o sbagliato:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Welche Formvorschriften muss Jim für die Bürgschaft über Fr. 1\'980.- (Schulden seiner Freundin) einhalten?',
	'fr' => 'Quelles exigences de forme Jim doit-il respecter pour le cautionnement de CHF 1\'980.- (dettes de son amie)?',
	'it' => 'Quali esigenze formali deve rispettare Gimmi per la fideiussione di CHFR 1\'980.- (debito di un\'amica):'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Schriftlicher Bürgschaftsvertrag und Angabe des Haftungsbetrages',
			'fr' => 'Contrat de cautionnement écrit et indication du montant total du cautionnement',
			'it' => 'Contratto di fideiussione scritto con indicato l\'importo totale della fideiussione'
		),
	),
	1 =>array(
		'answer' =>array(
			'de' => 'Öffentliche Beurkundung und persönliche Unterschrift',
			'fr' => 'Acte authentique et signature personnelle',
			'it' => 'atto autentico e firma personale'
		),
	),
	2 =>array(
		'answer' =>array(
			'de' => 'Qualifizierte Unterschrift und handschriftliche Eingabe des Haftungsbetrages',
			'fr' => 'Signature qualifiée et indication, de sa main, du montant à concurrence duquel il est tenu',
			'it' => 'firma autenticata e indicazione manoscritta dell\'importo della garanzia'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Es gibt keine gesetzlichen Formvorschriften.',
			'fr' => 'Il n\'y a pas d\'exigences légales concernant la forme',
			'it' => 'non esistono esigenze particolari sulla forma'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Was ist ein Bürge?',
	'fr' => 'Qu\'est-ce qu\'une caution ?',
	'it' => 'Chi è un fideiussore?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Jemand, der für eine Schuld eines anderen einsteht',
			'fr' => 'Une personne qui prend la responsabilité de la dette de quelqu\'un d\'autre.',
			'it' => 'Una persona che si impegna a pagare i debiti di un\'altra persona'
		),
	),
	1 =>array(
		'answer' =>array(
			'de' => 'Ein Stadtbürger',
			'fr' => 'Un citoyen',
			'it' => 'un cittadino'
		),
	),
	2 =>array(
		'answer' =>array(
			'de' => 'Jemand, der im Falle der Nichtbezahlung der Schuld eines Schuldners, die Schuld bezahlt',
			'fr' => 'Une personne qui s\'engage à rembourser les dettes d\'une autre personne en cas de non-paiement.',
			'it' => 'una persona che paga i debiti di un\'altra persona in caso di mancato pagamento'
		),
		'correct' => 'on'
	),
	3 =>array(
		'answer' => array(
			'de' => 'Ein schweizerischer Staatsbürger',
			'fr' => 'Un citoyen Suisse',
			'it' => 'un cittadino svizzero'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Wann erlischt eine Bürgschaft?',
	'fr' => 'Un cautionnement s\'éteint:',
	'it' => 'Quando termina una fideiussione?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Spätestens nach 1 Jahr.',
			'fr' => 'Au maximum après 1 an',
			'it' => 'al più tardi dopo 1 anno'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Spätestens nach 20 Jahren von Gesetzes wegen.',
			'fr' => 'Au maximum après 20 ans en vertu de la loi',
			'it' => 'al più tardi dopo 20 anni'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' =>array(
			'de' => 'Spätestens nach 10 Jahren.',
			'fr' => 'Au maximum après 10 ans',
			'it' => 'Al più tardi dopo 10 anni'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Wenn der Hauptschuldner seine Bürgschaftsverpflichtung abstreitet.',
			'fr' => 'Si le débiteur principal nie les obligations liées au cautionnement',
			'it' => 'Quando il debitore principale rifiuta i suoi doveri di fideiussore.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Wann kann ein Solidarbürge vom Gläubiger belangt werden?',
	'fr' => 'Quand une caution solidaire peut-elle être saisie par le créancier?',
	'it' => 'Quando il fideiussore può essere chiamato dal creditore per rispondere solidalmente di un debito?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Wenn die Parteien vor Gericht gehen',
			'fr' => 'Si les parties vont devant un tribunal',
			'it' => 'quando le parti sono in giudizio'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Erst nachdem der Gläubiger den Schuldner erfolglos gemahnt hat',
			'fr' => 'Uniquement après que le créancier a sommé en vain le débiteur.',
			'it' => 'solo dopo aver sollecitato inutilmente il debitore'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' => 'Erst nachdem der Gläubiger den Schuldner erfolglos betrieben hat',
			'fr' => 'Uniquement après que le créancier a en vain intenté des poursuites contre le débiteur.',
			'it' => 'solo dopo che il creditore ha perseguito inutilmente il debitore'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Niemals',
			'fr' => 'Jamais',
			'it' => 'mai,'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Was passiert, wenn die zwingenden Formvorschriften für den Bürgschaftsvertrag von den Parteien nicht eingehalten werden?',
	'fr' => 'Quelle est la conséquence du non respect des exigences de formes légales pour l\'acte de cautionnement?',
	'it' => 'Cosa succede se le forme vincolanti per un contratto di fideiussione non vengono rispettate dalle parti in causa?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Der Vertrag ist nichtig.',
			'fr' => 'Nullité de l\'acte',
			'it' => 'il contratto è nullo'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'Keine Wirkung, der Vertrag ist trotzdem gültig.',
			'fr' => 'Pas d\'effet, l\'acte est malgré tout valable',
			'it' => 'nessuna conseguenza, il contratto è comunque valido.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Formvorschriften sind nicht wichtig.',
			'fr' => 'Annulabilité de l\'acte',
			'it' => 'Il contratto è annullabile'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Der Vertrag löst sich auf.',
			'fr' => 'Dissolution de l\'acte',
			'it' => 'Il contratto si annulla da se'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Die Bürgschaft ist unmittelbar mit dem Bestehen einer gültigen Hauptschuld verknüpft. Ist die Hauptschuld ungültig oder fällt sie weg, besteht keine Bürgschaftsverpflichtung mehr.',
	'fr' => 'Le cautionnement est directement lié à l\'existence d\'une dette principale valable. Si la dette principale n\'est pas valable ou si elle cesse d\'exister, il n\'y a plus d\'obligations liées au cautionnement. ',
	'it' => 'La fideiussione è direttamente legata a un debito valido. Se il debito principale non lo è più o si estingue, non esiste più alcun obbligo di fideiussione:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Sowohl bei der einfachen Bürgschaft wie auch bei der Solidarbürgschaft ist es möglich, dass sich mehrere Bürgen für die gleiche Schuld verbürgen.',
	'fr' => 'Autant pour le cautionnement simple que pour le cautionnement solidaire, il est possible que plusieurs personnes soient caution de la même dette. ',
	'it' => 'Sia per la fideiussione semplice che per quella solidale è possibile che più di una persona presti cauzione per lo stesso debito:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Lilian ist der Meinung, dass jede Bürgschaft jederzeit innert 3 Monaten aufgekündigt werden kann.',
	'fr' => 'Lilian affirme que tout cautionnement peut être résilié dans un délai de trois mois. ',
	'it' => 'Liliana è convinta che tutte le fideiussioni possono essere estinte entro tre mesi:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Moritz ist reich und grosszügig. Er hält insgesamt 11 Bürgschaften verschiedenster Art. Sein Sohn ist besorgt, denn beim Tod seines Vaters werden die Bürgschaften auf ihn übergehen. Richtig oder falsch? ',
	'fr' => 'Maurice est riche et généreux. Il est caution de 11 cautionnements de tous genres. Son fils est inquiet, car au décès de son père, il devra reprendre ces cautionnements. Vrai ou faux?',
	'it' => 'Mauro è ricco e generoso. Si è impegnato con 11 fideiussioni per altrettanti debiti. Suo figlio è preoccupato in quanto, al decesso del padre, dovrà rispondere lui per gli impegni presi dal padre; giusto o sbagliato: '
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Ohne gegenteilige Vereinbarung haftet der Bürge für welchen der nachstehenden Geldbeträge?',
	'fr' => 'Sans autre convention, la caution répond des montants suivants:',
	'it' => 'In assenza di altre indicazioni, la fideiussione risponde degli importi:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Hauptschuld, verfallene und laufende Jahreszinsen, allfällige Betreibungskosten',
			'fr' => 'De la dette principale, des intérêts courants pour l\'année et des intérêts annuels échus, le cas échéant, des frais de poursuite',
			'it' => 'del debito principale, degli interessi annuali, degli interessi scaduti e delle spese di precetto'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'Verzugszinsen',
			'fr' => 'Des intérêts moratoires',
			'it' => 'degli interessi di mora'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Betreibungskosten und den verfallenen Jahreszins',
			'fr' => 'Des frais de poursuite et des intérêts échus d\'une année',
			'it' => 'delle spese di precetto e degli interessi scaduti da un anno'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Keine weiteren Beträge',
			'fr' => 'D\'aucun autre montant',
			'it' => 'di nessun altro importo'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

$question = array(
	'de' => 'Zita lebt seit 2 Monaten von Reto durch richterliches Urteil getrennt. Nun möchte sie für eine Freundin eine Solidarbürgschaft unterzeichnen, damit diese ihr Café eröffnen kann. Zita meint dafür Retos schriftliche Zustimmung zu benötigen. Richtig oder falsch?',
	'fr' => 'Claire est séparée son marie depuis deux mois. Elle désire à présent signer un acte de cautionnement solidaire pour une amie, afin que cette dernière puisse ouvrir son café. Claire pense avoir besoin de l\'accord écrit de son mari. Vrai ou faux?',
	'it' => 'Clara è separata da 2 mesi da suo marito. Vorrebbe fornire fideiussione a un\'amica, grazie alla quale questa potrebbe aprire un negozio. Clara pensa di aver bisogno del consenso del marito: '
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][10]);

?>
