<?php
$question = array(
	'de' => 'In welchem Gesetz werden Strafbestimmungen behandelt?',
	'fr' => 'Quelle loi traite de dispositions pénales?',
	'it' => 'Quale legge si occupa delle disposizioni penali:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Im schweizerischen Zivilgesetzbuch (ZGB)',
			'fr' => 'le code civil suisse (CC)',
			'it' => 'il Codice civile svizzero (CCS)'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Im Reglement über Personalbestimmung',
			'fr' => 'le règlement sur les directives concernant le personnel',
			'it' => 'il regolamento sulle direttive concernenti il personale'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'In der Vollzugsverordnung',
			'fr' => 'les ordonnances d\'exécution',
			'it' => 'le ordinanze di esecuzione'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Im schweizerischen Strafgesetzbuch (StGB)',
			'fr' => 'le code pénal suisse (CPS)',
			'it' => 'il codice penale svizzero (CPS)'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Wo wird die Strafprozessordnung angewendet?',
	'fr' => 'Où applique-t-on des dispositions de procédure pénale?',
	'it' => 'In quale caso vengono applicate disposizioni di procedura penale:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Täter einer Straftat kann der Strafe ausweichen.',
			'fr' => 'l\'auteur d\'une délit grave peut éviter la peine',
			'it' => 'l\'autore di un delitto grave può evitare la pena'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Staat setzt Strafbestimmungen durch.',
			'fr' => 'l\'État  exécute des dispositions pénales',
			'it' => 'lo Stato applica disposizioni penali'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Das Strafrecht kann umgangen werden, und der Täter bleibt so ohne Strafe.',
			'fr' => 'on peut éviter le droit pénal et l\'auteur reste sans peine',
			'it' => 'si può evitare il diritto penale e l\'autore resta impunito'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Es sind Regeln unter Privatleuten.',
			'fr' => 'ce sont des règles entre privés',
			'it' => 'sono regole tra privati'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Ein Streit führt zu Verletzungen bei der angegriffenen Person. Im anschliessenden Strafprozess heissen die drei Parteien Staatsanwalt, Privatklägerschaft und beschuldigte Person.',
	'fr' => 'Des disputes entre privés aboutissent à une procédure civile. Les parties sont appelées demandeur et défendeur. Cette affirmation est',
	'it' => 'Contrasti tra privati portano a un processo civile; le parti sono dette attore e convenuto:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vraie',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Ab welchem Alter sind die Jugendlichen strafmündig? (Verweis mit Probezeit bis zu 2 Jahren)',
	'fr' => 'À partir de quel âge des adolescents sont-ils punissables pour leurs actes?',
	'it' => 'A partire da quale età gli adolescenti possono essere puniti per i loro atti:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'von 15-20 Jahren',
			'fr' => '15 à 20 ans',
			'it' => 'tra i 15 e 20 anni'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'von 10-15 Jahren',
			'fr' => '10 à 15 ans',
			'it' => 'dai 10 ai 15 anni'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'von 18-20 Jahren',
			'fr' => '18 à 20 ans',
			'it' => 'tra i 18 e 20 anni'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'von 20-25 Jahren',
			'fr' => '19 à 25 ans',
			'it' => 'tra 19 e 25 anni'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Welche Aussage stammt aus der Bundesverfassung (BV)?',
	'fr' => 'Quelle affirmation est issue de la Constitution fédérale (Cst.)',
	'it' => 'Quale affermazione si trova nella Costituzione federale:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Die Bürgerrechte und die Bürgerpflichten sind freiwillig.',
			'fr' => 'Les droits et les devoirs civiques sont facultatifs.',
			'it' => 'diritti e doveri civici sono facoltativi'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Alle Menschen sind vor dem Gesetz gleich.',
			'fr' => 'Tous les êtres humains sont égaux devant la loi.',
			'it' => 'tutti sono uguali davanti alla legge'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Staat muss nicht in jedem Straffall die Grundsätze der Bundesverfassung anerkennen.',
			'fr' => 'L\'État ne doit pas appliquer les principes le la Cst. dans tous les cas pénaux.',
			'it' => 'Lo Stato non deve applicare i principi della Costituzione in ogni caso penale'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Das Vertragsrecht, d.h. das Privatrecht untersteht nicht der Verfassung.',
			'fr' => 'Le droit des contrats, c\'est-à-dire le droit privé, n\'est pas soumis à la Constitution',
			'it' => 'il diritto contrattuale, cioè il diritto privato,non è previsto dalla Costituzione'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Strafbare Handlungen führen zu einem Strafprozess.',
	'fr' => 'Toutes les infractions aboutissent à une procédure pénale.',
	'it' => 'Ogni infrazione fa scattare una procedura penale'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Bei einem Strafprozess streiten sich zwei Bürger.',
	'fr' => 'Lors d\'une procédure pénale, deux citoyens se querellent.',
	'it' => 'Durante una procedura penale, due cittadini si querelano:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Ab welchem Alter wird man strafmündig und wird nach dem Erwachsenenstrafgericht, d.h nach dem StGB beurteilt? (StGB Art. 9 Abs. 2)',
	'fr' => 'À partir de quel âge est-on punissable et soumis au droit pénal des adultes, à savoir au code pénal (art. 9 al. 2 CP)?',
	'it' => 'A partire da quale età si è punibili e sottomessi al diritto penale degli adulti, cioè al Codice penale:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'ab 14 Jahren',
			'fr' => 'dès 14 ans',
			'it' => 'dai 14 anni'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'ab 18 Jahren',
			'fr' => 'dès 18 ans',
			'it' => 'dai 18 anni'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'ab 20 Jahren',
			'fr' => 'dès 20 ans',
			'it' => 'dai 20 anni'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'ab 26 Jahren',
			'fr' => 'dès 26 ans',
			'it' => 'dai 26 anni'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Welche der folgenden Aussagen zum Strafrecht triff nicht zu?',
	'fr' => 'Laquelle de ces affirmations au sujet du droit pénal est fausse?',
	'it' => 'Quale delle seguenti enunciazioni sul diritto penale non è esatta:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Die Hauptfunktion des Strafrechts ist die Wahrung des Rechts als grundlegende Ordnung unserer Gesellschaft.',
			'fr' => 'Le rôle principal du droit pénal est le maintient du droit en tant qu\'ordre fondamental de la société.',
			'it' => 'la funzione principale del diritto penale è il mantenimento del diritto come base della nostra società.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Im Gesetz sind in der Regel feste Strafen genannt, denn jeder Delinquent soll immer gleich bestraft werden.',
			'fr' => 'La loi contient en général des sanctions fixes, car chaque délinquant doit être sanctionné de la même manière.',
			'it' => 'nella legge sono previste normalmente punizioni ben precise; ogni reato deve essere trattato allo stesso modo:. '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Täter wird nur dann bestraft, wenn er auch schuldhaft gehandelt hat, also die Fähigkeit besitzt, das Unrecht der Tat einzusehen und entsprechend zu handeln.',
			'fr' => 'L\'auteur n\'est sanctionné que s\'il est coupable, c\'est à dire qu\'il possède la faculté de reconnaître le tort de ses actes et d\'agit en conséquences.',
			'it' => 'l\'autore del reato viene punito solamente se ha agito consapevolmente, vuol dire che possiede la capacità di capire l\'illiceità della sua azione e le conseguenze che ne derivano. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Die drei Zwecke der Strafe sind Vergeltung, Abschreckung der Allgemeinheit und Einwirken auf den Täter selbst.',
			'fr' => 'Les trois fonctions du droit pénal sont la rétorsion, la prévention de la société entière et un impact sur l\'auteur lui-même',
			'it' => 'i tre obiettivi della punizione sono: la ritorsione, la messa in guardia della collettività e l\'influsso diretto sull\'autore del reato stesso, '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Es wird zwischen Verbrechen, Vergehen und Übertretungen unterschieden, wobei es für die Unterscheidung darauf ankommt, mit welcher Strafe eine stafbare Handlung bedroht ist.',
	'fr' => 'On différencie entre crimes, délits et contraventions. La différence réside dans la peine prévue pour l\'infraction commise.',
	'it' => 'La legge distingue tra reato, infrazione e violazione. La differenza è evidenziata dalla pena inflitta all\'azione commessa'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Welche Strafform kennt das schweizerische Strafgesetzbuch nicht?',
	'fr' => 'Quelle sanction est étrangère au droit pénal suisse?',
	'it' => 'Quale forma di punizione non è prevista dal Codice penale svizzero:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'An den Pranger stellen',
			'fr' => 'le pilori',
			'it' => 'mettere al bando'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Geldstrafen',
			'fr' => 'peine pécuniaire',
			'it' => 'punizioni pecuniarie'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Freiheitsstrafen',
			'fr' => 'peine privative de liberté',
			'it' => 'reclusione'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Gemeinnützige Arbeit',
			'fr' => 'travail d\'intérê général',
			'it' => 'lavoro di pubblica utilitz'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Eine Freiheitsstrafe kann auf verschiedene Weise vollzogen werden. Welche gehört nicht dazu?',
	'fr' => 'Il y a différents modes d\'exécution d\'une peine. Laquelle n\'en fait pas partie?',
	'it' => 'Una reclusione si può svolgere in differenti maniere; quale non è prevista in Svizzera?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Normalvollzug, bei welchem der Gefangene rund um die Uhr in der Anstalt ist',
			'fr' => 'la détention normale, dans laquelle le détenu est incarcéré en permanence',
			'it' => 'la reclusione normale, dove il detenuto è in carcere 24 ore su 24. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Das Arbeitsexternat, bei welchem der Gefangene tagsüber einer von der Anstalt bestimmten Arbeit ausserhalb der Anstalt nachgeht',
			'fr' => 'la semi-détention, dans laquelle le détenu peut garder son emploi normal et passe uniquement son temps de repos et son temps libre en prison',
			'it' => 'la semi - detenzione, dove il detenuto durante il giorno svolge il suo lavoro normale, al di fuori del carcere,e trascorre le ore libere in carcere, '
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Halbgefangenschaft, bei welcher der Gefangene tagsüber seinen normalen Job behalten kann und nur die Ruhe- und Ferienzeit in der Anstalt verbringt',
			'fr' => 'l\'externat de travail, dans lequel le détenu effectue un travail déterminé par la prison en dehors de cette dernière',
			'it' => 'la semilibertà, dove il detenuto svolge il suo abituale lavoro quotidiano; nel tempo libero e nelle ferie però è recluso in carcere. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Das Arbeitsinternat, wo der Gefangene die Arbeit in der Anstalt verrichtet, diese aber für Botengänge verlassen darf',
			'fr' => 'l\'internat de travail, dans lequel le détenu effectue un travail dans la prison, mais peut quitter cette dernière pour des courses',
			'it' => 'l\'internamento lavorativo, dove il detenuto lavora in prigione che però può lasciare per fare delle commissioni. '
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Bussen können bedingt ausgesprochen werden.',
	'fr' => 'Les amendes peuvent être assorties d\'un sursis.',
	'it' => 'Contravvenzioni possono essere emesse con la condizionale.'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Hans geht mit einem Messer auf Werner los, um ihn zu töten. Werner sieht das und kann gerade noch ausweichen. Als Hans ein weiteres Mal ausholt, um Werner niederzustechen, schafft es dieser gerade noch, Hans zu packen und festzuhalten. Dabei bricht er ihm einen Arm. Wer wird wie bestraft?',
	'fr' => 'Jean attaque Louis avec un couteau et veut le tuer. Louis l\'évite de justesse. Lors de la deuxième tentative de Jean, Louis parvient à le saisir au bras. Ce faisant, il lui casse le bras. Comment seront sanctionnés Jean et Louis?',
	'it' => 'Marco attacca Luca con un coltello con l\'intenzione di ucciderlo. Luca lo vede e può evitarlo all\'ultimo momento. Marco ritenta l\'attacco e Luca riesce a spingerlo per terra. Cadendo Marco si frattura un braccio. Chi verrà punito e come:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Werner hat Hans verletzt und wird wegen Körperverletzung bestraft.',
			'fr' => 'Louis a blessé Jean et sera sanctionné pour lésions corporelles',
			'it' => 'Luca ha ferito Marco è verrà condannato per lesione. '
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Werner hat Hans zwar verletzt, weil er aber in Notwehr gehandelt hat, geht er straffrei aus. Hans wird wegen versuchter Tötung bestraft.',
			'fr' => 'Louis a blessé Jean, mais puisqu\'il a agi en légitime défense, il ne sera pas puni. Jean sera condamné pour tentative d\'homicide',
			'it' => 'Luca ha ferito Marco ma agendo per legittima difesa non verrà punito. Marco verrà condannato per tentato omicidio. '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Hans wird nicht bestraft, weil er ja nichts gemacht hat.',
			'fr' => 'Jean ne sera pas puni, car son acte n\'a pas abouti.',
			'it' => 'Marco non verrà punito perché ha già subito la punizione rompendosi il braccio. '
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Hans wird wegen versuchter Tötung bestraft, Werner wegen Körperverletzung.',
			'fr' => 'Jean sera sanctionné pour tentative d\'homicide, Louis pour lésions corporelles.',
			'it' => 'Marco verrà condannato per tentato omicidio, Luca per lesione. '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Kann sich jemand auch strafbar machen, weil er eben gerade nichts getan hat?',
	'fr' => 'Est-ce que l\'on peut être sanctionné bien qu\'on n\'ait rien fait?',
	'it' => 'Una persona può essere condannata per non avere fatto nulla:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Nein. Jemand kann nur bestraft werden, wenn er auch tatsächlich etwas getan hat.',
			'fr' => 'non, on peut uniquement être sanctionné si on a fait quelque chose',
			'it' => 'No, si è puniti solamente se si ha commesso un reato '
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ja, wenn er pflichtwidrig untätig geblieben ist. Dies ist z.B. dann der Fall, wenn jemand ein Loch gegraben hat, dieses aber nicht sicherte und deshalb jemand hineingestürzt ist und sich verletzt hat.',
			'fr' => 'oui, si on a omis d\'agir à l\'encontre de son devoir. Ceci est par exemple le cas si quelqeu\'un creuse un trou sans l\'assurer et que quelqu\'un se blesse en tomabtn dedans.',
			'it' => 'sì, se si rimane inattivo senza intervenire per dovere. Questo p.es. è il caso quando si assiste a un incidente è non si presta il dovuto soccorso o se si scava una buca e non la si ricopre accuratamente e qualcuno ci cade facendosi male. '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Ja, aber nur wenn im Gesetz steht, dass man handeln muss (z.B. in StGB Art. 128: Man muss jemandem helfen, der sich in einer Notlage befindet).',
			'fr' => 'oui, mais uniquement s\'il est écrit dans la loi que l\'on doit agir (ex. art. 128 CP: on doit aider une personne qui est en danger)',
			'it' => 'sì, ma solo se la legge prevede espressamente che si deve aiutare (p. es. art. 128 CP: chiunque omette di aiutare … è punito con una pena detentiva)'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Nein. Jeder ist frei, es kann niemand verpflichtet werden, etwas zu tun.',
			'fr' => 'non, chacun est libre; on ne peut forcer personne à agir.',
			'it' => 'no, ognuno è libero, nessuno può essere costretto a prestare aiuto.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
		'de' => 'André ist Franzose und zieht in die Schweiz. In der ersten Woche entsorgt er seinen Abfall im nahegelegenen Wald. Als er dafür bestraft wird, stellt er sich auf den Standpunkt, das sei in Frankreich so üblich und er habe nicht gewusst, dass dieses Verhalten verboten sei. Was sagen Sie ihm? (Schauen Sie StGB Art. 21).',
		'fr' => 'André est français et s\'installe en Suisse. Lors de la première semaine, il dépose ses ordures dans une forêt. Lorsqu\'on le verbalise, il invoque qu\'en France cela est normal et qu\'il ne savait pas que cela était interdit. Que lui dites-vous?',
		'it' => 'Andrea è cittadino francese e si trasferisce in Svizzera. Nella prima settimana smaltisce i rifiuti in un bosco vicino. Scoperto e messo in contravvenzione, si scusa dicendo che in Francia sia normale agire in questo modo e di non aver saputo che qui fosse proibito. Cosa si può dire  ad Andrea: ( vedi art. 21 CP)'
	
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Wenn er wirklich nicht gewusst hat, dass das strafbar ist, hat er nicht schuldhaft gehandelt. Er geht straffrei aus.',
			'fr' => 'S\'il ne savait vraiment pas que cela était punissable, il ne s\'est pas rendu coupable. Il ne sera pas puni.',
			'it' => 'se veramente non sapeva di commettere un reato non è punibile. Non vi sarà alcuna sanzione'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Es kommt nicht darauf an, ob er gewusst hat, dass ein solches Verhalten rechtswidrig ist, oder nicht.',
			'fr' => 'Le fait de savoir ou non que cela était punissable ne joue pas de rôle. ',
			'it' => 'indipendentemente dal fatto di non sapere di commettere un reato, il fatto è accaduto e per tanto deve essere punito'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Auch wenn er nicht gewusst hat, dass dieses Verhalten strafbar ist, wird er dafür bestraft, weil sein Irrtum über die Rechtswidrigkeit vermeidbar war. Er hätte sich erkundigen können, wie die Abfallentsorgung in der Schweiz abläuft.',
			'fr' => 'Même en ne sachant pas que cela était punissable, il sera sanctionné. L\'erreur était évitable. Il aurait pu s\'informer au sujet de la gestion des déchets en Suisse.',
			'it' => 'pur non sapendo che il suo gesto fosse punibile, verrà punito. Avrebbe potuto informarsi sul modo di eliminare i rifiuti in Svizzera, evitando di commettere un reato'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Weil er Franzose ist, gilt das schweizerische Strafrecht für André gar nicht. Er kann nicht bestraft werden.',
			'fr' => 'Le droit pénal suisse ne s\'applique pas à André qui est français. Il ne peut pas être sanctionné.',
			'it' => 'essendo francese il Codice Penale svizzero per Andrea non conta. Per tanto non può essere punito '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Zwei Artikel des Strafgesetzbuchs (StGB Art. 28 und 28a) befassen sich mit den Medien. Was versteht man unter dem "Quellenschutz"?',
	'fr' => 'Deux articles du code pénal traitent des médias (art. 28 et 28a CP). Qu\'entend-on par "protection des sources"?',
	'it' => 'Due articoli del CP (art. 28 e 28a CP) parlano dei media. Cosa si intende con tutela  delle fonti:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ein Journalist, der die Identität einer Person, welche ihn mit Informationen versorgt hat, nicht preisgeben will, darf nicht bestraft werden.',
			'fr' => 'un journaliste qui ne veut pas dévoiler l\'identité d\'une personne qui l\'a fourni en renseignements ne peut être sanctionné.',
			'it' => 'un giornalista che conosce l\'identità di una persona che gli ha fornito delle informazioni e non ne vuole svelare l\'identità, non può essere punito'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Journalist muss seine Quellen immer bekannt geben, weil das dazu beiträgt, Delikte aufzuklären.',
			'fr' => 'Le journaliste doit toujours dévoiler ses sources, car cela contribue à résoudre les crimes.',
			'it' => 'il giornalista deve sempre rivelare la sua fonte perché solo così i reati possono essere perseguiti con successo'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ein Journalist muss seine Informationsquellen von Gesetztes wegen schützen und darf sie niemandem bekannt geben. Andernfalls macht er sich strafbar.',
			'fr' => 'Un journaliste doit, de par la loi, garder le secret sur ses sources, car sinon il est punissable.',
			'it' => 'il giornalista deve proteggere la sua fonte e non può rivelarla a nessuno; sarebbe punibile se lo facesse'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Ein Journalist darf seine Quellen nur dann verschweigen, wenn er sicher ist, dass diese Quelle keine strafbare Handlung begangen hat.',
			'fr' => 'Un journaliste peut uniquement garder pour lui sa source s\'il est sûr que cette personne n\'a pas commis d\'infractions',
			'it' => 'il giornalista può tacere sulla sua fonte solamente se è sicuro che questa non ha commesso alcun atto illecito'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => '"Wer vorsätzlich einen Menschen (...) an Körper oder Gesundheit schädigt, wird, auf Antrag, mit einer Freiheitsstrafe bis zu drei Jahren oder mit einer Geldstrafe bestraft"(StGB Art. 123). Was bedeutet "auf Antrag" (schauen Sie StGB Art. 30 an)?',
	'fr' => '"Celui qui, intentionnellement, aura fait subir à une personne une [...] atteinte à l\'intégrité corporelle ou à la santé sera, sur plainte, puni d\'une peine privative de liberté de trois ans au plus ou d\'une peine pécuniaire (art. 123 CP). Que signifie "sur plainte"?',
	'it' => '"Chiunque intenzionalmente cagiona un danno al corpo o alla salute di una persona, è punito, a querela di parte, con una pena detentiva sino a tre anni o con una pena pecuniaria" (art. 123 CP). Cosa significa "punibile a querela di parte" (Consultare art. 30 CP)?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Das Opfer muss bei der Polizei oder Staatsanwaltschaft einen Antrag stellen, wie schwer der Täter seiner Meinung nach bestraft werden soll.',
			'fr' => 'La victime doit déposer une plainte qui indique quelle sanction elle estime justifiée pour l\'auteur.',
			'it' => 'la vittima deve denunciare il fatto alla polizia o presso la procura indicando come deve essere punito il trasgressore'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Dies bedeutet, dass derjenige, der verletzt worden ist, beantragen muss, dass die Straftat verfolgt wird. Stellt er keinen Antrag, so wird der Täter für seine Straftat auch nicht bestraft.',
			'fr' => 'Celui qui a été blessé doit déposer plainte. A défaut d\'une plainte, l\'auteur ne sera pas sanctionné.',
			'it' => 'colui che è stato danneggiato deve presentare una querela affinché il fatto venga seguito dalle autorità. Se questo non avviene non succede nulla. (senza querela, non c\'è giudice...)'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Um das Opfer zu schützen, deshalb muss die Polizei oder Staatsanwaltschaft zuerst beim Opfer den Antrag stellen, dass die strafbare Handlung aufgeklärt werden darf.',
			'fr' => 'Afin de protéger la victime, la police doit d\'abord lui demander son avis avant de pouvoir enquêter sur l\'infraction',
			'it' => 'per proteggere la vittima la polizia o la procura devono prima chiedere l\'autorizzazione per poter perseguire e risolvere il caso'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Wenn der Täter mit der Bestrafung nicht einverstanden ist, kann er beim Opfer einen Antrag auf Strafbefreiung stellen.',
			'fr' => 'Si l\'auteur n\'est pas satisfait de la sanction, il peut déposer plainte auprès de la victime afin d\'être blanchi.',
			'it' => 'se l\'autore di un reato non è d\'accordo con la pena inflittagli può chiedere alla vittima di essere liberato dalla sanzione '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Was unterscheidet den Zivil- vom Stafprozess?',
	'fr' => 'Quelle différence y a-t-il entre la procédure civile et la procédure pénale?',
	'it' => 'Dove sta la differenzia tra un processo civile e uno penale:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Beim Zivilprozess geht es ausschliesslich um Geldstreitigkeiten, während es beim Strafprozess um Strafen geht.',
			'fr' => 'En procédure civile, il s\'agit de disputes financières, tandis qu\'en procédure pénale, il s\'agit de sanctions.',
			'it' => 'nel processo civile si infliggono esclusivamente pene pecuniarie mentre in quello penale si infliggono pene di reclusione'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Beim Zivilprozess geht es um Streitigkeiten zwischen zwei Bürgern, beim Strafprozess um Streitigkeiten zwischen einem Bürger und dem Staat.',
			'fr' => 'En procédure civile, il s\'agit de dispute entre deux citoyens, tandis qu\'procédure pénale, il s\'agit de disputes entre un citoyen et l\'Etat.',
			'it' => 'il processo civile tratta problemi tra i cittadini , nel penale vengono considerate liti tra cittadino e lo Stato'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Beim Zivilprozess geht es um Streitigkeiten zwischen zwei Bürgern, beim Strafprozess um strafbare Handlungen eines Bürgers gegen den Staat oder einen seiner Bürger.',
			'fr' => 'En procédure civile, il s\'agit de dispute entre deux citoyens, tandis qu\'en procédure pénale, il s\'agit d\'infractions d\'un citoyen contre l\'Etat ou un citoyen.',
			'it' => 'il processo civile tratta dispute tra due cittadini, nel penale si trattano atti perseguibili d\'ufficio o su querela di parte.'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Beim Zivilprozess ist der Staat nicht involviert, beim Strafprozess in der Form der Polizei.',
			'fr' => 'En procédure civile, l\'Etat n\'est pas impliqué, tandis qu\'en procédure pénale, il l\'est au moyen de la police.',
			'it' => 'nel processo civile lo Stato non è coinvolto, nel processo penale è coinvolta la polizia'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);

