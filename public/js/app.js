const button = document.getElementById('btn-load');
const result = document.getElementById('js-result');

button.addEventListener('click', async () => {
    try {
        const response = await fetch('/api/items');
        if (!response.ok) {
            throw new Error(`La requête a échoué (${response.status})`);
        }

        const items = await response.json();
        result.replaceChildren(...items.map((item) => {
            const paragraph = document.createElement('p');
            paragraph.textContent = item.nom;
            return paragraph;
        }));
    } catch (error) {
        console.error('Erreur lors de la récupération des éléments :', error);
        result.textContent = 'Impossible de charger les éléments.';
    }
});
