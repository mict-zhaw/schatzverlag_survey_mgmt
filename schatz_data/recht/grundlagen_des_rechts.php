<?php
$question = array(
	'de' => 'Die schweizerische Rechtsordnung besteht aus vier Hauptgruppen: dem Obligationenrecht, dem Strafrecht, den Völkerrechtsbestimmungen mit der UNO und dem Prozessrecht.',
	'fr' => 'L\'ordre juridique suisse est composé de quatre groupes principaux: le droit des obligations, le doit pénal, le droit international public de l\'ONU et le droit de procédure',
	'it' => 'L\'ordine giuridico svizzero è composto da quattro gruppi principali: il diritto delle obbligazioni, il diritto penale, il diritto internazionale pubblico dell\'ONU e il diritto di procedura'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Beim wem liegt im Strafprozess die Beweislast?',
	'fr' => 'Qui a le fardeau de la preuve dans une procédure pénale?',
	'it' => 'Chi ha l\'onere della prova nel diritto penale?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Zeugen',
			'fr' => 'l\'accusation',
			'it' => 'l\'accusa'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Staat',
			'fr' => 'l\'Etat',
			'it' => 'lo Stato'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' => 'Anwalt',
			'fr' => 'l\'avocat',
			'it' => 'l\'avvocato'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Ankläger',
			'fr' => 'le témoin',
			'it' => 'il testimone'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Die Anstandsfibel "Knigge" umfasst eine altrechtliche Sammlung von Verhaltensregeln in schriftlicher Form, welche rechtlich durchsetzbar sind.',
	'fr' => 'Les règles de la bienséance, dont certaines sont très anciennes, sont impératives lorsqu\'elles sont formulées par écrit.',
	'it' => 'Le norme della buona educazione, alcune molto antiche, diventano imperative se messe per iscritto'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Bei welchem Beispiel spricht man von zwingendem Recht?',
	'fr' => 'Dans quel exemple parle-t-on de droit impératif?',
	'it' => 'In quale esempio si parla di diritto imperativo:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Die Rechnungen sind innert 10 Tagen zu bezahlen.',
			'fr' => 'les factures sont à payer dans les 10 jours',
			'it' => 'le fatture si pagano entro 10 giorni'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Alle Personen, d.h. Frauen und Männer müssen Militärdienst leisten.',
			'fr' => 'toute personne, c\'est à dire hommes et femmes, doit effectuer son service militaire',
			'it' => 'tutti i cittadini, uomini e donne, devono svolgere servizio militare'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Vertragliche Abmachungen müssen immer schriftlich abgeschlossen werden.',
			'fr' => 'les conventions contractuelles doivent toujours être faites par écrit',
			'it' => 'le convenzioni contrattuali devono sempre essere stese per iscritto'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Der Vermieter muss dem Mieter mit einem amtlichen Formular kündigen.',
			'fr' => 'le bailleur doit résilier le contrat du locataire au moyen du formulaire officiel',
			'it' => 'il locatore deve intimare la disdetta per mezzo di un formulario ufficiale'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Die Arbeit mit den Gesetzen hat das Ziel, einen konkreten Sachverhalt einem gesetzlichen Tatbestand unterzuordnen und daraus eine abstrakte und konkrete Rechtsfolge zu ermitteln.',
	'fr' => 'Le travail du juge a pour but de mettre un état de fait concret en rapport avec un état de fait abstrait contenu dans la loi et d\'en déduire une conséquence juridique.',
	'it' => 'Il giudice ha il compito  di mettere uno stato di fatto concreto in rapporto a un dato di fatto astratto previsto dalle legge e di dedurne delle conseguenze giuridiche.'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Im Zivilprozess unterscheidet man zwischen Offizialdelikt und Antragsdelikt.',
	'fr' => 'Dans la procédure civile on différencie entre les délits poursuivis d\'office et les délits poursuivis sur plainte',
	'it' => 'Nella procedura civile si distinguono le cause aperte d\'ufficio e quelle che si aprono solo su denuncia:'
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Welcher Sachverhalt gehört ins öffentliche Recht?',
	'fr' => 'Quel état de fait appartient au droit public?',
	'it' => 'Quale situazione appartiene al diritto pubblico:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Kaufvertrag',
			'fr' => 'Contrat de vente',
			'it' => 'contratto di vendita'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Betreibung',
			'fr' => 'Poursuite',
			'it' => 'esecuzione'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' => 'Vereinsgründung',
			'fr' =>	'Fondation de l\'Association',
			'it' => 'fondazione di un\'associazione'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Aktienkauf',
			'fr' =>'Achat d\'une action',
			'it' => 'acquisto di un\'azione'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Welchem Teil des ZGB ist folgende Aussage zuzuordnen: Wer Eigentümer einer Sache ist, kann in den Schranken der Rechtsordnung über sie nach seinem Belieben verfügen.',
	'fr' => 'A quelle partie du CC attribue-t-on l\'affirmation suivante: "Le propriétaire d\'une chose a le droit d\'en disposer librement, dans les limites de la loi."',
	'it' => 'In quale parte del CCS troviamo la seguente affermazione: "il proprietario di una cosa ne può disporre liberamente entro i limiti della legge:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Dem 2. Teil - Familienrecht',
			'fr' => 'au livre deuxième: droit de la famille',
			'it' => 'nel libro secondo, del diritto di famiglia'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Dem 4. Teil - Sachenrecht',
			'fr' => 'au livre quatrième: des droits réels',
			'it' => 'nel libro quarto: dei diritti reali'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' => 'Dem 1. Teil - Personenrecht',
			'fr' => 'au livre premier: droit des personnes',
			'it' => 'nel libro primo, dei diritti delle persone'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Dem 3. Teil - Erbrecht',
			'fr' => 'au livre troisième: des successions',
			'it' => 'nel libro terzo: del diritto successorio'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Welcher Rechtsvorgang gehört ins private Recht?',
	'fr' => 'Quel acte juridique appartient au droit privé?',
	'it' => 'Quale atto giuridico appartiene al diritto privato?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Sie heiraten.',
			'fr' => 'Vous vous mariez.',
			'it' => 'vi siete sposati'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Sie werden wegen Falschparkierens gebüsst.',
			'fr' => 'Vous recevez une amende pour un parcage interdit.',
			'it' => 'ricevete una contravvenzione per parcheggio abusivo'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Sie füllen die Steuererklärung aus.',
			'fr' => 'Vous remplissez votre déclaration d\'impôt.',
			'it' => 'allestite la dichiarazione di imposta'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Sie reichen Klage auf Schadenersatz beim Kreisgericht ein.',
			'fr' => 'Vous introduisez une action en dommage-intérêts auprès du tribunal d\'arrondissement.',
			'it' => 'Inoltrate un\'azione possessoria presso la Pretura circondariale'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Was ist ein Offizialdelikt?',
	'fr' => 'Qu\'est-ce qu\'un délit poursuivi d\'office?',
	'it' => 'Cosa è un reato perseguibile d\'ufficio:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Ein Vergehen, das man bei der Polizei melden muss.',
			'fr' => 'un délit qu\'il faut annoncer à la police',
			'it' => 'un reato che deve essere annunciato alla polizia'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Ein Vergehen, das von vielen Personen begangen wird.',
			'fr' => 'un délit commis par plusieurs personnes',
			'it' => 'un reato commesso da più persone'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Bei schweren Delikten wird der Staat von sich aus tätig und leitet einen entsprechenden Prozess ein.',
			'fr' => 'pour un délit grave, l\'État intervient spontanément et entâme les procédures incidentes',
			'it' => 'per un reato grave, lo Stato interviene spontaneamente e apre la procedura inquisitoria'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Ein Vergehen, bei dem eine polizeiliche Untersuchung manchmal gefordert werden muss.',
			'fr' => 'un délit où il faut explicitement exiger une enquête policière',
			'it' => 'un reato per il quale bisogna esigere un\'inchiesta di polizia.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Bezeichnen Sie die juristische Person nach OR.',
	'fr' => 'Identifiez la personne morale selon le CO.',
	'it' => 'Individuare la persona giuridica secondo il CO'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Notar',
			'fr' => 'notaire',
			'it' => 'notaio'
		),
	),
	1 =>array(
		'answer' =>array(
			'de' => 'Gerichtspräsident',
			'fr' => 'Président de tribunal',
			'it' => 'presidente del tribunale'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Aktiengesellschaft',
			'fr' => 'société anonyme',
			'it' => 'società anonima'
		),
		'correct' => 'on'
	),
	3 =>array(
		'answer' => array(
			'de' => 'Rechtsanwalt',
			'fr' => 'avocat',
			'it' => 'avvocato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Bei Eintritt ins Gymnasium mit 16 Jahren bin ich:',
	'fr' => 'En entrant au gymnase à 16 ans:',
	'it' => 'Frequentando il liceo a 16 anni sono:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'testamentfähig',
			'fr' => 'je suis capable de faire un testament',
			'it' => 'capace di fare testamento'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'beschränkt handlungsfähig',
			'fr' => 'j\'ai partiellement l\'exercice des droits civils',
			'it' => 'godo parzialmente dei diritti civili'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' => array(
			'de' => 'mündig',
			'fr' => 'je suis majeur',
			'it' => 'sono maggiorenne'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'nicht urteilsfähig',
			'fr' => 'je suis incapable de discernement',
			'it' => 'non sono capace di discernimento.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Welche Sicherheiten können im Bedarfsfall bei einem Vertragsabschluss verlangt werden?',
	'fr' => 'Quelles sécurités peuvent être demandées à la conclusion d\'un contrat ?',
	'it' => 'Quale garanzia può essere chiesta alla conclusione di un contratto:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'mündliche Zusage',
			'fr' => 'un engagement oral',
			'it' => 'un impegno verbale'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Bürgschaft',
			'fr' => 'une caution',
			'it' => 'una cauzione'
		),
		'correct' => 'on'
	),
	2 =>array(
		'answer' =>array(
			'de' => 'Hausratsversicherungspolice',
			'fr' => 'police d\'assurancedes ménages',
			'it' => 'una polizza d\'assicurazione mobilio'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Todesfallrisikopolice',
			'fr' => 'police de risque de décès',
			'it' => 'una polizza rischio in caso di decesso'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'In welchem Fall spricht man von ergänzendem (d.h. dispositivem) Recht?',
	'fr' => 'Dans quel cas parle-t-on du droit complémentaire (droit supplétif) ?',
	'it' => 'In quale caso si parla di diritto complementare (diritto dispositivo):'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Der Arbeitgeber gewährt dem Arbeitnehmer 5 Tage mehr Ferien als die gesetzlichen 4 Wochen.',
			'fr' => 'Un employeur donne à ses employés 5 jours de vacances de plus que ce que prévoit la loi.',
			'it' => 'Un datore di lavoro concede ai suoi dipendenti 5 settimane di vacanza, oltre quanto stabilisce il codice'
		),
		'correct' => 'on'
	),
	1 => array(
		'answer' => array(
			'de' => 'Der Arbeitgeber zahlt eine Reparatur für den Arbeitnehmer.',
			'fr' => 'Un employeur paie des réparations à un employé.',
			'it' => 'Un datore di lavoro paga le spese di riparazione a un dipendente'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Es müssen unentgeltlich Überstunden geleistet werden.',
			'fr' => 'L\'employé doit faire des heures supplémentaires gratuitement.',
			'it' => 'Il dipendente deve eseguire ore supplementari senza retribuzione'
		),
	),
	3 =>array(
		'answer' => array(
			'de' => 'Es gibt kein dispositives Recht.',
			'fr' => 'Il n\'y existe pas de droit supplétif.',
			'it' => 'non esiste diritto dispositivo.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Was versteht man unter Gewohnheitsrecht?',
	'fr' => 'Qu\'entend-on par droit coutumier?',
	'it' => 'Cosa si intende per diritto consuetudinario:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Zusatzparagraphen im Gesetz',
			'fr' => 'des paragraphes supplémentaires dans la loi',
			'it' => 'dei paragrafi supplementari nelle leggi'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'mündliche Vereinbarungen',
			'fr' => 'des conventions écrites',
			'it' => 'delle convenzioni scritte'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Regeln, die sich über lange Zeit entwickelt haben und als allgemein verpflichtend angesehen werden.',
			'fr' => 'des règles qui se développent au fil du temps et obtiennent ainsi une validité',
			'it' => 'regole che si sviluppano col passare del tempo e diventano vincolanti'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'erzwingbare Gesetze für den Notfall',
			'fr' => 'des lois imposables en cas de nécessité',
			'it' => 'leggi applicabili in caso di bisogno.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Steht auf Bundesebene ein Gesetzesartikel im Widerspruch zu einem Verfassungsartikel, so wird der Gesetzesartikel trotzdem angewandt.',
	'fr' => 'Si un article de loi au niveau fédéral contredit un article de la Constitution, cet article de loi est cependant applicable.',
	'it' => 'Se un articolo di legge a livello federale è in contrasto con un articolo della Costituzione, è comunque applicabile:'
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
			'de' => 'richtig ',
			'fr' => 'vrai',
			'it' => 'giusto'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Um welchen Prozess handelt es sich bei einem Rekurs gegen eine Steuerveranlagung?',
	'fr' => 'Quel genre de procédure utilise-t-on dans le cas d\'un recours contre un avis de taxation?',
	'it' => 'Quale genere di procedura si utilizza per inoltrare ricorso contro una decisione di tassazione:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'um einen politischen Prozess.',
			'fr' => 'une procédure politique',
			'it' => 'una procedimento politico'
		),
	),
	1 => array(
		'answer' => array(
			'de' => 'um einen Strafprozess.',
			'fr' => 'une procédure pénale',
			'it' => 'una procedura penale'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'um ein Verwaltungsverfahren.',
			'fr' => 'une procédure administrative',
			'it' => 'una procedura amministrativa'
		),
		'correct' => 'on'
	),
	3 =>array(
		'answer' => array(
			'de' => 'um einen Zivilprozess.',
			'fr' => 'une procédure civile',
			'it' => 'una procedura civile.'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Welches Prinzip ist ein Rechtsgrundsatz nach ZGB?',
	'fr' => 'Quel est le principe du droit selon le Code civil ?',
	'it' => 'Qual è il principio del diritto secondo il Codice civile:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Die Beweisregel besagt, dass derjenige das Vorhandensein einer falschen Tatsache zu beweisen hat, der aus ihr Rechte ableitet.',
			'fr' => 'Selon la règle de preuve,si la loi ne prescrit le contraire, toute personne doit prouver les faits qu\'elle allègue pour en déduire son droit.',
			'it' => 'Secondo la regola della prova, se la legge non prescrive altrimenti, ognuno deve provare i fatti che sostiene, per dedurne il proprio diritto'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Das Paretoprinzip besagt, dass 80 % der Ergebnisse in 20 % der Gesamtzeit eines Projekts erreicht werden, wobei die verbleibenden 20 % der Ergebnisse die meiste Arbeit verursachen.',
			'fr' => 'La loi de Pareto signifie que 80% du résultat peut être atteint en utilisant 20% du temps total du projet. L\'obtention des 20 derniers pour cent nécessite la plupart du temps total consacré au travail.',
			'it' => 'La legge di Pareto prevede che l\'80% del risultato può essere raggiunto utilizzando il 20% del tempo totale di un progetto. Il rimanente 20 % necessita della maggior parte del tempo disponibile'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Wer bei der Aufmerksamkeit, wie sich nach den Umständen von ihm verlangt werden darf, nicht gutgläubig sein konnte, ist nicht berechtigt, sich auf den guten Glauben zu berufen.',
			'fr' => 'Celui qui n\'est pas de bonne foi (comme il est demandé de toute personne), n\'est pas en droit d\'alléguer la bonne foi.',
			'it' => 'Chi non è in buona fede (ognuno dovrebbe esserlo) non ha il diritto di invocarla'
		),
		'correct' => 'on'
	),
	3 =>array(
		'answer' => array(
			'de' => '-',
			'fr' => '-',
			'it' => '-',
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Welche Gesellschaft gilt als Kapitalgesellschaft?',
	'fr' => 'Quelle société est dite société de capitaux?',
	'it' => 'Quale tra le seguenti è società di capitali:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Kollektivgesellschaft',
			'fr' => 'société en nom collectif',
			'it' => 'società in nome collettivo'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Gesellschaft mit beschränkter Haftung',
			'fr' => 'société à responsabilité limitée',
			'it' => 'società a responsabilità limitata'
		),
		'correct' => 'on'
	),
	2 => array(
		'answer' => array(
			'de' => 'Einfache Gesellschaft',
			'fr' => 'société simple',
			'it' => 'società semplice'
		),
	),
	3 => array(
		'answer' => array(
			'de' => 'Kommanditgesellschaft',
			'fr' => 'société en commandite',
			'it' => 'società in accomandita'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Welche Gesellschaft gilt als Personengesellschaft?',
	'fr' => 'Quelle société est une société de personnes?',
	'it' => 'Quale tra le seguenti è una società di persone:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Gesellschaft mit beschränkter Haftung',
			'fr' => 'société à  responsabilité limitée',
			'it' => 'società a responsabilità limitata'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Einzelunternehmen',
			'fr' => 'entreprise individuelle',
			'it' => 'ditta individuale'
		),
	),
	2 => array(
		'answer' => array(
			'de' => 'Kollektivgesellschaft',
			'fr' => 'société en nom collectif',
			'it' => 'società in nome collettivo'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Aktiengesellschaft',
			'fr' => 'société anonyme',
			'it' => 'società anonima'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Die zivilrechtlichen Vorschriften haben meistens zwingenden Charakter.',
	'fr' => 'Les dispositions de droit civil sont souvent de genre impératif',
	'it' => 'Le disposizioni del diritto civile sono spesso di natura imperativa:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'vrai',
			'it' => 'vero'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'faux',
			'it' => 'falso'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Die 10 FIS-Regeln über das Verhalten auf der Skipiste gehören zum Gewohnheitsrecht.',
	'fr' => 'Les 10 règles FIS (Fédération internationale de ski) sur le comportement sur une piste de ski font partie du droit coutumier.',
	'it' => 'Le dieci regole FIS (federazione internazionale sci) sul comportamento nelle piste di sci fanno parte del diritto consuetudinario:'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'oui',
			'it' => 'giusto'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'falsch',
			'fr' => 'non',
			'it' => 'sbagliato'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Zwingendes Recht bedeutet, dass solche Normen nicht von den Vertragsparteien abgeändert werden dürfen, ansonsten solche Vereinbarungen nichtig sind.',
	'fr' => 'Droit impératif signifie que des normes ne peuvent être modifiées par convention, car de tels arrangements seraient nuls.',
	'it' => 'Diritto imperativo significa che le norme non possono essere modificate con una convenzione, ciò che le renderebbe nulle:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Öffentliche Register (z.B. Grundbuch) sowie öffentliche Urkunden erbringen den vollen Beweis, solange nicht die Unrichtigkeit ihres Inhaltes nachgewiesen werden kann.',
	'fr' => 'Les registres publics (p.ex. le registre foncier) et les actes authentiques sont destinés et propres à prouver un fait tant qu\'une erreur de contenu n\'a pas été démontrée.',
	'it' => 'I pubblici registri ( p.e. il registro fondiario) e gli atti autenticati sono destinati a documentare sia un fatto che un errore di contenuto, fino a quando non lo si sia dimostrato'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'Die Verfassung bildet das Fundament der Gesetzgebung, wobei sie die wichtigsten Gebiete lediglich in den Grundzügen regelt.',
	'fr' => 'La Constitution est le fondement de la législation. Cependant, elle ne traite les domaines importants que dans les grandes lignes',
	'it' => 'La Costituzione rappresenta i fondamenti della legislazione; ciò nonostante i settori importanti sono trattati solo in grandi linee:'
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
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);

$question = array(
	'de' => 'In welcher Situation ist ein Vertrag ungültig?',
	'fr' => 'Dans quel cas un contrat est-il nul?',
	'it' => 'In quale caso un contratto è nullo:'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'bei mündlichem Abschluss',
			'fr' => 's\'il est conclu par oral',
			'it' => 'se è concluso verbalmente'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'bei schriftlichem Abschluss',
			'fr' => 's\'il est conclu par écrit',
			'it' => 'se è un contratto scritto'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'bei einem unmöglichen oder widerrechtlichen Inhalt',
			'fr' => 's\'il a un contenu impossible ou illicite',
			'it' => 'se presenta un contenuto impossibile o illecito'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'nur bei einem subjektiv unmöglichen Inhalt',
			'fr' => 'seulement s\'il a un contenu subjectivement impossible',
			'it' => 'solo se presenta un contenuto soggettivamente impossibile'
		),
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);





