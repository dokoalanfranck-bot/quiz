<?php

$questions = [

[
    "question"=>"Quelle est la capitale de l'Australie ?",

    "type"=>"qcm",

    "temps"=>10,

    "points"=>20,

    "reponses"=>[
        "Sydney",
        "Melbourne",
        "Canberra",
        "Perth"
    ],

    "bonne"=>"Canberra"

],

[
    "question"=>"La vitesse de la lumière est supérieure à 300 000 km/s.",

    "type"=>"vf",

    "temps"=>10,

    "points"=>20,

    "reponses"=>[
        "Vrai",
        "Faux"
    ],

    "bonne"=>"Faux"

],

[
    "question"=>"Quel scientifique a découvert la gravitation universelle ?",

    "type"=>"texte",

    "temps"=>15,

    "points"=>20,

    "bonne"=>"Isaac Newton"

],

[
"question" => "Quel philosophe et logicien est l'auteur du célèbre paradoxe du menteur revisité, affirmant que dans un système formel logique, il existe des propositions vraies mais indémontrables ?",
"type" => "qcm",
"temps" => 30,
"points" => 20,
"reponses" => [
"Bertrand Russell",
"Kurt Gödel",
"Ludwig Wittgenstein",
"Alan Turing"
],
"bonne" => "Kurt Gödel"
],

[
"question" => "Selon l'allégorie de la caverne de Platon, les prisonniers enchaînés font face à la réalité absolue du monde des Idées.",
"type" => "vf",
"temps" => 20,
"points" => 15,
"reponses" => ["Vrai", "Faux"],
"bonne" => "Faux"
],

[
"question" => "Complétez cette analogie logique complexe : Le mot 'ÉPHÉMÈRE' est à 'PERMANENT' ce que le mot 'INDIGENT' est à :",
"type" => "texte",
"temps" => 30,
"points" => 20,
"bonne" => "Opulent"
],

[
"question" => "Dans la théorie des jeux, comment appelle-t-on la situation où aucun joueur ne peut modifier sa stratégie de manière unilatérale sans dégrader sa propre situation ?",
"type" => "qcm",
"temps" => 30,
"points" => 20,
"reponses" => [
"L'optimum de Pareto",
"L'équilibre de Nash",
"Le dilemme du prisonnier",
"La stratégie dominante"
],
"bonne" => "L'équilibre de Nash"
],

[
"question" => "Le paradoxe de Giffen décrit un bien dont la demande augmente lorsque son prix augmente, contredisant la loi générale de la demande.",
"type" => "vf",
"temps" => 20,
"points" => 15,
"reponses" => ["Vrai", "Faux"],
"bonne" => "Vrai"
],

[
"question" => "Quel concept macroéconomique décrit la situation où une baisse des taux d'intérêt nominaux par la Banque Centrale ne parvient plus à stimuler l'économie car les agents préfèrent thésauriser la monnaie ? (Trois mots)",
"type" => "texte",
"temps" => 35,
"points" => 25,
"bonne" => "Trappe à liquidité"
],


[
"question" => "En physique quantique, quel principe affirme qu'il est impossible de connaître simultanément et avec une précision absolue la position et la quantité de mouvement d'une particule ?",
"type" => "qcm",
"temps" => 30,
"points" => 20,
"reponses" => [
"Le principe d'exclusion de Pauli",
"Le principe d'incertitude de Heisenberg",
"La relativité restreinte d'Einstein",
"L'effet photoélectrique"
],
"bonne" => "Le principe d'incertitude de Heisenberg"
],

[
"question" => "L'effet tunnel quantique permet à une particule de traverser une barrière de potentiel énergétique supérieure à sa propre énergie cinétique.",
"type" => "vf",
"temps" => 30,
"points" => 20,
"reponses" => ["Vrai", "Faux"],
"bonne" => "Vrai"
],

[
"question" => "Quelle constante fondamentale de la physique, notée 'h', relie l'énergie d'un photon à sa fréquence fréquentielle ?",
"type" => "texte",
"temps" => 40,
"points" => 20,
"bonne" => "Constante de Planck"
],

/* ===================== HISTOIE ET GÉOPOLITIQUE CRITIQUE ===================== */

[
"question" => "Quelle crise géopolitique majeure de 1956 a marqué le déclin définitif de la puissance coloniale franco-britannique au Moyen-Orient au profit des États-Unis et de l'URSS ?",
"type" => "qcm",
"temps" => 30,
"points" => 15,
"reponses" => [
"La crise des missiles de Cuba",
"La crise du canal de Suez",
"La guerre des Six Jours",
"Le blocus de Berlin"
],
"bonne" => "La crise du canal de Suez"
],

[
"question" => "Les accords de Bretton Woods en 1944 ont instauré un système financier international basé sur l'étalon-or direct pour toutes les monnaies du monde.",
"type" => "vf",
"temps" => 25,
"points" => 20,
"reponses" => ["Vrai", "Faux"],
"bonne" => "Faux"
],

[
"question" => "Quel concept développé par le politologue Joseph Nye désigne la capacité d'un État à influencer et séduire d'autres acteurs internationaux par des moyens non coercitifs (culture, idéologie, diplomatie) ?",
"type" => "texte",
"temps" => 30,
"points" => 15,
"bonne" => "Soft power"
],

[
"question" => "Dans la complexité algorithmique, quelle est la pire complexité temporelle parmi les options suivantes pour un algorithme de tri ?",
"type" => "qcm",
"temps" => 30,
"points" => 20,
"reponses" => [
"O(n log n)",
"O(n)",
"O(n^2)",
"O(2^n)"
],
"bonne" => "O(2^n)"
],

[
"question" => "En programmation orientée objet, une classe abstraite peut être directement instanciée à l'aide du mot-clé 'new'.",
"type" => "vf",
"temps" => 15,
"points" => 15,
"reponses" => ["Vrai", "Faux"],
"bonne" => "Faux"
],

[
"question" => "Quel acronyme (4 lettres) désigne les propriétés fondamentales garantissant qu'une transaction de base de données est exécutée de manière fiable (Atomicité, Cohérence, Isolation, Durabilité) ?",
"type" => "texte",
"temps" => 25,
"points" => 20,
"bonne" => "ACID"
],

[
"question" => "Dans le mouvement structuraliste, quel linguiste est considéré comme le père fondateur de la linguistique moderne grâce à son concept de distinction entre 'langue' et 'parole' ?",
"type" => "qcm",
"temps" => 25,
"points" => 20,
"reponses" => [
"Ferdinand de Saussure",
"Noam Chomsky",
"Jacques Derrida",
"Roland Barthes"
],
"bonne" => "Ferdinand de Saussure"
],

[
"question" => "L'oxymore est une figure de style qui consiste à répéter le même mot en début de chaque phrase ou proposition.",
"type" => "vf",
"temps" => 15,
"points" => 10,
"reponses" => ["Vrai", "Faux"],
"bonne" => "Faux"
],

[
"question" => "Dans le célèbre paradoxe des trois portes (problème de Monty Hall), vous choisissez une porte derrière laquelle se trouve potentiellement un prix. L'animateur ouvre une mauvaise porte. Avez-vous intérêt à changer votre choix initial ?",
"type" => "qcm",
"temps" => 35,
"points" => 25,
"reponses" => [
"Non, les probabilités restent de 50/50",
"Oui, changer double vos chances de gagner (passe de 1/3 à 2/3)",
"Non, changer diminue vos chances de gagner",
"Cela n'a mathématiquement aucune importance"
],
"bonne" => "Oui, changer double vos chances de gagner (passe de 1/3 à 2/3)"
],

[
"question" => "La dérivée de la fonction f(x) = ln(x) est égale à 1/x pour tout x strictement supérieur à 0.",
"type" => "vf",
"temps" => 20,
"points" => 15,
"reponses" => ["Vrai", "Faux"],
"bonne" => "Vrai"
],

[
"question" => "Si une boîte contient 3 boules rouges et 2 boules noires. On tire successivement 2 boules SANS remise. Quelle est la probabilité (sous forme de fraction irréductible, ex: 1/2) de tirer 2 boules rouges ?",
"type" => "texte",
"temps" => 35,
"points" => 25,
"bonne" => "3/10"
],

];