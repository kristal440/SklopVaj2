$(document).ready(function () {
    //click žanri
    $("#Žanri").on("click", "li", function () {
        $("#Žanri .active").removeClass("active");
        $(this).addClass("active");
        posodobiGumbVnosDodaj();
    });
    //dodaj žanr
    $("#dodajŽanr").on("click", function () {
        var besedilo = $("#textŽanr").val().trim();
        if (besedilo === "") return;

        var noviLi = $("<li></li>").addClass("list-group-item").text(besedilo);
        $("#Žanri").append(noviLi);

        $("#textŽanr").val("").focus();
        posodobiGumbŽanrDodaj();
    })
    //briši žanr
    $("#brišiŽanr").on("click", function (){
        $("#Žanri .active").remove();
        $("#Žanri li").first().addClass("active");
        $("#textŽanr").focus();
        posodobiGumbVnosDodaj();
    })
    //disable button dodaj žanr
    function posodobiGumbŽanrDodaj(){
        var besedilo = $("#textŽanr").val().trim();
        if (besedilo === "") $("#dodajŽanr").prop("disabled",true);
        else $("#dodajŽanr").prop("disabled",false);
    }
    $("#textŽanr").on("input", posodobiGumbŽanrDodaj);

    //click vnosi
    $("#vnosi").on("click", "tbody tr", function (){
        $(this).toggleClass("table-danger");
        posodobiGumbVnosBriši();
    })
    //dodaj vnos
    $("#dodajVnos").on("click", function () {
        var cas = new Date().toLocaleString();
        var besedilo = $("#textVnos").val().trim();
        var zanr = $("#Žanri .active").text().trim();
        var stevilo = $("#vnosi tbody tr").length + 1;
        if (besedilo === "" || zanr === "") return;

        $("#textVnos").val("").focus();

        var noviTr = $("<tr></tr>");
        noviTr.append($("<td></td>").text(stevilo));
        noviTr.append($("<td></td>").text(besedilo));
        noviTr.append($("<td></td>").text(zanr));
        noviTr.append($("<td></td>").text(cas));

        $("#vnosi tbody").append(noviTr);
        posodobiGumbVnosDodaj();
    })
    //briši vnos
    $("#brišiVnos").on("click", function () {
        $("#vnosi tbody tr.table-danger").remove();
        $("#textVnos").focus();
        $("#vnosi tbody tr").each(function (index) {
            $(this).find("td").first().text(index + 1);
        });
        posodobiGumbVnosBriši();
    })
    //disable button dodaj vnos
    function posodobiGumbVnosDodaj(){
        var besedilo = $("#textVnos").val().trim();
        if (besedilo === "" || $("#Žanri .active").length === 0) $("#dodajVnos").prop("disabled",true);
        else $("#dodajVnos").prop("disabled",false);
    }
    $("#textVnos").on("input", posodobiGumbVnosDodaj);
    //disable button briši vnos
    function posodobiGumbVnosBriši(){
        var imaIzbrane = $("#vnosi tbody tr.table-danger").length > 0;
        $("#brišiVnos").prop("disabled", !imaIzbrane);
    }

    // začetno stanje gumbov
    posodobiGumbŽanrDodaj();
    posodobiGumbVnosDodaj();
    posodobiGumbVnosBriši();
});