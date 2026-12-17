const sidebar = document.getElementById("sidebar");
const openBtn = document.getElementById("openSidebar");
const closeBtn = document.getElementById("closeSidebar");
const overlay = document.getElementById("overlay");

openBtn.onclick = () => {
sidebar.classList.add("active");
overlay.classList.add("active");
};

closeBtn.onclick = () => {
sidebar.classList.remove("active");
overlay.classList.remove("active");
};

overlay.onclick = () => {
sidebar.classList.remove("active");
overlay.classList.remove("active");
};

// active menu
document.querySelectorAll(".sidebar li").forEach(item=>{
item.onclick = () => {
document.querySelectorAll(".sidebar li").forEach(i=>i.classList.remove("active"));
item.classList.add("active");
};
});