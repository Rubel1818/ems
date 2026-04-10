const toggleBtn = document.getElementById("sidebarToggle");
const sidebar = document.getElementById("sidebar");

if(toggleBtn){

toggleBtn.addEventListener("click",function(){

if(window.innerWidth < 768){

sidebar.classList.toggle("show");

}else{

sidebar.classList.toggle("collapsed");

}

});

}