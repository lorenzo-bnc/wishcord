

function refreshPage(){
    window.location.reload();
}

function redirectionPage(page){
    window.location.href = page+".php";
}

async function addMessage(contenu){
    let payload = {"message": contenu}

    let data = await fetch('./AJAX/add_message.php',{
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify(payload),
    });
    
    let reponse = await data.text();
}