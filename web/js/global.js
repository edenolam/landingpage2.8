//Routing.generate('route_name', /* your params */)
//Routing.generate('route_name', /* your params */, true) //absolute
$(function () { //Activation des tooltip au survol de certains boutons
    $('[data-toggle="tooltip"]').tooltip()
});
$(document).ready(function () {

    //Fait tourner les icones, whee
    $(".makespin").hover(function () {
        $(this).addClass("fa-spin");
    }, function () {
        $(this).removeClass("fa-spin");
    });
});

//Ouvre une popup
function popup(path) {
    window.open(path, "popup", "width=450,height=450,toolbar=no,resizable=yes,scrollbars=yes");
}

