function tinhTien() {
            const giaTour = 2000000;
            let soNguoi = document.getElementById("soNguoi").value;
            let tongTien = soNguoi * giaTour;

            document.getElementById("ketQua").innerHTML =
                "Tổng tiền tour là: " +tongTien + " VNĐ";
        }