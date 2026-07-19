document.addEventListener("DOMContentLoaded",()=>{

const form=document.getElementById("settingForm");

if(!form) return;

form.querySelectorAll("input").forEach(input=>{

input.addEventListener("change",()=>{

const formData=new FormData(form);

fetch("pages/settings/process_save.php",{

method:"POST",

body:formData

})

.then(res=>res.text())

.then(data=>{

console.log(data);

});

});

});

});