$question = array(
	'de' => 'Die häufigsten Entstehungsgründe für eine Obligation sind Vertrag, unerlaubte Handlung und ungerechtfertigte Bereicherung.',
	'fr' => 'La naissance d\'une obligation résulte la plupart du temps d\'un contrat, d\'actes illicites et de l\'enrichissement illégitime.',
	'it' => 'La maggior parte delle obbligazioni nasce per contratto, atto illecito o indebita appropriazione'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'juste',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);


$question = array(
	'de' => 'Alina möchte ein Bankkonto eröffnen. Sie lässt sich am Bankschalter beraten und unterschreibt schliesslich einen Kontoführungsvertrag. Der Bankangestellte gibt ihr sodann einige Prospekte der Bank sowie die              allgemeinen Geschäftsbedingungen (AGB). Sind diese für Alina verbindlich?',
	'fr' => 'Aline désire ouvrir un compte bancaire. Elle se laisse conseiller au guichet et signe finalement un contrat de tenue de compte. L\'employé de la banque lui donne ensuite quelques prospectus de la banque ainsi que             les conditions générales d\'affaires (CGA). Celles-ci engagent-elles Aline?',
	'it' => 'Alina desidera aprire un conto bancario. Si lascia consigliare dall\'impiegato allo sportello e sottoscrive un conto bancario. L\'impiegato le consegna in seguito alcuni prospetti della banca e le condizioni             generali del conto (CG). Sono vincolanti per Alina?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'Ja, denn Alina hätte klar sein müssen, dass die Bank AGB hat und hätte danach fragen können.',
			'fr' => 'Oui, car Aline aurait dû savoir que la banque avait des CGA et aurait donc pu les demander.',
			'it' => 'Si in quanto ad Alina doveva essere chiaro che la banca ha le condizioni generali e avrebbe potuto chiederle.'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Nein, denn Alina hatte keine Möglichkeit der Kenntnisnahme  der AGB vor Vertragsschluss.',
			'fr' => 'Non, car Aline n\'avait pas la possibilité de prendre connaissance des CGA avant la conclusion du contrat.',
			'it' => 'No in quanto Alina non ha avuto la possibilità di esaminare le condizioni generali prima di firmare il contratto.'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);