$question = array(
	'de' => 'Was wird im Jugendstrafgesetz geregelt?',
	'fr' => 'Qu\'est-ce qui est réglé dans le droit pénal des mineurs?',
	'it' => 'Di cosa si occupa il diritto penale minorile:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Verbrechen und Vergehen, welche nur von Jugendlichen begangen werden können',
			'fr' => 'Les crimes et délits qui peuvent uniquement être commis par des mineurs',
			'it' => 'reati e trasgressioni che possono essere commessi solamente da giovani'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Strafen und Massnahmen, die auf die Jugendlichen und ihre Bedüfnisse zugeschnitten sind',
			'fr' => 'Les peines et mesures qui sont adaptés aux adolescents et leur besoins',
			'it' => 'punizioni e sanzioni che sono adattate ai giovani ed alle loro esigenze '
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Massnahmen die ergriffen werden, wenn es sich bei einem Opfer einer Straftat um einen Jugendlichen handelt',
			'fr' => 'Les mesures qui sont prises si la victime d\'une infraction est mineure',
			'it' => ' sanzioni che vengono intimate se la vittima è minorenne'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Erziehungsmassnahmen, die Eltern von straffälligen Jugendlichen auferlegt werden',
			'fr' => 'Des sanctions éducatives qui peuvent être prises à l\'égard de parents de mineurs délinquants',
			'it' => 'mezzi educativi che vengono imposti ai genitori di giovani criminali '
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);



