<?php


$question = array(
	'de' => 'Der Beauftragte verpflichtet sich, die ihm übertragenen Geschäfte oder Dienstleistungen gemäss den vertraglichen Abmachungen zu besorgen (OR Art. 394).',
	'fr' => 'Le mandataire s\'oblige, dans les termes de la convention, à gérer l\'affaire dont il s\'est chargé ou à rendre les services qu\'il a promis. CO 394',
	'it' => 'Il mandatario si obbliga a compiere, a norma di contratto, gli affari o i servigi di cui viene incaricato'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => 'Der einfache Auftrag kann jederzeit aufgelöst werden. Erfolgt diese Auflösung zur Unzeit, können Schadenersatzforderungen entstehen (OR Art. 404).',
	'fr' => 'Le mandat simple peut être révoqué à tout moment. Si cette révocation s\'opère en temps inopportun, l\'autre partie peut demander des dommages-intérêts.',
	'it' => 'Il mandato può essere sempre revocato o disdetto da entrambe le parti. Chi però revoca o disdice il mandato intempestivamente, deve risarcire l\'altra parte del danno che gliene deriva.'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => 'Welches Beispiel trifft für den einfachen Auftrag zu?',
	'fr' => 'Quel exemple est un mandat proprement dit?',
	'it' => 'Qual è un mandato propriamente detto?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Getreue und sorgfältige Ausführung des Auftrages',
			'fr' => 'bonne et fidèle exécution',
			'it' => 'buona e fedele esecuzione'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Qualität spielt keine Rolle, nur Schnelligkeit zählt.',
			'fr' => 'la uqalité ne joue aucun ròle',
			'it' => 'La qualità non conta, basta che sia veloce'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Für schlechte Arbeit gibt es einen Abzug von 30 %.',
			'fr' => 'pour un mauvais travail, on opère une réduction de 30%',
			'it' => 'per un cattivo lavoro, viene effettuata una riduzione del 30%'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Der Beauftragte darf den Auftrag nicht an jemand anderen übertragen.',
			'fr' => 'Le mandataire ne doit pas transférer le mandat à quelqu\'un d\'autre.',
			'it' => 'Il mandatario non può trasferire il mandato a una terza persona'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => 'Was kann als "einfacher Auftrag" bezeichnet werden?',
	'fr' => 'Qu\'est-ce qui peut être qualifié de mandat proprement dit?',
	'it' => 'Come si definisce il mandato?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Eine Taxifahrt',
			'fr' => 'trajet en taxi',
			'it' => 'una corsa in taxi'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Kauf einer Autooccasion',
			'fr' => 'achat d\'une voiture d\'occasion',
			'it' => 'l\'acquisto di un\'auto d\'occasione'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Die Steuerformulare einreichen',
			'fr' => 'dépôt de la déclaration d\'impôt',
			'it' => 'l\'allestimento di una dichiarazione d\'imposta.'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Die gebrauchten Werkzeuge zurückgeben',
			'fr' => 'rendre les outils empruntés',
			'it' => 'rendere un attrezzo ricevuto in prestito'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => 'In dieser Aufgabe finden Sie drei Werkverträge und einen einfachen Auftrag. Bei welchem Beispiel handelt es sich um einen einfachen Auftrag?',
	'fr' => 'Vous trouverez ci-dessous trois contrats d\'entreprise et un mandat simple. Lequel est le mandat?',
	'it' => 'Qui di seguito sono indicati tre contratti d\'appalto e un mandato; riconoscere il mandato:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Automechaniker baut in ein Auto einen neuen Motor ein und erhält dafür CHF 3`000.-',
			'fr' => 'Un mécanicien remplace le moteur d\'une voiture et touche CHF 3\'000.-.',
			'it' => 'un meccanico sostituisce il motore a una vettura e chiede Fr 3\'000.-'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Anwalt verpflichtet sich, für seinen Klienten zu CHF 250.- pro Stunde einen Prozess zu führen. Anwälte geben keine Erfolgsgarantie.',
			'fr' => 'L\'avocat s\'engage à mener un procès pour son client au tarif de CHF 250/heure. Un avocat ne garantit pas de résultat.',
			'it' => 'l\'avvocato si impegna a patrocinare un cliente a Fr 350.-/h ma non ne garantisce il risultato'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Maurer erhält für seine fachgerecht ausgeführten Arbeiten CHF 4`000.- pro Monat.',
			'fr' => 'Le maçon reçoit CHF 4\'000.- par mois pour son travail accompli de manière correcte.',
			'it' => 'il muratore riceve Fr 4\'000.- mensili a condizione di lavorare a regola d\'arte'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Der Dachdecker erhält CHF 8`000.- für seine Arbeit und das gesamte Material.',
			'fr' => 'Un couvreur perçoit CHF 8\'000.- pour son travail y compris le matériel.',
			'it' => 'un carpentiere percepisce Fr 8\'000.- mensili, materiale compreso, per il suo lavoro'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => 'Der Beauftragte hat beim einfachen Auftrag verschiedene Pflichten zu erfüllen. Welche gehört nicht dazu?',
	'fr' => 'Le mandataire a plusieurs devoirs dans le mandat simple. Lequel n\'en fait pas partie?',
	'it' => 'Il mandatario ha diversi doveri. Quale non ne fa parte:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Beauftragte muss nach dem Pflichtenheft arbeiten.',
			'fr' => 'Si le mandant donne une instruction au mandataire, ce dernier doit la suivre.',
			'it' => 'Il deve svolgere l\'incarico secondo i desideri del cliente.'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Wenn der Auftraggeber dem Beauftragten eine bestimmte Vorschrift erteilt, muss der Beauftragte dieser nachkommen.',
			'fr' => 'Le mandataire répond des dommages causés s\'il a agit avec négligence grave.',
			'it' => 'risponde per i danni causati se ha agito per negligenza'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Der Beauftragte muss dem Auftraggeber rund um die Uhr zu Verfügung stehen.',
			'fr' => 'Le mandataire doit se tenir à disposition du mandant 24 heures sur 24.',
			'it' => 'deve essere a disposizione del cliente 24 ore su 24.'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Der Beauftragte wird schadenersatzpflichtig, wenn er grobfahrlässige Fehler begeht.',
			'fr' => 'Le mandataire doit travailler selon le cahier des charges.',
			'it' => 'è obbligato a risarcire i danni se non svolge l\'incarico a dovere'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => 'Um einen Auftrag zu erfüllen, kann der Beauftragte weitere Personen zu Hilfe nehmen. So darf zum Beispiel ein Schreiner seinen Lehrling für Arbeiten heranziehen, die im Ausbildungsreglement stehen.',
	'fr' => 'Afin de remplir son mandat, le mandataire peut faire appel à d\'autres personnes. Ainsi, un menuisier peut charger son apprenti d\'exécuter les tâches contenues dans le règlement de formation.',
	'it' => 'Per compiere affari o servigi, il mandatario può chiedere l\'aiuto di terzi. In questo senso un falegname può far svolgere al suo apprendista lavori previsti dal regolamento di formazione:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

$question = array(
	'de' => 'Welche Pflicht hat der Auftraggeber zu erfüllen?',
	'fr' => 'Quels sont les devoirs du mandant?',
	'it' => 'Quali sono gli obblighi del mandante:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Er muss den Auftragnehmer rund um die Uhr überwachen.',
			'fr' => 'Il doit surveiller le mandataire en permanence.',
			'it' => 'sorvegliare in permanenza il mandatario'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Auftraggeber muss dem Auftragnehmer die zusätzlichen Ausgaben bezahlen, welche durch den Auftrag entstanden sind (z.B. zusätzliche Telefonkosten, unerlässliche Überstunden).',
			'fr' => 'Il doit payer les dépenses supplémentaires du mandataire, par ex. les heures supplémentaires.',
			'it' => 'pagare i costi supplementari del mandatario, p.e le spese telefoniche e le ore supplementari'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Er muss dem Auftragnehmer den Lohn immer im Voraus bezahlen.',
			'fr' => 'Il doit toujours payer le mandataire à l\'avance avance.',
			'it' => 'Deve sempre anticiparne le spese'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Der Auftraggeber hat keine Pflichten.',
			'fr' => 'Le mandant n\'a pas de devoirs.',
			'it' => 'Il mandante non ha obblighi'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][9]);

?>
