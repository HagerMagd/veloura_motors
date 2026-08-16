// ============================
// Sidebar Dropdown
// ============================

document.querySelectorAll(".menu-link").forEach(menu => {

    menu.addEventListener("click", function () {

        this.parentElement.classList.toggle("active");

    });

});


// ============================
// Mobile Sidebar
// ============================

const toggle = document.getElementById("toggleSidebar");

const sidebar = document.getElementById("sidebar");

toggle.addEventListener("click", ()=>{

    sidebar.classList.toggle("show");

});