$question = array(
	'de' => 'In welchem Gesetz werden Strafbestimmungen behandelt?',
	'fr' => 'Quelle loi traite de dispositions pénales?',
	'it' => 'Quale legge si occupa delle disposizioni penali:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Im schweizerischen Zivilgesetzbuch (ZGB)',
			'fr' => 'le code civil suisse (CC)',
			'it' => 'il Codice civile svizzero (CCS)'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Im Reglement über Personalbestimmung',
			'fr' => 'le règlement sur les directives concernant le personnel',
			'it' => 'il regolamento sulle direttive concernenti il personale'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'In der Vollzugsverordnung',
			'fr' => 'les ordonnances d\'exécution',
			'it' => 'le ordinanze di esecuzione'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Im schweizerischen Strafgesetzbuch (StGB)',
			'fr' => 'le code pénal suisse (CPS)',
			'it' => 'il codice penale svizzero (CPS)'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);



$question = array(
	'de' => 'Kann sich auch ein Unternehmen strafbar machen?',
	'fr' => 'Une entreprise peut-elle également être punissable?',
	'it' => 'È possibile che un\'impresa sia condannata?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Nein, nur natürliche Personen können sich strafbar machen.',
			'fr' => 'Non: seules les personnes physiques sont punissables.',
			'it' => 'No, solo le persone fisiche possono essere perseguibili.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Ja, aber es werden alle Personen der Geschäftsleitung individuell bestraft. ',
			'fr' => 'Oui, mais tous les membres de la direction sont punies individuellement.',
			'it' => 'Si ma vengono perseguite individualmente tutte le persone dirigenti.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Ja, ein Unternehmen kann gebüsst werden, wenn in Ausübung geschäftlicher Verrichtung im Rahmen des Unternehmenszwecks ein Verbrechen oder Vergehen begangen wird und diese Tat wegen mangelhafter Organ                     isation des Unternehmens keiner bestimmten natürlichen Person zugerechnet werden kann.',
			'fr' => 'Oui, une entreprise est punissable si une infraction est commise dans le cadre de la marche des affaires, et que cette infraction ne peut être imputée à aucune personnephysique spécifique par manque d\'                     organisation de l\'entreprise.',
			'it' => 'Si un\'impresa può essere multata quando nell\'ambito del suo operare commerciale, entro gli scopi sociali, commette un crimine o un reato a causa della sua cattiva organizzazione e quando a nessuna                     precisa persona fisica può essere addebitata colpa.'
		),
		
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Nein, da dem schweizerischen Strafrecht das Schuldprinzip zugrunde liegt und nur einzelne Personen schuldfähig sind, kann ein Unternehmen nicht bestraft werden.',
			'fr' => 'Non: le Code pénal suisse étant basé sur le principe de la faute et seules des individus étant susceptibles de commettre des délits, une entreprise n\'est pas punissable. ',
			'it' => 'No in quanto il diritto penale svizzero stabilisce che il principio di colpa si estende solo alle persone fisiche e non alle imprese.'

		),
		
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);