$question = array(
	'de' => 'Welches Begriffspaar gehört nicht zusammen?',
	'fr' => 'Quelles paires d\'expressions ne vont pas ensemble?',
	'it' => 'Quale coppia di concetti non è adeguata?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Materielles Recht und formelles Recht',
			'fr' => 'le droit matériel et le droit formel',
			'it' => 'Diritto materiale e diritto formale'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Privatrecht und öffentliches Recht',
			'fr' => 'le droit privé et le droit public',
			'it' => 'Diritto privato e diritto pubblico'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Zwingendes Recht und dispositives Recht',
			'fr' => 'le droit impératif et le droit supplétif',
			'it' => 'Diritto imperativo e diritto dispositivo'
		),
		
	),
	3 => array(
		'answer' => array(
			'de' => 'Relatives Recht und Internationales Recht',
			'fr' => 'le droit relatif et le droit international',
			'it' => 'Diritto relativo e diritto internazionale'
		),
		'correct' => 'on'
	)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);



$question = array(
	'de' => 'Welches ist KEIN Grundsatz des Privatrechts?',
	'fr' => 'N\'est PAS un principe du droit privé',
	'it' => 'Quale principio non appartiene al diritto privato?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Gebot, sich nach Treu und Glauben zu verhalten',
			'fr' => 'obligation d\'observer les règles de la bonne foi',
			'it' => 'Si impegna a voler agire secondo la buona fede.'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Verbot des Rechtsmissbrauchs',
			'fr' => 'interdiction d\'abus de droit',
			'it' => 'Il manifesto abuso del proprio diritto non è protetto dalla legge.'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Auf den Guten Glauben kann sich nur berufen, wer diesen beweisen kann.',
			'fr' => 'Ne peut se référer aux règles de la bonne foi que celui qui peut les prouver.',
			'it' => 'Alla buona fede ci si può appellare, solo se la si può dimostrare.'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Wer aus einer Tatsache Rechte ableitet, hat das Vorhandensein dieser Tatsache zu beweisen.',
			'fr' => 'Qui dérive des droits d\'un fait doit prouver l\'existence de ce fait.',
			'it' => 'Chi fa valere un diritto da un fatto deve dimostrarne l\'esistenza.'
		),		
		
		)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);



