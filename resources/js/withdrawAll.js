let button = document.querySelector("#withdraw_all")
let input = document.querySelector("#withdraw_amount")
let balance = document.querySelector("#balance")

button.addEventListener("click", ()=>{
    input.value = Number(balance.textContent.replace("₽", "").replaceAll(" ", "").replaceAll(",", "."))
})