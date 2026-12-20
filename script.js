// Truy cập thẻ theo id như bài nhập điểm.
function o(id) {
    return document.getElementById(id);
}

function tien(gia) {
    return gia.toLocaleString("vi-VN") + "đ";
}

// Khi ghép HTML, tên món và ghi chú chỉ là văn bản.
function chuoi(s) {
    return s.replace(/&/g, "&amp;").replace(/</g, "&lt;")
        .replace(/>/g, "&gt;").replace(/"/g, "&quot;");
}

// Thanh điều hướng, sáng tối và banner chuyển bằng hai nút.
function doiMenu() {
    o("menu").classList.toggle("mo");
}

function chonMuc(viTri) {
    var muc = document.getElementsByClassName("muc");
    for (var i = 0; i < muc.length; i++) {
        muc[i].className = i == viTri ? "muc dang-chon" : "muc";
    }
    o("menu").className = "";
    o("thongBao").style.display = "none";
}

var toi = false;
function doiCheDo() {
    toi = !toi;
    document.body.classList.toggle("toi");
    o("cheDo").textContent = toi ? "☀" : "☾";
}

var viTriAnh = 0;
var tieuDe = o("tieuDe").innerHTML;
var moTa = o("moTa").textContent;
var gio = new Date().getHours();
var loiChao = gio < 12 ? "Chào buổi sáng" : (gio < 18 ? "Chào buổi chiều" : "Chào buổi tối");

function doiAnh(buoc) {
    var soAnh = anhNoiBat.length;
    viTriAnh = (viTriAnh + buoc + soAnh) % soAnh;
    var mon = monAn[anhNoiBat[viTriAnh]];
    var anh = mon ? mon.anh : anhChinh;
    if (anh) {
        o("anhBia").src = anh;
    }
    o("anhBia").style.display = anh ? "block" : "none";
    o("loiChao").textContent = mon ? mon.nhom : loiChao;
    o("tieuDe").innerHTML = mon ? chuoi(mon.ten) : tieuDe;
    o("moTa").textContent = mon ? (mon.moTa ? mon.moTa + " · " : "") + tien(mon.gia) : moTa;
    if (o("viTri")) {
        var cham = "";
        for (var i = 0; i < soAnh; i++) {
            cham += i == viTriAnh ? '<b class="hien-tai"></b>' : "<b></b>";
        }
        o("viTri").innerHTML = cham;
    }
}

function datNgay() {
    if (viTriAnh != 0) {
        xemMon(anhNoiBat[viTriAnh]);
        return false;
    }
    chonMuc(1);
    return true;
}

// Tìm theo tên, danh mục và giá trên cùng một trang để giữ giỏ hàng.
function timMon() {
    chonMuc(1);
    location.hash = "thucDon";
    o("tim").focus();
}

function boDau(s) {
    return s.toLowerCase().replace(/[àáạảãâầấậẩẫăằắặẳẵ]/g, "a")
        .replace(/[èéẹẻẽêềếệểễ]/g, "e").replace(/[ìíịỉĩ]/g, "i")
        .replace(/[òóọỏõôồốộổỗơờớợởỡ]/g, "o").replace(/[ùúụủũưừứựửữ]/g, "u")
        .replace(/[ỳýỵỷỹ]/g, "y").replace(/đ/g, "d");
}

function chonNhom(ma) {
    if (o("nhom" + danhMuc)) {
        o("nhom" + danhMuc).className = "";
    }
    danhMuc = o("nhom" + ma) ? ma : 0;
    o("nhom" + danhMuc).className = "chon";
    locMon();
}

function locMon() {
    var tim = boDau(o("tim").value.trim());
    var gia = o("khoangGia").value;
    var xep = o("sapXep").value;
    var soMon = 0;
    for (var id in monAn) {
        var m = monAn[id];
        var dung = (danhMuc == 0 || m.maNhom == danhMuc) && boDau(m.ten).indexOf(tim) >= 0;
        if (gia == "thap") {
            dung = dung && m.gia < 30000;
        } else if (gia == "vua") {
            dung = dung && m.gia >= 30000 && m.gia <= 40000;
        } else if (gia == "cao") {
            dung = dung && m.gia > 40000;
        }
        o("mon" + id).style.display = dung ? "flex" : "none";
        // Giá nhỏ xếp trước. Đổi dấu để đảo thứ tự khi chọn giá giảm dần.
        var thuTu = 0;
        if (xep == "tang") {
            thuTu = m.gia;
        } else if (xep == "giam") {
            thuTu = -m.gia;
        }
        o("mon" + id).style.order = thuTu;
        if (dung) {
            soMon++;
        }
    }
    o("ketQua").textContent = soMon ? soMon + " món" : "Không tìm thấy món phù hợp.";
}

function datLai() {
    o("tim").value = "";
    o("khoangGia").value = "";
    o("sapXep").value = "";
    chonNhom(0);
}

// Ẩn, hiện từng khung giống phần đổi nội dung trong bài web phim.
function dongKhung() {
    o("lopPhu").style.display = "none";
    o("menu").className = "";
    o("thongBao").style.display = "none";
    document.body.style.overflow = "";
}

function moKhung(id) {
    dongKhung();
    var hop = document.getElementsByClassName("hop");
    for (var i = 0; i < hop.length; i++) {
        hop[i].style.display = hop[i].id == id ? "block" : "none";
    }
    document.body.style.overflow = "hidden";
    o("lopPhu").style.display = "flex";
    o(id).scrollTop = 0;
    o(id).getElementsByClassName("dong")[0].focus();
}

var dangXem;
var soLuong = 1;

function xemMon(id) {
    dangXem = monAn[id];
    o("anhChiTiet").src = dangXem.anh;
    o("anhChiTiet").alt = dangXem.ten;
    o("nhomChiTiet").textContent = dangXem.nhom;
    o("tenChiTiet").textContent = dangXem.ten;
    o("moTaChiTiet").textContent = dangXem.moTa;
    o("giaChiTiet").textContent = tien(dangXem.gia);
    o("tuyChon").style.display = dangXem.doUong ? "grid" : "none";
    o("duong").value = "";
    o("da").value = "";
    o("ghiMon").value = "";
    soLuong = 1;
    tangSo(0);

    var goiY = "";
    for (var ma in monAn) {
        var m = monAn[ma];
        if (m.id != id && m.maNhom == dangXem.maNhom) {
            goiY += '<button onclick="xemMon(' + m.id + ')"><img src="' + chuoi(m.anh)
                + '" alt="">' + chuoi(m.ten) + '</button>';
        }
    }
    o("goiY").innerHTML = goiY ? "<h3>Cùng danh mục</h3>" + goiY : "";
    moKhung("chiTiet");
}

function tangSo(buoc) {
    if (soLuong + buoc >= 1 && soLuong + buoc <= 99) {
        soLuong += buoc;
    }
    o("sl").textContent = soLuong;
    o("nutThem").textContent = "Thêm vào giỏ · " + tien(soLuong * dangXem.gia);
}

function themTuChiTiet() {
    var ghi = [];
    if (dangXem.doUong && o("duong").value) {
        ghi.push(o("duong").value);
    }
    if (dangXem.doUong && o("da").value) {
        ghi.push(o("da").value);
    }
    if (o("ghiMon").value.trim()) {
        ghi.push(o("ghiMon").value.trim());
    }
    themVaoGio(dangXem.id, soLuong, ghi.join(", "));
}

// Hai ly cùng tên nhưng khác lượng đường hoặc đá sẽ có hai dòng riêng.
function themVaoGio(id, sl, ghi) {
    var viTri = -1;
    for (var i = 0; i < gioHang.length; i++) {
        if (gioHang[i].id == id && gioHang[i].ghi == ghi) {
            viTri = i;
            break;
        }
    }
    if (viTri == -1) {
        gioHang.push({id: id, sl: sl, ghi: ghi});
    } else if (gioHang[viTri].sl + sl <= 99) {
        gioHang[viTri].sl += sl;
    } else {
        alert("Mỗi dòng chỉ đặt tối đa 99 phần.");
        return;
    }
    dongKhung();
    hienThiGioHang();
    o("thongBao").innerHTML = '<button onclick="moKhung(\'datMon\')">✓ Đã thêm ' + sl
        + " × " + chuoi(monAn[id].ten) + ' · <b>Xem giỏ</b></button>'
        + '<button aria-label="Tắt thông báo" onclick="dongKhung()">×</button>';
    o("thongBao").style.display = "flex";
}

function doiSoLuong(i, buoc) {
    if (gioHang[i].sl + buoc > 99) {
        return;
    }
    gioHang[i].sl += buoc;
    if (gioHang[i].sl <= 0) {
        var conLai = [];
        for (var j = 0; j < gioHang.length; j++) {
            if (i != j) {
                conLai.push(gioHang[j]);
            }
        }
        gioHang = conLai;
    }
    hienThiGioHang();
}

function xoaHetGio() {
    if (confirm("Xóa tất cả món trong giỏ hàng?")) {
        gioHang = [];
        hienThiGioHang();
    }
}

function hienThiGioHang() {
    var html = "";
    var duLieu = "";
    var tong = 0;
    var soMon = 0;
    for (var i = 0; i < gioHang.length; i++) {
        var dong = gioHang[i];
        var m = monAn[dong.id];
        var thanhTien = m.gia * dong.sl;
        tong += thanhTien;
        soMon += dong.sl;
        html += '<div class="dong-gio">';
        html += '<img src="' + chuoi(m.anh) + '" alt="">';
        html += '<div class="mua-gi"><b>' + chuoi(m.ten) + '</b>';
        html += '<small>' + chuoi(dong.ghi) + '</small>';
        html += '<div class="so-luong">';
        html += '<button type="button" aria-label="Giảm" onclick="doiSoLuong(' + i + ',-1)">−</button>';
        html += '<span>' + dong.sl + '</span>';
        html += '<button type="button" aria-label="Tăng" onclick="doiSoLuong(' + i + ',1)">+</button></div></div>';
        html += '<div class="tien-dong"><b>' + tien(thanhTien) + '</b>';
        html += '<button type="button" onclick="doiSoLuong(' + i + ',-99)">Xóa</button></div></div>';
        duLieu += '<input type="hidden" name="maMon[]" value="' + m.id + '">';
        duLieu += '<input type="hidden" name="donGia[]" value="' + m.gia + '">';
        duLieu += '<input type="hidden" name="soLuong[]" value="' + dong.sl + '">';
        duLieu += '<input type="hidden" name="ghiMon[]" value="' + chuoi(dong.ghi) + '">';
    }
    o("danhSachChon").innerHTML = html;
    o("duLieuDon").innerHTML = duLieu;
    o("gioTraCuu").innerHTML = duLieu;
    o("gioTrong").style.display = soMon ? "none" : "block";
    o("formDat").style.display = soMon ? "block" : "none";
    o("tongSo").textContent = "Tạm tính (" + soMon + " món)";
    o("tongTien").textContent = tien(tong);
    o("demGio").textContent = soMon;
    o("guiDon").textContent = "Xác nhận đặt món · " + tien(tong);
    demGhiChu();
}

function demGhiChu() {
    var ghi = [];
    for (var i = 0; i < gioHang.length; i++) {
        var dong = gioHang[i];
        if (dong.ghi) {
            ghi.push(dong.sl + " × " + monAn[dong.id].ten + " (" + dong.ghi + ")");
        }
    }
    if (o("ghiChu").value.trim()) {
        ghi.push(o("ghiChu").value.trim());
    }
    var dem = ghi.join(" / ").length;
    o("demChu").textContent = "(" + dem + "/255 ký tự, kể cả từng món)";
    o("demChu").className = dem > 255 ? "loi" : "";
    if (dem <= 255 && o("loi").textContent == "Tổng ghi chú dài hơn 255 ký tự. Vui lòng rút gọn.") {
        o("loi").textContent = "";
    }
    return dem;
}

// Không dùng nhầm số bàn làm địa chỉ khi khách chuyển cách nhận món.
var cachCu = o("cachNhan").value;
var noiCu = {taiQuan: "", mangVe: "", giaoHang: ""};

function doiNoiNhan(doiCach) {
    var cach = o("cachNhan").value;
    if (doiCach) {
        noiCu[cachCu] = o("banDiaChi").value;
        o("banDiaChi").value = noiCu[cach];
        cachCu = cach;
    }
    var taiQuan = cach == "taiQuan";
    o("noiNhan").style.display = cach == "mangVe" ? "none" : "block";
    o("banDiaChi").required = cach != "mangVe";
    o("banDiaChi").disabled = cach == "mangVe";
    o("nhanNoi").textContent = taiQuan ? "Số bàn" : "Địa chỉ giao hàng";
    o("banDiaChi").placeholder = taiQuan ? "Ví dụ 05" : "Số nhà, tên đường, phường";
}

function kiemTraDatMon() {
    var loi = "";
    if (!gioHang.length) {
        loi = "Vui lòng chọn món.";
    } else if (o("hoTen").value.trim() == "") {
        loi = "Vui lòng nhập họ tên.";
    } else if (!/^0[0-9]{9}$/.test(o("sdt").value)) {
        loi = "Số điện thoại cần có 10 chữ số, bắt đầu bằng số 0.";
    } else if (o("banDiaChi").required && o("banDiaChi").value.trim() == "") {
        loi = "Vui lòng nhập nơi nhận món.";
    } else if (demGhiChu() > 255) {
        loi = "Tổng ghi chú dài hơn 255 ký tự. Vui lòng rút gọn.";
    }
    o("loi").textContent = loi;
    return loi == "";
}

doiAnh(0);
chonNhom(danhMuc);
doiNoiNhan();
hienThiGioHang();
if (!khungDau && location.hash == "#traCuu") {
    khungDau = "traCuu";
}
if (khungDau) {
    moKhung(khungDau);
}
