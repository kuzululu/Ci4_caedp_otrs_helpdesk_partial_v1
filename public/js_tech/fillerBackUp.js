"use strict";

/* GLOBAL */
let currentFocus;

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

    if(elmnt != x[i] && elmnt != inputField){

      x[i].parentNode.removeChild(x[i]);

    }

  }

};

/* DOCUMENT CLICK */
document.addEventListener("click", function(e){

  closeAllLists(e.target);

});

/* ARRAY */
/*An array containing all the names in the world:*/
let nameArray = [
  "Jeff Ronald Gamasan",
  "Neil Sales",
  "Juvy Balaoeg",
  "Jefferly Escudero",
  "Jose Bones",

  "Regina Aguilar",
  "Nomer Velasco",
  "Ariel Saniel",
  "Celeste Celestial",

  "Jonhdel Plazo",
  "Shirley Cruz",
  "Bienvenido Basal",
  "Dennis Perang",

  "Czarina Blas",
   "Alec Bugayong",
   "Ronald Duhig",
  "Roland Filoteo",
  "Roy Maceda",

  "Joey Palaganas",
  "Henry Kison",
  "Jose Codog",
  "Rhodora Lina",
  "Marissa Domingo",

  "Melvin Pagdonsolan",
  "Jeneth Sylvestre",
  "Dulce Certeza",
  "Ma. Khay Mabute",

  "Corazon Flores",
  "Rowena Bautista",
  "Geraldine Pagkalinawan",
  "Adrian Policarpio",

  "Anna Arandia Sibug",
  "Aldraine Joyce Dayego",
  "Teofilo Mangawan",
  "Alfred Alvin Cruz",

  "Nicole Dave",
  "Angelica Paloma",
  "Annabelle Sta. Cruz",
  "Annaliza Guazon",
  "Arturo Paras",

  "Baltazar Reyes",
  "Bella Flor Emaas",
  "Belle Fajanilan",
  "Bernadette Nieva",
  "Bernadette Ticman",

  "Bianca Marie Garde",
  "Alvin Baybayan",
  "Catherine Gubat",
  "Philip Segurolla",
  "Clark Torrente",

  "Delia Porte",
  "Dexter Mestiola",
  "Dolores Macale",
  "Ellen Pantanosas",
  "Elsie Montecillo",

  "Ernest Veracruz",
  "Evica Acuna",
  "Fidelito Anastacio",
  "Florinda Flores",
  "Francia Torres Roque",
  "Geraldine Babar",

  "Gerry Reyes",
  "Gina Villegas",
  "Gorgonio Espineli",
  "Graciela Agbuya",
  "Hazel May Elaydamitra",

  "Sec Joey Flaminiano",
  "Carla Flaminiano",
  "Imelda Maratas",
  "James Mangaran",
  "Jamil Maruhom",
  "Jay Genteroy",
  "Luisa Pagayucan",

  "Lyndon Paul Diaz",
  "Ma. Cristina Judith Ignacio",
  "Ma. Kristina Aireen Lopez",
  "Manny Lee",

  "Marcelo Nieves",
  "Margie Galero",
  "Rhodora Deleon",
  "Maria Michaela Rivero",
  "Mariane Bacerra",
  "Maria Zenerosa Almario",

  "Mariecurie Gonzales",
  "Marivic Guzman",
  "Mark Anthony Serrano",
  "Mark William Ambayec",
  "Marlyn Padilla",
  "Ma Rosalina Gonzales",

  "Maureen Licayan",
  "Michael Dan Omega",
  "Michael Paul Bryan Dela Cruz",
  "Miguel Paulo Raymundo",
  "Milaluna Ignacio",

  "Mitzi Hazel Tan",
  "Monique Santos",
  "Jose Roberto Yranela",
  "Nonilon Limbo",
  "Joyce Castillo",
  "Pamela Sebastian",

  "Paquito Delos Santos",
  "Patricia Varias",
  "Patrica Allaine Guevarra",
  "Rachel Cruz",
  "Ravmclester Asi",
  "Raymud Alzaga",

  "Revin Bryner De Leon",
  "Renante Tabil",
  "Richmond Karlo Mabaquiao",
  "Rod Tablan",
  "Rommel Millera",
  "Ronald Chua",
  "Rudolf Villaflor",

  "Rudy Comlumna",
  "Ryan Joseph Balajadia",
  "Sam Venezuela",
  "Samuel Razon",
  "Shelly Ann Manuel",
  "Sigfredo Dimalanta",
  "Steveblas Dela Cruz",

  "Trixie Nicole Valisno",
  "Vangie Ymbang",
  "Vicente Ohoy",
  "Virgilio Peregrino",
  "Weng Mirhan",
  "Wenilyn Magbunag",
  "Wilbert Menionuevo",

  "Wilhelmina Bautista",
  "William John Aniag",
  "Zaldy Omalde",
  "Zeigfreid Samarista",
  "Dexter Umali",
  "Katrina Joyce Supetran",
  "Jeraldine Josue",
  "Josephine Torrelino",

  "Juliet Bernal",
  "Lilia Castro",
  "Erika Denise Daytia",
  "Rodrigo Manzano",
  "Heidi Jean Montaos",
  "Karl Mathew Torres",

  "Karlo Michael Bellen",
  "Kerner Lukba",
  "Larry Espiritu",
  "Neil Pastrana",
  "Nicasio Radovan",
  "Allaine Michael Ong",

  "Jenny Urayenza",
  "Lorjean Abella",
  "Joselito Mendoza",
  "Rica Mae Mendoza",
  "Jelly Ace Jadormio",
  "Abegail Federico",
  "Aigean Canoy",
  "Adrea Bloom",

  "Beanca Janine Medrano",
  "Shervit Chan",
  "Jac Castro",
  "Charissa Atienza",
  "Catalino De Salit",
  "Jennifer Mae Dolloso",

  "Jois Evangelista",
  "Dana Larissa Fradiquela",
  "Leiffrey Gargullo",
  "Lianel Hernaez",
  "Carlito Lavin",
  "Vladimir Mata",

  "Evelyn Rodeles",
  "Kristia Acuna",
  "Goerge Mari Cajandab",
  "Christine Catud",
  "Gerson Laca",
  "Zaldee Marie Laurente",

  "Ronica Camille Mariano",
  "May Tumpalan",
  "Maria Lourdes Estonilo",
  "Sheldon Daclan",
  "Liezel Pardo",
  "Kean Miguel Herrera",
  "Arnold Osorio",

  "Richard De Luna",
  "Geralyn Benitez",
  "Krizza Joanna Agregado",
  "Pedro Doce",
  "Christian James Caparas",
  "Gliend Mark Arreza",
  "Katrina Penafuerte",

  "Aijee Ma Nucum",
  "Eisel Zarvic Cuales",
  "Cerila Jose",
  "Ma. Amabel Acayan",
  "Ehlimae Jayzen Casabar",
  "Glen Concio",
  "Charlse Michael Puno",
  ];

/* INIT */
let inputField = document.querySelector(".myInputs");

if(inputField){

  autocomplete(inputField, nameArray);

}