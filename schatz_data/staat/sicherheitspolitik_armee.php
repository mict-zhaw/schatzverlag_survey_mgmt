<?php



// old data:

$question = array(
	'de' => 'Die Sicherheit der Bevölkerung und des Landes ist die wichtigste Aufgabe des Bundes. Einzig der Bund setzt sich dafür ein. Diese Aussage ist',
	'fr' => 'Assurer la sécurité de la population et du pays, telle est la tâche la plus importante de la Confédération. Seule la Confédération s\'engage pour cela. Cette affirmation est',
	'it' => 'La sicurezza della popolazione e del Paese è il compito più importante della Confederazione. Soltanto la Confederazione si impegna in tale ambito. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
			'it' => 'corretta'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'falsa'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Die Schweiz beteiligt sich an den sicherheitspolitischen Massnahmen der Organisation für Sicherheit und Zusammenarbeit (OSZE). Diese Aussage ist',
	'fr' => 'La Suisse participe aux mesures de politique de sécurité de l\'Organisation pour la sécurité et la coopération en Europe (OSCE). Cette affirmation est',
	'it' => 'La Svizzera partecipa alle misure in materia di politica di sicurezza adottate dall’Organizzazione per la sicurezza e la cooperazione in Europa (OSCE). Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
			'it' => 'corretta'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'falsa'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Eine der folgenden Grössen ist NICHT Instrument der Schweizer Sicherheitspolitik. Welche?',
	'fr' => 'Une des entités suivantes N’EST PAS un instrument de la politique de sécurité suisse. Laquelle ?',
	'it' => 'Uno dei seguenti fattori NON è uno strumento della politica di sicurezza svizzera. Quale?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Armee',
			'fr' => 'Armée',
			'it' => 'Esercito'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Aussenpolitik',
			'fr' => 'Politique étrangère',
			'it' => 'Politica estera'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Informatik und EDV',
			'fr' => 'Informatique',
			'it' => 'Informatica ed EED'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Staatsschutz und Polizei',
			'fr' => 'Sûreté de l’Etat et police',
			'it' => 'Protezione dello Stato e polizia'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'In Krisenlagen besteht die Gefahr, dass lebenswichtige Güter knapp werden. Welches Instrument der Schweizer Sicherheitspolitik versucht dies zu verhindern?',
	'fr' => 'Les situations de crise peuvent perturber l’approvisionnement du pays en biens vitaux. Quel instrument de la politique de sécurité suisse essaie d’éviter cela ?',
	'it' => 'In situazioni di crisi sussiste il pericolo che beni di importanza vitale inizino a scarseggiare. Qual è lo strumento della politica di sicurezza svizzera che cerca di evitare tale problema?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Armee',
			'fr' => 'Armée',
			'it' => 'L’esercito'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Wirtschaftspolitik',
			'fr' => 'Politique économique',
			'it' => 'La politica economica'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Wirtschaftliche Landesversorgung',
			'fr' => 'Approvisionnement économique du pays',
			'it' => 'La protezione della popolazione e dello Stato'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Bevölkerungs- und Staatsschutz',
			'fr' => 'Protection de la population et de l’Etat',
			'it' => 'L’approvvigionamento economico del Paese'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Wer hat den Auftrag, Bedrohungen, z.B. durch Terrorismus, frühzeitig zu erkennen und zu verhindern?',
	'fr' => 'Qui a pour mission de reconnaître à temps les menaces, liées au terrorisme, par exemple, et d\'empêcher leur réalisation ?',
	'it' => 'A chi spetta il compito di riconoscere per tempo e prevenire le minacce come, per esempio, il terrorismo?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Armee',
			'fr' => 'Armée',
			'it' => 'All’esercito'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Staatsschutz',
			'fr' => 'Protection de l\'Etat',
			'it' => 'Alla protezione dello Stato'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Aussenpolitik',
			'fr' => 'Politique étrangère',
			'it' => 'Alla politica estera'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Bevölkerungsschutz',
			'fr' => 'Protection de la population',
			'it' => 'Alla protezione della popolazione'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Mit ihrer Wirtschaftspolitik setzt sich die Schweiz für den freien Welthandel ein, um die Unterschiede zwischen Arm und Reich weltweit zu verkleinern. Diese Aussage ist',
	'fr' => 'Avec sa politique économique, la Suisse s’engage en faveur du libre-échange afin de réduire dans le monde l’écart entre riches et pauvres. Cette affirmation est',
	'it' => 'Con la sua politica economica, la Svizzera si impegna a favore di un mercato libero mondiale al fine di ridurre il divario fra ricchi e poveri nel mondo. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
			'it' => 'corretta'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'falsa'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Welches ist KEIN Teilauftrag der Schweizer Armee?',
	'fr' => 'Qu’est-ce qui N’EST PAS une mission partielle de l’Armée suisse ?',
	'it' => 'Uno dei seguenti compiti NON è un compito parziale dell’Esercito svizzero. Quale?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Verteidigung',
			'fr' => 'Défense',
			'it' => 'Difesa'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Friedensförderung im internationalen Rahmen',
			'fr' => 'Promotion de la paix sur le plan international',
			'it' => 'Promovimento della pace sul piano internazionale'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Unterstützung der zivilen Behörden',
			'fr' => 'Appui aux autorités civiles',
			'it' => 'Appoggio a favore delle autorità civili'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Hilfsdienst bei sportlichen Grossanlässen',
			'fr' => 'Service auxiliaire lors de manifestations sportives de grande envergure',
			'it' => 'Servizio complementare in occasione di grandi manifestazioni sportive'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Jeder Schweizer ist verpflichtet, Militärdienst zu leisten. Diese Aussage ist',
	'fr' => 'Tout citoyen suisse est astreint au service militaire. Cette affirmation est',
	'it' => 'Tutti gli uomini svizzeri sono obbligati a prestare servizio militare. Questa affermazione è: '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
			'it' => 'corretta'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'falsa'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Die Schweiz hat eine Berufsarmee. Diese Aussage ist',
	'fr' => 'La Suisse a une armée professionnelle. Cette affirmation est',
	'it' => 'La Svizzera ha un esercito di professione. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
			'it' => 'corretta'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'falsa'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Die Schweiz hat eine Milizarmee. Diese Aussage ist',
	'fr' => 'La Suisse a une armée professionnelle. Cette affirmation est',
	'it' => 'La Svizzera ha un esercito di milizia. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
			'it' => 'corretta'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'falsa'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Militärdiensttaugliche, die den Militärdienst nicht mit ihrem Gewissen vereinbaren können, leisten einen Einsatz',
	'fr' => 'Les citoyens suisses déclarés aptes au service qui ne peuvent pas l’accomplir pour des raisons de conscience participent à  un engagement',
	'it' => 'Le persone abili al servizio militare che non possono conciliare tale servizio con la loro coscienza, assolvono un impiego:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'in der Armee.',
			'fr' => 'Dans l’armée',
			'it' => 'nell’esercito'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'im Zivilschutz.',
			'fr' => 'Dans la protection civile',
			'it' => 'nella protezione civile'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'im Zivildienst.',
			'fr' => 'Dans le service civil',
			'it' => 'nel servizio civile'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'im Landdienst.',
			'fr' => 'Dans le service territorial',
			'it' => 'nel servizio agricolo'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Schweizer Militärdienstuntaugliche leisten in der Regel einen Einsatz',
	'fr' => 'En règle générale, les citoyens suisses déclarés inaptes au service participent à  un engagement',
	'it' => 'Gli uomini svizzeri inabili al servizio militare assolvono di regola un impiego:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'in der Armee.',
			'fr' => 'Dans l\'armée',
			'it' => 'nell\'esercito'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'im Zivildienst.',
			'fr' => 'Dans le service civil',
			'it' => 'nel servizio civile'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'im Zivilschutz.',
			'fr' => 'Dans la protection civile',
			'it' => 'nella protezione civile'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'im Landdienst.',
			'fr' => 'Dans le service territorial',
			'it' => 'nel servizio agricolo'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Für Schweizerinnen ist der Militärdienst wie auch der Dienst im Zivilschutz freiwillig. Diese Aussage ist',
	'fr' => 'Les Suissesses peuvent, sur une base volontaire, accomplir un service militaire ou un service dans la protection civile. Cette affirmation est',
	'it' => 'Per le donne svizzere il servizio militare e il servizio nella protezione civile sono volontari. Questa affermazione è: '
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
			'it' => 'corretta'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'falsa'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Frauen stehen in der Armee dieselben Möglichkeiten offen wie den Männern, d.h. sie können jede Funktion und jeden Dienstgrad übernehmen. Diese Aussage ist',
	'fr' => 'L’armée offre les mêmes possibilités aux hommes et aux femmes. Elles peuvent donc assumer toutes les fonctions et revêtir tous les grades. Cette affirmation est',
	'it' => 'Nell’esercito, le donne hanno le stesse opportunità  degli uomini, ovvero possono assumere qualsiasi funzione e qualsiasi grado di servizio. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
			'it' => 'corretta'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'falsa'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Ein "Durchdiener" leistet den grossen Teil seiner Militärdienstpflicht "an einem Stück" und hat deshalb nur noch wenige Wiederholungskurse zu absolvieren. Diese Aussage ist',
	'fr' => 'Une recrue en service long accomplit la majeure partie de son service militaire en un seul bloc ; c\'est la raison pour laquelle il ne lui restera que peu de cours de répétition à accomplir. Cette affirmation est',
	'it' => 'Un militare in ferma continuata presta gran parte del totale obbligatorio di giorni di servizio in un unico periodo e deve pertanto assolvere solo pochi corsi di ripetizione. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
			'it' => 'corretta'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'falsa'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Durchdiener können sich ab 21 Jahren ganz ihrer Ausbildung oder dem Beruf widmen, d.h. sie haben keinen Militärdienst mehr zu leisten. Diese Aussage ist',
	'fr' => 'Les militaires en service long peuvent, à  partir de 21 ans révolus, se consacrer pleinement à  leur formation ou à  leur profession ; cela signifie qu’ils n’ont plus de service militaire à  accomplir. Cette affirmation est',
	'it' => 'Dopo i 21 anni, i militari in ferma continuata possono dedicarsi interamente alla loro formazione o alla loro professione, ovvero non sono più tenuti a prestare servizio militare.  Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
			'it' => 'corretta'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'falsa'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Der Vorteil einer Kaderausbildung in der Armee besteht im frühen Aneignen von Führungserfahrung. Diese Aussage ist',
	'fr' => 'L’avantage de suivre une formation de cadre au sein de l’armée consiste à  acquérir  très tôt déjà  une expérience de conduite. Cette affirmation est',
	'it' => 'Il vantaggio offerto dall’istruzione dei quadri nell’esercito è la possibilità  di acquisire presto un’esperienza di condotta. Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
			'it' => 'corretta'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'falsa'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Risiko wird definiert als das Produkt von Eintretenswahrscheinlichkeit multipliziert mit:',
	'fr' => 'On considère qu’il y a un risque lorsque la probabilité de survenance est multipliée par :',
	'it' => 'Il rischio viene definito come il prodotto della moltiplicazione tra la probabilità  che un evento si verifichi e:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Auswirkung einer Gefahr oder Bedrohung',
			'fr' => 'La conséquence d’un danger ou d’une menace',
			'it' => 'le conseguenze di un pericolo o di una minaccia'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Dringlichkeit einer Gefahr oder Bedrohung',
			'fr' => 'La crainte suscitée par un danger ou une menace',
			'it' => 'l’urgenza legata a un pericolo o a una minaccia'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Angst vor einer Gefahr oder Bedrohung',
			'fr' => 'L’imminence d’un danger ou d’une menace',
			'it' => 'il timore di un pericolo o di una minaccia'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Wahrscheinlichkeit einer Gefahr oder Bedrohung',
			'fr' => 'La probabilité d’un danger ou d’une menace',
			'it' => 'la probabilità  di un pericolo o di una minaccia'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Welche der folgenden Gefahren wird als die wahrscheinlichste eingeschätzt:',
	'fr' => 'Parmi les dangers suivants, quels sont ceux qui sont considérés comme les plus probables :',
	'it' => 'Quale dei seguenti pericolo è considerato più probabile?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Unruhen im Landesinnern',
			'fr' => 'Troubles intérieurs',
			'it' => 'Disordini all’interno del Paese'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Naturkatastrophen',
			'fr' => 'Catastrophes naturelles',
			'it' => 'Catastrofi naturali'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Militärische Auslandskonflikte',
			'fr' => 'Conflits militaires extérieurs',
			'it' => 'Conflitti militari all’estero '
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Terrorangriffe',
			'fr' => 'Attaques terroristes',
			'it' => 'Attacchi terroristici'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Die Schweiz engagiert sich für Sicherheit und Frieden auch im Ausland, aber unter Wahrung ihrer',
	'fr' => 'La Suisse s’engage pour la sécurité et la paix également à  l\'étranger, mais dans le respect de',
	'it' => 'La Svizzera si impegna a favore della sicurezza e della pace anche all’estero, tutelando tuttavia la propria:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Souveränität',
			'fr' => 'Sa souveraineté',
			'it' => 'sovranità '
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Bonität',
			'fr' => 'Ses moyens financiers',
			'it' => 'solidità  economica'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Kredibilität',
			'fr' => 'Sa crédibilité',
			'it' => 'credibilità '
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Neutralität',
			'fr' => 'Sa neutralité',
			'it' => 'neutralità '
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Was muss von der Armee im Rahmen der Verteidigung NICHT geschützt werden?',
	'fr' => 'Qu\'est-ce qui NE DOIT PAS être protégé par l\'armée dans le cadre de la défense ?',
	'it' => 'Nel quadro della difesa, l’esercito NON è chiamato a garantire la protezione di uno dei seguenti elementi. Quale?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Landesgrenze',
			'fr' => 'Frontières nationales',
			'it' => 'Confini nazionali'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Stadtzentren',
			'fr' => 'Centres des villes',
			'it' => 'Centri cittadini'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Verkehrsachsen',
			'fr' => 'Axes de circulation',
			'it' => 'Assi stradali'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Luftraum',
			'fr' => 'Espace aérien',
			'it' => 'Spazio aereo'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Welches ist der Hauptvorteil von Armeeeinsätzen bei Naturkatastrophen?',
	'fr' => 'Quel est l’avantage principal d\'engager l\'armée lors de catastrophes naturelles ?',
	'it' => 'Qual è il principale vantaggio offerto dagli impieghi dell’esercito in caso di catastrofi naturali?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Schnelle Verfügbarkeit',
			'fr' => 'Disponibilité rapide',
			'it' => 'Rapida disponibilità '
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Hohe Professionalität',
			'fr' => 'Professionnalisme élevé',
			'it' => 'Elevata professionalità '
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Niedrige Kosten',
			'fr' => 'Faibles coûts',
			'it' => 'Costi ridotti'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Milizsystem',
			'fr' => 'Caractère demilice',
			'it' => 'Concetto di milizia'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);

$question = array(
	'de' => 'Das Hauptargument der Befürworter von Armee-Einsätzen im Ausland zur Friedenssicherung lautet: "Eine friedlichere Welt kommt auch der Schweiz zugute." Diese Aussage ist:',
	'fr' => '«Un monde plus pacifique est un avantage également pour la Suisse», tel est l\'argument principal des partisans des engagements de maintien de la paix de l\'armée à l\'étranger. Cette affirmation est',
	'it' => 'Il principale argomento dei sostenitori degli impieghi dell\'esercito per il mantenimento della pace all\'estero è che "un mondo più pacifico è utile anche alla Svizzera". Questa affermazione è:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'correcte',
			'it' => 'corretta'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'fausse',
			'it' => 'falsa'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[1]['id'], $topic_ids[1]['subs'][2]);
