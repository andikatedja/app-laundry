$(document).on("click", ".aktif-check", function () {
    let id = $(this).val();
    $.ajax({
        url: route("admin.vouchers.update", { voucher: id }),
        method: "PATCH",
        success: function () {
            alert("Status aktif berhasil diubah!");
        },
    });
});
