function chonTour(tenTour, idTour) {
    document.getElementById("thongBao").innerHTML =
        "Bạn đã chọn " + tenTour;

    document.getElementById("tourDaLat").style.backgroundColor = "white";
    document.getElementById("tourPhuQuoc").style.backgroundColor = "white";
    document.getElementById("tourHaNoi").style.backgroundColor = "white";

    document.getElementById(idTour).style.backgroundColor = "lightyellow";
}