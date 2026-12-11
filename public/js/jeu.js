const $dialog = document.querySelector("#languageDialog");
const $languageInput = document.querySelector("#languageInput");

const languages = [];

//Listeners

document.addEventListener("keydown", (e) => {
    if (
        $dialog.open ||
        e.ctrlKey ||
        e.metaKey ||
        e.altKey ||
        e.key.length !== 1 ||
        e.key === " "
    )
        return;
    e.preventDefault();
    $dialog.showModal();
    $languageInput.value = e.key;
    $languageInput.focus();
});

document.addEventListener("DOMContentLoaded", () => {
    getAllLanguages();
});

$languageInput.addEventListener("keydown", (e) => {
    if (e.key === "Enter") {
        console.log($languageInput.value.toLowerCase());
        verifyWord($languageInput.value.toLowerCase());
        $languageInput.value = "";
        $dialog.close();
    }
});

//Functions

async function getAllLanguages() {
    const request = await fetch("http://localhost:8000/api/languages");
    const response = await request.json();
    console.log(response);
    for (let i = 0; i < response.length; i++) {
        languages.push(response[i].name.toLowerCase());
    }
}

function verifyWord(word) {
    if (languages.includes(word)) console.log("Trouvé");
}
