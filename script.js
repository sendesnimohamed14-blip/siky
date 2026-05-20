function verif() {
    var name = document.getElementById('name').value;
    var prenom = document.getElementById('prenom').value;
    var tel = document.getElementById('tel').value;
    var message = document.getElementById('message').value;

    if (name =='' || nom.length()<30) {
        alert("Le nom est invalide.");
      }
      if (prenom =='' || nom.length()<30) {
        alert("Le prenom est invalide.");
      }  
      if (message === '') {
        alert("Le message ne peut pas être vide.");
      }  
      if (tel.length() == 8) {
        test = true;
        for (int i = 0; i < tel.length(); i++ ) {
            charAt c = tel.charAt(i);
            if (c < '0' || c > '9') {
                test = false;  
                
            }
        }
    if(test){
        alert("le numero est valide")
    }
    else{
        alert("le numero est invalide")
    }
}
}