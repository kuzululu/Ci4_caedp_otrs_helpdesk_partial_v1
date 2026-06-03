"use strict";
// WITH SOUND NOTIFICATIONS

let oldCount = 0;

let loadIncidentCount = () =>{
 
 $.ajax({
  // Gagamitin ang BASE_URL para laging saktong 'http://localhost:8080/technician/getIncidentCount'
  url: BASE_URL + "technician/getIncidentCount",
  method: "GET",
  dataType: "json",
  success: function(data){
  	if (data) {
  	 let newCount = parseInt(data.count) || 0;

  	 // I-set ang bilang sa HTML span element
  	 $("#incidentCount").text(newCount);

  	 // Kung mas malaki ang bagong count sa lumang count, magpapatugtog ng notif sound
  	 if (newCount > oldCount && oldCount !== 0) {

  	 // HAHANAPIN ANG ELEMENT DITO SA LOOB PARA SIGURADONG HINDI NULL
     let myNotifSound = document.querySelector("#notifsound");

  	  if (myNotifSound) {
  	  	myNotifSound.play().catch(error => console.log("Audio play blocked by browser: " + error));
  	  }
  	 }	
  	 oldCount = newCount;
  	}
  },	
  error: function(xhr, status, error){
  	console.error("Incedent Count Error" + error);
  }

 });

}

// Unang load pagkabukas ng page
loadIncidentCount();

// Mag-re-refresh tuwing 3 segundo para sa live changes
setInterval(loadIncidentCount, 3000);