var gio = new Date().getHours();
var chao = "Chào buổi tối!";
if (gio < 12) {
    chao = "Chào buổi sáng!";
} else if (gio < 18) {
    chao = "Chào buổi chiều!";
}
document.getElementById("loiChao").innerHTML = chao;

var gioHang = [];

function chonMon(id, ten, gia) {
    var daCo = false;
    for (var i = 0; i < gioHang.length; i++) {
        if (gioHang[i].id == id) {
            gioHang[i].soLuong++;
            daCo = true;
        }
    }
    if (!daCo) {
        gioHang.push({
            id: id,
            ten: ten,
            gia: Number(gia),
            soLuong: 1
        });
    }
    capNhatGioHang();
}

function thayDoiSoLuong(id, congThem) {
    var mangMoi = [];
    for (var i = 0; i < gioHang.length; i++) {
        if (gioHang[i].id == id) {
            gioHang[i].soLuong = gioHang[i].soLuong + congThem;
        }
        if (gioHang[i].soLuong > 0) {
            mangMoi.push(gioHang[i]);
        }
    }
    gioHang = mangMoi;
    capNhatGioHang();
}

function xoaMon(id) {
    var mangMoi = [];
    for (var i = 0; i < gioHang.length; i++) {
        if (gioHang[i].id != id) {
            mangMoi.push(gioHang[i]);
        }
    }
    gioHang = mangMoi;
    capNhatGioHang();
}

function capNhatGioHang() {
    var khung = document.getElementById("khungGioHang");
    var oTong = document.getElementById("tongTienGio");
    var oDuLieu = document.getElementById("duLieuGio");

    if (gioHang.length == 0) {
        khung.innerHTML = '<p class="gio-trong">Chưa chọn món nào. Hãy bấm <b>+ Chọn món</b> ở thực đơn!</p>';
        oTong.innerHTML = "Đã chọn: 0 món | Tổng: 0đ";
        oDuLieu.value = "";
        return;
    }

    var html = "";
    var soMon = 0;
    var tongTien = 0;
    var mangChuoi = [];

    for (var i = 0; i < gioHang.length; i++) {
        var m = gioHang[i];
        soMon += m.soLuong;
        tongTien += m.gia * m.soLuong;
        mangChuoi.push(m.id + ":" + m.soLuong);

        html += '<div class="dong-mon-gio">';
        html += '  <div><b>' + m.ten + '</b><br><small>' + m.gia.toLocaleString("vi-VN") + 'đ</small></div>';
        html += '  <div>';
        html += '    <button type="button" class="nut-sl" onclick="thayDoiSoLuong(' + m.id + ', -1)">-</button> ';
        html += '    <b>' + m.soLuong + '</b> ';
        html += '    <button type="button" class="nut-sl" onclick="thayDoiSoLuong(' + m.id + ', 1)">+</button> ';
        html += '    <button type="button" class="nut-xoa-nho" onclick="xoaMon(' + m.id + ')">Xóa</button>';
        html += '  </div>';
        html += '</div>';
    }

    khung.innerHTML = html;
    oTong.innerHTML = "Đã chọn: " + soMon + " món | Tổng: " + tongTien.toLocaleString("vi-VN") + "đ";
    oDuLieu.value = mangChuoi.join(",");
}

function kiemTraForm() {
    var hoTen = document.getElementById("hoTen").value;
    var sdt = document.getElementById("sdt").value;
    var banDiaChi = document.getElementById("banDiaChi").value;
    var loi = document.getElementById("loi");

    if (gioHang.length == 0) {
        loi.innerHTML = "Vui lòng chọn ít nhất 1 món trong thực đơn!";
        return false;
    }
    if (hoTen == "" || sdt == "") {
        loi.innerHTML = "Vui lòng nhập đầy đủ Họ tên và Số điện thoại!";
        return false;
    }

    var mangRadio = document.getElementsByName("hinhThuc");
    var hinhThuc = "Ngồi tại bàn";
    for (var i = 0; i < mangRadio.length; i++) {
        if (mangRadio[i].checked) {
            hinhThuc = mangRadio[i].value;
        }
    }
    if (hinhThuc != "Mang về" && banDiaChi == "") {
        loi.innerHTML = "Vui lòng nhập Số bàn hoặc Địa chỉ nhận món!";
        return false;
    }

    loi.innerHTML = "";
    return true;
}

function doiCheDo() {
    document.body.classList.toggle("toi");
}
