function juntarNome() {
    let nome = document.getElementById("nome").value;
    let sobrenome = document.getElementById("sobrenome").value;
    document.getElementById("nomecompleto").innerHTML = "<strong>" + nome + " " + sobrenome + "<strong>";
    mostrarlog(nome,sobrenome);
    ajustarFoco();
}

function limparnome() {
    //document.getElementById("nome").value + "";
    //document.getElementById("sobrenome").value + "";
    document.getElementById("nomes").reset();
    document.getElementById("nome").innerText = "";
    document.getElementById("nome").focus();
}

function mostrarlog() {
    console.log("nome: " + nome);
    console.log("sobrenome: " + sobrenome);
}