$question = array(
	'de' => 'Welche Aussage zum Fahrlässigkeitsdelikt stimmt NICHT?',
	'fr' => 'Laquelle de ces affirmations ne correspond PAS à un délit commis par négligence?',
	'it' => 'Quale affermazione relativa al reato per negligenza NON corrisponde?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Täter erfüllt den Tatbestand unwillentlich, aber wegen Missachtung einer Sorgfaltspflicht.',
			'fr' => 'L\'auteur commet le délit involontairement mais en ne respectant pas un devoir de diligence',
			'it' => 'Pur trattandosi di un atto involontario, esiste colpevolezza per aver violato un dovere di diligenza.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Das Fahrlässigkeitsdelikt grenzt sich vom Vorsatzdelikt durch die, dem Verhalten des Täters zugrunde liegende, innere Einstellung ab',
			'fr' => 'Le délit commis par négligence se différencie du dol de par l\'attitude (ladisposition) de l\'auteur.',
			'it' => 'La colpa per negligenza differisce da quella intenzionale e pur restando la colpevolezza assume una colpa di carattere interno.'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Fahrlässigkeitsdelikte können auch Unterlassungsdelikte genannt werden.',
			'fr' => 'Les délits commis par négligence peuvent également être appelés délits d\'omission.',
			'it' => 'Un reato per negligenza viene considerato come reato di omissione.'
		),
		
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Wer eine Straftat fahrlässig begeht, wird nur bestraft, wenn es das Gesetz ausdrücklich bestimmt. ',
			'fr' => 'Celui qui commet un délit par négligence n\'est punissable que si la loi le prévoit expressément.',
			'it' => 'Colui il quale commette un reato per negligenza, viene punito solo se la legge lo prevede in modo specifico.'

		),
		
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);


