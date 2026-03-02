<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
function toggleDarkMode(){
    document.body.classList.toggle("dark-mode");

    if(document.body.classList.contains("dark-mode")){
        localStorage.setItem("theme","dark");
        document.getElementById("modeIcon").className = "fas fa-sun";
    } else {
        localStorage.setItem("theme","light");
        document.getElementById("modeIcon").className = "fas fa-moon";
    }
}

document.addEventListener("DOMContentLoaded", function(){
    if(localStorage.getItem("theme") === "dark"){
        document.body.classList.add("dark-mode");
        document.getElementById("modeIcon").className = "fas fa-sun";
    }
});
</script>

</body>
</html>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>