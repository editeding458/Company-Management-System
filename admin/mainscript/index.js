
        var active = document.querySelector("#navList li:nth-child(1)");
        active.classList.add("active");
        
        // Prevent back navigation
        history.pushState(null, null, document.URL);
        window.addEventListener('popstate', function() {
            history.pushState(null, null, document.URL);
        });

document.getElementById('navbtn').addEventListener('click', function() {
    var checkbox = document.getElementById('sidebar-toggle');
    checkbox.checked = !checkbox.checked;
});