$question = array(
	'de' => 'Was versteht man unter Gerichtsstand?',
	'fr' => 'Qu\'est-ce que le for?',
	'it' => 'Cosa si intende per "foro"?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Jeder Ort, welcher ein eigenes Gericht hat, ist ein Gerichtsstand.',
			'fr' => 'Tout lieu ayant son propre tribunal est un for.',
			'it' => 'Ogni località in cui è insediato un tribunale è un foro.'
		),
	),
	1 =>array(
		'answer' => array(
			'de' => 'Die Genaue Adresse des Gerichts nennt man Gerichtsstand.',
			'fr' => 'C\'est l\'adresse exacte du tribunal.',
			'it' => 'L\'Indirizzo esatto del tribunale è detto foro'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Gerichtsstand ist der Ort dessen Behörden für ein Verfahren zuständig sind.',
			'fr' => 'Le for est le lieu où une juridiction a été saisie.',
			'it' => 'Foro è la località in cui risiedono le autorità responsabili di un processo.'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Der Gerichtsstand zeigt, wie weit ein Verfahren bereits fortgeschritten ist.',
			'fr' => 'Le for montre à quel point en est une procédure.',
			'it' => 'Giurisdizione mostra quale stadio sia stato raggiunto da un procedimento.'
		),		
		
		)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);