$question = array(
	'de' => 'Was ist ein Gemeines Delikt?',
	'fr' => 'Qu\'est-ce qu\'un délit de droit commun?',
	'it' => 'Cosa si intende per reato comune?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Tatbestand des gemeinen Delikts ist qualifiziert bösartig',
			'fr' => 'Le fait du délit de droit commun est entaché de malveillance.',
			'it' => 'L\'autore di questi reati può essere qualificato malvagio.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Im Gegensatz zum Sonderdelikt kann ein Gemeines Delikt von jeder Person begangen werden.',
			'fr' => 'Contrairement au délit propre (délit de fonction par exemple), le délit de droit commun peut être commis par n\'importe qui.',
			'it' => 'Rispetto a un delitto specifico, un reato comune può essere commesso da qualsiasi persona.'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Gemeine Delikte nennt man jene Straftaten, die laut Statistik am häufigsten begangen werden.',
			'fr' => 'Les délits de droit commun sont les infractions qui sont statistiquement commises le plus souvent.',
			'it' => 'Reati comuni sono quelli che, secondo le statistiche, sono commessi più spesso.'
		),	
	),
	3 => array(
		'answer' => array(
			'de' => 'Gemeine Delikte sind mit besonders hohen Strafen bedroht ',
			'fr' => 'Les délits de droit commun sont punis de sanctions particulièrement élevées.',
			'it' => 'Reati comuni vengono puniti con pene particolarmente severe.'

		),
		
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);


