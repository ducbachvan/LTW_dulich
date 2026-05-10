function kiemTraHoTen() {
            let hoTen = document.getElementById("hoTen").value;

            if (hoTen == "") {
                alert("Vui lòng nhập họ tên");
                return false;
            }

            alert("Gửi thông tin thành công");
            return true;
        }