$question = array(
	'de' => 'Was ist ein Rechtsmittel?',
	'fr' => 'Qu\'est-ce qu\'une voie de droit / un moyen de recours?',
	'it' => 'Cosa si intende per appello?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Möglichkeit, einen Entscheid überprüfen zu lassen und allenfalls aufheben oder abändern zu lassen.',
			'fr' => 'possibilité de faire vérifier un verdict et, le cas échéant, de le faire annuler ou modifier',
			'it' => 'Diritto di far riesaminare una sentenza ed eventualmente chiederne l\'annullamento o l\'abbandono.'
		),
		'correct' => 'on'
	),
	1 =>array(
		'answer' => array(
			'de' => 'Möglichkeit, auf das Verfahren Einfluss zu nehmen, indem man bspw. Beweisanträge stellt.',
			'fr' => 'possibilité d\'influencer la procédure en proposant de présenter des preuves par exemple',
			'it' => 'Possibilità di influenzare il corso del processo chiedendo, per esempio, l\'assunzione di prove essenziali.'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Das sind die Mittel, die man benötigt, um die Verfahrenkosten zu bezahlen.',
			'fr' => 'moyens dont on a besoin pour payer les frais de procédure',
			'it' => 'Prendere i provvedimenti necessari per pagare i costi del processo.'
		),
		
	),
	3 => array(
		'answer' => array(
			'de' => 'Das sind die Mittel, welche das Gericht hat, wenn das Gesetz nicht eindeutig ist bzw. eine Gesetzeslücke besteht.',
			'fr' => 'moyens dont dispose le tribunal lorsqu\'une loi n\'est pas évidente ou lorsqu\'elle ne précise rien',
			'it' => 'Sono i mezzi che il giudice ha a disposizione quando la legge non è chiara o quando esistono scappatoie.'
		),		
		
		)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);



