document.addEventListener("DOMContentLoaded", function () {
    var scrollingTimer;

    window.addEventListener("scroll", function () {
        clearTimeout(scrollingTimer);

        scrollingTimer = setTimeout(function () {
            if (window.scrollY > 50) {
                document.querySelector(".mainhead").style.backgroundColor = "#20212B";
                document.querySelector(".mainhead").style.opacity = "0.90";
            } else {
                document.querySelector(".mainhead").style.backgroundColor = "transparent";
            }
        });
    });
});

document.addEventListener("DOMContentLoaded", function () {
    document.querySelector(".donatebutton").addEventListener("click", function () {
        var x = document.querySelectorAll(".donatebutton");
        for (var i = 0; i < x.length; i++) {
            document.querySelector(".donatebutton").style.backgroundColor = "orange";
            document.querySelector(".donatebutton").style.opacity = "0.60";
        }
    })
})







