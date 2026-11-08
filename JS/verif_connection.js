const back = document.getElementById('back')
back.addEventListener('click',(e)=>{
    e.preventDefault()
    window.location.href="connexion.php"
})
const statut = document.getElementById('statut')
const stat = statut.value
let url = null
if(stat === "Administrateur"){
    url = "acceuil_app.php"
}
if(stat === "Professeur"){
    url = "saisi.php"
}
const form = document.getElementById('form')
form.addEventListener('submit',(e)=>{
    e.preventDefault()
    form.action = "app/"+url
    form.method="post"
    form.submit()
})