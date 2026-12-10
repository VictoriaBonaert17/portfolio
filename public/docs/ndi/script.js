// Fichier : script.js

/***********************************************************
 * LOGIQUE DU QUIZ (Pour la page jeux.html)
 ***********************************************************/

const quizDiv = document.getElementById('quiz');
const resultsDiv = document.getElementById('results');
const submitButton = document.getElementById('submit-btn');

// Le tableau de questions doit être défini dans le script
const myQuestions = [
    {
        question: "Quelle est la principale conséquence du logiciel propriétaire trop gourmand en ressources, dans la démarche NIRD ?",
        answers: {
            a: "Il force à acheter du matériel neuf, contribuant aux e-déchets.",
            b: "Les interfaces sont plus jolies."
        },
        correctAnswer: "a"
    },
    {
        question: "Quel outil LibreOffice est l'alternative Open Source à Microsoft Excel ?",
        answers: {
            a: "Impress",
            b: "Calc",
            c: "Writer"
        },
        correctAnswer: "b"
    },
    {
        question: "L'installation de Linux sur un vieux PC relève principalement de quel aspect de la NIRD ?",
        answers: {
            a: "Inclusif",
            b: "Responsable",
            c: "Durable"
        },
        correctAnswer: "c"
    }
];

let currentQuestionIndex = 0;
let score = 0;

function displayQuestion() {
    if (currentQuestionIndex >= myQuestions.length) {
        showResults();
        return;
    }
    // ... (Reste de la fonction displayQuestion pour le Quiz)
    const currentQuestion = myQuestions[currentQuestionIndex];
    let output = `<div class="question">${currentQuestion.question}</div>`;
    output += `<div class="answers">`;

    for (const letter in currentQuestion.answers) {
        output += `
            <div>
                <input type="radio" id="q${currentQuestionIndex}${letter}" name="question${currentQuestionIndex}" value="${letter}">
                <label for="q${currentQuestionIndex}${letter}">${letter} : ${currentQuestion.answers[letter]}</label>
            </div>
        `;
    }
    output += `</div>`;
    
    quizDiv.innerHTML = output;

    submitButton.textContent = (currentQuestionIndex < myQuestions.length - 1) ? "Question Suivante" : "Terminer le Quiz";
    submitButton.disabled = true;
    
    document.querySelectorAll(`input[name="question${currentQuestionIndex}"]`).forEach(radio => {
        radio.addEventListener('change', () => {
            submitButton.disabled = false;
        });
    });
}

function submitAnswer() {
    // ... (Reste de la fonction submitAnswer pour le Quiz)
    const selectedInput = document.querySelector(`input[name="question${currentQuestionIndex}"]:checked`);
    
    if (selectedInput) {
        const userAnswer = selectedInput.value;
        const currentQuestion = myQuestions[currentQuestionIndex];
        if (userAnswer === currentQuestion.correctAnswer) {
            score++;
        }
        currentQuestionIndex++;
        displayQuestion();
    }
}

function showResults() {
    // ... (Reste de la fonction showResults pour le Quiz)
    quizDiv.innerHTML = '';
    submitButton.style.display = 'none';
    resultsDiv.innerHTML = `🥳 Vous avez obtenu <strong>${score} bonnes réponses</strong> sur <strong>${myQuestions.length}</strong> !`;
}

// Initialisation du Quiz UNIQUEMENT si les éléments existent (sur la page jeux.html)
if (quizDiv && submitButton) {
    displayQuestion();
    submitButton.addEventListener('click', submitAnswer);
}


/***********************************************************
 * LOGIQUE DE RECHERCHE & FILTRES (Pour la page recherche.html)
 ***********************************************************/

document.addEventListener('DOMContentLoaded', () => {
    const searchInput = document.getElementById('searchInput');
    const ressourcesList = document.getElementById('ressourcesList');
    
    // Le code de recherche ne s'exécute que si les éléments existent (sur la page recherche.html)
    if (searchInput && ressourcesList) {
        const ressources = ressourcesList.getElementsByTagName('li');
        const filterButtons = document.querySelectorAll('.filtres-boutons button');

        function filterRessources(query, theme = '') {
            const normalizedQuery = query.toLowerCase().trim();
            
            for (let i = 0; i < ressources.length; i++) {
                const item = ressources[i];
                const textContent = item.textContent.toLowerCase();
                const itemThemes = item.getAttribute('data-themes') || '';
                
                const matchesQuery = !normalizedQuery || textContent.includes(normalizedQuery);
                const matchesTheme = !theme || itemThemes.includes(theme);

                if (matchesQuery && matchesTheme) {
                    item.style.display = '';
                } else {
                    item.style.display = 'none';
                }
            }
        }

        // Écouteur pour la saisie (Recherche en direct)
        searchInput.addEventListener('keyup', (e) => {
            const activeFilter = document.querySelector('.filtres-boutons button.active-toggle')?.getAttribute('data-filtre') || '';
            filterRessources(e.target.value, activeFilter);
        });

        // Écouteur pour les Boutons Filtres
        filterButtons.forEach(button => {
            button.addEventListener('click', (e) => {
                const selectedFilter = e.target.getAttribute('data-filtre');
                const isCurrentlyActive = e.target.classList.contains('active-toggle');
                
                filterButtons.forEach(btn => btn.classList.remove('active-toggle'));

                let filterToApply = '';

                if (!isCurrentlyActive) {
                    e.target.classList.add('active-toggle');
                    filterToApply = selectedFilter;
                } 

                filterRessources(searchInput.value, filterToApply);
            });
        });

         // Initialisation : Afficher toutes les ressources au chargement
         filterRessources('');
    }
});