$question = array(
	'de' => 'Der Student Kevin wird beschuldigt, einen Diebstahl begangen zu haben, weshalb gegen ihn ein Strafverfahren eröffnet wurde. Kevin braucht dringend einen Anwalt, hat aber kein Geld. Was kann er tun?',
	'fr' => 'Kevin, étudiant, est accusé d\'avoir commis un vol. Une action pénale a donc été ouverte contre lui. Kevin a un urgent besoin d\'un avocat, mais il n\'a pas d\'argent. Que peut-il faire?',
	'it' => 'Lo studente Kevin è accusato di aver commesso un furto e in questo senso gli è stato aperto un procedimento penale. Deve scegliere subito un avvocato ma non ha denaro. Cosa deve fare?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Er kann ein Gesuch um amtliche Verteidigung stellen.',
			'fr' => 'Il peut faire une demande d\'assistance juridictionnelle.',
			'it' => 'Può fare richiesta di un difensore d\'ufficio.'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Er braucht nichts zu tun, da er Beschuldigter ist, wird ihm ohnehin ein Anwalt zur Seite gestellt.',
			'fr' => 'Contrairement au délit propre (délit de fonction par exemple), le délit de droit commun peut être commis par n\'importe qui.',
			'it' => 'Non deve fare nulla in quanto, già accusato, gli viene attribuito un avvocato.'
		),
		
	),
	2 => array(
		'answer' => array(
			'de' => 'Es bleibt ihm wohl nichts anderes übrig, als bei Verwandten oder einer Bank einen Kredit aufzunehmen, um einen Anwalt zu bezahlen.',
			'fr' => 'Il ne lui reste rien d\'autre à faire que de se faire prêter de l\'argent par ses proches ou de prendre un crédit auprès d\'une banque pour payer un avocat.',
			'it' => 'Non gli resta altro da fare che rivolgersi ai parenti o a una banca per farsi prestare il denaro per la sua difesa.'
		),	
	),
	3 => array(
		'answer' => array(
			'de' => 'Da er kein Geld hat, hat er Anspruch auf einen amtlichen Verteidiger.',
			'fr' => 'Comme il n\'a pas d\'argent, il a droit à un avocat commis d\'office.',
			'it' => 'Siccome non ha soldi, ha diritto che un funzionario lo difenda.'

		),
		
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);




$question = array(
	'de' => 'Nur Delikte,  die im Schweizerischen Strafgesetzbuch (StGB) aufgeführt sind, können bestraft werden. Stimmt diese Aussage?',
	'fr' => 'Seuls les délits mentionnés dans le Code pénal suisse (CPS) sont punissables. Cette affirmation est-elle correcte?',
	'it' => 'Solo i reati contemplati nel Codice penale svizzero (CPS) possono essere contestati a chi li ha commessi. È corretta questa affermazione?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ja, dies ergibt sich aus dem Grundsatz: "Keine Strafe ohne Gesetz".',
			'fr' => 'Oui, elle découle du principe «pas de peine sans loi».',
			'it' => 'Si, è indicato anche sul Codice Penale, "Nessuna sanzione senza legge".'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Nein, auch Nebengesetze enthalten Strafbestimmungen.',
			'fr' => 'Non, les lois annexes contiennent également des prescriptions à ce propos.',
			'it' => 'No, anche leggi secondarie contengono indicazione di sanzioni.'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][15]);


?>