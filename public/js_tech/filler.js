  "use strict";

  /* GLOBAL */
  let currentFocus;
  let inputField; // ✅ idagdag dito sa taas

  /* AUTOCOMPLETE FUNCTION */
  let autocomplete = (inp, arr) => {

    /* INPUT EVENT */
    inp.addEventListener("input", function(){

      let a, b, i;
      let val = this.value;

      /* CLOSE OLD LIST */
      closeAllLists();

      if (!val){
        return false;
      }

      currentFocus = -1;

      /* CREATE MAIN CONTAINER */
      a = document.createElement("DIV");

      a.setAttribute("id", this.id + "-autocomplete-list");

      a.setAttribute("class", "autocomplete-items");

      /* APPEND */
      this.parentNode.appendChild(a);

      /* LOOP ARRAY */
      for(i = 0; i < arr.length; i++){

        /* MATCH */
        if(arr[i].toUpperCase().includes(val.toUpperCase())){

          /* CREATE ITEM */
          b = document.createElement("DIV");

          /* HIGHLIGHT MATCH */
          let startIndex = arr[i].toUpperCase().indexOf(val.toUpperCase());

          let endIndex = startIndex + val.length;

          b.innerHTML =
            arr[i].substring(0, startIndex) +
            "<strong>" +
            arr[i].substring(startIndex, endIndex) +
            "</strong>" +
            arr[i].substring(endIndex);

          /* HIDDEN VALUE */
          b.innerHTML += "<input type='hidden' value='" + arr[i] + "'>";

          /* CLICK EVENT */
          b.addEventListener("click", function(){

            inp.value = this.getElementsByTagName("input")[0].value;

            closeAllLists();

          });

          a.appendChild(b);
        }

      }

    });

    /* KEYBOARD EVENTS */
    inp.addEventListener("keydown", function(e){

      let x = document.getElementById(this.id + "-autocomplete-list");

      if(x){
        x = x.getElementsByTagName("div");
      }

      /* DOWN */
      if(e.keyCode == 40){

        currentFocus++;

        addActive(x);

      }

      /* UP */
      else if(e.keyCode == 38){

        currentFocus--;

        addActive(x);

      }

      /* ENTER */
      else if(e.keyCode == 13){

        e.preventDefault();

        if(currentFocus > -1){

          if(x){
            x[currentFocus].click();
          }

        }

      }

    });

  };

  /* ADD ACTIVE */
  let addActive = (x) => {

    if(!x){
      return false;
    }

    removeActive(x);

    if(currentFocus >= x.length){
      currentFocus = 0;
    }

    if(currentFocus < 0){
      currentFocus = (x.length - 1);
    }

    x[currentFocus].classList.add("autocomplete-active");

    /* AUTO SCROLL */
    x[currentFocus].scrollIntoView({
      block: "nearest"
    });

  };

  /* REMOVE ACTIVE */
  let removeActive = (x) => {

    for(let i = 0; i < x.length; i++){

      x[i].classList.remove("autocomplete-active");

    }

  };

  /* CLOSE ALL */
let closeAllLists = (elmnt) => {
  let x = document.getElementsByClassName("autocomplete-items");
  for(let i = 0; i < x.length; i++){
    if(elmnt != x[i] && elmnt != inputField){ // ✅ makikita na niya ngayon
      x[i].parentNode.removeChild(x[i]);
    }
  }
};

/* DOCUMENT CLICK */
document.addEventListener("click", function(e){
  closeAllLists(e.target);
});

/* INIT */
document.addEventListener("DOMContentLoaded", function() {
 // ✅ CI4
    fetch(BASE_URL + "technician/getNames")
    .then(res => res.json())
    .then(nameArray => {
      inputField = document.querySelector(".myInputs"); // ✅ walang let
      if (inputField) {
        autocomplete(inputField, nameArray);
      }
    })
    .catch(err => console.error("Error loading names:", err));
});