$question = array(
	'de' => 'Das erstinstanzliche Gericht urteilte über eine zivilrechtliche Streitigkeit zwischen zwei Nachbarn. Der eine ist mit dem Urteil nicht zufrieden und möchte ein Rechtsmittel ergreifen. In welchem Gesetz muss er             dafür nachschauen?',
	'fr' => 'Le tribunal de première instance a statué sur un différend de droit civil entre deux voisins. L\'un des deux n\'est pas satisfait du verdict et désire recourir à une voie de droit. Quel code doit-il consulter             pour ce faire?',
	'it' => 'Il giudice civile di prima istanza ha emesso la sentenza su una causa tra due vicini. Una delle due parti non è soddisfatta e vuole ricorrere in appello. Quale codice deve consultare?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Obligationenrecht OR',
			'fr' => 'le Code des obligations CO',
			'it' => 'Codice delle obbligazioni CO'
		),
		
	),
	1 =>array(
		'answer' => array(
			'de' => 'Zivilgesetzbuch ZGB',
			'fr' => 'le Code civil CC',
			'it' => 'Codice civile svizzero CCS'
		),
	),
	2 =>array(
		'answer' => array(
			'de' => 'Zivilprozessordnung ZPO',
			'fr' => 'le Code de procédure civile CPC',
			'it' => 'Codice di procedura civile CPC'
		),
		'correct' => 'on'
	),
	3 => array(
		'answer' => array(
			'de' => 'Das ist kantonal unterschiedlich geregelt.',
			'fr' => 'Ceci est réglé différemment selon les cantons.',
			'it' => 'È regolato da differenti leggi cantonali.'
		),		
		
		)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);



