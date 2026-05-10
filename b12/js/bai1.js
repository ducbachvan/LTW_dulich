function hienThiDaLat() {
    document.getElementById("thongTin").innerHTML =
        "Tour Đà Lạt 3 ngày 2 đêm, phù hợp cho du khách yêu thích khí hậu mát mẻ.";
}

function hienThiPhuQuoc() {
    document.getElementById("thongTin").innerHTML =
        "Tour Phú Quốc nghỉ dưỡng biển đảo, phù hợp cho gia đình và nhóm bạn.";
}

function hienThiHaNoi() {
    document.getElementById("thongTin").innerHTML =
        "Tour Hà Nội city tour, tham quan phố cổ, Hồ Gươm và các di tích lịch sử.";
}
function In(){
    print();
}
function closeWindows(){
    close();
}
function insert_img(){
    let new_node=document.createElement("img");
    new_node.src="img/_bai1.png";
    new_node.alt="Lỗi-Không hiển thị được ảnh"
    document.getElementById("thongTin").appendChild(new_node)
}
function inDamVB()
{
    let indamVB=document.getElementById("thongTin");
    indamVB.innerHTML="<b>Vui lòng bấm nút để xem thông tin tour.</b>"
}