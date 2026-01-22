// Get the modal
var modal = document.getElementById("myModal");

// Get the button that opens the modal
var btn = document.getElementById("myBtn");

// Get the <span> element that closes the modal
var span = document.getElementsByClassName("close")[0];

// When the user clicks the button, open the modal
$(btn).click(function (event) {
    modal.style.display = "block";
});
// btn.onclick = function () {
//     modal.style.display = "block";
// };

// When the user clicks on <span> (x), close the modal
// span.onclick = function () {
//     modal.style.display = "none";
// };

$(span).click(function (event) {
    modal.style.display = "none";
});

// When the user clicks anywhere outside of the modal, close it
// window.onclick = function (event) {
//     if (event.target == modal) {
//         modal.style.display = "none";
//     }
// };

$(window).click(function (event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
});

// Get the modal
var modal = document.getElementById("id01");

// When the user clicks anywhere outside of the modal, close it
$(window).click(function (event) {
    if (event.target == modal) {
        modal.style.display = "none";
    }
});

var modal2 = document.getElementById("id02");

// When the user clicks anywhere outside of the modal, close it
$(window).click(function (event) {
    if (event.target == modal) {
        modal2.style.display = "none";
    }
});

var modal3 = document.getElementById("id03");

// When the user clicks anywhere outside of the modal, close it
$(window).click(function (event) {
    if (event.target == modal) {
        modal3.style.display = "none";
    }
});

var modal4 = document.getElementById("id04");

// When the user clicks anywhere outside of the modal, close it
$(window).click(function (event) {
    if (event.target == modal) {
        modal4.style.display = "none";
    }
});