$question = array(
	'de' => 'Dispositives Recht sind Rechtsnormen, die nur gelten, wenn nichts anderes abgemacht wurde. Richtig oder falsch?',
	'fr' => 'Par droit supplétif, l\'on entend des dispositions légales qui ne sont applicables que si rien d\'autre n\'a été convenu.',
	'it' => 'Il diritto dispositivo è composto da norme di diritto che diventano vincolanti solo se non sono state prese altre decisioni. Giusto o sbagliato?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'juste',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);




$question = array(
	'de' => 'Welches der folgenden Gesetze gehört nicht zum materiellen Recht',
	'fr' => 'Lequel de ces codes ne fait pas partie du droit matériel?',
	'it' => 'Quale delle seguenti leggi non appartiene al diritto materiale?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'OR',
			'fr' => 'le CO',
			'it' => 'CO'
		),
		),
	1 =>array(
		'answer' => array(
			'de' => 'StGB',
			'fr' => 'le CP',
			'it' => 'CPS'
		),
	    ),
	2 =>array(
		'answer' => array(
			'de' => 'StPO',
			'fr' => 'le CPP',
			'it' => 'CPP'
		),
		'correct' => 'on'
	    ),
	3 => array(
		'answer' => array(
			'de' => 'ZGB',
			'fr' => 'le CC',
			'it' => 'CCS'
		),		
		
		)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);





