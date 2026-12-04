const $btn = document.querySelector('#commencerPartie');
const $loginDialog = document.querySelector("#loginDialog");
const $closeModal = document.querySelector("#closeModal")

$btn.addEventListener('click', () => {
    $loginDialog.showModal()
})

$closeModal.addEventListener("click", () => {
    $loginDialog.close()
})