$question = array(
	'de' => 'Welcher der folgenden Bereiche gehört nicht zum öffentlichen Recht?',
	'fr' => 'Lequel de ces domaines ne fait pas partie du droit public?',
	'it' => 'Quale tra le seguenti leggi non appartiene al diritto pubblico?'
);
$answertype = 2;
$answers = array(
	0 => array(
		'answer' => array(
			'de' => 'Sachenrecht',
			'fr' => 'le droit de la propriété',
			'it' => 'Diritti reali'
		),
		'correct' => 'on'
		),
	1 =>array(
		'answer' => array(
			'de' => 'Strafrecht',
			'fr' => 'le droit pénal',
			'it' => 'Diritto penale'
		),
	    ),
	2 =>array(
		'answer' => array(
			'de' => 'Steuerrecht',
			'fr' => 'le droit fiscal',
			'it' => 'Diritto fiscale'
		),		
	    ),
	3 => array(
		'answer' => array(
			'de' => 'Verfahrensrecht',
			'fr' => 'le droit de procédure',
			'it' => 'Diritto processuale'
		),				
		)
);
populate_question($question, $answertype, $answers, $level_ids[1], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);


$question = array(
	'de' => 'Zwingendes Recht ist immer auch öffentliches Recht. Richtig oder falsch?',
	'fr' => 'Seul le droit public est impératif. Juste ou faux?',
	'it' => 'Il diritto pubblico è sempre imperativo. Giusto o sbagliato?'
);
$answertype = 2;
$answers = array(
	0 =>array(
		'answer' => array(
			'de' => 'richtig',
			'fr' => 'juste',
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
populate_question($question, $answertype, $answers, $level_ids[0], $topic_ids[0]['id'], $topic_ids[0]['subs'][3]);








?>